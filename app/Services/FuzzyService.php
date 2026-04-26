<?php declare(strict_types=1);

class FuzzyService
{
    private array $inputMembershipConfig = [
        'studyHours' => [
            'sedikit' => ['type' => 'trapezoid', 'params' => [0, 0, 1.5, 3]],
            'sedang' => ['type' => 'triangle', 'params' => [2, 4, 6]],
            'banyak' => ['type' => 'trapezoid', 'params' => [5, 6.5, 8, 8]],
        ],
        'materialUnderstanding' => [
            'rendah' => ['type' => 'trapezoid', 'params' => [0, 0, 30, 45]],
            'cukup' => ['type' => 'triangle', 'params' => [35, 55, 75]],
            'tinggi' => ['type' => 'trapezoid', 'params' => [65, 80, 100, 100]],
        ],
        'sleepQuality' => [
            'buruk' => ['type' => 'trapezoid', 'params' => [0, 0, 30, 45]],
            'cukup' => ['type' => 'triangle', 'params' => [35, 55, 75]],
            'baik' => ['type' => 'trapezoid', 'params' => [65, 80, 100, 100]],
        ],
        'stressLevel' => [
            'rendah' => ['type' => 'trapezoid', 'params' => [0, 0, 25, 40]],
            'sedang' => ['type' => 'triangle', 'params' => [30, 50, 70]],
            'tinggi' => ['type' => 'trapezoid', 'params' => [60, 75, 100, 100]],
        ],
        'masteredMaterial' => [
            'sedikit' => ['type' => 'trapezoid', 'params' => [0, 0, 30, 45]],
            'sebagian' => ['type' => 'triangle', 'params' => [35, 55, 75]],
            'banyak' => ['type' => 'trapezoid', 'params' => [65, 80, 100, 100]],
        ],
    ];

    private array $outputMembershipConfig = [
        'tidakSiap' => ['type' => 'trapezoid', 'params' => [0, 0, 25, 40]],
        'cukupSiap' => ['type' => 'triangle', 'params' => [30, 50, 65]],
        'siap' => ['type' => 'triangle', 'params' => [55, 70, 85]],
        'sangatSiap' => ['type' => 'trapezoid', 'params' => [75, 90, 100, 100]],
    ];

    private array $fuzzyRules = [
        ['id' => 1, 'conditions' => [['studyHours', 'sedikit'], ['materialUnderstanding', 'rendah'], ['sleepQuality', 'buruk'], ['stressLevel', 'tinggi'], ['masteredMaterial', 'sedikit']], 'output' => 'tidakSiap'],
        ['id' => 2, 'conditions' => [['studyHours', 'sedikit'], ['materialUnderstanding', 'rendah'], ['stressLevel', 'sedang']], 'output' => 'tidakSiap'],
        ['id' => 3, 'conditions' => [['studyHours', 'sedikit'], ['masteredMaterial', 'sedikit']], 'output' => 'tidakSiap'],
        ['id' => 4, 'conditions' => [['sleepQuality', 'buruk'], ['stressLevel', 'tinggi']], 'output' => 'tidakSiap'],
        ['id' => 5, 'conditions' => [['materialUnderstanding', 'cukup'], ['studyHours', 'sedang'], ['masteredMaterial', 'sebagian']], 'output' => 'cukupSiap'],
        ['id' => 6, 'conditions' => [['studyHours', 'sedang'], ['sleepQuality', 'cukup'], ['stressLevel', 'sedang']], 'output' => 'cukupSiap'],
        ['id' => 7, 'conditions' => [['materialUnderstanding', 'cukup'], ['masteredMaterial', 'sebagian'], ['stressLevel', 'rendah']], 'output' => 'cukupSiap'],
        ['id' => 8, 'conditions' => [['studyHours', 'banyak'], ['materialUnderstanding', 'cukup'], ['masteredMaterial', 'sebagian']], 'output' => 'siap'],
        ['id' => 9, 'conditions' => [['studyHours', 'sedang'], ['materialUnderstanding', 'tinggi'], ['masteredMaterial', 'banyak']], 'output' => 'siap'],
        ['id' => 10, 'conditions' => [['sleepQuality', 'baik'], ['stressLevel', 'rendah'], ['materialUnderstanding', 'cukup']], 'output' => 'siap'],
        ['id' => 11, 'conditions' => [['studyHours', 'banyak'], ['materialUnderstanding', 'tinggi'], ['sleepQuality', 'baik'], ['stressLevel', 'rendah'], ['masteredMaterial', 'banyak']], 'output' => 'sangatSiap'],
        ['id' => 12, 'conditions' => [['materialUnderstanding', 'tinggi'], ['masteredMaterial', 'banyak'], ['stressLevel', 'rendah']], 'output' => 'sangatSiap'],
        ['id' => 13, 'conditions' => [['studyHours', 'banyak'], ['sleepQuality', 'baik'], ['masteredMaterial', 'banyak']], 'output' => 'sangatSiap'],
        ['id' => 14, 'conditions' => [['materialUnderstanding', 'tinggi'], ['sleepQuality', 'buruk'], ['stressLevel', 'tinggi']], 'output' => 'cukupSiap'],
        ['id' => 15, 'conditions' => [['studyHours', 'sedang'], ['materialUnderstanding', 'rendah'], ['masteredMaterial', 'sedikit']], 'output' => 'tidakSiap'],
        ['id' => 16, 'conditions' => [['studyHours', 'banyak'], ['stressLevel', 'tinggi'], ['sleepQuality', 'buruk']], 'output' => 'cukupSiap'],
        ['id' => 17, 'conditions' => [['studyHours', 'sedikit'], ['materialUnderstanding', 'tinggi'], ['masteredMaterial', 'banyak']], 'output' => 'siap'],
        ['id' => 18, 'conditions' => [['studyHours', 'sedang'], ['materialUnderstanding', 'cukup'], ['sleepQuality', 'baik'], ['stressLevel', 'rendah']], 'output' => 'siap'],
    ];

