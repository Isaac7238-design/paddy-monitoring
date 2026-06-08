

<?php $__env->startSection('title', __('diagnosis_result')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content - Two Column Layout -->
    <div class="p-4 max-w-5xl mx-auto">

        <!-- Page Title -->
        <div class="mb-4 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Diagnosis Result</h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e($diagnosis->created_at->format('d M Y, H:i')); ?></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Left Column: Leaf Image -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">Leaf Image</h2>
                </div>
                <div class="p-4">
                    <img src="<?php echo e(asset('storage/' . $diagnosis->image_path)); ?>" 
                         alt="Analyzed paddy leaf" 
                         class="w-full h-64 rounded-lg object-cover border border-gray-200">
                    
                    <!-- Image Meta Info -->
                    <div class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Uploaded at:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($diagnosis->created_at->format('Y-m-d H:i')); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Greenhouse:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($diagnosis->greenhouse->name ?? 'N/A'); ?></span>
                        </div>
                    </div>

                    <!-- Disease Badge -->
                    <div class="mt-4 p-3 rounded-lg text-center <?php echo e($diagnosis->predicted_disease === 'healthy' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'); ?>">
                        <p class="text-xs text-gray-500 mb-1">Detected Disease</p>
                        <p class="text-lg font-bold <?php echo e($diagnosis->predicted_disease === 'healthy' ? 'text-green-700' : 'text-red-700'); ?>">
                            <?php echo e(ucwords(str_replace('_', ' ', $diagnosis->predicted_disease))); ?>

                        </p>
                        <p class="text-sm font-semibold text-gray-600 mt-1"><?php echo e(round($diagnosis->confidence * (($diagnosis->confidence <= 1) ? 100 : 1), 1)); ?>% confidence</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Diagnosis Information (Matching FYP p.54) -->
            <div class="space-y-4">
                
                <!-- Diagnosis Info Panel -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800">Diagnosis Information</h2>
                    </div>
                    <div class="p-4 space-y-2 text-sm">
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Disease:</span>
                            <span class="font-semibold <?php echo e($diagnosis->predicted_disease === 'healthy' ? 'text-green-600' : 'text-red-600'); ?>">
                                <?php echo e(ucwords(str_replace('_', ' ', $diagnosis->predicted_disease))); ?>

                            </span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Severity:</span>
                            <?php
                                $sev = strtolower($diagnosis->severity ?? 'n/a');
                                $sevColor = $sev === 'high' ? 'bg-red-100 text-red-700' : ($sev === 'medium' ? 'bg-orange-100 text-orange-700' : ($sev === 'low' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'));
                            ?>
                            <span class="px-2 py-0.5 rounded text-xs font-semibold <?php echo e($sevColor); ?>"><?php echo e(ucfirst($sev)); ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Confidence:</span>
                            <span class="font-semibold text-gray-800"><?php echo e(round($diagnosis->confidence * (($diagnosis->confidence <= 1) ? 100 : 1), 1)); ?>%</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-500">Diagnosed at:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($diagnosis->created_at->format('Y-m-d H:i')); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Model:</span>
                            <span class="font-semibold text-gray-800">MobileNetV2 v1.0</span>
                        </div>
                    </div>
                </div>

                <!-- Related Alerts and Recommendations (Matching FYP p.54) -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800">Related Alerts and Recommendations</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.date_time')); ?></th>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.type')); ?></th>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.severity')); ?></th>
                                    <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.message')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($diagnosis->predicted_disease !== 'healthy'): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-3 py-2 text-gray-800"><?php echo e($diagnosis->created_at->format('Y-m-d H:i')); ?></td>
                                    <td class="px-3 py-2"><span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs"><?php echo e(__('messages.disease')); ?></span></td>
                                    <td class="px-3 py-2"><span class="px-2 py-1 bg-orange-100 text-orange-700 rounded text-xs"><?php echo e($diagnosis->severity); ?></span></td>
                                    <td class="px-3 py-2 text-gray-600"><?php echo e(ucwords(str_replace('_',' ',$diagnosis->predicted_disease))); ?> detected with <?php echo e(round($diagnosis->confidence * (($diagnosis->confidence <= 1) ? 100 : 1), 1)); ?>% confidence</td>
                                </tr>
                                <?php endif; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 text-gray-800"><?php echo e($diagnosis->created_at->format('Y-m-d H:i')); ?></td>
                                    <td class="px-3 py-2"><span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs"><?php echo e(__('messages.recommendation')); ?></span></td>
                                    <td class="px-3 py-2"><span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">Info</span></td>
                                    <td class="px-3 py-2 text-gray-600"><?php echo e($diagnosis->treatment_recommendation ?? 'Continue monitoring'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Treatment Recommendation -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-green-50 px-4 py-2 border-b border-green-200 rounded-t-lg">
                        <h2 class="font-bold text-green-800 flex items-center">
                            <i class="fas fa-medkit mr-2"></i>Treatment Recommendation
                        </h2>
                    </div>
                    <?php
                        $disease  = strtolower($diagnosis->predicted_disease ?? '');
                        $severity = strtolower($diagnosis->severity ?? 'low');
                        $severityBanner = match($severity) {
                            'critical' => ['bg-red-100 border-red-300 text-red-800',   '🚨 CRITICAL — Immediate action required. Notify a certified agronomist today.'],
                            'high'     => ['bg-orange-100 border-orange-300 text-orange-800', '⚠️ HIGH severity — Apply treatment within 24–48 hours to prevent further spread.'],
                            'medium'   => ['bg-yellow-100 border-yellow-300 text-yellow-800', '⚡ MEDIUM severity — Begin treatment within this week and monitor daily.'],
                            default    => ['bg-green-100 border-green-300 text-green-800',    '✅ LOW severity — Apply preventive measures and monitor every 3 days.'],
                        };
                        $researchTreatments = [
                            // ── Fungal diseases ──────────────────────────────────────────
                            'blast' => [
                                'steps' => [
                                    '🧪 Apply tricyclazole (0.6 g/L) or isoprothiolane (1.5 mL/L) as foliar spray at first sign of lesions; repeat every 7–10 days.',
                                    '🌿 Remove and destroy heavily infected leaves immediately to reduce airborne spore dispersal.',
                                    '💧 Avoid overhead irrigation; use drip or furrow irrigation to minimise leaf wetness duration.',
                                    '🌱 Reduce split nitrogen application — excess N promotes dense canopy and increases blast susceptibility.',
                                    '🔄 For future crops, use blast-resistant varieties (e.g., MR219, MR263 — MARDI, 2020).',
                                ],
                                'ref' => 'Ou, S. H. (1985). <em>Rice diseases</em> (2nd ed.). Commonwealth Mycological Institute. | Bonman, J. M. (1992). Durable resistance to rice blast disease. <em>Euphytica, 63</em>(1–2), 167–175. https://doi.org/10.1007/BF00023923 | MARDI. (2020). <em>Panduan pengeluaran padi</em>. Malaysian Agricultural Research and Development Institute.',
                            ],
                            'brown_spot' => [
                                'steps' => [
                                    '🧪 Apply mancozeb (2 g/L) or iprodione (1 mL/L) fungicide at tillering and booting stages.',
                                    '🌱 Apply potassium and silicon (SiO₂) fertilisers — silicon strengthens epidermal cell walls against fungal penetration (Datnoff et al., 2001).',
                                    '🌿 Remove infected lower leaves to reduce inoculum buildup in the canopy.',
                                    '💧 Maintain soil moisture at 40–80%; avoid drought stress which predisposes plants to infection.',
                                    '🔄 Use certified disease-free seeds; treat with thiram (2 g/kg) or captan before sowing.',
                                ],
                                'ref' => 'Ou, S. H. (1985). <em>Rice diseases</em> (2nd ed.). Commonwealth Mycological Institute. | Datnoff, L. E., Snyder, G. H., & Korndörfer, G. H. (Eds.). (2001). <em>Silicon in agriculture</em>. Elsevier. https://doi.org/10.1016/S0928-3420(01)80004-9',
                            ],
                            'downy_mildew' => [
                                'steps' => [
                                    '🧪 Apply metalaxyl-M + mancozeb (Ridomil Gold MZ) as foliar spray; repeat every 10–14 days.',
                                    '🌿 Remove and destroy infected plant parts; avoid working in wet fields to prevent spread.',
                                    '💧 Improve field drainage and reduce canopy humidity through proper plant spacing.',
                                    '🌱 Avoid excessive nitrogen — high N produces soft tissue that is more susceptible to oomycete infection.',
                                    '🔄 Use treated or certified seeds for the next planting season.',
                                ],
                                'ref' => 'Ou, S. H. (1985). <em>Rice diseases</em> (2nd ed.). Commonwealth Mycological Institute. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'leaf_smut' => [
                                'steps' => [
                                    '🧪 Apply propiconazole or tebuconazole fungicide at panicle initiation as preventive treatment.',
                                    '🌱 Use certified smut-free seeds; treat seeds with thiram (2 g/kg seed) before sowing.',
                                    '🔄 Practice crop rotation — avoid consecutive paddy cultivation on the same plot.',
                                    '🌿 Remove and burn infected plant debris after harvest to eliminate soilborne inoculum.',
                                    '💧 Maintain balanced nitrogen — avoid excess N near the flowering stage.',
                                ],
                                'ref' => 'Ou, S. H. (1985). <em>Rice diseases</em> (2nd ed.). Commonwealth Mycological Institute. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            // ── Bacterial diseases ───────────────────────────────────────
                            'bacterial_leaf_blight' => [
                                'steps' => [
                                    '⚠️ No curative bactericide is currently available — focus on containment and prevention.',
                                    '🌿 Remove and destroy infected plant material; avoid field traffic after rain to limit splash dispersal.',
                                    '💧 Improve field drainage — waterlogged conditions promote <em>Xanthomonas oryzae</em> pv. <em>oryzae</em> infection.',
                                    '🧪 Apply copper hydroxide (preventive) during high-risk weather periods (humid, >30°C).',
                                    '🔄 Plant resistant varieties; avoid excess nitrogen which increases tissue susceptibility (Mew et al., 1993).',
                                ],
                                'ref' => 'Mew, T. W., Alvarez, A. M., Leach, J. E., & Swings, J. (1993). Focus on bacterial blight of rice. <em>Plant Disease, 77</em>(1), 5–12. https://doi.org/10.1094/PD-77-0005 | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'bacterial_leaf_streak' => [
                                'steps' => [
                                    '⚠️ No effective curative treatment — containment is the primary strategy.',
                                    '🌿 Remove symptomatic leaves; avoid water movement between infected and healthy plots.',
                                    '🧪 Apply copper-based bactericide (copper oxychloride) preventively at tillering stage.',
                                    '💧 Reduce flood irrigation depth; use separate irrigation inlets per plot to prevent waterborne spread.',
                                    '🔄 Use resistant varieties and avoid high plant density.',
                                ],
                                'ref' => 'Mew, T. W., Alvarez, A. M., Leach, J. E., & Swings, J. (1993). Focus on bacterial blight of rice. <em>Plant Disease, 77</em>(1), 5–12. https://doi.org/10.1094/PD-77-0005 | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'bacterial_panicle_blight' => [
                                'steps' => [
                                    '⚠️ No effective curative treatment — infection at panicle stage causes severe yield loss.',
                                    '🌿 Remove and destroy affected panicles immediately to reduce seed contamination.',
                                    '🌡️ Manage crop environment to reduce night temperatures (if possible) — high night temp >28°C is a key risk factor.',
                                    '🧪 Apply copper-based bactericide preventively at panicle initiation.',
                                    '🔄 Use certified disease-free seeds; avoid planting during peak heat periods.',
                                ],
                                'ref' => 'Shahjahan, A. K. M., Rush, M. C., Groth, D. E., & Clark, C. A. (1980). Panicle blight of rice. <em>Plant Disease, 64</em>(2), 122–125. https://doi.org/10.1094/PD-64-0122 | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            // ── Viral diseases ───────────────────────────────────────────
                            'tungro' => [
                                'steps' => [
                                    '🦟 Control green leafhopper (<em>Nephotettix virescens</em>) vector with imidacloprid or buprofezin insecticide.',
                                    '🕐 Synchronise planting dates with neighbouring farms — staggered planting drives leafhopper migration.',
                                    '🌿 Remove and destroy all infected plants immediately — no cure exists for tungro once infected.',
                                    '🔄 Plant tungro-tolerant varieties (e.g., IR36, IR64, MR220CL2 — IRRI/MARDI recommendation).',
                                    '💡 Use light traps for early leafhopper monitoring; avoid planting during peak vector activity months.',
                                ],
                                'ref' => 'Hibino, H. (1996). Biology and epidemiology of rice viruses. <em>Annual Review of Phytopathology, 34</em>, 249–274. https://doi.org/10.1146/annurev.phyto.34.1.249 | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            // ── Insect / pest damage ─────────────────────────────────────
                            'hispa' => [
                                'steps' => [
                                    '🦟 Apply chlorpyrifos (2 mL/L) or lambda-cyhalothrin (1 mL/L) when adult hispa population exceeds 2 per hill.',
                                    '🌿 Clip and remove damaged leaf tips to reduce larval mining damage on lamina.',
                                    '🌱 Avoid excessive nitrogen — dense succulent growth attracts higher hispa populations.',
                                    '🔄 Introduce natural predators (spiders, carabid beetles) by reducing broad-spectrum insecticide use.',
                                    '💡 Monitor regularly at tillering stage — hispa damage peaks at early vegetative growth.',
                                ],
                                'ref' => 'Pathak, M. D., & Khan, Z. R. (1994). <em>Insect pests of rice</em>. International Rice Research Institute. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'leaf_roller' => [
                                'steps' => [
                                    '🦟 Apply chlorantraniliprole or cartap hydrochloride (1.5 g/L) targeting young larvae before leaf rolling.',
                                    '🌿 Clip rolled leaves and destroy — each rolled leaf contains up to 5 larvae.',
                                    '🌱 Avoid excessive nitrogen fertilisation — lush growth promotes leaf roller oviposition.',
                                    '🔄 Introduce Trichogramma parasitoids as biological control agents during egg-laying periods.',
                                    '💡 Conduct regular scouting at early tillering to maximise intervention timing.',
                                ],
                                'ref' => 'Pathak, M. D., & Khan, Z. R. (1994). <em>Insect pests of rice</em>. International Rice Research Institute. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'black_stem_borer' => [
                                'steps' => [
                                    '🦟 Apply carbofuran (3 g AI/hill) or chlorantraniliprole as granules at active tillering when dead heart symptoms appear.',
                                    '🌿 Remove and destroy infested tillers (dead hearts / white ears) to reduce local population.',
                                    '💧 Drain fields briefly during peak egg-hatching period to disrupt larval establishment.',
                                    '� Use pheromone traps for adult moth monitoring; set economic threshold at 1 egg mass per 4 hills.',
                                    '🌱 Avoid ratoon crops as they harbour carryover stem borer populations.',
                                ],
                                'ref' => 'Pathak, M. D., & Khan, Z. R. (1994). <em>Insect pests of rice</em>. International Rice Research Institute. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'white_stem_borer' => [
                                'steps' => [
                                    '🦟 Apply chlorantraniliprole or fipronil granules at tillering when dead heart symptoms first appear.',
                                    '🌿 Remove and destroy all infested tillers to prevent second-generation emergence.',
                                    '💧 Maintain shallow flooding (2–3 cm) — deep water inhibits larval movement to plant base.',
                                    '🔄 Use pheromone traps for population monitoring; economic threshold is 5% dead hearts.',
                                    '🌱 Avoid late transplanting which coincides with peak adult moth flight periods.',
                                ],
                                'ref' => 'Pathak, M. D., & Khan, Z. R. (1994). <em>Insect pests of rice</em>. International Rice Research Institute. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                            'yellow_stem_borer' => [
                                'steps' => [
                                    '🦟 Apply chlorantraniliprole (0.4 mL/L) or cartap granules targeting young larvae at hatching.',
                                    '🌿 Clip and destroy egg masses and infested tillers showing dead heart or white ear symptoms.',
                                    '🔄 Release egg parasitoid <em>Trichogramma japonicum</em> (1.5 lakh/ha) at panicle initiation.',
                                    '💧 Drain fields for 3–5 days during peak hatching to reduce larval survival.',
                                    '🌱 Avoid synchronised flowering across large areas to limit large-scale population buildup.',
                                ],
                                'ref' => 'Pathak, M. D., & Khan, Z. R. (1994). <em>Insect pests of rice</em>. International Rice Research Institute. | Heinrichs, E. A. (Ed.). (1994). <em>Biology and management of rice insects</em>. Wiley Eastern. | IRRI. (2019). <em>Rice production manual</em> (2nd ed.). International Rice Research Institute.',
                            ],
                        ];
                        $treatmentData = $researchTreatments[$disease] ?? null;
                    ?>
                    <div class="p-4">
                        <?php if($disease === 'healthy' || $disease === 'normal'): ?>
                            <div class="flex items-start gap-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                <span class="text-green-600 text-lg mt-0.5">✅</span>
                                <div>
                                    <p class="text-sm font-semibold text-green-800">Plant appears healthy</p>
                                    <p class="text-sm text-green-700 mt-0.5">Continue regular monitoring every 3–5 days and maintain good farming practices. Ensure optimal nutrient management and irrigation scheduling.</p>
                                </div>
                            </div>
                        <?php elseif($treatmentData): ?>
                            
                            <div class="mb-4 px-3 py-2 rounded-lg border <?php echo e($severityBanner[0]); ?> text-sm font-semibold">
                                <?php echo e($severityBanner[1]); ?>

                            </div>
                            <ul class="space-y-2 mb-4">
                                <?php $__currentLoopData = $treatmentData['steps']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="text-sm text-gray-700 leading-relaxed"><?php echo $step; ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <p class="text-xs text-gray-500 font-semibold mb-1"><i class="fas fa-book mr-1"></i>Evidence-based references:</p>
                                <p class="text-xs text-gray-400 leading-relaxed"><?php echo $treatmentData['ref']; ?></p>
                            </div>
                            <div class="mt-3 p-2 bg-gray-50 border border-gray-200 rounded text-xs text-gray-400">
                                <i class="fas fa-shield-alt mr-1"></i><strong>Disclaimer:</strong> These recommendations are evidence-based guidelines derived from peer-reviewed literature. Always consult a certified agronomist before applying any chemical treatment.
                            </div>
                        <?php else: ?>
                            <p class="text-sm text-gray-500">Consult a certified agronomist for treatment recommendations for <?php echo e(ucwords(str_replace('_',' ',$diagnosis->predicted_disease))); ?>.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Probability Breakdown -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800">Detection Probabilities</h2>
                    </div>
                    <div class="p-4">
                        <?php $probs = json_decode($diagnosis->probabilities ?? '{}', true); ?>
                        <?php if(!empty($probs)): ?>
                            <?php $__currentLoopData = $probs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class => $prob): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-2">
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-gray-700"><?php echo e($class); ?></span>
                                    <span class="font-semibold"><?php echo e(round($prob * 100, 1)); ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" 
                                         style="width: <?php echo e($prob * 100); ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 text-center py-2">No probability data available.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Environmental Conditions at Time of Diagnosis -->
        <?php if($envReading): ?>
        <div class="mt-4 bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="bg-green-600 px-4 py-2 rounded-t-lg flex items-center justify-between">
                <h2 class="font-bold text-white flex items-center">
                    <i class="fas fa-leaf mr-2"></i>
                    Greenhouse Environmental Conditions
                    <?php if($diagnosis->greenhouse): ?>
                        <span class="ml-2 text-green-100 font-normal text-sm">— <?php echo e($diagnosis->greenhouse->name); ?></span>
                    <?php endif; ?>
                </h2>
                <span class="text-green-100 text-xs">
                    Recorded: <?php echo e($envReading->recorded_at->format('Y-m-d H:i')); ?>

                </span>
            </div>

            <?php
                $riskColors = [
                    'low'      => 'bg-green-100 text-green-700 border-green-200',
                    'medium'   => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                    'high'     => 'bg-orange-100 text-orange-700 border-orange-200',
                    'critical' => 'bg-red-100 text-red-700 border-red-200',
                ];
                $riskClass = $riskColors[$envReading->risk_level] ?? 'bg-gray-100 text-gray-700 border-gray-200';

                // Research-backed optimal ranges (MARDI, 2020; Yoshida, 1981)
                $tempOk  = $envReading->temperature >= 25 && $envReading->temperature <= 35;
                $humOk   = $envReading->humidity >= 60 && $envReading->humidity <= 90;
                $soilOk  = $envReading->soil_moisture >= 40 && $envReading->soil_moisture <= 80;
                $phOk    = $envReading->ph_level >= 5.5 && $envReading->ph_level <= 7.0;
                $lightOk = $envReading->light_intensity >= 2000 && $envReading->light_intensity <= 8000;
            ?>

            <div class="p-4">
                <!-- Risk banner -->
                <div class="mb-4 px-3 py-2 rounded-lg border <?php echo e($riskClass); ?> flex items-center justify-between text-sm font-semibold">
                    <span><i class="fas fa-exclamation-circle mr-2"></i>Overall Environmental Risk: <?php echo e(ucfirst($envReading->risk_level)); ?></span>
                    <?php if($envReading->risk_level !== 'low' && $diagnosis->predicted_disease !== 'healthy'): ?>
                        <span class="text-xs font-normal opacity-80">Elevated conditions may have contributed to disease development</span>
                    <?php elseif($envReading->risk_level === 'low'): ?>
                        <span class="text-xs font-normal opacity-80">Conditions are within optimal paddy growing ranges</span>
                    <?php endif; ?>
                </div>

                <!-- Sensor readings grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 mb-4">
                    <!-- Temperature -->
                    <div class="bg-gray-50 rounded-lg p-3 border <?php echo e($tempOk ? 'border-green-200' : 'border-orange-200'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500"><i class="fas fa-thermometer-half mr-1"></i><?php echo e(__('messages.temperature')); ?></span>
                            <span class="<?php echo e($tempOk ? 'text-green-600' : 'text-orange-600'); ?> text-xs font-bold">
                                <?php echo e($tempOk ? '✓' : '⚠'); ?>

                            </span>
                        </div>
                        <p class="text-xl font-bold text-gray-800"><?php echo e($envReading->temperature); ?>°C</p>
                        <p class="text-xs text-gray-400 mt-1">Optimal: 25–35°C</p>
                        <p class="text-xs text-gray-400">Source: MARDI (2020)</p>
                    </div>

                    <!-- Humidity -->
                    <div class="bg-gray-50 rounded-lg p-3 border <?php echo e($humOk ? 'border-green-200' : 'border-orange-200'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500"><i class="fas fa-tint mr-1"></i><?php echo e(__('messages.humidity')); ?></span>
                            <span class="<?php echo e($humOk ? 'text-green-600' : 'text-orange-600'); ?> text-xs font-bold">
                                <?php echo e($humOk ? '✓' : '⚠'); ?>

                            </span>
                        </div>
                        <p class="text-xl font-bold text-gray-800"><?php echo e($envReading->humidity); ?>%</p>
                        <p class="text-xs text-gray-400 mt-1">Optimal: 60–90%</p>
                        <p class="text-xs text-gray-400">Source: Yoshida (1981)</p>
                    </div>

                    <!-- Soil Moisture -->
                    <div class="bg-gray-50 rounded-lg p-3 border <?php echo e($soilOk ? 'border-green-200' : 'border-orange-200'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500"><i class="fas fa-seedling mr-1"></i>Soil Moisture</span>
                            <span class="<?php echo e($soilOk ? 'text-green-600' : 'text-orange-600'); ?> text-xs font-bold">
                                <?php echo e($soilOk ? '✓' : '⚠'); ?>

                            </span>
                        </div>
                        <p class="text-xl font-bold text-gray-800"><?php echo e($envReading->soil_moisture); ?>%</p>
                        <p class="text-xs text-gray-400 mt-1">Optimal: 40–80%</p>
                        <p class="text-xs text-gray-400">Source: IRRI (2019)</p>
                    </div>

                    <!-- pH Level -->
                    <?php if($envReading->ph_level): ?>
                    <div class="bg-gray-50 rounded-lg p-3 border <?php echo e($phOk ? 'border-green-200' : 'border-orange-200'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500"><i class="fas fa-flask mr-1"></i>Soil pH</span>
                            <span class="<?php echo e($phOk ? 'text-green-600' : 'text-orange-600'); ?> text-xs font-bold">
                                <?php echo e($phOk ? '✓' : '⚠'); ?>

                            </span>
                        </div>
                        <p class="text-xl font-bold text-gray-800"><?php echo e($envReading->ph_level); ?></p>
                        <p class="text-xs text-gray-400 mt-1">Optimal: 5.5–7.0</p>
                        <p class="text-xs text-gray-400">Source: DOA Malaysia</p>
                    </div>
                    <?php endif; ?>

                    <!-- Light Intensity -->
                    <?php if($envReading->light_intensity): ?>
                    <div class="bg-gray-50 rounded-lg p-3 border <?php echo e($lightOk ? 'border-green-200' : 'border-orange-200'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500"><i class="fas fa-sun mr-1"></i>Light</span>
                            <span class="<?php echo e($lightOk ? 'text-green-600' : 'text-orange-600'); ?> text-xs font-bold">
                                <?php echo e($lightOk ? '✓' : '⚠'); ?>

                            </span>
                        </div>
                        <p class="text-xl font-bold text-gray-800"><?php echo e(number_format($envReading->light_intensity)); ?><span class="text-sm font-normal"> lux</span></p>
                        <p class="text-xs text-gray-400 mt-1">Optimal: 2k–8k lux</p>
                        <p class="text-xs text-gray-400">Source: IRRI (2019)</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Disease-environment correlation note -->
                <?php if($diagnosis->predicted_disease !== 'healthy' && $diagnosis->predicted_disease !== 'normal'): ?>
                <?php
                    // Each entry: [description, conducive_condition_met]
                    // conducive = true means current readings MATCH known disease-triggering conditions
                    $correlations = [
                        'blast' => [
                            'Rice blast (<em>Magnaporthe oryzae</em>) is most severe at 25–30°C with humidity >89%. Temperatures above 35°C actually inhibit spore germination (Ou, 1985; Bonman, 1992).',
                            $envReading->humidity > 89 && $envReading->temperature >= 25 && $envReading->temperature <= 30
                        ],
                        'brown_spot' => [
                            'Brown spot (<em>Cochliobolus miyabeanus</em>) thrives at humidity >80% and temperatures 25–35°C, especially in nutrient-deficient soils (Ou, 1985).',
                            $envReading->humidity > 80 && $envReading->temperature >= 25 && $envReading->temperature <= 35
                        ],
                        'downy_mildew' => [
                            'Downy mildew (oomycete) sporulates optimally at humidity >90% and cool temperatures 20–25°C. High humidity in the greenhouse is the primary risk driver (Ou, 1985).',
                            $envReading->humidity > 90
                        ],
                        'leaf_smut' => [
                            'Leaf smut (<em>Tilletia barclayana</em>) infection increases at humidity >80% during the flowering to ripening stages (Ou, 1985).',
                            $envReading->humidity > 80
                        ],
                        'bacterial_leaf_blight' => [
                            'Bacterial leaf blight (<em>Xanthomonas oryzae</em> pv. <em>oryzae</em>) spreads rapidly at humidity >85% and temperatures >30°C via wind-driven rain and water splash (Mew et al., 1993).',
                            $envReading->humidity > 85 && $envReading->temperature > 30
                        ],
                        'bacterial_leaf_streak' => [
                            'Bacterial leaf streak (<em>Xanthomonas oryzae</em> pv. <em>oryzicola</em>) spreads under high humidity (>85%) through flood irrigation and rain splash (Mew et al., 1993).',
                            $envReading->humidity > 85
                        ],
                        'bacterial_panicle_blight' => [
                            'Bacterial panicle blight (<em>Burkholderia glumae</em>) is strongly associated with high night temperatures (>28°C) during flowering — a key risk factor in tropical environments (Shahjahan et al., 1980).',
                            $envReading->temperature > 28
                        ],
                        'tungro' => [
                            'Tungro virus is transmitted by green leafhoppers (<em>Nephotettix virescens</em>), which are more active at temperatures >28°C and lower humidity conditions (Hibino, 1996).',
                            $envReading->temperature > 28 && $envReading->humidity < 75
                        ],
                        'hispa' => [
                            'Rice hispa (<em>Dicladispa armigera</em>) adult activity increases at temperatures >28°C. Dense lush canopy from high humidity and nitrogen further attracts oviposition (Pathak & Khan, 1994).',
                            $envReading->temperature > 28
                        ],
                        'leaf_roller' => [
                            'Leaf roller moths (<em>Cnaphalocrocis medinalis</em>) are most active at temperatures 25–35°C with high humidity. Dense canopy from excessive nitrogen promotes infestation (Pathak & Khan, 1994).',
                            $envReading->temperature >= 25 && $envReading->humidity > 75
                        ],
                        'black_stem_borer' => [
                            'Stem borers (<em>Chilo suppressalis</em>) egg hatching and larval development are optimal at 25–30°C. Prolonged high humidity promotes egg survival on leaf surfaces (Pathak & Khan, 1994).',
                            $envReading->temperature >= 25 && $envReading->temperature <= 30
                        ],
                        'white_stem_borer' => [
                            'White stem borer (<em>Scirpophaga innotata</em>) flight activity peaks at temperatures 26–32°C. High soil moisture supports larval establishment at the base of tillers (Pathak & Khan, 1994).',
                            $envReading->temperature >= 26 && $envReading->temperature <= 32
                        ],
                        'yellow_stem_borer' => [
                            'Yellow stem borer (<em>Scirpophaga incertulas</em>) is the most destructive stem borer in tropical Asia; flight activity peaks at 25–32°C with moderate-to-high humidity (Heinrichs, 1994).',
                            $envReading->temperature >= 25 && $envReading->temperature <= 32 && $envReading->humidity > 70
                        ],
                    ];
                    $diseaseKey  = strtolower($diagnosis->predicted_disease);
                    $correlation = $correlations[$diseaseKey] ?? null;
                ?>
                <?php if($correlation): ?>
                <div class="mt-2 p-3 rounded-lg bg-blue-50 border border-blue-200 text-sm">
                    <p class="font-semibold text-blue-800 mb-1">
                        <i class="fas fa-microscope mr-1"></i>Disease–Environment Context
                    </p>
                    <p class="text-blue-700"><?php echo $correlation[0]; ?></p>
                    <?php if($correlation[1]): ?>
                    <p class="mt-1 text-orange-600 text-xs font-semibold">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Current greenhouse conditions match known disease-conducive ranges.
                    </p>
                    <?php else: ?>
                    <p class="mt-1 text-green-600 text-xs font-semibold">
                        <i class="fas fa-info-circle mr-1"></i>Current greenhouse conditions do not match typical disease-conducive ranges — the infection may have occurred earlier or spread from an external source.
                    </p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>

                <!-- Risk description from IoT engine -->
                <?php if($envReading->risk_description && $envReading->risk_level !== 'low'): ?>
                <div class="mt-2 p-3 rounded-lg bg-yellow-50 border border-yellow-200 text-sm text-yellow-800">
                    <p class="font-semibold mb-1"><i class="fas fa-info-circle mr-1"></i>IoT Sensor Alert</p>
                    <p><?php echo e($envReading->risk_description); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php elseif($diagnosis->greenhouse_id): ?>
        <div class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-500 text-center">
            <i class="fas fa-wifi mr-2"></i>No IoT readings available for this greenhouse at the time of diagnosis.
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="mt-6 flex gap-3 flex-wrap">
            <a href="<?php echo e(route('diagnosis.create')); ?>" class="flex-1 bg-green-600 text-white py-3 rounded-lg font-semibold text-center shadow hover:bg-green-700 transition">
                <i class="fas fa-camera mr-2"></i>Scan Another Leaf
            </a>
            <a href="<?php echo e(route('dashboard')); ?>" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold text-center hover:bg-gray-300 transition">
                <i class="fas fa-home mr-2"></i>Dashboard
            </a>
            <?php if(!Auth::user()->isAdmin()): ?>
            <form method="POST" action="<?php echo e(route('diagnosis.destroy', $diagnosis)); ?>" class="flex-1"
                  onsubmit="return confirm('Delete this diagnosis and its image permanently? This cannot be undone.')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold text-center shadow hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/diagnosis/result.blade.php ENDPATH**/ ?>