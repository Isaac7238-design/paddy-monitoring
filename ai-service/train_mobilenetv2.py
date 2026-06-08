"""
MobileNetV2 Transfer Learning v2 - Paddy Disease Classification
Dataset  : paddy-doctor-diseases-small-augmented-26k-split
           20,800 train | 5,200 test  (balanced 2000/class x 13)
Strategy : Phase 1 - train head (frozen backbone)
           Phase 2 - fine-tune top 50 layers
Target   : >85% accuracy (benchmark: deep_cnn=83%, resnet34=94%)
"""

import os
import json
import numpy as np
import tensorflow as tf
from tensorflow.keras.applications import MobileNetV2
from tensorflow.keras.layers import (
    GlobalAveragePooling2D, Dense, Dropout, BatchNormalization, Input
)
from tensorflow.keras.models import Model
from tensorflow.keras.optimizers import Adam
from tensorflow.keras.callbacks import ModelCheckpoint, EarlyStopping, ReduceLROnPlateau
from tensorflow.keras.preprocessing.image import ImageDataGenerator
from pathlib import Path
import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from sklearn.metrics import classification_report, confusion_matrix, accuracy_score
import seaborn as sns

# ─── PATHS ───────────────────────────────────────────────────────────────────
BASE_DIR = Path(__file__).parent.parent
MODELS_DIR = BASE_DIR / 'models'
MODELS_DIR.mkdir(exist_ok=True)

# Best available dataset: balanced augmented 26k with pre-split train/test
TRAIN_DIR = Path(r"C:\Users\koeso\Downloads\paddy_fyp_foundation_Windsurf\Paddy_FYP_datasets\datasets-20251110T085959Z-1-005\datasets\paddy-doctor-diseases-small-augmented-26k-split\train")
TEST_DIR  = Path(r"C:\Users\koeso\Downloads\paddy_fyp_foundation_Windsurf\Paddy_FYP_datasets\datasets-20251110T085959Z-1-005\datasets\paddy-doctor-diseases-small-augmented-26k-split\test")

MODEL_PATH          = MODELS_DIR / 'paddy_disease_mobilenetv2.h5'
CLASS_NAMES_PATH    = MODELS_DIR / 'class_names.json'
TRAINING_PLOT_PATH  = MODELS_DIR / 'training_history.png'
CONFUSION_PLOT_PATH = MODELS_DIR / 'confusion_matrix.png'

# ─── HYPERPARAMS ─────────────────────────────────────────────────────────────
IMG_SIZE     = (224, 224)
BATCH_SIZE   = 32
EPOCHS_HEAD  = 20       # Phase 1: frozen backbone
EPOCHS_FINE  = 40       # Phase 2: fine-tune top 50 layers
LR_HEAD      = 1e-3
LR_FINE      = 2e-5
SEED         = 42

tf.random.set_seed(SEED)
np.random.seed(SEED)

print("=" * 65)
print("  Paddy Disease MobileNetV2 v2 — Augmented 26k Balanced Dataset")
print("=" * 65)
print(f"Train : {TRAIN_DIR}")
print(f"Test  : {TEST_DIR}")
print(f"GPU   : {tf.config.list_physical_devices('GPU')}")
print()

# ─── DATA GENERATORS ─────────────────────────────────────────────────────────
# Strong augmentation on already-augmented dataset for extra variety
train_datagen = ImageDataGenerator(
    rescale=1./255,
    rotation_range=15,
    width_shift_range=0.1,
    height_shift_range=0.1,
    shear_range=0.1,
    zoom_range=0.15,
    horizontal_flip=True,
    brightness_range=[0.85, 1.15],
    fill_mode='nearest'
)

test_datagen = ImageDataGenerator(rescale=1./255)

train_gen = train_datagen.flow_from_directory(
    TRAIN_DIR,
    target_size=IMG_SIZE,
    batch_size=BATCH_SIZE,
    class_mode='categorical',
    shuffle=True,
    seed=SEED
)

test_gen = test_datagen.flow_from_directory(
    TEST_DIR,
    target_size=IMG_SIZE,
    batch_size=BATCH_SIZE,
    class_mode='categorical',
    shuffle=False
)

class_names = list(train_gen.class_indices.keys())
n_classes   = len(class_names)

print(f"\n[OK] Classes ({n_classes}): {class_names}")
print(f"[OK] Train samples : {train_gen.samples}")
print(f"[OK] Test  samples : {test_gen.samples}")

# Save class names immediately so AI service can restart even mid-training
with open(CLASS_NAMES_PATH, 'w') as f:
    json.dump(class_names, f, indent=2)
print(f"[OK] Class names saved → {CLASS_NAMES_PATH}\n")

# ─── BUILD MODEL ─────────────────────────────────────────────────────────────
print("[*] Building MobileNetV2 model...")

base = MobileNetV2(
    input_shape=(*IMG_SIZE, 3),
    include_top=False,
    weights='imagenet'
)
base.trainable = False

x = base.output
x = GlobalAveragePooling2D()(x)
x = BatchNormalization()(x)
x = Dense(512, activation='relu')(x)
x = Dropout(0.45)(x)
x = Dense(256, activation='relu')(x)
x = Dropout(0.35)(x)
outputs = Dense(n_classes, activation='softmax')(x)

model = Model(inputs=base.input, outputs=outputs)

total   = sum(1 for l in model.layers)
trainbl = sum(1 for l in model.layers if l.trainable)
print(f"[OK] Total layers: {total}  |  Trainable (Phase 1): {trainbl}")

