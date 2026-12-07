<?php
class Collaboration
{
    public const STATUSES = ['pending', 'accepted', 'rejected', 'completed'];
    public const PAYMENTS = ['unpaid', 'paid'];

    private int $id = 0;
    private int $campaignId;
    private int $creatorId;
    private string $proposal;
    private float $price;
    private string $status;
    private string $paymentStatus;

    public function __construct(int $campaignId, int $creatorId, string $proposal, float $price, string $status = 'pending', string $paymentStatus = 'unpaid')
    {
        $this->campaignId = $campaignId;
        $this->creatorId = $creatorId;
        $this->proposal = $proposal;
        $this->price = $price;
        $this->status = $status;
        $this->paymentStatus = $paymentStatus;
    }

    public function getId(): int { return $this->id; }
    public function getCampaignId(): int { return $this->campaignId; }
    public function getCreatorId(): int { return $this->creatorId; }
    public function getProposal(): string { return $this->proposal; }
    public function getPrice(): float { return $this->price; }
    public function getStatus(): string { return $this->status; }
    public function getPaymentStatus(): string { return $this->paymentStatus; }

    public function setId(int $id): void { $this->id = $id; }
    public function setCampaignId(int $campaignId): void { $this->campaignId = $campaignId; }
    public function setCreatorId(int $creatorId): void { $this->creatorId = $creatorId; }
    public function setProposal(string $proposal): void { $this->proposal = $proposal; }
    public function setPrice(float $price): void { $this->price = $price; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setPaymentStatus(string $paymentStatus): void { $this->paymentStatus = $paymentStatus; }
}
