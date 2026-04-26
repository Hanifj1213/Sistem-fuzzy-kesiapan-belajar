<?php declare(strict_types=1);

class AssessmentRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function create(array $data): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO assessments (name, studyHours, materialUnderstanding, sleepQuality, stressLevel, masteredMaterial, readinessScore, readinessCategory, recommendation, fuzzyDetails, createdAt)
             VALUES (:name, :studyHours, :materialUnderstanding, :sleepQuality, :stressLevel, :masteredMaterial, :readinessScore, :readinessCategory, :recommendation, :fuzzyDetails, :createdAt)'
        );

        $stmt->execute([
            ':name' => $data['name'],
            ':studyHours' => $data['studyHours'],
            ':materialUnderstanding' => $data['materialUnderstanding'],
            ':sleepQuality' => $data['sleepQuality'],
            ':stressLevel' => $data['stressLevel'],
            ':masteredMaterial' => $data['masteredMaterial'],
            ':readinessScore' => $data['readinessScore'],
            ':readinessCategory' => $data['readinessCategory'],
            ':recommendation' => $data['recommendation'],
            ':fuzzyDetails' => $data['fuzzyDetails'],
            ':createdAt' => date('Y-m-d H:i:s'),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        return $this->findById($id);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM assessments ORDER BY datetime(createdAt) DESC');
        return $stmt->fetchAll() ?: [];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM assessments WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function deleteById(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM assessments WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
