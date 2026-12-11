from flask import Flask, request, jsonify
from flask_cors import CORS
import numpy as np
import cv2
import base64
import io
from PIL import Image
import tensorflow as tf
import time
import logging
import os

app = Flask(__name__)
CORS(app)

# Configuration du logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# Simuler un modèle IA (remplacer par votre vrai modèle)
class DRDetectionModel:
    def __init__(self):
        self.model_version = "DR-Detection-v2.1"
        logger.info(f"Modèle IA initialisé: {self.model_version}")
    
    def predict(self, image_array):
        """
        Simuler la prédiction du modèle IA
        En production, chargez votre vrai modèle TensorFlow/PyTorch ici
        """
        start_time = time.time()
        
        # Simulation d'une image processing pipeline
        height, width = image_array.shape[:2]
        
        # Générer des prédictions simulées basées sur des patterns d'image
        # En réalité, vous utiliseriez votre modèle entraîné ici
        gray = cv2.cvtColor(image_array, cv2.COLOR_RGB2GRAY)
        brightness = np.mean(gray)
        contrast = np.std(gray)
        
        # Simuler des scores de probabilité basés sur des caractéristiques d'image
        if brightness < 50 or contrast < 20:
            # Image de mauvaise qualité
            severity = '0'
            confidence = 0.5
        else:
            # Simuler des lésions basées sur des patterns aléatoires
            severity_scores = self._simulate_lesions(image_array)
            severity = str(np.argmax(severity_scores))
            confidence = float(np.max(severity_scores))
        
        processing_time = (time.time() - start_time) * 1000  # en ms
        
        return {
            'severity_level': severity,
            'confidence_score': confidence,
            'probabilities': {
                'normal': severity_scores[0] if 'severity_scores' in locals() else 0.8,
                'mild': severity_scores[1] if 'severity_scores' in locals() else 0.1,
                'moderate': severity_scores[2] if 'severity_scores' in locals() else 0.05,
                'severe': severity_scores[3] if 'severity_scores' in locals() else 0.03,
                'proliferative': severity_scores[4] if 'severity_scores' in locals() else 0.02
            },
            'processing_time_ms': processing_time,
            'image_dimensions': {
                'width': width,
                'height': height
            }
        }
    
    def _simulate_lesions(self, image_array):
        """Simuler la détection de lésions"""
        # Générer des scores aléatoires mais réalistes
        np.random.seed(int(time.time()))
        
        # Les images plus sombres tendent à montrer plus de lésions
        gray = cv2.cvtColor(image_array, cv2.COLOR_RGB2GRAY)
        avg_brightness = np.mean(gray)
        
        # Ajuster les probabilités selon la luminosité
        if avg_brightness < 80:
            # Image sombre - plus de chance de lésions
            base_probs = [0.2, 0.3, 0.25, 0.15, 0.1]
        else:
            # Image claire - plus de chance d'être normal
            base_probs = [0.6, 0.2, 0.1, 0.07, 0.03]
        
        # Ajouter du bruit
        noise = np.random.normal(0, 0.05, 5)
        probs = np.clip(np.array(base_probs) + noise, 0, 1)
        probs = probs / probs.sum()  # Normaliser
        
        return probs.tolist()
    
    def detect_lesions(self, image_array):
        """Simuler la détection détaillée des lésions"""
        height, width = image_array.shape[:2]
        
        # Générer des détections simulées
        microaneurysms = np.random.randint(0, 50)
        hemorrhages = np.random.randint(0, 20) if microaneurysms > 10 else 0
        
        return {
            'microaneurysms_count': int(microaneurysms),
            'hemorrhages_count': int(hemorrhages),
            'hard_exudates_present': bool(np.random.choice([True, False], p=[0.3, 0.7])),
            'soft_exudates_present': bool(np.random.choice([True, False], p=[0.2, 0.8])),
            'neovascularization_present': bool(np.random.choice([True, False], p=[0.1, 0.9])),
            'macular_edema': bool(np.random.choice([True, False], p=[0.15, 0.85])),
            'posterior_pole_involved': microaneurysms > 5,
            'mid_periphery_involved': microaneurysms > 15,
            'far_periphery_involved': microaneurysms > 25,
            'macular_involvement': hemorrhages > 5
        }

model = DRDetectionModel()

def base64_to_image(base64_string):
    """Convertir une chaîne base64 en image numpy array"""
    try:
        # Supprimer le préfixe si présent
        if ',' in base64_string:
            base64_string = base64_string.split(',')[1]
        
        # Décoder l'image
        image_data = base64.b64decode(base64_string)
        image = Image.open(io.BytesIO(image_data))
        
        # Convertir en RGB si nécessaire
        if image.mode != 'RGB':
            image = image.convert('RGB')
        
        # Convertir en numpy array
        image_array = np.array(image)
        
        return image_array
    except Exception as e:
        logger.error(f"Erreur conversion base64: {e}")
        raise ValueError(f"Format d'image invalide: {str(e)}")

