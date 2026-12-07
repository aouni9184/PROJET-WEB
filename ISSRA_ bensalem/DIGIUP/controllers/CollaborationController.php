<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Collaboration.php';

class CollaborationController
{
    private const SEL = 'SELECT x.*, c.title AS campaign_title, c.brand_id, u.name AS creator_name, b.name AS brand_name FROM collaboration x JOIN campaign c ON c.id=x.campaign_id JOIN user u ON u.id=x.creator_id JOIN user b ON b.id=c.brand_id';

    public function getAllCollaborations(): array
    {
        return config::getConnexion()->query(self::SEL . ' ORDER BY x.created_at DESC, x.id DESC')->fetchAll();
    }

    public function getForBrand(int $id): array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE c.brand_id=? ORDER BY x.created_at DESC, x.id DESC');
        $q->execute([$id]);
        return $q->fetchAll();
    }

    public function getForCreator(int $id): array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE x.creator_id=? ORDER BY x.created_at DESC, x.id DESC');
        $q->execute([$id]);
        return $q->fetchAll();
    }

    public function getCollaborationById(int $id): ?array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE x.id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function exists(int $campaignId, int $creatorId): bool
    {
        $q = config::getConnexion()->prepare('SELECT COUNT(*) FROM collaboration WHERE campaign_id=? AND creator_id=?');
        $q->execute([$campaignId, $creatorId]);
        return (bool)$q->fetchColumn();
    }

    public function addCollaboration(Collaboration $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO collaboration (campaign_id,creator_id,proposal,price,status,payment_status) VALUES (?,?,?,?,?,?)');
        $q->execute([$x->getCampaignId(), $x->getCreatorId(), $x->getProposal(), $x->getPrice(), $x->getStatus(), $x->getPaymentStatus()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateCollaboration(Collaboration $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE collaboration SET proposal=?, price=?, status=?, payment_status=? WHERE id=?');
        return $q->execute([$x->getProposal(), $x->getPrice(), $x->getStatus(), $x->getPaymentStatus(), $id]);
    }

    public function setStatus(int $id, string $status): bool
    {
        $q = config::getConnexion()->prepare('UPDATE collaboration SET status=? WHERE id=?');
        return $q->execute([$status, $id]);
    }

    public function setPayment(int $id, string $paymentStatus): bool
    {
        $q = config::getConnexion()->prepare('UPDATE collaboration SET payment_status=? WHERE id=?');
        return $q->execute([$paymentStatus, $id]);
    }

    public function deleteCollaboration(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM collaboration WHERE id=?');
        return $q->execute([$id]);
    }

    public function countBy(?int $creator = null, ?int $brand = null, ?string $status = null): int
    {
        $sql = 'SELECT COUNT(*) FROM collaboration x JOIN campaign c ON c.id=x.campaign_id WHERE 1=1';
        $p = [];
        if ($creator) { $sql .= ' AND x.creator_id=?'; $p[] = $creator; }
        if ($brand)   { $sql .= ' AND c.brand_id=?';   $p[] = $brand; }
        if ($status)  { $sql .= ' AND x.status=?';     $p[] = $status; }
        $q = config::getConnexion()->prepare($sql);
        $q->execute($p);
        return (int)$q->fetchColumn();
    }

    public function getEarnings(int $creatorId): float
    {
        $q = config::getConnexion()->prepare("SELECT COALESCE(SUM(price),0) FROM collaboration WHERE creator_id=? AND payment_status='paid'");
        $q->execute([$creatorId]);
        return (float)$q->fetchColumn();
    }

    public function getTotalVolume(): float
    {
        return (float)config::getConnexion()->query('SELECT COALESCE(SUM(price),0) FROM collaboration')->fetchColumn();
    }

    /** Revenus (collaborations payées) pour une année et éventuellement un mois. */
    public function getRevenue(int $year, ?int $month = null): float
    {
        $sql = "SELECT COALESCE(SUM(price),0) FROM collaboration WHERE payment_status='paid' AND YEAR(created_at)=?";
        $args = [$year];
        if ($month !== null) { $sql .= ' AND MONTH(created_at)=?'; $args[] = $month; }
        $q = config::getConnexion()->prepare($sql);
        $q->execute($args);
        return (float)$q->fetchColumn();
    }

    /** Revenus des 12 mois d'une année : tableau [1..12 => montant]. */
    public function getMonthlyRevenue(int $year): array
    {
        $out = array_fill(1, 12, 0.0);
        $q = config::getConnexion()->prepare("SELECT MONTH(created_at) m, SUM(price) t FROM collaboration WHERE payment_status='paid' AND YEAR(created_at)=? GROUP BY MONTH(created_at)");
        $q->execute([$year]);
        foreach ($q->fetchAll() as $r) $out[(int)$r['m']] = (float)$r['t'];
        return $out;
    }
}
