"""
AI Service for Paddy Disease Detection
Flask API to serve the trained MobileNetV2 model
"""

import os
import json
import numpy as np
from pathlib import Path
from flask import Flask, request, jsonify
from flask_cors import CORS
from werkzeug.utils import secure_filename
from PIL import Image
import tensorflow as tf

app = Flask(__name__)
CORS(app)

# Configuration
UPLOAD_FOLDER = 'uploads'
MODEL_ARCH_PATH = Path(__file__).parent.parent / 'models' / 'model_architecture.json'
MODEL_WEIGHTS_PATH = Path(__file__).parent.parent / 'models' / 'paddy_disease_final.weights.h5'
MODEL_LEGACY_PATH = Path(__file__).parent.parent / 'models' / 'paddy_disease_mobilenetv2.h5'
CLASS_NAMES_PATH = Path(__file__).parent.parent / 'models' / 'class_names.json'
IMG_SIZE = (224, 224)

# Dataset class name → display mapping ('normal' in dataset = healthy)
CLASS_ALIAS = {
    "normal": "healthy"
}

# If the top prediction confidence is below this, the image is likely not a paddy leaf
CONFIDENCE_THRESHOLD = 0.50

# Disease information database - covers all 13 Paddy Doctor classes
DISEASE_INFO = {
    "healthy": {
        "name_en": "Healthy Leaf", "name_bm": "Daun Sihat",
        "description_en": "The paddy leaf appears healthy with no visible disease symptoms. Continue regular monitoring and maintain optimal growing conditions.",
        "description_bm": "Daun padi kelihatan sihat tanpa gejala penyakit. Teruskan pemantauan berkala dan kekalkan keadaan optimum.",
        "severity": "low",
        "treatment_en": "No treatment needed. Maintain proper irrigation and fertilization schedule.",
        "treatment_bm": "Tiada rawatan diperlukan. Kekalkan jadual pengairan dan pembajaan yang sesuai."
    },
    "normal": {
        "name_en": "Healthy Leaf", "name_bm": "Daun Sihat",
        "description_en": "The paddy leaf appears healthy with no visible disease symptoms. Continue regular monitoring and maintain optimal growing conditions.",
        "description_bm": "Daun padi kelihatan sihat tanpa gejala penyakit. Teruskan pemantauan berkala dan kekalkan keadaan optimum.",
        "severity": "low",
        "treatment_en": "No treatment needed. Maintain proper irrigation and fertilization schedule.",
        "treatment_bm": "Tiada rawatan diperlukan. Kekalkan jadual pengairan dan pembajaan yang sesuai."
    },
    "blast": {
        "name_en": "Rice Blast", "name_bm": "Penyakit Blast",
        "description_en": "Fungal disease causing diamond-shaped lesions on leaves and nodes. Spreads rapidly in humid and cool conditions with heavy nitrogen use.",
        "description_bm": "Penyakit kulat yang menyebabkan luka berbentuk berlian pada daun. Menyebar pantas dalam keadaan lembap dan sejuk.",
        "severity": "high",
        "treatment_en": "Apply fungicide (Tricyclazole or Propiconazole). Remove infected leaves. Improve air circulation. Avoid excessive nitrogen fertilizer.",
        "treatment_bm": "Gunakan fungisida (Tricyclazole atau Propiconazole). Buang daun dijangkiti. Baikkan pengudaraan. Elakkan baja nitrogen berlebihan."
    },
    "brown_spot": {
        "name_en": "Brown Spot", "name_bm": "Bintik Coklat",
        "description_en": "Fungal disease causing oval brown spots with yellow halos on leaves. Common in nutrient-deficient or drought-stressed plants.",
        "description_bm": "Penyakit kulat menyebabkan bintik coklat bujur pada daun. Biasa dalam tanah kekurangan nutrien atau tanaman tertekan kemarau.",
        "severity": "medium",
        "treatment_en": "Apply Mancozeb or Iprodione fungicide. Improve soil nutrition (potassium, silicon). Remove infected leaves. Maintain proper water management.",
        "treatment_bm": "Gunakan fungisida Mancozeb atau Iprodione. Tingkatkan nutrisi tanah. Buang daun dijangkiti. Urus pengairan dengan baik."
    },
    "bacterial_leaf_blight": {
        "name_en": "Bacterial Leaf Blight", "name_bm": "Hawar Daun Bakteria",
        "description_en": "Bacterial disease causing water-soaked lesions that turn yellow-white from leaf edges. Highly contagious and spreads via irrigation water.",
        "description_bm": "Penyakit bakteria menyebabkan luka berair yang bertukar kuning-putih dari tepi daun. Sangat berjangkit dan merebak melalui air pengairan.",
        "severity": "critical",
        "treatment_en": "Apply copper-based bactericide immediately. Isolate infected plants. Avoid overhead irrigation. Drain fields promptly.",
        "treatment_bm": "Gunakan bakterisida berasaskan kuprum segera. Asingkan tanaman dijangkiti. Elakkan pengairan atas."
    },
    "bacterial_leaf_streak": {
        "name_en": "Bacterial Leaf Streak", "name_bm": "Jalur Daun Bakteria",
        "description_en": "Bacterial disease causing narrow, water-soaked interveinal streaks on leaves that turn brown. Reduces photosynthesis significantly.",
        "description_bm": "Penyakit bakteria menyebabkan jalur berair sempit antara urat daun yang bertukar coklat. Mengurangkan fotosintesis dengan ketara.",
        "severity": "high",
        "treatment_en": "Apply copper bactericide. Remove and destroy infected crop residues. Use disease-resistant varieties. Ensure good field drainage.",
        "treatment_bm": "Gunakan bakterisida kuprum. Buang dan musnahkan sisa tanaman dijangkiti. Pastikan saliran ladang yang baik."
    },
    "bacterial_panicle_blight": {
        "name_en": "Bacterial Panicle Blight", "name_bm": "Hawar Malai Bakteria",
        "description_en": "Bacterial disease affecting the panicle, causing sterile and shrivelled grains. Causes significant yield loss at flowering stage.",
        "description_bm": "Penyakit bakteria yang menjejaskan malai, menyebabkan biji-bijian mandul dan keriput. Menyebabkan kehilangan hasil yang ketara.",
        "severity": "high",
        "treatment_en": "Apply copper-based bactericide at heading stage. Avoid water stress during flowering. Use certified disease-free seeds.",
        "treatment_bm": "Gunakan bakterisida kuprum semasa peringkat berbunga. Elakkan tekanan air semasa pembungaan."
    },
    "black_stem_borer": {
        "name_en": "Black Stem Borer", "name_bm": "Penggerek Batang Hitam",
        "description_en": "Insect pest that bores into the stem causing 'dead hearts' in vegetative stage and 'white ears' at reproductive stage, leading to yield loss.",
        "description_bm": "Serangga perosak yang mengorek masuk ke dalam batang menyebabkan 'dead hearts' dan 'white ears', mengakibatkan kehilangan hasil.",
        "severity": "high",
        "treatment_en": "Apply recommended insecticides (Chlorpyrifos). Remove dead hearts and white ears. Maintain proper plant spacing for early detection.",
        "treatment_bm": "Gunakan racun serangga yang disyorkan. Buang 'dead hearts' dan 'white ears'. Kekalkan jarak tanaman yang sesuai."
    },
    "downy_mildew": {
        "name_en": "Downy Mildew", "name_bm": "Kulat Embun",
        "description_en": "Fungal disease causing pale green to yellow patches on upper leaf surface with white downy growth underneath. Thrives in cool, wet conditions.",
        "description_bm": "Penyakit kulat menyebabkan tampalan hijau pucat hingga kuning pada permukaan atas daun dengan pertumbuhan berbulu putih di bawah.",
        "severity": "medium",
        "treatment_en": "Apply Metalaxyl or Mancozeb fungicide. Improve air circulation. Reduce leaf wetness duration. Use disease-resistant varieties.",
        "treatment_bm": "Gunakan fungisida Metalaxyl atau Mancozeb. Tingkatkan pengudaraan. Kurangkan tempoh basah daun."
    },
    "hispa": {
        "name_en": "Hispa (Rice Hispa)", "name_bm": "Hispa Padi",
        "description_en": "Insect pest whose larvae mine inside leaves and adults scrape leaf surfaces, causing white streaks and blotches. Reduces photosynthetic area.",
        "description_bm": "Serangga perosak yang larvanya mengorek dalam daun dan dewasa mengerik permukaan daun, menyebabkan jalur putih dan bintik.",
        "severity": "medium",
        "treatment_en": "Apply insecticide (Malathion or Monocrotophos). Remove and destroy affected tillers. Clip and destroy damaged leaves before spraying.",
        "treatment_bm": "Gunakan racun serangga (Malathion atau Monocrotophos). Buang dan musnahkan anakan terjejas."
    },
    "leaf_roller": {
        "name_en": "Leaf Roller", "name_bm": "Penggulang Daun",
        "description_en": "Insect pest larvae that roll and tie leaves with silk threads, feeding inside the roll. Causes whitish, transparent streaks on leaves.",
        "description_bm": "Larva serangga perosak yang menggulung dan mengikat daun dengan benang sutera, memberi makan di dalam gulungan.",
        "severity": "medium",
        "treatment_en": "Apply insecticide (Chlorpyrifos or Cartap). Remove rolled leaves manually. Encourage natural predators. Avoid excessive nitrogen.",
        "treatment_bm": "Gunakan racun serangga. Buang daun yang digulung secara manual. Galakkan pemangsa semula jadi."
    },
    "tungro": {
        "name_en": "Tungro Virus", "name_bm": "Virus Tungro",
        "description_en": "Viral disease transmitted by green leafhoppers causing yellow-orange discolouration, stunted growth, and reduced tillering. No chemical cure available.",
        "description_bm": "Penyakit virus yang dibawa oleh wereng hijau menyebabkan warna kuning-jingga, pertumbuhan terbantut, dan pengurangan anakan.",
        "severity": "critical",
        "treatment_en": "No cure available. Control green leafhopper vector with insecticides. Remove and destroy infected plants. Use resistant varieties. Adjust planting dates.",
        "treatment_bm": "Tiada rawatan tersedia. Kawal vektor wereng hijau dengan racun serangga. Buang tanaman dijangkiti. Gunakan varieti tahan."
    },
    "white_stem_borer": {
        "name_en": "White Stem Borer", "name_bm": "Penggerek Batang Putih",
        "description_en": "Insect pest boring into rice stems causing dead hearts and white ears. One of the most damaging rice pests in tropical Asia.",
        "description_bm": "Serangga perosak yang mengorek batang padi menyebabkan 'dead hearts' dan 'white ears'. Antara perosak padi paling merosakkan di Asia tropika.",
        "severity": "high",
        "treatment_en": "Apply granular insecticide (Carbofuran) at tillering stage. Remove and burn affected crop residues. Flood fields during fallow period.",
        "treatment_bm": "Gunakan racun serangga butiran semasa peringkat anakan. Buang dan bakar sisa tanaman terjejas."
    },
    "yellow_stem_borer": {
        "name_en": "Yellow Stem Borer", "name_bm": "Penggerek Batang Kuning",
        "description_en": "Most destructive stem borer in Asia. Larvae bore into stems causing dead hearts at vegetative stage and white ears at reproductive stage.",
        "description_bm": "Penggerek batang paling merosakkan di Asia. Larva mengorek batang menyebabkan 'dead hearts' dan 'white ears'.",
        "severity": "high",
        "treatment_en": "Apply Carbofuran or Chlorpyrifos insecticide. Use pheromone traps. Remove egg masses. Drain fields before planting.",
        "treatment_bm": "Gunakan racun serangga Carbofuran atau Chlorpyrifos. Gunakan perangkap feromon. Buang kelompok telur."
    }
}

