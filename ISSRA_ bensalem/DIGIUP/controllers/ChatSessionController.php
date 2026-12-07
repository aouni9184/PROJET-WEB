<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/ChatSession.php';

class ChatSessionController
{
    public function getForUser(int $uid): array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM chat_session WHERE user_id=? ORDER BY id DESC');
        $q->execute([$uid]);
        return $q->fetchAll();
    }

    public function getSessionById(int $id, int $uid): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM chat_session WHERE id=? AND user_id=?');
        $q->execute([$id, $uid]);
        return $q->fetch() ?: null;
    }

    public function addSession(ChatSession $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO chat_session (user_id,title) VALUES (?,?)');
        $q->execute([$x->getUserId(), $x->getTitle()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function renameSession(int $id, string $title): bool
    {
        $q = config::getConnexion()->prepare('UPDATE chat_session SET title=? WHERE id=?');
        return $q->execute([$title, $id]);
    }

    public function deleteSession(int $id, int $uid): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM chat_session WHERE id=? AND user_id=?');
        return $q->execute([$id, $uid]);
    }

    public function getAllSessions(): array
    {
        $sql = 'SELECT cs.*, u.name AS user_name, (SELECT COUNT(*) FROM chat_message cm WHERE cm.session_id=cs.id) AS msg_count FROM chat_session cs JOIN user u ON u.id=cs.user_id ORDER BY cs.created_at DESC, cs.id DESC';
        return config::getConnexion()->query($sql)->fetchAll();
    }

    public function getSessionByIdAdmin(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM chat_session WHERE id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function updateSession(ChatSession $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE chat_session SET user_id=?, title=? WHERE id=?');
        return $q->execute([$x->getUserId(), $x->getTitle(), $id]);
    }

    public function deleteSessionById(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM chat_session WHERE id=?');
        return $q->execute([$id]);
    }
}
