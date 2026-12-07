<?php
class User
{
    public const ROLES = ['admin', 'freelancer', 'client', 'creator'];
    public const STATUSES = ['active', 'inactive', 'banned'];

    private int $id = 0;
    private string $name;
    private string $email;
    private string $passwordHash;
    private string $role;
    private string $status;

    public function __construct(string $name, string $email, string $passwordHash = '', string $role = 'client', string $status = 'active')
    {
        $this->name = $name;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->status = $status;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getPasswordHash(): string { return $this->passwordHash; }
    public function getRole(): string { return $this->role; }
    public function getStatus(): string { return $this->status; }

    public function setId(int $id): void { $this->id = $id; }
    public function setName(string $name): void { $this->name = $name; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setPasswordHash(string $passwordHash): void { $this->passwordHash = $passwordHash; }
    public function setRole(string $role): void { $this->role = $role; }
    public function setStatus(string $status): void { $this->status = $status; }
}
