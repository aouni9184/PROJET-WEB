<?php
class Project
{
    public const STATUSES = ['open', 'in_progress', 'completed', 'cancelled'];

    private int $id = 0;
    private string $title;
    private string $description;
    private float $budgetMin;
    private float $budgetMax;
    private string $status;
    private int $clientId;
    private ?int $freelancerId;

    public function __construct(string $title, string $description, float $budgetMin, float $budgetMax, int $clientId, string $status = 'open', ?int $freelancerId = null)
    {
        $this->title = $title;
        $this->description = $description;
        $this->budgetMin = $budgetMin;
        $this->budgetMax = $budgetMax;
        $this->clientId = $clientId;
        $this->status = $status;
        $this->freelancerId = $freelancerId;
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getBudgetMin(): float { return $this->budgetMin; }
    public function getBudgetMax(): float { return $this->budgetMax; }
    public function getStatus(): string { return $this->status; }
    public function getClientId(): int { return $this->clientId; }
    public function getFreelancerId(): ?int { return $this->freelancerId; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setBudgetMin(float $budgetMin): void { $this->budgetMin = $budgetMin; }
    public function setBudgetMax(float $budgetMax): void { $this->budgetMax = $budgetMax; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setClientId(int $clientId): void { $this->clientId = $clientId; }
    public function setFreelancerId(?int $freelancerId): void { $this->freelancerId = $freelancerId; }
}
