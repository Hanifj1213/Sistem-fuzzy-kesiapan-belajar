<?php declare(strict_types=1);

class ApiController
{
    public function __construct(
        private AssessmentRepository $repository,
        private FuzzyService $fuzzyService
    ) {}

    public function health(): void
    {
        jsonResponse([
            'success' => true,
            'message' => 'API Sistem Fuzzy PHP aktif',
        ]);
    }

    public function createAssessment(array $body): void
    {
        $validation = Validation::validateAssessmentInput($body);
        if (!$validation['isValid']) {
            jsonResponse([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validation['errors'],
            ], 400);
        }

        $inputs = [
            'studyHours' => (float) $body['studyHours'],
            'materialUnderstanding' => (float) $body['materialUnderstanding'],
            'sleepQuality' => (float) $body['sleepQuality'],
            'stressLevel' => (float) $body['stressLevel'],
            'masteredMaterial' => (float) $body['masteredMaterial'],
        ];

        $result = $this->fuzzyService->calculateReadiness($inputs);

        $saved = $this->repository->create([
            'name' => trim((string) $body['name']),
            'studyHours' => $inputs['studyHours'],
            'materialUnderstanding' => $inputs['materialUnderstanding'],
            'sleepQuality' => $inputs['sleepQuality'],
            'stressLevel' => $inputs['stressLevel'],
            'masteredMaterial' => $inputs['masteredMaterial'],
            'readinessScore' => $result['readinessScore'],
            'readinessCategory' => $result['readinessCategory'],
            'recommendation' => $result['recommendation'],
            'fuzzyDetails' => json_encode($result['fuzzyDetails'], JSON_UNESCAPED_UNICODE),
        ]);

        jsonResponse([
            'success' => true,
            'message' => 'Assessment berhasil dihitung',
            'data' => [
                'id' => (int) $saved['id'],
                'name' => $saved['name'],
                'inputs' => $inputs,
                'readinessScore' => (float) $saved['readinessScore'],
                'readinessCategory' => $saved['readinessCategory'],
                'recommendation' => $saved['recommendation'],
                'fuzzyDetails' => $result['fuzzyDetails'],
                'createdAt' => $saved['createdAt'],
            ],
        ], 201);
    }

    public function getAllAssessments(): void
    {
        $items = $this->repository->findAll();

        $mapped = array_map(function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'studyHours' => (float) $row['studyHours'],
                'materialUnderstanding' => (float) $row['materialUnderstanding'],
                'sleepQuality' => (float) $row['sleepQuality'],
                'stressLevel' => (float) $row['stressLevel'],
                'masteredMaterial' => (float) $row['masteredMaterial'],
                'readinessScore' => (float) $row['readinessScore'],
                'readinessCategory' => $row['readinessCategory'],
                'recommendation' => $row['recommendation'],
                'createdAt' => $row['createdAt'],
            ];
        }, $items);

        jsonResponse([
            'success' => true,
            'message' => 'Data assessment berhasil diambil',
            'data' => $mapped,
        ]);
    }

    public function getAssessmentById(int $id): void
    {
        if ($id <= 0) {
            jsonResponse([
                'success' => false,
                'message' => 'id harus berupa bilangan bulat positif',
            ], 400);
        }

        $row = $this->repository->findById($id);
        if ($row === null) {
            jsonResponse([
                'success' => false,
                'message' => 'Assessment tidak ditemukan',
            ], 404);
        }

        $fuzzyDetails = null;
        if (!empty($row['fuzzyDetails'])) {
            $decoded = json_decode($row['fuzzyDetails'], true);
            if (is_array($decoded)) {
                $fuzzyDetails = $decoded;
            }
        }

        jsonResponse([
            'success' => true,
            'message' => 'Detail assessment berhasil diambil',
            'data' => [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'studyHours' => (float) $row['studyHours'],
                'materialUnderstanding' => (float) $row['materialUnderstanding'],
                'sleepQuality' => (float) $row['sleepQuality'],
                'stressLevel' => (float) $row['stressLevel'],
                'masteredMaterial' => (float) $row['masteredMaterial'],
                'readinessScore' => (float) $row['readinessScore'],
                'readinessCategory' => $row['readinessCategory'],
                'recommendation' => $row['recommendation'],
                'fuzzyDetails' => $fuzzyDetails,
                'createdAt' => $row['createdAt'],
            ],
        ]);
    }

    public function deleteAssessment(int $id): void
    {
        if ($id <= 0) {
            jsonResponse([
                'success' => false,
                'message' => 'id harus berupa bilangan bulat positif',
            ], 400);
        }

        $row = $this->repository->findById($id);
        if ($row === null) {
            jsonResponse([
                'success' => false,
                'message' => 'Assessment tidak ditemukan',
            ], 404);
        }

        $this->repository->deleteById($id);
        jsonResponse([
            'success' => true,
            'message' => 'Assessment berhasil dihapus',
        ]);
    }
}
