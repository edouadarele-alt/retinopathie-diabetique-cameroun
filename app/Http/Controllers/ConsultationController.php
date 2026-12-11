<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::with(['patient', 'medecin'])
            ->orderBy('date_consultation', 'desc')
            ->paginate(15);
        
        $stats = [
            'total' => Consultation::count(),
            'en_cours' => Consultation::where('status', 'en_cours')->count(),
            'terminee' => Consultation::where('status', 'terminee')->count(),
            'annulee' => Consultation::where('status', 'annulee')->count(),
        ];
        
        return view('consultations.index', compact('consultations', 'stats'));
    }

    public function create()
    {
        $patients = Patient::orderBy('nom')->get();
        return view('consultations.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'medecin' => 'nullable|string|max:255',
            'motif' => 'nullable|string|max:500',
            'diagnostic' => 'nullable|string|max:500',
            'prescription' => 'nullable|string',
            'observations' => 'nullable|string',
            'statut' => 'nullable|string|in:realisee,planifiee,annulee',
            'date_consultation' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $consultation = Consultation::create([
                'patient_id' => $request->patient_id,
                'medecin_id' => Auth::id(),
                'medecin' => $request->medecin ?? Auth::user()->name ?? 'Médecin',
                'motif' => $request->motif,
                'diagnostic' => $request->diagnostic,
                'prescription' => $request->prescription,
                'observations' => $request->observations,
                'statut' => $request->statut ?? 'realisee',
                'date_consultation' => $request->date_consultation ?? now(),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Consultation enregistrée avec succès',
                    'consultation' => $consultation
                ]);
            }

            return redirect()->route('consultations.index')
                ->with('success', 'Consultation enregistrée avec succès');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $consultation = Consultation::with(['patient', 'medecin', 'eyeImages'])
            ->findOrFail($id);
        return view('consultations.show', compact('consultation'));
    }

    public function edit($id)
    {
        $consultation = Consultation::findOrFail($id);
        $patients = Patient::orderBy('nom')->get();
        return view('consultations.edit', compact('consultation', 'patients'));
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'medecin' => 'nullable|string|max:255',
            'motif' => 'nullable|string|max:500',
            'diagnostic' => 'nullable|string|max:500',
            'prescription' => 'nullable|string',
            'observations' => 'nullable|string',
            'statut' => 'nullable|string|in:realisee,planifiee,annulee',
            'date_consultation' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $consultation->update([
                'patient_id' => $request->patient_id,
                'medecin' => $request->medecin ?? $consultation->medecin,
                'motif' => $request->motif,
                'diagnostic' => $request->diagnostic,
                'prescription' => $request->prescription,
                'observations' => $request->observations,
                'statut' => $request->statut ?? $consultation->statut,
                'date_consultation' => $request->date_consultation ?? $consultation->date_consultation,
                'updated_by' => Auth::id()
            ]);

            return redirect()->route('consultations.show', $consultation)
                ->with('success', 'Consultation mise à jour avec succès');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $consultation = Consultation::findOrFail($id);
            $consultation->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Consultation supprimée avec succès'
                ]);
            }

            return redirect()->route('consultations.index')
                ->with('success', 'Consultation supprimée avec succès');

        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}