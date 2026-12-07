<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Project.php';

class ProjectController
{
    private const SEL = 'SELECT p.*, c.name AS client_name, f.name AS freelancer_name FROM project p JOIN user c ON c.id=p.client_id LEFT JOIN user f ON f.id=p.freelancer_id';

    public function getAllProjects(): array
    {
        return config::getConnexion()->query(self::SEL . ' ORDER BY p.created_at DESC, p.id DESC')->fetchAll();
    }

    public function getOpenProjects(string $q = ''): array
    {
        if ($q !== '') {
            $stmt = config::getConnexion()->prepare(self::SEL . " WHERE p.status='open' AND (p.title LIKE :a OR p.description LIKE :b) ORDER BY p.created_at DESC, p.id DESC");
            $stmt->execute([':a' => "%$q%", ':b' => "%$q%"]);
            return $stmt->fetchAll();
        }
        return config::getConnexion()->query(self::SEL . " WHERE p.status='open' ORDER BY p.created_at DESC, p.id DESC")->fetchAll();
    }

    public function getByClient(int $id): array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE p.client_id=? ORDER BY p.created_at DESC, p.id DESC');
        $q->execute([$id]);
        return $q->fetchAll();
    }

    public function getByFreelancer(int $id): array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE p.freelancer_id=? ORDER BY p.created_at DESC, p.id DESC');
        $q->execute([$id]);
        return $q->fetchAll();
    }

    public function getProjectById(int $id): ?array
    {
        $q = config::getConnexion()->prepare(self::SEL . ' WHERE p.id=?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    public function addProject(Project $x): int
    {
        $q = config::getConnexion()->prepare('INSERT INTO project (title,description,budget_min,budget_max,status,client_id,freelancer_id) VALUES (?,?,?,?,?,?,?)');
        $q->execute([$x->getTitle(), $x->getDescription(), $x->getBudgetMin(), $x->getBudgetMax(), $x->getStatus(), $x->getClientId(), $x->getFreelancerId()]);
        return (int)config::getConnexion()->lastInsertId();
    }

    public function updateProject(Project $x, int $id): bool
    {
        $q = config::getConnexion()->prepare('UPDATE project SET title=?,description=?,budget_min=?,budget_max=?,status=? WHERE id=?');
        return $q->execute([$x->getTitle(), $x->getDescription(), $x->getBudgetMin(), $x->getBudgetMax(), $x->getStatus(), $id]);
    }

    public function assignFreelancer(int $id, int $freelancerId): bool
    {
        $q = config::getConnexion()->prepare("UPDATE project SET freelancer_id=?, status='in_progress' WHERE id=?");
        return $q->execute([$freelancerId, $id]);
    }

    public function setStatus(int $id, string $status): bool
    {
        $q = config::getConnexion()->prepare('UPDATE project SET status=? WHERE id=?');
        return $q->execute([$status, $id]);
    }

    public function deleteProject(int $id): bool
    {
        $q = config::getConnexion()->prepare('DELETE FROM project WHERE id=?');
        return $q->execute([$id]);
    }

    public function countBy(?string $status = null, ?int $client = null, ?int $freelancer = null): int
    {
        $sql = 'SELECT COUNT(*) FROM project WHERE 1=1';
        $p = [];
        if ($status)     { $sql .= ' AND status=?';        $p[] = $status; }
        if ($client)     { $sql .= ' AND client_id=?';     $p[] = $client; }
        if ($freelancer) { $sql .= ' AND freelancer_id=?'; $p[] = $freelancer; }
        $q = config::getConnexion()->prepare($sql);
        $q->execute($p);
        return (int)$q->fetchColumn();
    }

    /** Budget des projets en cours ou terminés (estimation : budget max). */
    public function getEngagedBudget(): float
    {
        return (float)config::getConnexion()->query("SELECT COALESCE(SUM(budget_max),0) FROM project WHERE status IN ('in_progress','completed')")->fetchColumn();
    }
}
