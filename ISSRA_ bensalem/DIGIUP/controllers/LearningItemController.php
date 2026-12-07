<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/LearningItem.php';

class LearningItemController
{
    public function getAllCourses(string $level = ''): array
    {
        $sql = "SELECT l.*, s.name AS skill_name FROM learning_item l JOIN skill s ON s.id=l.skill_id WHERE l.item_type='course'";
        if ($level !== '') {
            $q = config::getConnexion()->prepare($sql . ' AND l.level=? ORDER BY l.title');
            $q->execute([$level]);
            return $q->fetchAll();
        }
        return config::getConnexion()->query($sql . " ORDER BY FIELD(l.level,'beginner','intermediate','advanced'), l.title")->fetchAll();
    }

    public function getAllChallenges(string $difficulty = ''): array
    {
        $sql = "SELECT l.*, l.level AS difficulty, s.name AS skill_name FROM learning_item l JOIN skill s ON s.id=l.skill_id WHERE l.item_type='challenge'";
        if ($difficulty !== '') {
            $q = config::getConnexion()->prepare($sql . ' AND l.level=? ORDER BY l.xp_points');
            $q->execute([$difficulty]);
            return $q->fetchAll();
        }
        return config::getConnexion()->query($sql . " ORDER BY FIELD(l.level,'easy','medium','hard'), l.xp_points")->fetchAll();
    }

    public function getById(int $id, string $type = ''): ?array
    {
        $sql = 'SELECT l.*, l.level AS difficulty, s.name AS skill_name FROM learning_item l JOIN skill s ON s.id=l.skill_id WHERE l.id=?';
        $p = [$id];
        if ($type !== '') {
            $sql .= ' AND l.item_type=?';
            $p[] = $type;
        }
        $q = config::getConnexion()->prepare($sql);
        $q->execute($p);
        return $q->fetch() ?: null;
    }

    public function getBySkill(int $skillId, string $type): array
    {
        $q = config::getConnexion()->prepare('SELECT id,title,xp_points,duration_hours,level FROM learning_item WHERE skill_id=? AND item_type=? ORDER BY title');
        $q->execute([$skillId, $type]);
        return $q->fetchAll();
    }

    public function addItem(LearningItem $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO learning_item (item_type,title,description,level,duration_hours,xp_points,skill_id) VALUES (?,?,?,?,?,?,?)');
        $q->execute([$x->getItemType(), $x->getTitle(), $x->getDescription(), $x->getLevel(), $x->getDurationHours(), $x->getXpPoints(), $x->getSkillId()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateItem(LearningItem $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE learning_item SET title=?,description=?,level=?,duration_hours=?,xp_points=?,skill_id=? WHERE id=? AND item_type=?');
        return $q->execute([$x->getTitle(), $x->getDescription(), $x->getLevel(), $x->getDurationHours(), $x->getXpPoints(), $x->getSkillId(), $id, $x->getItemType()]);
    }

    public function deleteItem(int $id, string $type = ''): bool
    {
        if ($type !== '') {
            $q = config::getConnexion()->prepare('DELETE FROM learning_item WHERE id=? AND item_type=?');
            return $q->execute([$id, $type]);
        }
        $q = config::getConnexion()->prepare('DELETE FROM learning_item WHERE id=?');
        return $q->execute([$id]);
    }
}
