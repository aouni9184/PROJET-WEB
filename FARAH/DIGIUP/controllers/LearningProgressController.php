<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/LearningProgress.php';

class LearningProgressController
{
    public function enroll(int $uid, int $courseId): bool
    {
        $q = config::getConnexion()->prepare("INSERT IGNORE INTO learning_progress (user_id,learning_item_id,status) VALUES (?,?,'enrolled')");
        return $q->execute([$uid, $courseId]);
    }

    public function unenroll(int $uid, int $courseId): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM learning_progress WHERE user_id=? AND learning_item_id=?');
        return $q->execute([$uid, $courseId]);
    }

    public function completeChallenge(int $uid, int $challengeId): bool
    {
        $q = config::getConnexion()->prepare("INSERT INTO learning_progress (user_id,learning_item_id,status) VALUES (?,?,'completed') ON DUPLICATE KEY UPDATE status='completed'");
        return $q->execute([$uid, $challengeId]);
    }

    public function resetChallenge(int $uid, int $challengeId): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM learning_progress WHERE user_id=? AND learning_item_id=?');
        return $q->execute([$uid, $challengeId]);
    }

    public function getEnrolledIds(int $uid): array
    {
        $q = config::getConnexion()->prepare("SELECT lp.learning_item_id FROM learning_progress lp JOIN learning_item l ON l.id=lp.learning_item_id WHERE lp.user_id=? AND l.item_type='course'");
        $q->execute([$uid]);
        return array_map('intval', array_column($q->fetchAll(), 'learning_item_id'));
    }

    public function countEnrolled(int $uid): int
    {
        $q = config::getConnexion()->prepare("SELECT COUNT(*) FROM learning_progress lp JOIN learning_item l ON l.id=lp.learning_item_id WHERE lp.user_id=? AND l.item_type='course'");
        $q->execute([$uid]);
        return (int)$q->fetchColumn();
    }

    public function getCompletedChallengeIds(int $uid): array
    {
        $q = config::getConnexion()->prepare("SELECT lp.learning_item_id FROM learning_progress lp JOIN learning_item l ON l.id=lp.learning_item_id WHERE lp.user_id=? AND l.item_type='challenge' AND lp.status='completed'");
        $q->execute([$uid]);
        return array_map('intval', array_column($q->fetchAll(), 'learning_item_id'));
    }

    public function getXp(int $uid): int
    {
        $q = config::getConnexion()->prepare("SELECT COALESCE(SUM(l.xp_points),0) FROM learning_progress lp JOIN learning_item l ON l.id=lp.learning_item_id WHERE lp.user_id=? AND l.item_type='challenge' AND lp.status='completed'");
        $q->execute([$uid]);
        return (int)$q->fetchColumn();
    }
}