    public function calculateReadiness(array $inputs): array
    {
        $memberships = $this->fuzzify($inputs);
        $activeRules = $this->infer($memberships);
        $aggregationResult = $this->aggregateAndDefuzzify($activeRules);
        $classificationResult = $this->classifyReadiness($aggregationResult['score']);

        $readinessScore = $aggregationResult['score'];
        $readinessCategory = $classificationResult['readinessCategory'];
        $recommendation = $this->buildRecommendation($readinessCategory);

        return [
            'readinessScore' => $readinessScore,
            'readinessCategory' => $readinessCategory,
            'recommendation' => $recommendation,
            'fuzzyDetails' => [
                'inputMemberships' => $memberships,
                'activeRules' => $activeRules,
                'aggregation' => [
                    'operator' => 'MAX',
                    'maxStrengthPerConsequent' => $aggregationResult['maxStrengthPerConsequent'],
                ],
                'defuzzification' => array_merge($aggregationResult['defuzzification'], [
                    'readinessScore' => $readinessScore,
                ]),
                'outputMembershipsAtScore' => $classificationResult['outputMembershipsAtScore'],
            ],
        ];
    }

    private function trapezoid(float $x, array $p): float
    {
        [$a, $b, $c, $d] = $p;

        if ($x < $a || $x > $d) {
            return 0.0;
        }
        if ($x >= $b && $x <= $c) {
            return 1.0;
        }
        if ($x >= $a && $x < $b) {
            if ($b == $a) {
                return 1.0;
            }
            return ($x - $a) / ($b - $a);
        }
        if ($x > $c && $x <= $d) {
            if ($d == $c) {
                return 1.0;
            }
            return ($d - $x) / ($d - $c);
        }
        return 0.0;
    }

    private function triangle(float $x, array $p): float
    {
        [$a, $b, $c] = $p;

        if ($x <= $a || $x >= $c) {
            return 0.0;
        }
        if ($x == $b) {
            return 1.0;
        }
        if ($x > $a && $x < $b) {
            return ($x - $a) / ($b - $a);
        }
        if ($x > $b && $x < $c) {
            return ($c - $x) / ($c - $b);
        }
        return 0.0;
    }

    private function evaluateMembership(string $type, float $x, array $params): float
    {
        return $type === 'triangle' ? $this->triangle($x, $params) : $this->trapezoid($x, $params);
    }

    private function fuzzify(array $inputs): array
    {
        $memberships = [];
        foreach ($this->inputMembershipConfig as $variable => $terms) {
            $memberships[$variable] = [];
            foreach ($terms as $term => $config) {
                $raw = $this->evaluateMembership($config['type'], (float) $inputs[$variable], $config['params']);
                $memberships[$variable][$term] = round($raw, 4);
            }
        }
        return $memberships;
    }

