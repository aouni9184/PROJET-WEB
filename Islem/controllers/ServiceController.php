<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Service.php';

class ServiceController
{
    public function getAllServices(string $q = '', string $cat = ''): array
    {
        $sql = 'SELECT s.*, u.name AS freelancer_name FROM service s JOIN user u ON u.id=s.freelancer_id WHERE 1=1';
        $p = [];
        if ($q !== '') {
            $sql .= ' AND (s.title LIKE :q1 OR s.description LIKE :q2)';
            $p[':q1'] = $p[':q2'] = "%$q%";
        }
        if ($cat !== '') {
            $sql .= ' AND s.category = :cat';
            $p[':cat'] = $cat;
        }
        $stmt = config::getConnexion()->prepare($sql . ' ORDER BY s.created_at DESC, s.id DESC');
        $stmt->execute($p);
        return $stmt->fetchAll();
    }

    public function getServiceById(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT s.*, u.name AS freelancer_name FROM service s JOIN user u ON u.id=s.freelancer_id WHERE s.id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function getCategories(): array
    {
        return array_column(config::getConnexion()->query('SELECT DISTINCT category FROM service ORDER BY category')->fetchAll(), 'category');
    }

    public function addService(Service $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO service (title,description,price,category,freelancer_id) VALUES (?,?,?,?,?)');
        $q->execute([$x->getTitle(), $x->getDescription(), $x->getPrice(), $x->getCategory(), $x->getFreelancerId()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateService(Service $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE service SET title=?,description=?,price=?,category=? WHERE id=?');
        return $q->execute([$x->getTitle(), $x->getDescription(), $x->getPrice(), $x->getCategory(), $id]);
    }

    public function deleteService(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM service WHERE id=?');
        return $q->execute([$id]);
    }

    public function countServices(?int $fid = null): int
    {
        if ($fid) {
            $q = config::getConnexion()->prepare('SELECT COUNT(*) FROM service WHERE freelancer_id=?');
            $q->execute([$fid]);
            return (int)$q->fetchColumn();
        }
        return (int)config::getConnexion()->query('SELECT COUNT(*) FROM service')->fetchColumn();
    }
}
