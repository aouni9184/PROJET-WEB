<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Career.php';

class CareerController
{
    public function getAllCareers(string $q = '', string $demand = ''): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM skill s WHERE s.career_id=c.id) AS skill_count FROM career c WHERE 1=1';
        $p = [];
        if ($q !== '')      { $sql .= ' AND (c.title LIKE :a OR c.description LIKE :b)'; $p[':a'] = $p[':b'] = "%$q%"; }
        if ($demand !== '') { $sql .= ' AND c.demand_level=:d'; $p[':d'] = $demand; }
        $stmt = config::getConnexion()->prepare($sql . " ORDER BY FIELD(c.demand_level,'very_high','high','medium','low'), c.title");
        $stmt->execute($p);
        return $stmt->fetchAll();
    }

    public function getCareerById(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM career WHERE id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function getCareerNames(): array
    {
        return config::getConnexion()->query("SELECT title, demand_level FROM career ORDER BY FIELD(demand_level,'very_high','high','medium','low'), title")->fetchAll();
    }

    public function addCareer(Career $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO career (title,description,demand_level) VALUES (?,?,?)');
        $q->execute([$x->getTitle(), $x->getDescription(), $x->getDemandLevel()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateCareer(Career $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE career SET title=?,description=?,demand_level=? WHERE id=?');
        return $q->execute([$x->getTitle(), $x->getDescription(), $x->getDemandLevel(), $id]);
    }

    public function deleteCareer(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM career WHERE id=?');
        return $q->execute([$id]);
    }
}
