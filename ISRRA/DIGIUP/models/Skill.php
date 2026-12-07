<?php
class Skill
{
    private int $id = 0;
    private string $name;
    private string $description;
    private ?int $careerId;

    public function __construct(string $name, string $description = '', ?int $careerId = null)
    {
        $this->name = $name;
        $this->description = $description;
        $this->careerId = $careerId;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getCareerId(): ?int { return $this->careerId; }

    public function setId(int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = $name; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setCareerId(?int $careerId): void { $this->careerId = $careerId; }
}
