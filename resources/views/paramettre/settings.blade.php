@extends('layouts.dashboard')

@section('title', 'Paramètres - LumiEyes')

@section('breadcrumb')
    Paramètres
@endsection

@section('content')
<div class="settings-container">
    <!-- En-tête -->
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" style="display: inline-block; margin-right: 10px;">
                    <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.33-.02-.64-.06-.94l2.02-1.58c.18-.14.23-.38.12-.56l-1.89-3.28c-.12-.19-.36-.26-.56-.18l-2.38.96c-.5-.38-1.06-.68-1.66-.88L14.45 3.5c-.04-.2-.2-.34-.4-.34h-3.78c-.2 0-.36.14-.4.34l-.3 2.52c-.6.2-1.16.5-1.66.88l-2.38-.96c-.2-.08-.44-.01-.56.18l-1.89 3.28c-.12.19-.07.42.12.56l2.02 1.58c-.04.3-.06.61-.06.94 0 .33.02.64.06.94l-2.02 1.58c-.18.14-.23.38-.12.56l1.89 3.28c.12.19.36.26.56.18l2.38-.96c.5.38 1.06.68 1.66.88l.3 2.52c.04.2.2.34.4.34h3.78c.2 0 .36-.14.4-.34l.3-2.52c.6-.2 1.16-.5 1.66-.88l2.38.96c.2.08.44.01.56-.18l1.89-3.28c.12-.19.07-.42-.12-.56l-2.02-1.58zM12 15c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                </svg>
                Paramètres
            </h1>
            <p class="page-description">Personnalisez l'apparence et le comportement de l'application</p>
        </div>
    </div>

    <!-- Grille des paramètres -->
    <div class="settings-grid">
        
        <!-- Section: Apparence -->
        <div class="settings-card">
            <div class="card-header">
                <div class="header-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9 9-4.03 9-9-4.03-9-9-9zm0 16c-3.86 0-7-3.14-7-7s3.14-7 7-7 7 3.14 7 7-3.14 7-7 7z"/>
                        <path d="M12 7c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zm0 8c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                    </svg>
                </div>
                <h2>Apparence</h2>
            </div>
            
            <div class="card-body">
                <!-- Mode sombre/clair -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>🌓 Mode d'affichage</label>
                        <p>Choisissez entre le mode clair et sombre</p>
                    </div>
                    <div class="setting-control">
                        <div class="theme-toggle-buttons">
                            <button class="theme-toggle-btn" data-theme="light" onclick="setTheme('light')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 7c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zM6.35 6.35L4.93 4.93l-1.42 1.42 1.42 1.42-1.42 1.42 1.42 1.42 1.42-1.42 1.42 1.42 1.42-1.42-1.42-1.42 1.42-1.42-1.42-1.42-1.42 1.42-1.42-1.42-1.42 1.42 1.42 1.42zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                                </svg>
                                <span>Clair</span>
                            </button>
                            <button class="theme-toggle-btn" data-theme="dark" onclick="setTheme('dark')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M9 2c-1.05 0-2.05.16-3 .46 4.06 1.27 7 5.06 7 9.54 0 4.48-2.94 8.27-7 9.54.95.3 1.95.46 3 .46 5.52 0 10-4.48 10-10S14.52 2 9 2z"/>
                                </svg>
                                <span>Sombre</span>
                            </button>
                            <button class="theme-toggle-btn" data-theme="auto" onclick="setTheme('auto')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                                    <path d="M12 4v16c-4.41 0-8-3.59-8-8s3.59-8 8-8z"/>
                                </svg>
                                <span>Auto</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Couleur principale -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>🎨 Couleur principale</label>
                        <p>Personnalisez la couleur de l'application</p>
                    </div>
                    <div class="setting-control">
                        <div class="color-options">
                            <button class="color-option" data-color="purple" onclick="setPrimaryColor('purple')" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></button>
                            <button class="color-option" data-color="blue" onclick="setPrimaryColor('blue')" style="background: linear-gradient(135deg, #1A56DB 0%, #3B82F6 100%);"></button>
                            <button class="color-option" data-color="green" onclick="setPrimaryColor('green')" style="background: linear-gradient(135deg, #059669 0%, #10B981 100%);"></button>
                            <button class="color-option" data-color="orange" onclick="setPrimaryColor('orange')" style="background: linear-gradient(135deg, #EA580C 0%, #F97316 100%);"></button>
                            <button class="color-option" data-color="pink" onclick="setPrimaryColor('pink')" style="background: linear-gradient(135deg, #DB2777 0%, #EC4899 100%);"></button>
                        </div>
                    </div>
                </div>

                <!-- Police -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>📝 Police d'écriture</label>
                        <p>Choisissez la police de l'application</p>
                    </div>
                    <div class="setting-control">
                        <select id="fontSelect" class="setting-select" onchange="setFont(this.value)">
                            <option value="default">Par défaut (Inter)</option>
                            <option value="system">Système</option>
                            <option value="roboto">Roboto</option>
                            <option value="opensans">Open Sans</option>
                        </select>
                    </div>
                </div>

                <!-- Taille de police -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>🔤 Taille de police</label>
                        <p>Ajustez la taille du texte</p>
                    </div>
                    <div class="setting-control">
                        <div class="font-size-buttons">
                            <button class="font-size-btn" data-size="small" onclick="setFontSize('small')">
                                <span style="font-size: 12px;">A</span>
                                <span>Petite</span>
                            </button>
                            <button class="font-size-btn" data-size="normal" onclick="setFontSize('normal')">
                                <span style="font-size: 14px;">A</span>
                                <span>Normale</span>
                            </button>
                            <button class="font-size-btn" data-size="large" onclick="setFontSize('large')">
                                <span style="font-size: 18px;">A</span>
                                <span>Grande</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Compacité -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>📐 Compacité</label>
                        <p>Ajustez l'espacement des éléments</p>
                    </div>
                    <div class="setting-control">
                        <div class="compact-buttons">
                            <button class="compact-btn" data-compact="compact" onclick="setCompactMode('compact')">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/>
                                </svg>
                                <span>Compact</span>
                            </button>
                            <button class="compact-btn" data-compact="comfortable" onclick="setCompactMode('comfortable')">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 3h18v4H3V3zm0 6h18v4H3V9zm0 6h18v4H3v-4z"/>
                                </svg>
                                <span>Confortable</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Préférences -->
        <div class="settings-card">
            <div class="card-header">
                <div class="header-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98L14.4 2.81c-.04-.24-.24-.41-.48-.41h-4c-.24 0-.44.17-.48.41l-.3 2.78c-.61.25-1.17.59-1.69.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98s.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69.98l.3 2.78c.04.24.24.41.48.41h4c.24 0 .44-.17.48-.41l.3-2.78c.61-.25 1.17-.59 1.69-.98l2.49 1c.23.09.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zM12 15c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                    </svg>
                </div>
                <h2>Préférences d'affichage</h2>
            </div>
            
            <div class="card-body">
                <!-- Animations -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>✨ Animations</label>
                        <p>Activer ou désactiver les animations</p>
                    </div>
                    <div class="setting-control">
                        <label class="switch">
                            <input type="checkbox" id="animationsToggle" onchange="toggleAnimations(this.checked)">
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>🔔 Notifications</label>
                        <p>Recevoir des notifications sur le bureau</p>
                    </div>
                    <div class="setting-control">
                        <label class="switch">
                            <input type="checkbox" id="notificationsToggle" onchange="toggleNotifications(this.checked)">
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <!-- Confirmation avant suppression -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>⚠️ Confirmation de suppression</label>
                        <p>Demander confirmation avant de supprimer</p>
                    </div>
                    <div class="setting-control">
                        <label class="switch">
                            <input type="checkbox" id="confirmDeleteToggle" onchange="toggleConfirmDelete(this.checked)">
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>

                <!-- Affichage compact des tableaux -->
                <div class="setting-item">
                    <div class="setting-info">
                        <label>📊 Tableaux compacts</label>
                        <p>Réduire l'espacement dans les tableaux</p>
                    </div>
                    <div class="setting-control">
                        <label class="switch">
                            <input type="checkbox" id="compactTablesToggle" onchange="toggleCompactTables(this.checked)">
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Réinitialisation -->
        <div class="settings-card">
            <div class="card-header">
                <div class="header-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17.65 6.35C16.2 4.9 14.21 4 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08c-.82 2.33-3.04 4-5.65 4-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
                    </svg>
                </div>
                <h2>Réinitialisation</h2>
            </div>
            
            <div class="card-body">
                <div class="setting-item">
                    <div class="setting-info">
                        <label>🔄 Réinitialiser tous les paramètres</label>
                        <p>Remettre tous les paramètres à leurs valeurs par défaut</p>
                    </div>
                    <div class="setting-control">
                        <button class="btn-reset-all" onclick="resetAllSettings()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.65 6.35C16.2 4.9 14.21 4 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08c-.82 2.33-3.04 4-5.65 4-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
                            </svg>
                            Réinitialiser tout
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: À propos -->
        <div class="settings-card">
            <div class="card-header">
                <div class="header-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                </div>
                <h2>À propos</h2>
            </div>
            
            <div class="card-body">
                <div class="about-content">
                    <div class="app-info">
                        <div class="app-icon">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            </svg>
                        </div>
                        <div class="app-details">
                            <h3>LumiEyes</h3>
                            <p>Version 1.0.0</p>
                            <p class="app-description">Plateforme de dépistage de la rétinopathie diabétique par intelligence artificielle.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== STYLES DES PARAMÈTRES ===== */
