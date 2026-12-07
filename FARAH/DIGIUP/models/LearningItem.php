<?php
class LearningItem
{
    public const COURSE_LEVELS = ['beginner', 'intermediate', 'advanced'];
    public const CHALLENGE_DIFFICULTIES = ['easy', 'medium', 'hard'];

    private int $id = 0;
    private string $itemType;
    private string $title;
    private string $description;
    private string $level;
    private int $durationHours;
    private int $xpPoints;
    private int $skillId;

    public function __construct(string $itemType, string $title, string $description, string $level, int $durationHours, int $xpPoints, int $skillId)
    {
        $this->itemType = $itemType;
        $this->title = $title;
        $this->description = $description;
        $this->level = $level;
        $this->durationHours = $durationHours;
        $this->xpPoints = $xpPoints;
        $this->skillId = $skillId;
    }

    public function getId(): int { return $this->id; }
    public function getItemType(): string { return $this->itemType; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getLevel(): string { return $this->level; }
    public function getDurationHours(): int { return $this->durationHours; }
    public function getXpPoints(): int { return $this->xpPoints; }
    public function getSkillId(): int { return $this->skillId; }

    public function setId(int $id): void { $this->id = $id; }
    public function setItemType(string $itemType): void { $this->itemType = $itemType; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setLevel(string $level): void { $this->level = $level; }
    public function setDurationHours(int $durationHours): void { $this->durationHours = $durationHours; }
    public function setXpPoints(int $xpPoints): void { $this->xpPoints = $xpPoints; }
    public function setSkillId(int $skillId): void { $this->skillId = $skillId; }
}