    private function infer(array $memberships): array
    {
        $activeRules = [];

        foreach ($this->fuzzyRules as $rule) {
            $strengths = [];
            foreach ($rule['conditions'] as $condition) {
                [$variable, $term] = $condition;
                $strengths[] = $memberships[$variable][$term] ?? 0;
            }

            $firingStrength = min($strengths);
            if ($firingStrength > 0) {
                $antecedents = [];
                foreach ($rule['conditions'] as $condition) {
                    $antecedents[] = ['variable' => $condition[0], 'term' => $condition[1]];
                }

                $activeRules[] = [
                    'ruleId' => $rule['id'],
                    'antecedents' => $antecedents,
                    'consequent' => $rule['output'],
                    'firingStrength' => round((float) $firingStrength, 4),
                ];
            }
        }

        return $activeRules;
    }

    private function outputMembership(string $term, float $z): float
    {
        $config = $this->outputMembershipConfig[$term];
        return $this->evaluateMembership($config['type'], $z, $config['params']);
    }

    private function aggregateAndDefuzzify(array $activeRules): array
    {
        $step = 1;
        $zMin = 0;
        $zMax = 100;

        $numerator = 0.0;
        $denominator = 0.0;

        $maxStrengthPerConsequent = [
            'tidakSiap' => 0.0,
            'cukupSiap' => 0.0,
            'siap' => 0.0,
            'sangatSiap' => 0.0,
        ];

        foreach ($activeRules as $rule) {
            $key = $rule['consequent'];
            if ($rule['firingStrength'] > $maxStrengthPerConsequent[$key]) {
                $maxStrengthPerConsequent[$key] = $rule['firingStrength'];
            }
        }

        for ($z = $zMin; $z <= $zMax; $z += $step) {
            $aggregated = 0.0;
            foreach ($activeRules as $rule) {
                $clipped = min($rule['firingStrength'], $this->outputMembership($rule['consequent'], (float) $z));
                $aggregated = max($aggregated, $clipped);
            }
            $numerator += $z * $aggregated;
            $denominator += $aggregated;
        }

        $centroid = $denominator == 0.0 ? 0.0 : $numerator / $denominator;

        return [
            'score' => round($centroid, 2),
            'defuzzification' => [
                'method' => 'centroid',
                'step' => $step,
                'numerator' => round($numerator, 4),
                'denominator' => round($denominator, 4),
            ],
            'maxStrengthPerConsequent' => $maxStrengthPerConsequent,
        ];
    }

    private function classifyReadiness(float $score): array
    {
        $outputMembershipsAtScore = [
            'tidakSiap' => $this->outputMembership('tidakSiap', $score),
            'cukupSiap' => $this->outputMembership('cukupSiap', $score),
            'siap' => $this->outputMembership('siap', $score),
            'sangatSiap' => $this->outputMembership('sangatSiap', $score),
        ];

        $categoryMap = [
            'tidakSiap' => 'Tidak Siap',
            'cukupSiap' => 'Cukup Siap',
            'siap' => 'Siap',
            'sangatSiap' => 'Sangat Siap',
        ];

        $bestKey = 'tidakSiap';
        $bestValue = -1.0;
        foreach ($outputMembershipsAtScore as $key => $value) {
            if ($value > $bestValue) {
                $bestValue = $value;
                $bestKey = $key;
            }
        }

        $roundedMemberships = [];
        foreach ($outputMembershipsAtScore as $k => $v) {
            $roundedMemberships[$k] = round($v, 4);
        }

        return [
            'readinessCategory' => $categoryMap[$bestKey],
            'outputMembershipsAtScore' => $roundedMemberships,
        ];
    }

    private function buildRecommendation(string $readinessCategory): string
    {
        return match ($readinessCategory) {
            'Tidak Siap' => 'Buat jadwal belajar ulang, fokus pada materi dasar, tidur cukup, dan kurangi sumber stres.',
            'Cukup Siap' => 'Perkuat materi yang belum dikuasai, tambah latihan soal, dan evaluasi kesalahan secara rutin.',
            'Siap' => 'Lakukan review ringan, rutin latihan soal, dan jaga kondisi tubuh agar tetap prima.',
            'Sangat Siap' => 'Pertahankan pola belajar yang sudah baik dan lakukan simulasi ujian untuk menjaga performa.',
            default => 'Lanjutkan evaluasi belajar secara berkala agar kesiapan tetap terpantau.',
        };
    }
}