# Load model
model = None
class_names = []

def load_model():
    """Load the trained MobileNetV2 model (65k dataset, Keras 3 format)"""
    global model, class_names
    
    # Prefer the 65k model (architecture + weights format)
    if MODEL_ARCH_PATH.exists() and MODEL_WEIGHTS_PATH.exists():
        with open(MODEL_ARCH_PATH, 'r') as f:
            model_json = f.read()
        model = tf.keras.models.model_from_json(model_json)
        model.load_weights(str(MODEL_WEIGHTS_PATH))
        print(f"[OK] 65k model loaded (architecture + weights)")
    elif MODEL_LEGACY_PATH.exists():
        # Fallback to legacy 26k .h5 full model
        model = tf.keras.models.load_model(str(MODEL_LEGACY_PATH))
        print(f"[OK] Legacy model loaded from {MODEL_LEGACY_PATH}")
    else:
        print(f"[ERROR] No model found")
        return False
    
    if CLASS_NAMES_PATH.exists():
        with open(CLASS_NAMES_PATH, 'r') as f:
            class_names = json.load(f)
        print(f"[OK] Class names loaded: {class_names}")
    else:
        print(f"[ERROR] Class names not found")
        return False
    
    return True

def fix_exif_rotation(img):
    """Fix EXIF orientation from mobile photos (portrait/landscape correction)"""
    try:
        exif = img._getexif()
        if exif is None:
            return img
        orientation_key = 274  # EXIF Orientation tag
        if orientation_key not in exif:
            return img
        orientation = exif[orientation_key]
        rotations = {3: 180, 6: 270, 8: 90}
        flips = {2: Image.FLIP_LEFT_RIGHT, 4: Image.FLIP_TOP_BOTTOM,
                 5: Image.FLIP_LEFT_RIGHT, 7: Image.FLIP_LEFT_RIGHT}
        extra_rot = {5: 90, 7: 270}
        if orientation in rotations:
            img = img.rotate(rotations[orientation], expand=True)
        elif orientation in flips:
            img = img.transpose(flips[orientation])
            if orientation in extra_rot:
                img = img.rotate(extra_rot[orientation], expand=True)
    except Exception:
        pass  # No EXIF or unsupported — just use as-is
    return img

