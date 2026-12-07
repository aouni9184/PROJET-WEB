<?php
class Message
{
    private int $id = 0;
    private int $senderId;
    private int $receiverId;
    private ?int $projectId;
    private string $type;
    private string $content;
    private bool $isRead;

    public function __construct(int $senderId, int $receiverId, string $content, ?int $projectId = null, string $type = 'message', bool $isRead = false)
    {
        $this->senderId = $senderId;
        $this->receiverId = $receiverId;
        $this->content = $content;
        $this->projectId = $projectId;
        $this->type = $type;
        $this->isRead = $isRead;
    }

    public function getId(): int { return $this->id; }
    public function getSenderId(): int { return $this->senderId; }
    public function getReceiverId(): int { return $this->receiverId; }
    public function getProjectId(): ?int { return $this->projectId; }
    public function getType(): string { return $this->type; }
    public function getContent(): string { return $this->content; }
    public function isRead(): bool { return $this->isRead; }

    public function setId(int $id): void { $this->id = $id; }
    public function setSenderId(int $senderId): void { $this->senderId = $senderId; }
    public function setReceiverId(int $receiverId): void { $this->receiverId = $receiverId; }
    public function setProjectId(?int $projectId): void { $this->projectId = $projectId; }
    public function setType(string $type): void { $this->type = $type; }
    public function setContent(string $content): void { $this->content = $content; }
    public function setIsRead(bool $isRead): void { $this->isRead = $isRead; }
}
