<?php
class MeetingModel
{
    public function __construct(private PDO $db) {}
    public function all(): array
    {
        return $this->db->query("SELECT m.*, CONCAT(cu.first_name,' ',COALESCE(cu.last_name,'')) AS customer_name, c.name AS company_name, sr.full_name AS rep_name FROM meetings m JOIN customers cu ON cu.customer_id=m.customer_id JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps sr ON sr.rep_id=m.rep_id ORDER BY m.scheduled_at")->fetchAll();
    }
    public function create(array $data): int
    {
        $stmt=$this->db->prepare('INSERT INTO meetings (title,scheduled_at,status,customer_id,rep_id) VALUES (?,?,?,?,?)');
        $stmt->execute([$data['title'],$data['scheduled_at'],$data['status'],$data['customer_id'],$data['rep_id']]);
        return (int)$this->db->lastInsertId();
    }
    public function updateStatus(int $id, string $status): void
    {
        $stmt=$this->db->prepare('UPDATE meetings SET status=? WHERE meeting_id=?');
        $stmt->execute([$status,$id]);
    }
}
