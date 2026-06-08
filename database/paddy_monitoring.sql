-- FYP Database Schema - Paddy Greenhouse Monitoring System
-- Create database
CREATE DATABASE IF NOT EXISTS paddy_monitoring CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE paddy_monitoring;

-- Users table (matches FYP User entity)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'farmer', 'viewer') DEFAULT 'farmer',
    preferred_language ENUM('en', 'ms') DEFAULT 'en',
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Greenhouses table (matches FYP Greenhouse entity)
CREATE TABLE greenhouses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    owner_id BIGINT UNSIGNED NOT NULL,
    location VARCHAR(255) NOT NULL,
    paddy_variety VARCHAR(50) NOT NULL,
    planting_date DATE NOT NULL,
    cultivation_stage ENUM('seedling', 'tillering', 'flowering', 'ripening', 'harvesting') DEFAULT 'seedling',
    notes TEXT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Environmental readings table (matches FYP environmental monitoring)
CREATE TABLE environmental_readings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    greenhouse_id BIGINT UNSIGNED NOT NULL,
    temperature DECIMAL(5,2) NOT NULL,
    humidity DECIMAL(5,2) NOT NULL,
    soil_moisture DECIMAL(5,2) NOT NULL,
    light_intensity DECIMAL(8,2) NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (greenhouse_id) REFERENCES greenhouses(id) ON DELETE CASCADE
);

-- Diagnoses table (matches FYP Diagnosis entity)
CREATE TABLE diagnoses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    greenhouse_id BIGINT UNSIGNED NULL,
    image_path VARCHAR(500) NOT NULL,
    predicted_disease VARCHAR(100) NOT NULL,
    confidence DECIMAL(5,2) NOT NULL,
    severity ENUM('low', 'medium', 'high', 'critical') DEFAULT 'low',
    probabilities JSON NULL,
    treatment_recommendation TEXT NULL,
    environmental_recommendation TEXT NULL,
    ai_service_response JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (greenhouse_id) REFERENCES greenhouses(id) ON DELETE SET NULL
);

-- Alerts table (matches FYP Alert entity)
CREATE TABLE alerts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    greenhouse_id BIGINT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('disease', 'environmental', 'recommendation', 'system', 'healthy') NOT NULL,
    severity ENUM('low', 'medium', 'high', 'info') DEFAULT 'info',
    status ENUM('read', 'unread') DEFAULT 'unread',
    diagnosis_id BIGINT UNSIGNED NULL,
    related_data JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (greenhouse_id) REFERENCES greenhouses(id) ON DELETE CASCADE,
    FOREIGN KEY (diagnosis_id) REFERENCES diagnoses(id) ON DELETE SET NULL
);

-- Configuration/Thresholds table (matches FYP Configuration entity)
CREATE TABLE configurations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    greenhouse_id BIGINT UNSIGNED NULL,
    high_humidity_threshold DECIMAL(5,2) DEFAULT 80.00,
    low_soil_moisture_threshold DECIMAL(5,2) DEFAULT 40.00,
    high_temperature_threshold DECIMAL(5,2) DEFAULT 35.00,
    low_temperature_threshold DECIMAL(5,2) DEFAULT 20.00,
    email_notifications BOOLEAN DEFAULT FALSE,
    disease_alerts BOOLEAN DEFAULT TRUE,
    environmental_alerts BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (greenhouse_id) REFERENCES greenhouses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_greenhouse (user_id, greenhouse_id)
);

-- Rules table (for admin-configurable alert rules)
CREATE TABLE rules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    condition_type VARCHAR(50) NOT NULL,
    threshold_value DECIMAL(8,2) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_by BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample users (matching FYP demo credentials)
INSERT INTO users (name, email, password, role, status, preferred_language) VALUES
('Admin User', 'admin@paddy.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', 'en'),
('Farmer Demo', 'farmer@demo.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'active', 'en'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', 'en'),
('Mike Johnson', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'pending', 'en'),
('Sarah Lee', 'sarah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmer', 'inactive', 'en');

-- Insert sample greenhouses (matching FYP wireframes)
INSERT INTO greenhouses (name, owner_id, location, paddy_variety, planting_date, cultivation_stage, notes, status) VALUES
('Greenhouse A', 3, 'Kuala Lumpur', 'MR219', '2024-01-15', 'tillering', 'Regular monitoring required. Good drainage system.', 'active'),
('Greenhouse B', 4, 'Selangor', 'MR220', '2024-02-01', 'flowering', 'New irrigation system installed.', 'active'),
('Greenhouse C', 5, 'Johor', 'MR253', '2024-03-10', 'seedling', 'Recently planted. Monitor closely.', 'active'),
('Greenhouse D', 6, 'Penang', 'MR263', '2024-02-28', 'tillering', 'High yield variety.', 'active'),
('Greenhouse E', 3, 'Perak', 'MR219', '2024-04-05', 'seedling', 'Experimental planting.', 'active');

