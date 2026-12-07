<?php
class LearningProgress
{
    private int $userId;
    private int $learningItemId;
    private string $status;

    public function __construct(int $userId, int $learningItemId, string $status = 'enrolled')
    {
        $this->userId = $userId;
        $this->learningItemId = $learningItemId;
        $this->status = $status;
    }

    public function getUserId(): int { return $this->userId; }
    public function getLearningItemId(): int { return $this->learningItemId; }
    public function getStatus(): string { return $this->status; }

    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setLearningItemId(int $learningItemId): void { $this->learningItemId = $learningItemId; }
    public function setStatus(string $status): void { $this->status = $status; }
}