def preprocess_image(image_path):
    """Preprocess image for model prediction — handles mobile photos (EXIF, HEIC, large sizes)"""
    img = Image.open(image_path)

    # Fix EXIF rotation (critical for mobile photos taken in portrait/landscape)
    if hasattr(img, '_getexif'):
        img = fix_exif_rotation(img)

    # Convert to RGB (handles RGBA, palette, HEIC greyscale, etc.)
    img = img.convert('RGB')

    # Resize using high-quality LANCZOS (better than default for downscaling large mobile photos)
    img = img.resize(IMG_SIZE, Image.LANCZOS)

    img_array = np.array(img, dtype=np.float32)

    # The 65k model has built-in normalization (x/127.5 - 1.0) in its architecture,
    # so we pass raw pixel values [0, 255]. Only divide by 255 for the legacy 26k model.
    if not MODEL_ARCH_PATH.exists():
        img_array = img_array / 255.0

    img_array = np.expand_dims(img_array, axis=0)
    return img_array

@app.route('/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'healthy',
        'model_loaded': model is not None,
        'classes': class_names
    })

@app.route('/predict', methods=['POST'])
def predict():
    """Predict disease from uploaded image"""
    if model is None:
        return jsonify({'error': 'Model not loaded'}), 500
    
    if 'image' not in request.files:
        return jsonify({'error': 'No image provided'}), 400
    
    file = request.files['image']
    if file.filename == '':
        return jsonify({'error': 'No file selected'}), 400
    
    try:
        # Save uploaded file
        filename = secure_filename(file.filename)
        filepath = os.path.join(UPLOAD_FOLDER, filename)
        os.makedirs(UPLOAD_FOLDER, exist_ok=True)
        file.save(filepath)
        
        # Preprocess and predict
        img_array = preprocess_image(filepath)
        predictions = model.predict(img_array, verbose=0)
        
        # Get top prediction
        predicted_idx = np.argmax(predictions[0])
        confidence = float(predictions[0][predicted_idx])
        raw_class = class_names[predicted_idx]
        predicted_class = CLASS_ALIAS.get(raw_class, raw_class)  # map 'normal' -> 'healthy'

        # --- Irrelevant image guard ---
        if confidence < CONFIDENCE_THRESHOLD:
            os.remove(filepath)
            return jsonify({
                'success': False,
                'error': 'not_paddy_leaf',
                'confidence': confidence,
                'message_en': 'The uploaded image does not appear to be a paddy leaf. Please upload a clear, close-up photo of a paddy (rice) leaf for accurate disease detection.',
                'message_bm': 'Imej yang dimuat naik tidak kelihatan seperti daun padi. Sila muat naik foto jelas daun padi untuk pengesanan penyakit yang tepat.',
                'tips': [
                    'Use a close-up photo of a single paddy leaf',
                    'Ensure the leaf fills most of the frame',
                    'Use good lighting — avoid shadows or glare',
                    'Avoid blurry or dark images',
                    'Do not upload photos of soil, stems, or other plants'
                ]
            }), 422
        # --- End guard ---

        # Get all probabilities (alias normal -> healthy in output)
        all_probs = {
            CLASS_ALIAS.get(class_names[i], class_names[i]): float(predictions[0][i])
            for i in range(len(class_names))
        }
        
        # Get disease info
        disease_info = DISEASE_INFO.get(predicted_class, DISEASE_INFO.get(raw_class, {}))
        
        # Environmental recommendations based on disease
        env_recommendations = get_environmental_recommendations(predicted_class)
        
        # Clean up
        os.remove(filepath)
        
        return jsonify({
            'success': True,
            'prediction': predicted_class,
            'confidence': confidence,
            'confidence_percent': f"{confidence*100:.1f}%",
            'all_probabilities': all_probs,
            'disease_info': disease_info,
            'environmental_recommendations': env_recommendations,
            'timestamp': str(np.datetime64('now'))
        })
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500

