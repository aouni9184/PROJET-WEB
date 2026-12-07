<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Skill.php';

class SkillController
{
    public function getAllSkills(int $careerId = 0): array
    {
        $sql = 'SELECT s.*, c.title AS career_title FROM skill s LEFT JOIN career c ON c.id=s.career_id';
        if ($careerId > 0) {
            $q = config::getConnexion()->prepare($sql . ' WHERE s.career_id=? ORDER BY s.name');
            $q->execute([$careerId]);
            return $q->fetchAll();
        }
        return config::getConnexion()->query($sql . ' ORDER BY s.name')->fetchAll();
    }

    public function getByCareer(int $careerId): array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM skill WHERE career_id=? ORDER BY name');
        $q->execute([$careerId]);
        return $q->fetchAll();
    }

    public function getSkillById(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM skill WHERE id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function addSkill(Skill $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO skill (name,description,career_id) VALUES (?,?,?)');
        $q->execute([$x->getName(), $x->getDescription(), $x->getCareerId()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateSkill(Skill $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE skill SET name=?,description=?,career_id=? WHERE id=?');
        return $q->execute([$x->getName(), $x->getDescription(), $x->getCareerId(), $id]);
    }

    public function deleteSkill(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM skill WHERE id=?');
        return $q->execute([$id]);
    }
}
