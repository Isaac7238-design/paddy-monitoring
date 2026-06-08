<?php

namespace App\Console\Commands;

use App\Models\Alert;
use App\Models\EnvironmentalReading;
use App\Models\Greenhouse;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Simulated IoT Data Generator
 *
 * Purpose (FYP): Simulates real-time sensor readings from IoT devices
 * installed in paddy greenhouses. Since physical sensors are not available
 * during the FYP period due to budget/time constraints, this command
 * generates realistic sensor data based on optimal paddy growing conditions
 * documented in agricultural research (MARDI, 2020).
 *
 * Sensors simulated:
 *   - Temperature sensor (°C)       — DHT22 equivalent
 *   - Humidity sensor (%)           — DHT22 equivalent
 *   - Soil moisture sensor (%)      — Capacitive moisture sensor equivalent
 *   - Light intensity sensor (lux)  — BH1750 equivalent
 *   - pH sensor                     — Analog pH probe equivalent
 *
 * Risk assessment is based on optimal paddy growing ranges:
 *   Temperature: 25-35°C (optimal), >38°C or <20°C (critical)
 *   Humidity: 60-90% (optimal), <50% or >95% (critical)
 *   Soil Moisture: 40-80% (optimal), <30% (drought risk)
 *   pH: 5.5-7.0 (optimal), <5.0 or >7.5 (critical)
 */
class GenerateIoTReadings extends Command
{
    protected $signature   = 'iot:generate {--greenhouse= : Specific greenhouse ID} {--all : Generate for all active greenhouses} {--risk= : Force risk level (low/medium/high/critical)} {--temp= : Custom temperature} {--hum= : Custom humidity} {--soil= : Custom soil moisture} {--ph= : Custom pH} {--light= : Custom light intensity}';
    protected $description = 'Generate simulated IoT sensor readings for paddy greenhouses';

    // Optimal paddy growing ranges (based on MARDI agricultural guidelines)
    private const PADDY_OPTIMAL = [
        'temperature'  => ['min' => 25, 'max' => 35, 'critical_low' => 20, 'critical_high' => 38],
        'humidity'     => ['min' => 60, 'max' => 90, 'critical_low' => 50, 'critical_high' => 95],
        'soil_moisture'=> ['min' => 40, 'max' => 80, 'critical_low' => 30, 'critical_high' => 90],
        'light_intensity' => ['min' => 2000, 'max' => 8000, 'critical_low' => 500, 'critical_high' => 12000],
        'ph_level'     => ['min' => 5.5, 'max' => 7.0, 'critical_low' => 4.5, 'critical_high' => 8.0],
    ];

    public function handle(): int
    {
        $greenhouses = $this->getTargetGreenhouses();

        if ($greenhouses->isEmpty()) {
            $this->warn('No active greenhouses found.');
            return self::FAILURE;
        }

        $this->info("Generating IoT readings for {$greenhouses->count()} greenhouse(s)...");

        foreach ($greenhouses as $greenhouse) {
            $this->generateForGreenhouse($greenhouse);
        }

        $this->info('Done.');
        return self::SUCCESS;
    }

    private function getTargetGreenhouses()
    {
        if ($id = $this->option('greenhouse')) {
            return Greenhouse::where('id', $id)->where('status', 'active')->get();
        }
        return Greenhouse::where('status', 'active')->get();
    }

