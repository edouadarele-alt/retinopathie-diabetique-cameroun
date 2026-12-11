<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\EyeImage;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PatientController extends Controller
{
    /**
     * Afficher la liste des patients
     */
    public function index()
    {
        // Utiliser selectRaw au lieu de withCount pour éviter le problème de deleted_at
        $patients = Patient::select('patients.*')
            ->selectRaw('(SELECT COUNT(*) FROM consultations WHERE consultations.patient_id = patients.id) as consultations_count')
            ->selectRaw('(SELECT COUNT(*) FROM eye_images WHERE eye_images.patient_id = patients.id) as eye_images_count')
            ->selectRaw('(SELECT COUNT(*) FROM rapports WHERE rapports.patient_id = patients.id) as rapports_count')
            ->orderBy('patients.created_at', 'desc')
            ->paginate(10);
        
        $totalPatients = Patient::count();
        $activePatients = Patient::where('status', 'actif')->count();
        $analysesCount = EyeImage::count();
        $consultationsCount = Consultation::count();
        
        return view('patient.index', compact('patients', 'totalPatients', 'activePatients', 'analysesCount', 'consultationsCount'));
    }

    /**
     * Afficher le formulaire de création d'un patient
     */
    public function create()
    {
        return view('patient.create');
    }

    /**
     * Stocker un nouveau patient
     */
    public function store(Request $request)
    {
        // Validation améliorée
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F,Autre',
            'telephone' => 'required|string|max:20|unique:patients',
            'email' => 'nullable|email|unique:patients',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string',
            'region' => 'nullable|string',
            'pays' => 'nullable|string',
            'numero_cni' => 'nullable|string|unique:patients',
            'type_diabete' => 'required|in:Type 1,Type 2,Gestationnel,Autre',
            'date_diagnostic_diabete' => 'nullable|date|before_or_equal:today',
            'hba1c_dernier' => 'nullable|numeric|min:3|max:15',
            'date_derniere_hba1c' => 'nullable|date|before_or_equal:today',
            'hypertension' => 'boolean',
            'dyslipidemie' => 'boolean',
            'status' => 'required|in:actif,inactif,suivi,urgent',
            'obesite' => 'boolean',
            'tabagisme' => 'boolean',
            'antecedents_familiaux' => 'boolean',
            'medecin_traitant' => 'nullable|string|max:255',
            'telephone_medecin' => 'nullable|string|max:20',
            'mutuelle' => 'nullable|string|max:100',
            'numero_mutuelle' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
            'antecedents' => 'nullable|string',
        ], [
            'date_naissance.before' => 'La date de naissance doit être dans le passé',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'email.unique' => 'Cet email est déjà utilisé',
            'numero_cni.unique' => 'Ce numéro CNI est déjà utilisé',
            'type_diabete.in' => 'Type de diabète invalide',
            'date_diagnostic_diabete.before_or_equal' => 'La date du diagnostic ne peut pas être dans le futur',
            'date_derniere_hba1c.before_or_equal' => 'La date du dernier HbA1c ne peut pas être dans le futur',
            'hba1c_dernier.min' => 'La valeur HbA1c doit être au moins 3%',
            'hba1c_dernier.max' => 'La valeur HbA1c ne peut pas dépasser 15%',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Veuillez corriger les erreurs ci-dessous.');
        }

        // Calcul de la durée du diabète
        $dureeDiabete = null;
        if ($request->date_diagnostic_diabete) {
            $dateDiagnostic = \Carbon\Carbon::parse($request->date_diagnostic_diabete);
            $dureeDiabete = now()->diffInYears($dateDiagnostic);
        }

        // Générer un code patient unique
        $firstPatient = Patient::orderBy('id', 'desc')->first();
        $nextId = $firstPatient ? $firstPatient->id + 1 : 1;
        $codePatient = 'PAT' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();
        try {
            $patient = Patient::create([
                'code_patient' => $codePatient,
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'date_naissance' => $request->date_naissance,
                'sexe' => $request->sexe,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'adresse' => $request->adresse,
                'ville' => $request->ville,
                'region' => $request->region,
                'pays' => $request->pays ?? 'Cameroun',
                'numero_cni' => $request->numero_cni,
                'type_diabete' => $request->type_diabete,
                'date_diagnostic_diabete' => $request->date_diagnostic_diabete,
                'duree_diabete_annees' => $dureeDiabete,
                'hba1c_dernier' => $request->hba1c_dernier,
                'date_derniere_hba1c' => $request->date_derniere_hba1c,
                'hypertension' => $request->boolean('hypertension'),
                'dyslipidemie' => $request->boolean('dyslipidemie'),
                'obesite' => $request->boolean('obesite'),
                'tabagisme' => $request->boolean('tabagisme'),
                'antecedents_familiaux' => $request->boolean('antecedents_familiaux'),
                'medecin_traitant' => $request->medecin_traitant,
                'telephone_medecin' => $request->telephone_medecin,
                'mutuelle' => $request->mutuelle,
                'numero_mutuelle' => $request->numero_mutuelle,
                'observations' => $request->observations,
                'antecedents' => $request->antecedents,
                'status' => $request->status ?? 'actif',
                'created_by' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('patients.index')
                ->with('success', 'Patient créé avec succès! Code patient: ' . $patient->code_patient);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher le dossier complet d'un patient
     */
    public function show($id)
    {
        $patient = Patient::with([
            'consultations' => function($query) {
                $query->orderBy('created_at', 'desc');
            },
            'eyeImages' => function($query) {
                $query->orderBy('created_at', 'desc');
            },
            'rapports' => function($query) {
                $query->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);
        
        return view('patient.show', compact('patient'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patient.edit', compact('patient'));
    }

    /**
     * Mettre à jour un patient
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F,Autre',
            'telephone' => 'required|string|max:20|unique:patients,telephone,' . $id,
            'email' => 'nullable|email|unique:patients,email,' . $id,
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string',
            'region' => 'nullable|string',
            'pays' => 'nullable|string',
            'numero_cni' => 'nullable|string|unique:patients,numero_cni,' . $id,
            'type_diabete' => 'required|in:Type 1,Type 2,Gestationnel,Autre',
            'date_diagnostic_diabete' => 'nullable|date|before_or_equal:today',
            'hba1c_dernier' => 'nullable|numeric|min:3|max:15',
            'date_derniere_hba1c' => 'nullable|date|before_or_equal:today',
            'hypertension' => 'boolean',
            'dyslipidemie' => 'boolean',
            'status' => 'required|in:actif,inactif,suivi,urgent',
            'obesite' => 'boolean',
            'tabagisme' => 'boolean',
            'antecedents_familiaux' => 'boolean',
            'medecin_traitant' => 'nullable|string|max:255',
            'telephone_medecin' => 'nullable|string|max:20',
            'mutuelle' => 'nullable|string|max:100',
            'numero_mutuelle' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
            'antecedents' => 'nullable|string',
            'duree_diabete_annees' => 'nullable|integer|min:0',
        ], [
            'date_naissance.before' => 'La date de naissance doit être dans le passé',
            'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'email.unique' => 'Cet email est déjà utilisé',
            'numero_cni.unique' => 'Ce numéro CNI est déjà utilisé',
            'date_diagnostic_diabete.before_or_equal' => 'La date du diagnostic ne peut pas être dans le futur',
            'date_derniere_hba1c.before_or_equal' => 'La date du dernier HbA1c ne peut pas être dans le futur',
            'hba1c_dernier.min' => 'La valeur HbA1c doit être au moins 3%',
            'hba1c_dernier.max' => 'La valeur HbA1c ne peut pas dépasser 15%',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Veuillez corriger les erreurs ci-dessous.');
        }

        DB::beginTransaction();
        try {
            // Recalculer la durée du diabète
            $dureeDiabete = null;
            if ($request->date_diagnostic_diabete) {
                $dateDiagnostic = \Carbon\Carbon::parse($request->date_diagnostic_diabete);
                $dureeDiabete = now()->diffInYears($dateDiagnostic);
            }
            
            // Si l'utilisateur a fourni manuellement la durée, on l'utilise
            if ($request->filled('duree_diabete_annees')) {
                $dureeDiabete = $request->duree_diabete_annees;
            }

            $patient->update([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'date_naissance' => $request->date_naissance,
                'sexe' => $request->sexe,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'adresse' => $request->adresse,
                'ville' => $request->ville,
                'region' => $request->region,
                'pays' => $request->pays ?? 'Cameroun',
                'numero_cni' => $request->numero_cni,
                'type_diabete' => $request->type_diabete,
                'date_diagnostic_diabete' => $request->date_diagnostic_diabete,
                'duree_diabete_annees' => $dureeDiabete,
                'hba1c_dernier' => $request->hba1c_dernier,
                'date_derniere_hba1c' => $request->date_derniere_hba1c,
                'hypertension' => $request->boolean('hypertension'),
                'dyslipidemie' => $request->boolean('dyslipidemie'),
                'obesite' => $request->boolean('obesite'),
                'tabagisme' => $request->boolean('tabagisme'),
                'antecedents_familiaux' => $request->boolean('antecedents_familiaux'),
                'medecin_traitant' => $request->medecin_traitant,
                'telephone_medecin' => $request->telephone_medecin,
                'mutuelle' => $request->mutuelle,
                'numero_mutuelle' => $request->numero_mutuelle,
                'observations' => $request->observations,
                'antecedents' => $request->antecedents,
                'status' => $request->status,
            ]);

            DB::commit();

            return redirect()->route('patients.edit', $patient->id)
                ->with('success', 'Patient mis à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Supprimer un patient
     */
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Patient supprimé avec succès'
            ]);
        }

        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé avec succès');
    }

    /**
     * Nouvelle analyse d'œil pour un patient
     */
    public function nouvelleAnalyse($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patient.nouvelle-analyse', compact('patient'));
    }

    /**
     * Historique des analyses d'un patient
     */
    public function historiqueAnalyses($id)
    {
        $patient = Patient::findOrFail($id);
        $analyses = EyeImage::where('patient_id', $id)
                           ->with('rapport')
                           ->orderBy('created_at', 'desc')
                           ->get();
        
        return view('patient.historique-analyses', compact('patient', 'analyses'));
    }

    /**
     * Mettre à jour le statut d'un patient
     */
    public function updateStatus(Request $request, Patient $patient)
    {
        $request->validate([
            'statut' => 'required|in:actif,inactif,suivi,urgent'
        ]);
        
        try {
            $oldStatus = $patient->status;
            $patient->status = $request->statut;
            $patient->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès',
                'oldStatus' => $oldStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut',
                'oldStatus' => $patient->status
            ], 500);
        }
    }

    /**
     * Recherche rapide de patients (pour la barre de recherche)
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $patients = Patient::select('patients.*')
            ->selectRaw('(SELECT COUNT(*) FROM consultations WHERE consultations.patient_id = patients.id) as consultations_count')
            ->selectRaw('(SELECT COUNT(*) FROM eye_images WHERE eye_images.patient_id = patients.id) as eye_images_count')
            ->selectRaw('(SELECT COUNT(*) FROM rapports WHERE rapports.patient_id = patients.id) as rapports_count')
            ->where(function($query) use ($search) {
                $query->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('code_patient', 'like', "%{$search}%")
                      ->orWhere('telephone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere(DB::raw("CONCAT(nom, ' ', prenom)"), 'like', "%{$search}%")
                      ->orWhere(DB::raw("CONCAT(prenom, ' ', nom)"), 'like', "%{$search}%");
            })
            ->orderBy('patients.created_at', 'desc')
            ->paginate(10);
        
        return view('patient.index', [
            'patients' => $patients,
            'search' => $search,
            'totalPatients' => Patient::count(),
            'activePatients' => Patient::where('status', 'actif')->count(),
            'analysesCount' => EyeImage::count(),
            'consultationsCount' => Consultation::count()
        ]);
    }
}