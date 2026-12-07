<?php
class Campaign
{
    public const STATUSES = ['open', 'closed'];

    private int $id = 0;
    private string $title;
    private string $description;
    private float $budget;
    private string $status;
    private int $brandId;

    public function __construct(string $title, string $description, float $budget, int $brandId, string $status = 'open')
    {
        $this->title = $title;
        $this->description = $description;
        $this->budget = $budget;
        $this->brandId = $brandId;
        $this->status = $status;
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getBudget(): float { return $this->budget; }
    public function getStatus(): string { return $this->status; }
    public function getBrandId(): int { return $this->brandId; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setBudget(float $budget): void { $this->budget = $budget; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setBrandId(int $brandId): void { $this->brandId = $brandId; }
}