    private function generateForGreenhouse(Greenhouse $greenhouse): void
    {
        // Check if a specific risk level is being forced (for demo/testing)
        $forcedRisk = $this->option('risk');
        if ($forcedRisk && in_array($forcedRisk, ['low', 'medium', 'high', 'critical'])) {
            $this->generateForcedReading($greenhouse, $forcedRisk);
            return;
        }

        // Check if custom values are provided
        $customTemp = $this->option('temp');
        $customHum = $this->option('hum');
        $customSoil = $this->option('soil');
        $customPh = $this->option('ph');
        $customLight = $this->option('light');
        
        if ($customTemp || $customHum || $customSoil || $customPh || $customLight) {
            $temp  = (float)($customTemp ?: 29.0);
            $hum   = (float)($customHum ?: 72.0);
            $soil  = (float)($customSoil ?: 62.0);
            $ph    = (float)($customPh ?: 6.3);
            $light = (float)($customLight ?: 5000);

            [$riskLevel, $riskDesc] = $this->assessRisk($temp, $hum, $soil, $light, $ph);

            $reading = EnvironmentalReading::create([
                'greenhouse_id'   => $greenhouse->id,
                'temperature'     => round($temp, 1),
                'humidity'        => round($hum, 1),
                'soil_moisture'   => round($soil, 1),
                'light_intensity' => round($light, 0),
                'ph_level'        => round($ph, 2),
                'risk_level'      => $riskLevel,
                'risk_description' => $riskDesc,
                'recorded_at'     => Carbon::now(),
            ]);

            $this->line("  [{$greenhouse->name}] CUSTOM: Temp:{$reading->temperature}C  Hum:{$reading->humidity}%  Soil:{$reading->soil_moisture}%  pH:{$reading->ph_level}  Light:{$reading->light_intensity}lux  Risk:{$riskLevel}");

            if (in_array($riskLevel, ['high', 'critical']) && $greenhouse->owner_id) {
                $this->createEnvironmentalAlert($greenhouse, $reading, $riskLevel, $riskDesc);
            }
            return;
        }

        // Get the last reading to create realistic drift (not pure random)
        $last = EnvironmentalReading::where('greenhouse_id', $greenhouse->id)
            ->latest('recorded_at')->first();

        // Generate readings with slight drift from last values for realism
        $temperature   = $this->drift($last?->temperature ?? 30.0,   2.0, 22.0, 40.0);
        $humidity      = $this->drift($last?->humidity ?? 72.0,       5.0, 45.0, 98.0);
        $soilMoisture  = $this->drift($last?->soil_moisture ?? 60.0,  4.0, 25.0, 95.0);
        $lightIntensity= $this->drift($last?->light_intensity ?? 4000, 500, 200, 13000);
        $phLevel       = $this->drift($last?->ph_level ?? 6.2,        0.3,  4.0,  8.5);

        // Assess risk level based on all sensor values
        [$riskLevel, $riskDescription] = $this->assessRisk(
            $temperature, $humidity, $soilMoisture, $lightIntensity, $phLevel
        );

        $reading = EnvironmentalReading::create([
            'greenhouse_id'  => $greenhouse->id,
            'temperature'    => round($temperature, 1),
            'humidity'       => round($humidity, 1),
            'soil_moisture'  => round($soilMoisture, 1),
            'light_intensity'=> round($lightIntensity, 0),
            'ph_level'       => round($phLevel, 2),
            'risk_level'     => $riskLevel,
            'risk_description' => $riskDescription,
            'recorded_at'    => Carbon::now(),
        ]);

        $this->line("  [{$greenhouse->name}] Temp:{$reading->temperature}°C  Hum:{$reading->humidity}%  Soil:{$reading->soil_moisture}%  pH:{$reading->ph_level}  Risk:{$riskLevel}");

        // Create alert if risk is high or critical
        if (in_array($riskLevel, ['high', 'critical']) && $greenhouse->owner_id) {
            $this->createEnvironmentalAlert($greenhouse, $reading, $riskLevel, $riskDescription);
        }
    }


