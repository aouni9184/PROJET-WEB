<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/User.php';

class UserController
{
    public function getAllUsers(): array
    {
        return config::getConnexion()->query('SELECT id,name,email,role,status,created_at FROM user ORDER BY created_at DESC, id DESC')->fetchAll();
    }

    public function getUserById(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT id,name,email,role,status,created_at FROM user WHERE id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM user WHERE email=?');
        $q->execute([$email]);
        return $q->fetch() ?: null;
    }

    public function emailExists(string $email, int $exceptId = 0): bool
    {
        $q = config::getConnexion()->prepare('SELECT COUNT(*) FROM user WHERE email=? AND id<>?');
        $q->execute([$email, $exceptId]);
        return (bool)$q->fetchColumn();
    }

    public function addUser(User $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO user (name,email,password_hash,role,status) VALUES (?,?,?,?,?)');
        $q->execute([$x->getName(), $x->getEmail(), $x->getPasswordHash(), $x->getRole(), $x->getStatus()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateUser(User $x, int $id): bool
    {
        if ($x->getPasswordHash() !== '') {
            $q = config::getConnexion()->prepare('UPDATE user SET name=?,email=?,role=?,status=?,password_hash=? WHERE id=?');
            return $q->execute([$x->getName(), $x->getEmail(), $x->getRole(), $x->getStatus(), $x->getPasswordHash(), $id]);
        }
        $q = config::getConnexion()->prepare('UPDATE user SET name=?,email=?,role=?,status=? WHERE id=?');
        return $q->execute([$x->getName(), $x->getEmail(), $x->getRole(), $x->getStatus(), $id]);
    }

    public function updateProfile(int $id, string $name, string $email, ?string $password = null): bool
    {
        if ($password !== null && $password !== '') {
            $q = config::getConnexion()->prepare('UPDATE user SET name=?,email=?,password_hash=? WHERE id=?');
            return $q->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $id]);
        }
        $q = config::getConnexion()->prepare('UPDATE user SET name=?,email=? WHERE id=?');
        return $q->execute([$name, $email, $id]);
    }

    public function setRole(int $id, string $role): bool
    {
        $q = config::getConnexion()->prepare('UPDATE user SET role=? WHERE id=?');
        return $q->execute([$role, $id]);
    }

    public function setStatus(int $id, string $status): bool
    {
        $q = config::getConnexion()->prepare('UPDATE user SET status=? WHERE id=?');
        return $q->execute([$status, $id]);
    }

    public function deleteUser(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM user WHERE id=?');
        return $q->execute([$id]);
    }

    public function countUsers(): int
    {
        return (int)config::getConnexion()->query('SELECT COUNT(*) FROM user')->fetchColumn();
    }

    public function getRoleDistribution(): array
    {
        return config::getConnexion()->query('SELECT role, COUNT(*) AS total FROM user GROUP BY role ORDER BY total DESC')->fetchAll();
    }
}
