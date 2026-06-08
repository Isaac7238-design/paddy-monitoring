# AI-Based Paddy Greenhouse Monitoring and Disease Diagnosis System

> Using Simulated IoT Environmental Data

**Final Year Project** — Aezekiel Isaac Zeno @ Victor (86251)  
Faculty of Computer Science and Information Technology, UNIMAS  
Academic Session 2025/2026

---

## Overview

A web-based system that combines:
- **AI Disease Diagnosis** — MobileNetV2 CNN classifies 13 paddy leaf diseases with 95.99% accuracy
- **Simulated IoT Monitoring** — tracks temperature, humidity, soil moisture, pH, and light intensity
- **Smart Alerts** — automatic threshold and disease alerts
- **Treatment Recommendations** — research-backed advice from MARDI, IRRI sources
- **Bilingual Interface** — English and Bahasa Malaysia

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | Laravel Blade + Tailwind CSS + Alpine.js + Chart.js |
| Backend | Laravel 10.x (PHP 8.2) |
| AI Service | Flask 3.0 + TensorFlow 2.15 (MobileNetV2) |
| Database | MySQL 8.0 |
| Server | XAMPP (Apache) |

## Architecture

```
┌─────────────┐     REST API      ┌──────────────┐
│   Laravel    │ ───────────────── │  Flask AI    │
│  Web App    │    POST /predict   │  Service     │
│  (PHP 8.2)  │                    │  (Python)    │
└──────┬──────┘                    └──────────────┘
       │                                    │
       └────────────┬───────────────────────┘
                    │
              ┌─────┴─────┐
              │   MySQL    │
              │  Database  │
              └────────────┘
```

## Quick Start

### Prerequisites
- XAMPP 8.2+ (Apache + MySQL + PHP)
- Composer
- Node.js 18+
- Python 3.10–3.11

### Installation

```bash
# 1. Clone this repository
git clone https://github.com/YOUR_USERNAME/paddy-monitoring.git
cd paddy-monitoring

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install && npm run build

# 4. Configure environment
cp .env.example .env
php artisan key:generate
# Edit .env with your database credentials

# 5. Set up database
php artisan migrate
php artisan storage:link

# 6. Install AI service dependencies
cd ai-service
pip install -r requirements.txt
cd ..

# 7. Download model files (not in git due to size)
# Place in /models/ directory:
#   - model_architecture.json
#   - paddy_disease_final.weights.h5
#   - class_names.json
```

### Running

```bash
# Terminal 1: Laravel server
php artisan serve --host=0.0.0.0 --port=8000

# Terminal 2: Flask AI service
cd ai-service
python app.py
```

Access at: `http://127.0.0.1:8000`

### Generate simulated IoT data

```bash
php artisan iot:generate --greenhouse=1 --risk=low
php artisan iot:generate --greenhouse=1 --risk=critical
```

## AI Model

- **Architecture**: MobileNetV2 (transfer learning from ImageNet)
- **Dataset**: Paddy Doctor (~65,000 images, balanced at ~5,000/class)
- **Classes**: 13 (12 diseases + healthy)
- **Accuracy**: 95.99% on held-out test set
- **Training**: Progressive 4-phase fine-tuning on Kaggle Tesla T4 GPU

## Project Structure

```
paddy-monitoring/
├── app/Http/Controllers/    # Laravel controllers
├── ai-service/              # Flask AI microservice
│   ├── app.py               # Prediction endpoint
│   └── requirements.txt     # Python dependencies
├── database/migrations/     # Database schema
├── models/                  # Trained AI model files (not in git)
├── resources/views/         # Blade templates (UI)
├── resources/lang/          # EN + BM translations
├── routes/web.php           # Application routes
└── public/                  # Public assets
```

## License

This project was developed as a Final Year Project for academic purposes.

## Author

**Aezekiel Isaac Zeno @ Victor**  
Matric: 86251  
Email: 86251@siswa.unimas.my
