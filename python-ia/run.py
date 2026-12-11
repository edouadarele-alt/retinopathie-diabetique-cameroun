#!/usr/bin/env python3
# run.py - Script de démarrage amélioré pour l'API DR Detection
import os
import sys
import signal
import threading
import time
import psutil
from app import app

def signal_handler(sig, frame):
    print('\n\n[INFO] Arrêt propre du serveur...')
    sys.exit(0)

def check_dependencies():
    """Vérifier que toutes les dépendances sont installées"""
    dependencies = [
        'flask',
        'flask_cors',
        'numpy',
        'opencv-python',
        'pillow',
        'tensorflow',
        'psutil'
    ]
    
    missing = []
    for dep in dependencies:
        try:
            __import__(dep.replace('-', '_'))
        except ImportError:
            missing.append(dep)
    
    if missing:
        print(f"\n[ERREUR] Dépendances manquantes: {', '.join(missing)}")
        print("[INFO] Installez avec: pip install -r requirements.txt")
        return False
    
    print("[OK] Toutes les dépendances sont installées")
    return True

def monitor_resources(interval=30):
    """Surveiller les ressources système"""
    def monitor():
        print("[MONITOR] Démarrage du monitoring des ressources...")
        while True:
            try:
                cpu = psutil.cpu_percent(interval=1)
                memory = psutil.virtual_memory()
                disk = psutil.disk_usage('/')
                
                print(f"[MONITOR] CPU: {cpu:.1f}% | "
                      f"Mémoire: {memory.percent:.1f}% ({memory.used//(1024**3)}/{memory.total//(1024**3)}GB) | "
                      f"Disque: {disk.percent:.1f}%")
                
                # Avertissement si ressources critiques
                if memory.percent > 90:
                    print("[ALERTE] Mémoire critique!")
                if cpu > 90:
                    print("[ALERTE] CPU critique!")
                    
            except Exception as e:
                print(f"[MONITOR] Erreur: {e}")
            
            time.sleep(interval)
    
    thread = threading.Thread(target=monitor, daemon=True)
    thread.start()
    return thread

def print_banner():
    """Afficher une bannière d'information"""
    banner = """
    ╔═══════════════════════════════════════════════════════╗
    ║        DR DETECTION API - SERVEUR D'ANALYSE IA        ║
    ╠═══════════════════════════════════════════════════════╣
    ║ Version: 2.1.0                                        ║
    ║ Modèle: DR-Detection-v2.1                             ║
    ║ Auteur: Système IA Rétinopathie Diabétique            ║
    ╚═══════════════════════════════════════════════════════╝
    """
    print(banner)

if __name__ == '__main__':
    # Gestion des signaux
    signal.signal(signal.SIGINT, signal_handler)
    signal.signal(signal.SIGTERM, signal_handler)
    
    # Afficher la bannière
    print_banner()
    
    # Vérifier les dépendances
    print("[INFO] Vérification des dépendances...")
    if not check_dependencies():
        sys.exit(1)
    
    # Démarrer le monitoring
    if os.environ.get('ENABLE_MONITORING', 'true').lower() == 'true':
        monitor_resources()
    
    # Configuration
    env = os.environ.get('FLASK_ENV', 'development')
    port = int(os.environ.get('PORT', 5000))
    debug = os.environ.get('FLASK_DEBUG', 'true').lower() == 'true'
    host = os.environ.get('HOST', '0.0.0.0')
    
    # Afficher la configuration
    print(f"\n[CONFIGURATION]")
    print(f"  Environnement: {env}")
    print(f"  Port: {port}")
    print(f"  Host: {host}")
    print(f"  Debug: {debug}")
    print(f"  Monitoring: {os.environ.get('ENABLE_MONITORING', 'true')}")
    
    # Configuration de l'application
    app.config['MAX_CONTENT_LENGTH'] = 16 * 1024 * 1024  # 16MB
    
    # Démarrer le serveur
    print(f"\n[INFO] Démarrage du serveur...")
    print(f"[INFO] API disponible sur: http://{host}:{port}")
    print(f"[INFO] Health check: http://{host}:{port}/api/health")
    print(f"[INFO] Appuyez sur Ctrl+C pour arrêter\n")
    print("-" * 60)
    
    try:
        app.run(
            host=host,
            port=port,
            debug=debug,
            threaded=True,
            use_reloader=debug
        )
    except Exception as e:
        print(f"\n[ERREUR] Impossible de démarrer le serveur: {e}")
        sys.exit(1)