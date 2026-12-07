<?php
class Service
{
    private int $id = 0;
    private string $title;
    private string $description;
    private float $price;
    private string $category;
    private int $freelancerId;

    public function __construct(string $title, string $description, float $price, string $category, int $freelancerId)
    {
        $this->title = $title;
        $this->description = $description;
        $this->price = $price;
        $this->category = $category;
        $this->freelancerId = $freelancerId;
    }

    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPrice(): float { return $this->price; }
    public function getCategory(): string { return $this->category; }
    public function getFreelancerId(): int { return $this->freelancerId; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setPrice(float $price): void { $this->price = $price; }
    public function setCategory(string $category): void { $this->category = $category; }
    public function setFreelancerId(int $freelancerId): void { $this->freelancerId = $freelancerId; }
}
