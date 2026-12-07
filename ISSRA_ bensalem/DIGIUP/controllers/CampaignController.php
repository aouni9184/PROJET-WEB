<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Campaign.php';

class CampaignController
{
    private const SEL = 'SELECT c.*, u.name AS brand_name, (SELECT COUNT(*) FROM collaboration x WHERE x.campaign_id=c.id) AS proposals FROM campaign c JOIN user u ON u.id=c.brand_id';

    public function getAllCampaigns(): array
    {
        return config::getConnexion()->query(self::SEL . ' ORDER BY c.created_at DESC, c.id DESC')->fetchAll();
    }

    public function getOpenCampaigns(): array
    {
        return config::getConnexion()->query(self::SEL . " WHERE c.status='open' ORDER BY c.created_at DESC, c.id DESC")->fetchAll();
    }

    public function getByBrand(int $id): array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE c.brand_id=? ORDER BY c.created_at DESC, c.id DESC');
        $q->execute([$id]);
        return $q->fetchAll();
    }

    public function getCampaignById(int $id): ?array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE c.id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function addCampaign(Campaign $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO campaign (title,description,budget,status,brand_id) VALUES (?,?,?,?,?)');
        $q->execute([$x->getTitle(), $x->getDescription(), $x->getBudget(), $x->getStatus(), $x->getBrandId()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateCampaign(Campaign $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE campaign SET title=?,description=?,budget=?,status=? WHERE id=?');
        return $q->execute([$x->getTitle(), $x->getDescription(), $x->getBudget(), $x->getStatus(), $id]);
    }

    public function setStatus(int $id, string $status): bool
    {
        $q = config::getConnexion()->prepare('UPDATE campaign SET status=? WHERE id=?');
        return $q->execute([$status, $id]);
    }

    public function deleteCampaign(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM campaign WHERE id=?');
        return $q->execute([$id]);
    }

    public function countCampaigns(?int $brand = null): int
    {
        if ($brand) {
            $q = config::getConnexion()->prepare('SELECT COUNT(*) FROM campaign WHERE brand_id=?');
            $q->execute([$brand]);
            return (int)$q->fetchColumn();
        }
        return (int)config::getConnexion()->query("SELECT COUNT(*) FROM campaign WHERE status='open'")->fetchColumn();
    }
}
