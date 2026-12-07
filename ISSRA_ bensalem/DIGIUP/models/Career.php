<?php
class Career
{
    public const DEMAND_LEVELS = ['low', 'medium', 'high', 'very_high'];

    private int $id = 0;
    private string $title;
    private string $description;
    private string $demandLevel;

    public function __construct(string $title, string $description, string $demandLevel = 'medium')
    {
        $this->title = $title;
        $this->description = $description;
        $this->demandLevel = $demandLevel;
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getDemandLevel(): string { return $this->demandLevel; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setDemandLevel(string $demandLevel): void { $this->demandLevel = $demandLevel; }
}