.settings-container {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.page-header {
    margin-bottom: 30px;
}

.page-title {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 5px 0;
    display: flex;
    align-items: center;
}

.page-description {
    color: #64748b;
    font-size: 14px;
    margin: 5px 0 0 0;
}

.settings-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.settings-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: transform 0.2s;
}

.settings-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 25px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
}

.header-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.card-header h2 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.card-body {
    padding: 20px 25px;
}

.setting-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    padding: 15px 0;
    border-bottom: 1px solid #f1f5f9;
}

.setting-item:last-child {
    border-bottom: none;
}

.setting-info label {
    font-weight: 600;
    color: #1e293b;
    display: block;
    margin-bottom: 5px;
}

.setting-info p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

/* Theme toggle buttons */
.theme-toggle-buttons {
    display: flex;
    gap: 10px;
}

.theme-toggle-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 500;
}

.theme-toggle-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

.theme-toggle-btn.active svg {
    color: white;
}

/* Color options */
.color-options {
    display: flex;
    gap: 12px;
}

.color-option {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    border: 3px solid transparent;
    cursor: pointer;
    transition: all 0.2s;
}

.color-option.active {
    border-color: #1e293b;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Select */
.setting-select {
    padding: 10px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    background: white;
    font-size: 14px;
    min-width: 180px;
    cursor: pointer;
}

/* Font size buttons */
.font-size-buttons {
    display: flex;
    gap: 10px;
}

.font-size-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
}

