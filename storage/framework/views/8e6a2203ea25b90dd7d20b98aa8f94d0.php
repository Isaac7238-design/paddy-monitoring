

<?php $__env->startSection('title', __('scan_paddy')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="px-4 pt-4 pb-4 max-w-6xl mx-auto">

        <!-- Page Title -->
        <div class="mb-4 text-center">
            <h1 class="text-2xl font-bold text-gray-800"><?php echo e(__('messages.paddy_leaf_diagnosis')); ?></h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e(__('messages.upload_detect_disease')); ?></p>
        </div>

        <!-- Not Paddy Leaf Error Banner -->
        <?php if(session('not_paddy_leaf')): ?>
        <div class="mb-4 bg-orange-50 border border-orange-300 rounded-xl p-4 max-w-2xl mx-auto">
            <div class="flex items-start gap-3">
                <div class="text-3xl">🌾</div>
                <div class="flex-1">
                    <h3 class="font-bold text-orange-800 text-base mb-1">Image Not Recognised as a Paddy Leaf</h3>
                    <p class="text-sm text-orange-700 mb-3"><?php echo e(session('error_message')); ?></p>
                    <p class="text-xs font-semibold text-orange-800 mb-1">Tips for a better result:</p>
                    <ul class="text-xs text-orange-700 space-y-1">
                        <?php $__currentLoopData = session('tips', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-start gap-1"><span class="text-orange-500 mt-0.5">✓</span> <?php echo e($tip); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Selected Greenhouse Dropdown (Matching FYP p.56) -->
        <div class="mb-4 max-w-xs mx-auto">
            <label class="block text-xs font-semibold text-gray-600 mb-1 text-center"><i class="fas fa-house-chimney text-green-600 mr-1"></i><?php echo e(__('messages.select_greenhouse_before')); ?></label>
            <select id="greenhouseSelect"
                    onchange="if(this.value){document.getElementById('greenhouseWarning').classList.add('hidden'); this.classList.remove('border-amber-400','ring-2','ring-amber-300');}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white">
                <option value=""><?php echo e(__('messages.selected_greenhouse')); ?>:</option>
                <?php $__currentLoopData = $greenhouses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $greenhouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($greenhouse->id); ?>"><?php echo e($greenhouse->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <!-- Greenhouse-required warning box -->
            <div id="greenhouseWarning" class="hidden mt-2 flex items-center gap-2 px-3 py-2 bg-amber-50 border border-amber-300 text-amber-800 rounded-lg text-xs shadow-sm">
                <i class="fas fa-exclamation-triangle text-amber-500"></i>
                <span>Please select a greenhouse first before scanning or taking a leaf image.</span>
            </div>
        </div>

        <!-- Two Column Layout (Matching FYP p.56) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            
            <!-- Left: Upload Paddy Leaf Image -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.upload_paddy_leaf')); ?></h2>
                </div>
                <div class="p-4">
                    <!-- Upload Photo Label -->
                    <div class="mb-4 text-center">
                        <p class="text-lg font-semibold text-gray-800">
                            <i class="fas fa-upload text-green-600 mr-2"></i>Upload Photo Here
                        </p>
                        <p class="text-sm text-gray-500 mt-1"><?php echo e(__('messages.select_capture_image')); ?></p>
                    </div>

                    <!-- File inputs: one for gallery, one for camera -->
                    <input type="file" id="fileInput"   accept="image/*"                class="hidden" onchange="handleFileSelected(this)">
                    <input type="file" id="cameraInput" accept="image/*" capture="environment" class="hidden" onchange="handleFileSelected(this)">

                    <!-- Action Buttons - Mobile Friendly -->
                    <div class="flex justify-center gap-3 mb-4">
                        <button type="button" onclick="if(requireGreenhouse()){document.getElementById('fileInput').click()}"
                                class="flex-1 max-w-[180px] px-4 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 font-semibold shadow-md text-sm">
                            <i class="fas fa-image mr-2"></i><?php echo e(__('messages.choose_image')); ?>

                        </button>
                        <button type="button" onclick="if(requireGreenhouse()){document.getElementById('cameraInput').click()}"
                                class="flex-1 max-w-[180px] px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold shadow-md text-sm">
                            <i class="fas fa-camera mr-2"></i><?php echo e(__('messages.take_photo')); ?>

                        </button>
                    </div>

                    <!-- Drop zone (shown before upload) -->
                    <div id="dropZone" 
                         class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-green-500 hover:bg-green-50 transition"
                         onclick="if(requireGreenhouse()){document.getElementById('fileInput').click()}">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-600 text-sm"><?php echo e(__('messages.or_drag_drop')); ?></p>
                    </div>

                    <!-- Image Preview (shown after upload) -->
                    <div id="imagePreviewContainer" class="hidden">
                        <div class="border-2 border-green-500 rounded-lg overflow-hidden">
                            <img id="previewImage" src="" alt="Uploaded" class="w-full h-48 object-cover">
                        </div>
                        <div class="mt-2 p-3 bg-green-100 border border-green-300 rounded-lg flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            <div>
                                <p class="text-sm font-bold text-green-800"><?php echo e(__('messages.image_ready')); ?></p>
                                <p id="filenameText" class="text-xs text-green-700"></p>
                            </div>
                        </div>
                        <button type="button" onclick="clearImage()" class="mt-2 text-xs text-red-500 underline"><?php echo e(__('messages.remove_image')); ?></button>
                    </div>

                    <!-- Camera view (desktop fallback only) -->
                    <div id="cameraContainer" class="hidden">
                        <video id="cameraVideo" autoplay playsinline class="w-full h-48 object-cover rounded-lg border-2 border-blue-400"></video>
                        <div class="flex gap-2 mt-2">
                            <button type="button" onclick="captureFromCamera()" class="flex-1 py-2 bg-green-600 text-white rounded-lg font-semibold">📸 Capture</button>
                            <button type="button" onclick="stopCamera()" class="flex-1 py-2 bg-gray-400 text-white rounded-lg font-semibold"><?php echo e(__('messages.cancel')); ?></button>
                        </div>
                    </div>

                    <!-- Analyze Button -->
                    <div class="text-center mt-4">
                        <button type="button" id="analyzeBtn" onclick="doAnalyze()" disabled
                                class="w-full max-w-xs px-8 py-3 bg-gray-300 text-gray-500 rounded-xl font-semibold cursor-not-allowed text-base" >
                            <i class="fas fa-search mr-2"></i><?php echo e(__('messages.analyze_image')); ?>

                        </button>
                    </div>

                    <!-- Note -->
                    <p class="text-xs text-gray-500 text-center mt-3"><?php echo e(__('messages.clear_close_up')); ?></p>
                </div>
            </div>

            <!-- Right: Latest Diagnosis (Matching FYP p.56) -->
            <?php
                $latest = isset($recentDiagnoses) ? $recentDiagnoses->first() : null;
                if ($latest) {
                    $ldDiseaseMap = [
                        'normal'                => 'Healthy',
                        'healthy'               => 'Healthy',
                        'rice_blast'            => 'Rice Blast',
                        'brown_spot'            => 'Brown Spot',
                        'bacterial_leaf_blight' => 'Bacterial Leaf Blight',
                        'leaf_smut'             => 'Leaf Smut',
                        'tungro'                => 'Tungro Virus',
                    ];
                    $ldName      = $ldDiseaseMap[$latest->predicted_disease] ?? ucwords(str_replace('_', ' ', $latest->predicted_disease));
                    $ldHealthy   = in_array($latest->predicted_disease, ['healthy', 'normal']);
                    $ldConf      = $latest->confidence <= 1 ? round($latest->confidence * 100, 1) : round($latest->confidence, 1);
                    $ldSevColor  = match($latest->severity ?? '') {
                        'low'      => 'text-green-600',
                        'medium'   => 'text-yellow-600',
                        'high'     => 'text-orange-600',
                        'critical' => 'text-red-600',
                        default    => $ldHealthy ? 'text-green-600' : 'text-gray-700',
                    };
                    $ldRec = $latest->treatment_recommendation;
                    if (is_array($ldRec)) $ldRec = implode(' ', $ldRec);
                    $ldRec = $ldRec ?? '—';
                }
            ?>
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex items-center justify-between">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.latest_diagnosis')); ?></h2>
                    <?php if($latest): ?>
                    <a href="<?php echo e(route('diagnosis.show', $latest)); ?>" class="text-xs text-green-600 hover:text-green-800 font-medium">View details →</a>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <?php if($latest): ?>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.disease')); ?>:</label>
                            <input type="text" value="<?php echo e($ldName); ?>" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm <?php echo e($ldHealthy ? 'text-green-700' : 'text-gray-800'); ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.severity')); ?>:</label>
                            <input type="text" value="<?php echo e($ldHealthy ? 'None' : ucfirst($latest->severity ?? '—')); ?>" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm <?php echo e($ldSevColor); ?>">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.confidence')); ?>:</label>
                            <input type="text" value="<?php echo e($ldConf); ?>%" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.diagnosed_at')); ?>:</label>
                            <input type="text" value="<?php echo e(($latest->diagnosed_at ?? $latest->created_at)?->format('Y-m-d H:i') ?? '—'); ?>" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.recommendation')); ?>:</label>
                            <textarea readonly rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm"><?php echo e($ldRec); ?></textarea>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                        <i class="fas fa-microscope text-4xl mb-3"></i>
                        <p class="text-sm font-medium"><?php echo e(__('messages.no_diagnosis_yet')); ?></p>
                        <p class="text-xs mt-1"><?php echo e(__('messages.upload_leaf_to_start')); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Diagnosis History Table -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex items-center justify-between">
                <h2 class="font-bold text-gray-800"><?php echo e(__('messages.diagnosis_history')); ?></h2>
                <?php if(isset($recentDiagnoses) && $recentDiagnoses->count() > 0): ?>
                <span class="text-xs text-gray-500"><?php echo e($recentDiagnoses->count()); ?> record(s)</span>
                <?php endif; ?>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b">#</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.image')); ?></th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.date_time')); ?></th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.greenhouse')); ?></th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.disease')); ?></th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.confidence')); ?></th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.severity')); ?></th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.action')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentDiagnoses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $diseaseMap = [
                                'normal'                   => 'Healthy',
                                'healthy'                  => 'Healthy',
                                'blast'                    => 'Rice Blast',
                                'brown_spot'               => 'Brown Spot',
                                'bacterial_leaf_blight'    => 'Bacterial Leaf Blight',
                                'bacterial_leaf_streak'    => 'Bacterial Leaf Streak',
                                'bacterial_panicle_blight' => 'Bacterial Panicle Blight',
                                'black_stem_borer'         => 'Black Stem Borer',
                                'downy_mildew'             => 'Downy Mildew',
                                'hispa'                    => 'Hispa',
                                'leaf_roller'              => 'Leaf Roller',
                                'tungro'                   => 'Tungro Virus',
                                'white_stem_borer'         => 'White Stem Borer',
                                'yellow_stem_borer'        => 'Yellow Stem Borer',
                            ];
                            $displayName = $diseaseMap[$d->predicted_disease] ?? ucwords(str_replace('_', ' ', $d->predicted_disease));
                            $isHealthy = in_array($d->predicted_disease, ['normal', 'healthy']);
                            $severityColor = match($d->severity) {
                                'low'      => 'bg-green-100 text-green-700',
                                'medium'   => 'bg-yellow-100 text-yellow-700',
                                'high'     => 'bg-red-100 text-red-700',
                                'critical' => 'bg-red-200 text-red-800',
                                default    => 'bg-gray-100 text-gray-700',
                            };
                            $diseaseColor = $isHealthy ? 'bg-green-100 text-green-700' : match($d->severity) {
                                'low'      => 'bg-green-100 text-green-700',
                                'medium'   => 'bg-yellow-100 text-yellow-700',
                                'high'     => 'bg-red-100 text-red-700',
                                'critical' => 'bg-red-200 text-red-800',
                                default    => 'bg-gray-100 text-gray-700',
                            };
                        ?>
                        <tr class="border-b hover:bg-gray-50 cursor-pointer" onclick="window.location='<?php echo e(route('diagnosis.show', $d)); ?>'">
                            <td class="px-4 py-2 text-gray-500 font-semibold"><?php echo e($loop->iteration); ?></td>
                            <td class="px-4 py-2">
                                <?php if($d->image_path && Storage::disk('public')->exists($d->image_path)): ?>
                                <a href="<?php echo e(route('diagnosis.show', $d)); ?>" onclick="event.stopPropagation()">
                                    <img src="<?php echo e(Storage::url($d->image_path)); ?>"
                                         alt="Paddy leaf"
                                         class="w-14 h-14 object-cover rounded-lg border border-gray-200 shadow-sm hover:scale-110 transition-transform">
                                </a>
                                <?php else: ?>
                                <div class="w-14 h-14 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                                    <i class="fas fa-leaf text-gray-400 text-lg"></i>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2 text-gray-800">
                                <?php echo e(($d->diagnosed_at ?? $d->created_at)?->format('Y-m-d H:i') ?? '—'); ?>

                            </td>
                            <td class="px-4 py-2 text-gray-600">
                                <?php echo e($d->greenhouse?->name ?? '—'); ?>

                            </td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 <?php echo e($diseaseColor); ?> rounded text-xs font-medium">
                                    <?php echo e($displayName); ?>

                                </span>
                            </td>
                            <td class="px-4 py-2 text-gray-700 font-medium">
                                <?php echo e(number_format($d->confidence * 100, 1)); ?>%
                            </td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 <?php echo e($severityColor); ?> rounded text-xs font-medium capitalize">
                                    <?php echo e(ucfirst($d->severity)); ?>

                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <a href="<?php echo e(route('diagnosis.show', $d)); ?>"
                                   onclick="event.stopPropagation()"
                                   class="text-green-600 hover:text-green-800 text-xs font-medium">
                                    View →
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                <i class="fas fa-microscope text-3xl mb-2 block"></i>
                                No diagnosis records yet. Upload a paddy leaf image to get started.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Tips Card -->
        <div class="mt-4 bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="flex items-start space-x-3">
                <i class="fas fa-lightbulb text-blue-500 text-xl mt-1"></i>
                <div>
                    <h3 class="font-semibold text-blue-900"><?php echo e(__('scanning_tips')); ?></h3>
                    <ul class="text-sm text-blue-700 mt-2 space-y-1">
                        <li>• <?php echo e(__('tip_good_lighting')); ?></li>
                        <li>• <?php echo e(__('tip_clear_leaf')); ?></li>
                        <li>• <?php echo e(__('tip_close_up')); ?></li>
                        <li>• <?php echo e(__('tip_avoid_shadow')); ?></li>
                    </ul>
                </div>
            </div>
        </div>

    </div><!-- end inner content div -->

    <!-- Hidden Form for Submission -->
    <form id="diagnosisForm" method="POST" action="<?php echo e(route('diagnosis.store')); ?>" enctype="multipart/form-data" class="hidden">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="greenhouse_id" id="greenhouseIdInput">
        <input type="file" name="image" id="formImageInput" class="hidden">
    </form>

</div><!-- end outer wrapper -->

<?php $__env->startSection('scripts'); ?>
<script>
var capturedDataUrl = null;

// Require a greenhouse to be selected before scanning / taking a photo
function requireGreenhouse() {
    var gh = document.getElementById('greenhouseSelect');
    var warning = document.getElementById('greenhouseWarning');
    if (!gh || !gh.value) {
        if (warning) {
            warning.classList.remove('hidden');
            warning.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        if (gh) {
            gh.classList.add('border-amber-400', 'ring-2', 'ring-amber-300');
            gh.focus();
        }
        return false;
    }
    if (warning) warning.classList.add('hidden');
    if (gh) gh.classList.remove('border-amber-400', 'ring-2', 'ring-amber-300');
    return true;
}
var capturedFile    = null;   // keep the original File object for direct submission
var cameraStream    = null;

function enableAnalyze() {
    var btn = document.getElementById('analyzeBtn');
    btn.disabled = false;
    btn.className = 'w-full max-w-xs px-8 py-3 bg-green-600 text-white rounded-xl font-semibold hover:bg-green-700 cursor-pointer text-base';
}

function disableAnalyze() {
    var btn = document.getElementById('analyzeBtn');
    btn.disabled = true;
    btn.className = 'w-full max-w-xs px-8 py-3 bg-gray-300 text-gray-500 rounded-xl font-semibold cursor-not-allowed text-base';
}

function handleFileSelected(input) {
    var file = input.files[0];
    if (!file) return;
    if (file.size > 10 * 1024 * 1024) { alert('File too large! Maximum size is 10 MB. Your file: ' + (file.size / 1024 / 1024).toFixed(1) + ' MB'); input.value = ''; return; }
    capturedFile = file;
    var reader = new FileReader();
    reader.onload = function(e) {
        capturedDataUrl = e.target.result;
        document.getElementById('previewImage').src = capturedDataUrl;
        document.getElementById('filenameText').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        document.getElementById('dropZone').classList.add('hidden');
        document.getElementById('imagePreviewContainer').classList.remove('hidden');
        enableAnalyze();
    };
    reader.readAsDataURL(file);
}

function clearImage() {
    capturedDataUrl = null;
    capturedFile    = null;
    document.getElementById('fileInput').value   = '';
    document.getElementById('cameraInput').value = '';
    document.getElementById('imagePreviewContainer').classList.add('hidden');
    document.getElementById('dropZone').classList.remove('hidden');
    disableAnalyze();
}

async function startCameraCapture() {
    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        document.getElementById('cameraVideo').srcObject = cameraStream;
        document.getElementById('cameraContainer').classList.remove('hidden');
        document.getElementById('dropZone').classList.add('hidden');
    } catch (err) {
        alert('Camera not available. Please use Take Photo or Choose Image instead.');
    }
}

function captureFromCamera() {
    var video = document.getElementById('cameraVideo');
    var canvas = document.createElement('canvas');
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    capturedDataUrl = canvas.toDataURL('image/jpeg', 0.9);
    capturedFile = null; // will use dataURL path
    stopCamera();
    document.getElementById('previewImage').src = capturedDataUrl;
    document.getElementById('filenameText').textContent = 'Camera capture';
    document.getElementById('cameraContainer').classList.add('hidden');
    document.getElementById('imagePreviewContainer').classList.remove('hidden');
    enableAnalyze();
}

function stopCamera() {
    if (cameraStream) {
        cameraStream.getTracks().forEach(function(t) { t.stop(); });
        cameraStream = null;
    }
    document.getElementById('cameraContainer').classList.add('hidden');
    if (!capturedDataUrl) {
        document.getElementById('dropZone').classList.remove('hidden');
    }
}

async function doAnalyze() {
    if (!requireGreenhouse()) { return; }
    if (!capturedDataUrl && !capturedFile) { alert('Please select an image first.'); return; }
    var btn = document.getElementById('analyzeBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Analyzing...';
    btn.className = 'w-full max-w-xs px-8 py-3 bg-yellow-500 text-white rounded-xl font-semibold text-base';

    // Set greenhouse
    var ghSelect = document.getElementById('greenhouseSelect');
    document.getElementById('greenhouseIdInput').value = ghSelect ? ghSelect.value : '';

    // Try DataTransfer (desktop) first, fall back to FormData submit (mobile)
    try {
        var fileToUse = capturedFile;
        if (!fileToUse && capturedDataUrl) {
            var res  = await fetch(capturedDataUrl);
            var blob = await res.blob();
            fileToUse = new File([blob], 'paddy-leaf.jpg', { type: 'image/jpeg' });
        }
        var dt = new DataTransfer();
        dt.items.add(fileToUse);
        document.getElementById('formImageInput').files = dt.files;
        document.getElementById('diagnosisForm').submit();
    } catch (e) {
        // Mobile fallback: submit via FormData + fetch then redirect
        var formData = new FormData();
        formData.append('_token', document.querySelector('input[name=_token]').value);
        formData.append('greenhouse_id', document.getElementById('greenhouseIdInput').value);
        if (capturedFile) {
            formData.append('image', capturedFile);
        } else {
            var res2  = await fetch(capturedDataUrl);
            var blob2 = await res2.blob();
            formData.append('image', new File([blob2], 'paddy-leaf.jpg', { type: 'image/jpeg' }));
        }
        var response = await fetch('<?php echo e(route("diagnosis.store")); ?>', { method: 'POST', body: formData });
        var json = await response.json();
        if (json.success && json.redirect) {
            window.location.href = json.redirect;
        } else {
            alert('Upload failed. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-search mr-2"></i><?php echo e(__('messages.analyze_image')); ?>';
            enableAnalyze();
        }
    }
}

function scannerApp() {
    return {
        selectedGreenhouse: '',
        init() {}
    };
}
</script>

<style>
.scan-line {
    animation: scan 2s linear infinite;
}

@keyframes scan {
    0% { top: 0; }
    50% { top: 100%; }
    100% { top: 0; }
}

[x-cloak] { display: none !important; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/diagnosis/create.blade.php ENDPATH**/ ?>