    /**
     * Generate a reading forced to a specific risk level (for testing/demo)
     */
    private function generateForcedReading(Greenhouse $greenhouse, string $risk): void
    {
        $presets = [
            'low'      => ['temp' => 29.0, 'hum' => 72.0, 'soil' => 62.0, 'light' => 5000, 'ph' => 6.3],
            'medium'   => ['temp' => 36.2, 'hum' => 91.5, 'soil' => 38.0, 'light' => 9500, 'ph' => 5.3],
            'high'     => ['temp' => 37.5, 'hum' => 48.0, 'soil' => 28.0, 'light' => 11500, 'ph' => 7.8],
            'critical' => ['temp' => 39.8, 'hum' => 96.5, 'soil' => 26.0, 'light' => 12500, 'ph' => 4.3],
        ];
        $v = $presets[$risk];
        $temp  = $v['temp']  + (mt_rand(-5,5)/10);
        $hum   = $v['hum']   + (mt_rand(-10,10)/10);
        $soil  = $v['soil']  + (mt_rand(-5,5)/10);
        $light = $v['light'] + mt_rand(-200,200);
        $ph    = $v['ph']    + (mt_rand(-5,5)/100);

        [$riskLevel, $riskDesc] = $this->assessRisk($temp, $hum, $soil, $light, $ph);

        $reading = EnvironmentalReading::create([
            'greenhouse_id'   => $greenhouse->id,
            'temperature'     => round($temp, 1),
            'humidity'        => round($hum, 1),
            'soil_moisture'   => round($soil, 1),
            'light_intensity' => round($light, 0),
            'ph_level'        => round($ph, 2),
            'risk_level'      => $riskLevel,
            'risk_description' => $riskDesc,
            'recorded_at'     => Carbon::now(),
        ]);

        $this->line("  [{$greenhouse->name}] FORCED {$risk}: Temp:{$reading->temperature}C  Hum:{$reading->humidity}%  Soil:{$reading->soil_moisture}%  pH:{$reading->ph_level}  Risk:{$riskLevel}");

        if (in_array($riskLevel, ['high', 'critical']) && $greenhouse->owner_id) {
            $this->createEnvironmentalAlert($greenhouse, $reading, $riskLevel, $riskDesc);
        }
    }

    /**
     * Realistic sensor drift — small random change from last value
     * instead of pure random, to simulate actual IoT sensor behaviour
     */
    private function drift(float $last, float $maxChange, float $min, float $max): float
    {
        $change = (mt_rand(-1000, 1000) / 1000) * $maxChange;
        return max($min, min($max, $last + $change));
    }

    /**
     * Risk assessment engine based on paddy optimal ranges
     * Returns [risk_level, description]
     */
    private function assessRisk(float $temp, float $hum, float $soil, float $light, float $ph): array
    {
        $issues  = [];
        $maxRisk = 'low';

        $escalate = function (string $level) use (&$maxRisk) {
            $order = ['low' => 0, 'medium' => 1, 'high' => 2, 'critical' => 3];
            if ($order[$level] > $order[$maxRisk]) $maxRisk = $level;
        };

        // Temperature checks
        if ($temp >= self::PADDY_OPTIMAL['temperature']['critical_high']) {
            $issues[] = "Critical heat stress ({$temp}°C). Paddy may suffer irreversible damage above 38°C.";
            $escalate('critical');
        } elseif ($temp <= self::PADDY_OPTIMAL['temperature']['critical_low']) {
            $issues[] = "Temperature too low ({$temp}°C). Risk of chilling injury below 20°C.";
            $escalate('high');
        } elseif ($temp > self::PADDY_OPTIMAL['temperature']['max']) {
            $issues[] = "High temperature ({$temp}°C). Monitor closely, optimal range is 25-35°C.";
            $escalate('medium');
        }

        // Humidity checks
        if ($hum >= self::PADDY_OPTIMAL['humidity']['critical_high']) {
            $issues[] = "Extremely high humidity ({$hum}%). High risk of fungal diseases (blast, brown spot).";
            $escalate('critical');
        } elseif ($hum <= self::PADDY_OPTIMAL['humidity']['critical_low']) {
            $issues[] = "Low humidity ({$hum}%). Increases water stress and leaf rolling.";
            $escalate('high');
        } elseif ($hum > self::PADDY_OPTIMAL['humidity']['max']) {
            $issues[] = "Elevated humidity ({$hum}%). Watch for disease development.";
            $escalate('medium');
        }

        // Soil moisture checks
        if ($soil <= self::PADDY_OPTIMAL['soil_moisture']['critical_low']) {
            $issues[] = "Critical drought stress — soil moisture {$soil}%. Immediate irrigation required.";
            $escalate('critical');
        } elseif ($soil >= self::PADDY_OPTIMAL['soil_moisture']['critical_high']) {
            $issues[] = "Waterlogging risk — soil moisture {$soil}%. Check field drainage.";
            $escalate('high');
        } elseif ($soil < self::PADDY_OPTIMAL['soil_moisture']['min']) {
            $issues[] = "Low soil moisture ({$soil}%). Consider irrigation soon.";
            $escalate('medium');
        }

        // pH checks
        if ($ph <= self::PADDY_OPTIMAL['ph_level']['critical_low']) {
            $issues[] = "Soil too acidic (pH {$ph}). Nutrient uptake severely impaired. Apply lime.";
            $escalate('critical');
        } elseif ($ph >= self::PADDY_OPTIMAL['ph_level']['critical_high']) {
            $issues[] = "Soil too alkaline (pH {$ph}). May cause iron/zinc deficiency in paddy.";
            $escalate('high');
        } elseif ($ph < self::PADDY_OPTIMAL['ph_level']['min'] || $ph > self::PADDY_OPTIMAL['ph_level']['max']) {
            $issues[] = "pH slightly out of optimal range ({$ph}). Target pH 5.5-7.0 for paddy.";
            $escalate('medium');
        }

        $description = empty($issues)
            ? 'All environmental parameters are within optimal paddy growing ranges.'
            : implode(' ', $issues);

        return [$maxRisk, $description];
    }

