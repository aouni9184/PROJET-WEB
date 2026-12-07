<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/ChatMessage.php';

class ChatMessageController
{
    public function getBySession(int $sid): array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM chat_message WHERE session_id=? ORDER BY id ASC');
        $q->execute([$sid]);
        return $q->fetchAll();
    }

    public function addChatMessage(ChatMessage $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO chat_message (session_id,sender,content) VALUES (?,?,?)');
        $q->execute([$x->getSessionId(), $x->getSender(), $x->getContent()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateChatMessage(int $id, string $content): bool
    {
        $q = config::getConnexion()->prepare('UPDATE chat_message SET content=? WHERE id=?');
        return $q->execute([$content, $id]);
    }

    public function deleteChatMessage(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM chat_message WHERE id=?');
        return $q->execute([$id]);
    }

    public function countBySession(int $sid): int
    {
        $q = config::getConnexion()->prepare('SELECT COUNT(*) FROM chat_message WHERE session_id=?');
        $q->execute([$sid]);
        return (int)$q->fetchColumn();
    }

    public function getAllChatMessages(): array
    {
        $sql = 'SELECT cm.*, cs.title AS session_title, u.name AS user_name FROM chat_message cm JOIN chat_session cs ON cs.id=cm.session_id JOIN user u ON u.id=cs.user_id ORDER BY cm.created_at DESC, cm.id DESC';
        return config::getConnexion()->query($sql)->fetchAll();
    }

    public function getChatMessageById(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM chat_message WHERE id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function updateChatMessageFull(ChatMessage $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE chat_message SET session_id=?, sender=?, content=? WHERE id=?');
        return $q->execute([$x->getSessionId(), $x->getSender(), $x->getContent(), $id]);
    }
}
