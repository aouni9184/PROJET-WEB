<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Message.php';

class MessageController
{
    public function getAllMessages(): array
    {
        return config::getConnexion()->query('SELECT m.*, s.name AS sender_name, r.name AS receiver_name, p.title AS project_title FROM message m JOIN user s ON s.id=m.sender_id JOIN user r ON r.id=m.receiver_id LEFT JOIN project p ON p.id=m.project_id ORDER BY m.created_at DESC, m.id DESC')->fetchAll();
    }

    public function getMessageById(int $id): ?array
    {
        $q = config::getConnexion()->prepare('SELECT * FROM message WHERE id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function addMessage(Message $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO message (sender_id,receiver_id,project_id,type,content) VALUES (?,?,?,?,?)');
        $q->execute([$x->getSenderId(), $x->getReceiverId(), $x->getProjectId(), $x->getType(), $x->getContent()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function getInbox(int $uid): array
    {
        $q = config::getConnexion()->prepare('SELECT m.*, u.name AS other_name, p.title AS project_title FROM message m JOIN user u ON u.id=m.sender_id LEFT JOIN project p ON p.id=m.project_id WHERE m.receiver_id=? ORDER BY m.created_at DESC, m.id DESC');
        $q->execute([$uid]);
        return $q->fetchAll();
    }

    public function getSent(int $uid): array
    {
        $q = config::getConnexion()->prepare('SELECT m.*, u.name AS other_name, p.title AS project_title FROM message m JOIN user u ON u.id=m.receiver_id LEFT JOIN project p ON p.id=m.project_id WHERE m.sender_id=? ORDER BY m.created_at DESC, m.id DESC');
        $q->execute([$uid]);
        return $q->fetchAll();
    }

    public function markAllRead(int $uid): bool
    {
        $q = config::getConnexion()->prepare('UPDATE message SET is_read=1 WHERE receiver_id=?');
        return $q->execute([$uid]);
    }

    public function countUnread(int $uid): int
    {
        $q = config::getConnexion()->prepare('SELECT COUNT(*) FROM message WHERE receiver_id=? AND is_read=0');
        $q->execute([$uid]);
        return (int)$q->fetchColumn();
    }

    public function getProposals(int $projectId): array
    {
        $q = config::getConnexion()->prepare("SELECT m.*, u.name AS sender_name FROM message m JOIN user u ON u.id=m.sender_id WHERE m.project_id=? AND m.type='proposal' ORDER BY m.created_at DESC, m.id DESC");
        $q->execute([$projectId]);
        return $q->fetchAll();
    }

    public function hasProposal(int $projectId, int $senderId): bool
    {
        $q = config::getConnexion()->prepare("SELECT COUNT(*) FROM message WHERE project_id=? AND sender_id=? AND type='proposal'");
        $q->execute([$projectId, $senderId]);
        return (bool)$q->fetchColumn();
    }

    public function countProposalsBy(int $senderId): int
    {
        $q = config::getConnexion()->prepare("SELECT COUNT(*) FROM message WHERE sender_id=? AND type='proposal'");
        $q->execute([$senderId]);
        return (int)$q->fetchColumn();
    }

    public function deleteMessage(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM message WHERE id=?');
        return $q->execute([$id]);
    }
}