    private function createEnvironmentalAlert(Greenhouse $greenhouse, EnvironmentalReading $reading, string $riskLevel, string $description): void
    {
        // Avoid duplicate alerts within 30 minutes for same greenhouse
        $recentAlert = Alert::where('user_id', $greenhouse->owner_id)
            ->where('greenhouse_id', $greenhouse->id)
            ->where('type', 'environmental')
            ->where('created_at', '>=', Carbon::now()->subMinutes(30))
            ->exists();

        if ($recentAlert) return;

        $severityMap = ['high' => 'warning', 'critical' => 'critical'];

        Alert::create([
            'user_id'           => $greenhouse->owner_id,
            'greenhouse_id'     => $greenhouse->id,
            'diagnosis_id'      => null,
            'type'              => 'environmental',
            'severity'          => $severityMap[$riskLevel] ?? 'warning',
            'title_en'          => "Environmental Alert — {$greenhouse->name}",
            'title_bm'          => "Amaran Persekitaran — {$greenhouse->name}",
            'message_en'        => $description,
            'message_bm'        => "Bacaan sensor persekitaran menunjukkan tahap risiko {$riskLevel}. Sila semak keadaan rumah hijau anda.",
            'recommendation_en' => $this->getRecommendation($reading),
            'recommendation_bm' => "Semak suhu, kelembapan, kelembapan tanah, dan tahap pH. Ambil tindakan pembetulan segera jika perlu.",
            'is_read'           => false,
        ]);
    }

    private function getRecommendation(EnvironmentalReading $r): string
    {
        $recs = [];
        if ($r->temperature > 36) $recs[] = "Increase ventilation or shading to reduce temperature.";
        if ($r->humidity > 92)    $recs[] = "Improve airflow to reduce humidity and prevent fungal disease.";
        if ($r->soil_moisture < 35) $recs[] = "Irrigate immediately to prevent drought stress.";
        if ($r->ph_level < 5.0)   $recs[] = "Apply agricultural lime to raise soil pH.";
        if ($r->ph_level > 7.5)   $recs[] = "Apply sulfur amendment to lower soil pH.";
        return empty($recs) ? "Monitor conditions closely and maintain current management practices." : implode(' ', $recs);
    }
}
