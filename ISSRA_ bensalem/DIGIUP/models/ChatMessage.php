<?php
class ChatMessage
{
    public const SENDERS = ['user', 'bot'];

    private int $id = 0;
    private int $sessionId;
    private string $sender;
    private string $content;

    public function __construct(int $sessionId, string $sender, string $content)
    {
        $this->sessionId = $sessionId;
        $this->sender = $sender;
        $this->content = $content;
    }

    public function getId(): int { return $this->id; }
    public function getSessionId(): int { return $this->sessionId; }
    public function getSender(): string { return $this->sender; }
    public function getContent(): string { return $this->content; }

    public function setId(int $id): void { $this->id = $id; }
    public function setSessionId(int $sessionId): void { $this->sessionId = $sessionId; }
    public function setSender(string $sender): void { $this->sender = $sender; }
    public function setContent(string $content): void { $this->content = $content; }
}