.font-size-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

/* Compact buttons */
.compact-buttons {
    display: flex;
    gap: 10px;
}

.compact-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
}

.compact-btn.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}

/* Switch toggle */
.switch {
    position: relative;
    display: inline-block;
    width: 52px;
    height: 28px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.3s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

input:checked + .slider {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

input:checked + .slider:before {
    transform: translateX(24px);
}

/* Reset button */
.btn-reset-all {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #fee2e2;
    color: #dc2626;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-reset-all:hover {
    background: #fecaca;
    transform: translateY(-1px);
}

/* About section */
.about-content {
    display: flex;
    justify-content: center;
    text-align: center;
}

.app-info {
    text-align: center;
}

.app-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin: 0 auto 15px;
}

.app-details h3 {
    font-size: 20px;
    color: #1e293b;
    margin: 0 0 5px 0;
}

.app-details p {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}

.app-description {
    margin-top: 10px !important;
    max-width: 300px;
}

/* Responsive */
@media (max-width: 900px) {
    .settings-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}

@media (max-width: 640px) {
    .settings-container {
        padding: 15px;
    }
    
    .card-body {
        padding: 15px 20px;
    }
    
    .setting-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .theme-toggle-buttons,
    .color-options,
    .font-size-buttons,
    .compact-buttons {
        width: 100%;
        justify-content: center;
    }
    
    .theme-toggle-btn,
    .font-size-btn,
    .compact-btn {
        flex: 1;
        justify-content: center;
    }
}
</style>

<script>
// Charger les paramètres sauvegardés
document.addEventListener('DOMContentLoaded', function() {
    loadAllSettings();
});

function loadAllSettings() {
    // Mode thème
    const savedTheme = localStorage.getItem('lumieyes_theme') || 'light';
    setTheme(savedTheme, false);
    
    // Couleur
    const savedColor = localStorage.getItem('lumieyes_primary_color') || 'purple';
    setPrimaryColor(savedColor, false);
    
    // Police
    const savedFont = localStorage.getItem('lumieyes_font') || 'default';
    setFont(savedFont, false);
    
    // Taille police
    const savedFontSize = localStorage.getItem('lumieyes_font_size') || 'normal';
    setFontSize(savedFontSize, false);
    
    // Compacité
    const savedCompact = localStorage.getItem('lumieyes_compact_mode') || 'comfortable';
    setCompactMode(savedCompact, false);
    
    // Animations
    const savedAnimations = localStorage.getItem('lumieyes_animations') !== 'false';
    document.getElementById('animationsToggle').checked = savedAnimations;
    
    // Notifications
    const savedNotifications = localStorage.getItem('lumieyes_notifications') === 'true';
    document.getElementById('notificationsToggle').checked = savedNotifications;
    
    // Confirmation suppression
    const savedConfirmDelete = localStorage.getItem('lumieyes_confirm_delete') !== 'false';
    document.getElementById('confirmDeleteToggle').checked = savedConfirmDelete;
    
    // Tableaux compacts
    const savedCompactTables = localStorage.getItem('lumieyes_compact_tables') === 'true';
    document.getElementById('compactTablesToggle').checked = savedCompactTables;
    if (savedCompactTables) {
        document.body.classList.add('compact-tables');
    }
}

// Thème
function setTheme(theme, save = true) {
    if (save) localStorage.setItem('lumieyes_theme', theme);
    
    let isDark = false;
    if (theme === 'dark') isDark = true;
    else if (theme === 'auto') isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    if (isDark) {
        document.body.classList.add('dark-mode');
    } else {
        document.body.classList.remove('dark-mode');
    }
    
    // Mettre à jour les boutons actifs
    document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-theme') === theme) {
            btn.classList.add('active');
        }
    });
    
    // Appliquer les styles du mode sombre
    applyDarkModeStyles(isDark);
}

