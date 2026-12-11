# config.py - Configuration de l'application
import os
from datetime import timedelta

class Config:
    """Configuration de base"""
    # Flask
    SECRET_KEY = os.environ.get('SECRET_KEY') or 'dev-secret-key-change-in-production'
    
    # API
    MAX_CONTENT_LENGTH = 16 * 1024 * 1024  # 16MB
    MAX_ANALYSIS_TIME = 60  # secondes
    MODEL_PATH = os.environ.get('MODEL_PATH', './models/dr_model.h5')
    
    # Logging
    LOG_LEVEL = os.environ.get('LOG_LEVEL', 'INFO')
    LOG_FILE = os.environ.get('LOG_FILE', 'dr_api.log')
    
    # Performance
    WORKER_COUNT = int(os.environ.get('WORKER_COUNT', 4))
    BATCH_SIZE = int(os.environ.get('BATCH_SIZE', 1))
    
    # Security
    CORS_ORIGINS = os.environ.get('CORS_ORIGINS', '*').split(',')
    
    # Fallback
    ENABLE_FALLBACK = os.environ.get('ENABLE_FALLBACK', 'true').lower() == 'true'
    SIMULATION_MODE = os.environ.get('SIMULATION_MODE', 'false').lower() == 'true'

class DevelopmentConfig(Config):
    """Configuration développement"""
    DEBUG = True
    LOG_LEVEL = 'DEBUG'
    TEMPLATES_AUTO_RELOAD = True

class TestingConfig(Config):
    """Configuration test"""
    TESTING = True
    DEBUG = True
    SIMULATION_MODE = True

class ProductionConfig(Config):
    """Configuration production"""
    DEBUG = False
    LOG_LEVEL = 'WARNING'
    PROPAGATE_EXCEPTIONS = True
    
    # Security
    SESSION_COOKIE_SECURE = True
    SESSION_COOKIE_HTTPONLY = True
    SESSION_COOKIE_SAMESITE = 'Lax'
    
    # Performance
    WORKER_COUNT = int(os.environ.get('WORKER_COUNT', 8))

# Mapping des configurations
config = {
    'development': DevelopmentConfig,
    'testing': TestingConfig,
    'production': ProductionConfig,
    'default': DevelopmentConfig
}

def get_config():
    """Obtenir la configuration selon l'environnement"""
    env = os.environ.get('FLASK_ENV', 'development')
    return config.get(env, config['default'])