@extends('layouts.dashboard')

@section('title', 'Nouvel Administrateur - LumiEyes')

@section('breadcrumb')
    <a href="{{ route('admin.admins.index') }}">Administrateurs</a> <i class="fas fa-chevron-right"></i>
    <span class="active">Nouvel administrateur</span>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Créer un Administrateur</h1>
    <p class="page-subtitle">Ajoutez un nouvel administrateur au système</p>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('admin.admins.store') }}">
        @csrf
        
        <div class="form-grid">
            <!-- Informations personnelles -->
            <div class="form-section">
                <h3><i class="fas fa-user"></i> Informations personnelles</h3>
                
                <div class="form-group">
                    <label for="name">Nom complet <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="email">Email professionnel <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           placeholder="+237 6XX XXX XXX">
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Sécurité -->
            <div class="form-section">
                <h3><i class="fas fa-shield-alt"></i> Sécurité</h3>
                
                <div class="form-group">
                    <label for="password">Mot de passe <span class="required">*</span></label>
                    <input type="password" id="password" name="password" 
                           class="form-control @error('password') is-invalid @enderror" required>
                    <small class="form-text">Minimum 8 caractères</small>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe <span class="required">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" 
                           class="form-control" required>
                </div>
            </div>
            
            <!-- Rôle et permissions -->
            <div class="form-section full-width">
                <h3><i class="fas fa-crown"></i> Rôle et permissions</h3>
                
                <div class="form-group">
                    <label for="role_id">Rôle <span class="required">*</span></label>
                    <select id="role_id" name="role_id" class="form-control @error('role_id') is-invalid @enderror" required>
                        <option value="">Sélectionnez un rôle</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->display_name }} ({{ $role->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <span>Compte actif</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Créer l'administrateur
            </button>
        </div>
    </form>
</div>

<style>
    .page-header {
        margin-bottom: 2rem;
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    
    .page-subtitle {
        color: #64748b;
        margin-top: 0.25rem;
    }
    
    .form-container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }
    
    .form-section {
        background: #f8fafc;
        border-radius: 10px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .form-section.full-width {
        grid-column: 1 / -1;
    }
    
    .form-section h3 {
        font-size: 1rem;
        color: #1e293b;
        margin: 0 0 1.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .form-section h3 i {
        color: #667eea;
    }
    
    .form-group {
        margin-bottom: 1.25rem;
    }
    
    .form-group:last-child {
        margin-bottom: 0;
    }
    
    .form-group label {
        display: block;
        font-weight: 500;
        color: #1e293b;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .required {
        color: #ef4444;
    }
    
    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-control.is-invalid {
        border-color: #ef4444;
    }
    
    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }
    
    .invalid-feedback {
        display: block;
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.25rem;
    }
    
    .form-text {
        display: block;
        color: #94a3b8;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    
    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        font-weight: 500;
        color: #1e293b;
        font-size: 0.875rem;
    }
    
    .checkbox-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #667eea;
    }
    
    .form-actions {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-secondary {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-secondary:hover {
        background: #cbd5e1;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            justify-content: center;
        }
    }
</style>
@endsection