-- Insert sample environmental readings
INSERT INTO environmental_readings (greenhouse_id, temperature, humidity, soil_moisture, light_intensity, recorded_at) VALUES
(1, 28.5, 65.0, 72.0, 850.0, NOW()),
(1, 29.2, 63.0, 70.0, 920.0, DATE_SUB(NOW(), INTERVAL 4 HOUR)),
(1, 27.8, 68.0, 75.0, 780.0, DATE_SUB(NOW(), INTERVAL 8 HOUR)),
(2, 30.1, 70.0, 68.0, 900.0, NOW()),
(3, 26.5, 72.0, 80.0, 750.0, NOW());

-- Insert sample diagnoses (matching FYP wireframes)
INSERT INTO diagnoses (user_id, greenhouse_id, image_path, predicted_disease, confidence, severity, probabilities, treatment_recommendation, environmental_recommendation, created_at) VALUES
(3, 1, 'diagnoses/blast_sample.jpg', 'Rice Blast', 87.3, 'high', '{"blast": 0.873, "blight": 0.089, "healthy": 0.038}', 'Apply fungicide (Tricyclazole). Remove infected leaves. Improve air circulation.', 'Reduce humidity levels. Increase ventilation.', NOW()),
(4, 2, 'diagnoses/healthy_sample.jpg', 'Healthy', 94.2, 'low', '{"healthy": 0.942, "blast": 0.031, "brown_spot": 0.027}', 'No treatment needed. Continue regular monitoring.', 'Maintain current environmental conditions.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 1, 'diagnoses/brown_spot_sample.jpg', 'Brown Spot', 76.8, 'medium', '{"brown_spot": 0.768, "blast": 0.156, "healthy": 0.076}', 'Apply copper-based fungicide. Remove infected leaves.', 'Avoid overhead irrigation. Improve drainage.', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(5, 3, 'diagnoses/leaf_smut_sample.jpg', 'Leaf Smut', 82.5, 'high', '{"leaf_smut": 0.825, "blast": 0.098, "healthy": 0.077}', 'Apply sulfur-based fungicide. Remove severely infected plants.', 'Reduce leaf wetness duration. Improve spacing for airflow.', DATE_SUB(NOW(), INTERVAL 3 DAY));

-- Insert sample alerts (matching FYP wireframes)
INSERT INTO alerts (user_id, greenhouse_id, title, message, type, severity, status, diagnosis_id, created_at) VALUES
(3, 1, 'Rice Blast Detected', 'Blast disease identified in Greenhouse A with 87% confidence. Immediate treatment recommended.', 'disease', 'high', 'unread', 1, NOW()),
(3, 1, 'High Temperature Warning', 'Temperature in Greenhouse A exceeded 32°C threshold. Ventilation recommended.', 'environmental', 'medium', 'read', NULL, DATE_SUB(NOW(), INTERVAL 4 HOUR)),
(4, 2, 'Healthy Leaf Detected', 'No disease found in Greenhouse B. Plant is healthy and growing well.', 'healthy', 'low', 'read', 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5, 3, 'Watering Recommendation', 'Soil moisture in Greenhouse C is below optimal level. Irrigation recommended.', 'recommendation', 'info', 'read', NULL, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 1, 'Model Updated', 'AI model successfully updated to version 1.2 with improved accuracy.', 'system', 'info', 'read', NULL, DATE_SUB(NOW(), INTERVAL 3 DAY));

-- Insert default configurations for users
INSERT INTO configurations (user_id, greenhouse_id, high_humidity_threshold, low_soil_moisture_threshold, high_temperature_threshold, low_temperature_threshold, email_notifications, disease_alerts, environmental_alerts) VALUES
(3, 1, 80.0, 40.0, 35.0, 20.0, FALSE, TRUE, TRUE),
(4, 2, 75.0, 45.0, 34.0, 22.0, TRUE, TRUE, TRUE);

-- Insert sample rules for admin
INSERT INTO rules (name, description, condition_type, threshold_value, is_active, created_by) VALUES
('Temp High Alert', 'Alert when temperature exceeds 35°C', 'temperature_high', 35.0, TRUE, 1),
('Humidity Low Alert', 'Alert when humidity drops below 60%', 'humidity_low', 60.0, TRUE, 1),
('Disease Detection', 'Auto-scan for diseases on image upload', 'disease_detection', NULL, TRUE, 1),
('Watering Reminder', 'Alert when soil moisture below 40%', 'soil_moisture_low', 40.0, FALSE, 1);