def preprocess_image(image_array):
    """Prétraiter l'image pour l'analyse"""
    # Redimensionner si trop grand
    height, width = image_array.shape[:2]
    
    if height > 1024 or width > 1024:
        scale = min(1024/height, 1024/width)
        new_height = int(height * scale)
        new_width = int(width * scale)
        image_array = cv2.resize(image_array, (new_width, new_height))
    
    # Améliorer le contraste (CLAHE)
    lab = cv2.cvtColor(image_array, cv2.COLOR_RGB2LAB)
    l, a, b = cv2.split(lab)
    clahe = cv2.createCLAHE(clipLimit=3.0, tileGridSize=(8,8))
    cl = clahe.apply(l)
    enhanced_lab = cv2.merge((cl, a, b))
    enhanced_image = cv2.cvtColor(enhanced_lab, cv2.COLOR_LAB2RGB)
    
    return enhanced_image

@app.route('/api/analyze', methods=['POST'])
def analyze_image():
    """Endpoint principal pour l'analyse d'image"""
    try:
        logger.info("Requête d'analyse reçue")
        
        # Récupérer les données
        data = request.get_json()
        
        if not data or 'image_data' not in data:
            return jsonify({
                'success': False,
                'error': 'Aucune donnée d\'image fournie'
            }), 400
        
        # Convertir l'image base64 en array
        image_array = base64_to_image(data['image_data'])
        logger.info(f"Image chargée: {image_array.shape}")
        
        # Prétraitement
        processed_image = preprocess_image(image_array)
        
        # Prédiction du modèle
        prediction = model.predict(processed_image)
        
        # Détection des lésions
        lesions = model.detect_lesions(processed_image)
        
        # Générer des recommandations
        recommendations = generate_recommendations(prediction['severity_level'])
        
        # Préparer la réponse
        response = {
            'success': True,
            'analysis_id': f"ai_{int(time.time())}_{np.random.randint(1000, 9999)}",
            'model_version': model.model_version,
            'timestamp': time.strftime('%Y-%m-%d %H:%M:%S'),
            'results': {
                'severity_level': prediction['severity_level'],
                'confidence_score': float(prediction['confidence_score']),
                'probabilities': prediction['probabilities'],
                'processing_time_ms': int(prediction['processing_time_ms']),
                'image_dimensions': prediction['image_dimensions'],
                **lesions,
                'recommendations': recommendations,
                'detailed_findings': get_detailed_findings(prediction['severity_level'], lesions)
            }
        }
        
        logger.info(f"Analyse terminée: sévérité {prediction['severity_level']}")
        
        return jsonify(response)
        
    except Exception as e:
        logger.error(f"Erreur lors de l'analyse: {str(e)}")
        return jsonify({
            'success': False,
            'error': str(e),
            'timestamp': time.strftime('%Y-%m-%d %H:%M:%S')
        }), 500

@app.route('/api/health', methods=['GET'])
def health_check():
    """Endpoint de vérification de santé"""
    return jsonify({
        'status': 'healthy',
        'service': 'DR Detection API',
        'version': '1.0.0',
        'model': model.model_version,
        'timestamp': time.strftime('%Y-%m-%d %H:%M:%S')
    })

def generate_recommendations(severity):
    """Générer des recommandations selon la sévérité"""
    recommendations = {
        '0': 'Aucun signe de rétinopathie diabétique détecté. Surveillance annuelle recommandée.',
        '1': 'Rétinopathie diabétique légère détectée. Contrôle dans 6-12 mois.',
        '2': 'Rétinopathie diabétique modérée détectée. Consultation ophtalmologique dans 3-6 mois.',
        '3': 'Rétinopathie diabétique sévère détectée. Consultation urgente sous 1 mois.',
        '4': 'Rétinopathie diabétique proliférante détectée. Consultation immédiate nécessaire.'
    }
    return recommendations.get(severity, 'Consultation médicale recommandée pour évaluation.')

def get_detailed_findings(severity, lesions):
    """Obtenir les détails des findings"""
    findings = {
        '0': 'Aucune lésion rétinopathique détectée. Rétine d\'apparence normale.',
        '1': 'Microanévrismes isolés détectés. Aucun autre signe de rétinopathie.',
        '2': 'Multiples microanévrismes et hémorragies présentes. Exsudats détectés.',
        '3': 'Rétinopathie étendue avec hémorragies multiples et exsudats abondants.',
        '4': 'Rétinopathie proliférante avec signes de néovascularisation.'
    }
    
    base_finding = findings.get(severity, 'Analyse complétée.')
    
    # Ajouter des détails spécifiques
    details = []
    if lesions['microaneurysms_count'] > 0:
        details.append(f"{lesions['microaneurysms_count']} microanévrismes détectés")
    if lesions['hemorrhages_count'] > 0:
        details.append(f"{lesions['hemorrhages_count']} hémorragies détectées")
    if lesions['hard_exudates_present']:
        details.append("Exsudats durs présents")
    if lesions['neovascularization_present']:
        details.append("Néovascularisation détectée - URGENT")
    
    if details:
        return base_finding + " " + ". ".join(details) + "."
    else:
        return base_finding

if __name__ == '__main__':
    # Démarrer le serveur
    port = int(os.environ.get('PORT', 5000))
    debug = os.environ.get('FLASK_DEBUG', 'True').lower() == 'true'
    
    logger.info(f"🚀 Démarrage du serveur d'analyse DR sur le port {port}")
    app.run(host='0.0.0.0', port=port, debug=debug)
