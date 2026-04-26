<?php declare(strict_types=1);

class Validation
{
    public static function validateAssessmentInput(array $payload): array
    {
        $errors = [];

        $ranges = [
            'studyHours' => ['min' => 0, 'max' => 8],
            'materialUnderstanding' => ['min' => 0, 'max' => 100],
            'sleepQuality' => ['min' => 0, 'max' => 100],
            'stressLevel' => ['min' => 0, 'max' => 100],
            'masteredMaterial' => ['min' => 0, 'max' => 100],
        ];

        $requiredFields = ['name', 'studyHours', 'materialUnderstanding', 'sleepQuality', 'stressLevel', 'masteredMaterial'];

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $payload) || $payload[$field] === null || $payload[$field] === '') {
                $errors[] = $field . ' wajib diisi';
            }
        }

        if (isset($payload['name']) && (trim((string) $payload['name']) === '')) {
            $errors[] = 'name harus berupa teks dan tidak boleh kosong';
        }

        foreach ($ranges as $field => $range) {
            if (!isset($payload[$field]) && !array_key_exists($field, $payload)) {
                continue;
            }

            if ($payload[$field] === '' || $payload[$field] === null) {
                continue;
            }

            if (!is_numeric($payload[$field])) {
                $errors[] = $field . ' harus berupa angka valid';
                continue;
            }

            $value = (float) $payload[$field];
            if ($value < $range['min'] || $value > $range['max']) {
                $errors[] = $field . ' harus di antara ' . $range['min'] . ' dan ' . $range['max'];
            }
        }

        return [
            'isValid' => count($errors) === 0,
            'errors' => $errors,
        ];
    }
}