def get_environmental_recommendations(disease):
    """Get environmental recommendations based on disease"""
    recommendations = {
        'temperature': {'value': 28, 'unit': '°C', 'status': 'optimal'},
        'humidity': {'value': 65, 'unit': '%', 'status': 'optimal'},
        'soil_moisture': {'value': 75, 'unit': '%', 'status': 'optimal'}
    }
    
    if disease == 'blast':
        recommendations['humidity'] = {'value': 55, 'unit': '%', 'status': 'reduce', 'action': 'Increase ventilation'}
    elif disease == 'bacterial_leaf_blight':
        recommendations['humidity'] = {'value': 50, 'unit': '%', 'status': 'reduce', 'action': 'Reduce watering frequency'}
    elif disease == 'leaf_smut':
        recommendations['temperature'] = {'value': 30, 'unit': '°C', 'status': 'increase', 'action': 'Increase temperature slightly'}
    
    return recommendations

@app.route('/diseases', methods=['GET'])
def get_diseases():
    """Get all disease information"""
    return jsonify(DISEASE_INFO)

if __name__ == '__main__':
    # Load model on startup
    if load_model():
        print("[OK] AI Service ready")
        app.run(host='127.0.0.1', port=5000, debug=False)
    else:
        print("[ERROR] Failed to load model. Please train the model first.")