function applyDarkModeStyles(isDark) {
    if (isDark) {
        const style = document.createElement('style');
        style.id = 'dark-mode-styles';
        style.textContent = `
            body.dark-mode {
                background-color: #0f172a;
                color: #e2e8f0;
            }
            body.dark-mode .page-header,
            body.dark-mode .settings-card,
            body.dark-mode .stat-card,
            body.dark-mode .card {
                background: #1e293b;
                border-color: #334155;
            }
            body.dark-mode .page-title,
            body.dark-mode .card-header h2,
            body.dark-mode .setting-info label {
                color: #f1f5f9;
            }
            body.dark-mode .page-description,
            body.dark-mode .setting-info p,
            body.dark-mode .stat-content p {
                color: #94a3b8;
            }
            body.dark-mode .card-header {
                background: #0f172a;
                border-color: #334155;
            }
            body.dark-mode .setting-item {
                border-color: #334155;
            }
            body.dark-mode .theme-toggle-btn,
            body.dark-mode .font-size-btn,
            body.dark-mode .compact-btn {
                background: #334155;
                border-color: #475569;
                color: #e2e8f0;
            }
            body.dark-mode .setting-select {
                background: #334155;
                border-color: #475569;
                color: #e2e8f0;
            }
        `;
        
        if (!document.getElementById('dark-mode-styles')) {
            document.head.appendChild(style);
        }
    } else {
        const darkStyle = document.getElementById('dark-mode-styles');
        if (darkStyle) darkStyle.remove();
    }
}

// Couleur principale
function setPrimaryColor(color, save = true) {
    if (save) localStorage.setItem('lumieyes_primary_color', color);
    
    let gradient;
    switch(color) {
        case 'purple':
            gradient = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
            break;
        case 'blue':
            gradient = 'linear-gradient(135deg, #1A56DB 0%, #3B82F6 100%)';
            break;
        case 'green':
            gradient = 'linear-gradient(135deg, #059669 0%, #10B981 100%)';
            break;
        case 'orange':
            gradient = 'linear-gradient(135deg, #EA580C 0%, #F97316 100%)';
            break;
        case 'pink':
            gradient = 'linear-gradient(135deg, #DB2777 0%, #EC4899 100%)';
            break;
        default:
            gradient = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
    }
    
    // Appliquer la couleur aux éléments
    const style = document.createElement('style');
    style.id = 'primary-color-styles';
    style.textContent = `
        .btn-add-patient,
        .btn-primary,
        .btn-apply,
        .btn-add-first,
        .stat-icon,
        .patient-avatar,
        .header-icon,
        .action-btn.view:hover,
        .action-btn.edit:hover,
        .action-btn.analyze:hover {
            background: ${gradient} !important;
        }
        .btn-add-patient:hover,
        .btn-primary:hover {
            box-shadow: 0 4px 12px ${color === 'purple' ? 'rgba(102,126,234,0.4)' : 'rgba(59,130,246,0.4)'} !important;
        }
        .search-box input:focus,
        .filter-select:focus {
            border-color: ${color === 'purple' ? '#667eea' : '#3B82F6'} !important;
        }
        .theme-toggle-btn.active,
        .font-size-btn.active,
        .compact-btn.active {
            background: ${gradient} !important;
        }
        input:checked + .slider {
            background: ${gradient} !important;
        }
    `;
    
    const oldStyle = document.getElementById('primary-color-styles');
    if (oldStyle) oldStyle.remove();
    document.head.appendChild(style);
    
    // Mettre à jour les boutons actifs
    document.querySelectorAll('.color-option').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-color') === color) {
            btn.classList.add('active');
        }
    });
}

