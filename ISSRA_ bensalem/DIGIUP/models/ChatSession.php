<?php
class ChatSession
{
    private int $id = 0;
    private int $userId;
    private string $title;

    public function __construct(int $userId, string $title = 'Nouvelle conversation')
    {
        $this->userId = $userId;
        $this->title = $title;
    }

    public function getId(): int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getTitle(): string { return $this->title; }

    public function setId(int $id): void { $this->id = $id; }
    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setTitle(string $title): void { $this->title = $title; }
}