# ─── PHASE 1: Train Head Only ─────────────────────────────────────────────────
print(f"\n{'='*65}")
print(f"  Phase 1: Head-only training  ({EPOCHS_HEAD} epochs, LR={LR_HEAD})")
print(f"{'='*65}")

model.compile(
    optimizer=Adam(learning_rate=LR_HEAD),
    loss='categorical_crossentropy',
    metrics=['accuracy']
)

cb1 = [
    ModelCheckpoint(str(MODEL_PATH), monitor='val_accuracy',
                    save_best_only=True, verbose=1),
    EarlyStopping(monitor='val_accuracy', patience=6,
                  restore_best_weights=True, verbose=1),
    ReduceLROnPlateau(monitor='val_loss', factor=0.4, patience=3,
                      min_lr=1e-7, verbose=1)
]

h1 = model.fit(train_gen, validation_data=test_gen,
               epochs=EPOCHS_HEAD, callbacks=cb1, verbose=1)

best_p1 = max(h1.history['val_accuracy'])
print(f"\n[Phase 1 best val_accuracy: {best_p1*100:.2f}%]")

# ─── PHASE 2: Fine-tune Top 50 Layers ────────────────────────────────────────
print(f"\n{'='*65}")
print(f"  Phase 2: Fine-tune top-50 layers  ({EPOCHS_FINE} epochs, LR={LR_FINE})")
print(f"{'='*65}")

base.trainable = True
for layer in base.layers[:-50]:
    layer.trainable = False

trainbl2 = sum(1 for l in model.layers if l.trainable)
print(f"[OK] Trainable layers (Phase 2): {trainbl2}")

model.compile(
    optimizer=Adam(learning_rate=LR_FINE),
    loss='categorical_crossentropy',
    metrics=['accuracy']
)

cb2 = [
    ModelCheckpoint(str(MODEL_PATH), monitor='val_accuracy',
                    save_best_only=True, verbose=1),
    EarlyStopping(monitor='val_accuracy', patience=10,
                  restore_best_weights=True, verbose=1),
    ReduceLROnPlateau(monitor='val_loss', factor=0.3, patience=4,
                      min_lr=1e-9, verbose=1)
]

h2 = model.fit(train_gen, validation_data=test_gen,
               epochs=EPOCHS_FINE, callbacks=cb2, verbose=1)

best_p2 = max(h2.history['val_accuracy'])
print(f"\n[Phase 2 best val_accuracy: {best_p2*100:.2f}%]")

# ─── SAVE FINAL MODEL ─────────────────────────────────────────────────────────
model.save(str(MODEL_PATH))
print(f"\n[OK] Final model saved → {MODEL_PATH}")

# ─── PLOT TRAINING HISTORY ────────────────────────────────────────────────────
acc  = h1.history['accuracy']  + h2.history['accuracy']
vacc = h1.history['val_accuracy'] + h2.history['val_accuracy']
loss = h1.history['loss']      + h2.history['loss']
vloss= h1.history['val_loss']  + h2.history['val_loss']
split_ep = len(h1.history['accuracy'])

fig, axes = plt.subplots(1, 2, figsize=(14, 5))
fig.suptitle('MobileNetV2 v2 — Paddy Disease (26k Balanced Augmented)', fontsize=12)

axes[0].plot(acc,  label='Train', color='green')
axes[0].plot(vacc, label='Val',   color='blue')
axes[0].axvline(x=split_ep, color='gray', linestyle='--', label='Fine-tune start')
axes[0].set_title('Accuracy'); axes[0].set_xlabel('Epoch')
axes[0].legend(); axes[0].grid(True, alpha=0.3)

axes[1].plot(loss,  label='Train', color='red')
axes[1].plot(vloss, label='Val',   color='orange')
axes[1].axvline(x=split_ep, color='gray', linestyle='--', label='Fine-tune start')
axes[1].set_title('Loss'); axes[1].set_xlabel('Epoch')
axes[1].legend(); axes[1].grid(True, alpha=0.3)

plt.tight_layout()
plt.savefig(str(TRAINING_PLOT_PATH), dpi=150)
print(f"[OK] Training plot → {TRAINING_PLOT_PATH}")

# ─── FINAL EVALUATION ─────────────────────────────────────────────────────────
print("\n[*] Evaluating on test set...")
test_gen.reset()
preds        = model.predict(test_gen, verbose=1)
pred_classes = np.argmax(preds, axis=1)
true_classes = test_gen.classes[:len(pred_classes)]

print("\nClassification Report:")
print(classification_report(true_classes, pred_classes,
                             target_names=class_names, digits=4))

cm = confusion_matrix(true_classes, pred_classes)
fig, ax = plt.subplots(figsize=(13, 11))
sns.heatmap(cm, annot=True, fmt='d', cmap='Greens',
            xticklabels=class_names, yticklabels=class_names, ax=ax)
ax.set_xlabel('Predicted', fontsize=11)
ax.set_ylabel('True', fontsize=11)
ax.set_title('Confusion Matrix — Paddy Disease Classification', fontsize=12)
plt.xticks(rotation=45, ha='right')
plt.tight_layout()
plt.savefig(str(CONFUSION_PLOT_PATH), dpi=150)
print(f"[OK] Confusion matrix → {CONFUSION_PLOT_PATH}")

final_acc = accuracy_score(true_classes, pred_classes)
print(f"\n{'='*65}")
print(f"  FINAL TEST ACCURACY : {final_acc*100:.2f}%")
print(f"  Model  → {MODEL_PATH}")
print(f"  Labels → {CLASS_NAMES_PATH}")
print(f"{'='*65}")