// Police
function setFont(font, save = true) {
    if (save) localStorage.setItem('lumieyes_font', font);
    
    let fontFamily;
    switch(font) {
        case 'system':
            fontFamily = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            break;
        case 'roboto':
            fontFamily = '"Roboto", sans-serif';
            break;
        case 'opensans':
            fontFamily = '"Open Sans", sans-serif';
            break;
        default:
            fontFamily = '"Inter", sans-serif';
    }
    
    document.body.style.fontFamily = fontFamily;
    document.getElementById('fontSelect').value = font;
}

// Taille police
function setFontSize(size, save = true) {
    if (save) localStorage.setItem('lumieyes_font_size', size);
    
    let baseSize;
    switch(size) {
        case 'small':
            baseSize = '13px';
            break;
        case 'large':
            baseSize = '16px';
            break;
        default:
            baseSize = '14px';
    }
    
    document.body.style.fontSize = baseSize;
    
    document.querySelectorAll('.font-size-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-size') === size) {
            btn.classList.add('active');
        }
    });
}

// Compacité
function setCompactMode(mode, save = true) {
    if (save) localStorage.setItem('lumieyes_compact_mode', mode);
    
    if (mode === 'compact') {
        document.body.classList.add('compact-mode');
    } else {
        document.body.classList.remove('compact-mode');
    }
    
    document.querySelectorAll('.compact-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-compact') === mode) {
            btn.classList.add('active');
        }
    });
}

// Animations
function toggleAnimations(enabled) {
    localStorage.setItem('lumieyes_animations', enabled);
    if (!enabled) {
        document.body.classList.add('no-animations');
    } else {
        document.body.classList.remove('no-animations');
    }
}

// Notifications
function toggleNotifications(enabled) {
    localStorage.setItem('lumieyes_notifications', enabled);
    if (enabled && Notification.permission === 'default') {
        Notification.requestPermission();
    }
}

// Confirmation suppression
function toggleConfirmDelete(enabled) {
    localStorage.setItem('lumieyes_confirm_delete', enabled);
}

// Tableaux compacts
function toggleCompactTables(enabled) {
    localStorage.setItem('lumieyes_compact_tables', enabled);
    if (enabled) {
        document.body.classList.add('compact-tables');
    } else {
        document.body.classList.remove('compact-tables');
    }
}

// Réinitialiser tous les paramètres
function resetAllSettings() {
    if (confirm('⚠️ Êtes-vous sûr de vouloir réinitialiser tous les paramètres ?')) {
        localStorage.removeItem('lumieyes_theme');
        localStorage.removeItem('lumieyes_primary_color');
        localStorage.removeItem('lumieyes_font');
        localStorage.removeItem('lumieyes_font_size');
        localStorage.removeItem('lumieyes_compact_mode');
        localStorage.removeItem('lumieyes_animations');
        localStorage.removeItem('lumieyes_notifications');
        localStorage.removeItem('lumieyes_confirm_delete');
        localStorage.removeItem('lumieyes_compact_tables');
        
        loadAllSettings();
        
        // Notification
        alert('✅ Tous les paramètres ont été réinitialisés !');
    }
}

// Écouter le changement de thème système
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    const savedTheme = localStorage.getItem('lumieyes_theme');
    if (savedTheme === 'auto') {
        setTheme('auto');
    }
});
</script>
@endsection