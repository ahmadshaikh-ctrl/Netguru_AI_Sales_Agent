<?php
class FollowUpTaskModel
{
    public function __construct(private PDO $db) {}
    public function all(): array
    {
        return $this->db->query("SELECT t.*, CONCAT(cu.first_name,' ',COALESCE(cu.last_name,'')) AS customer_name, c.name AS company_name, sr.full_name AS assigned_rep_name FROM follow_up_tasks t JOIN customers cu ON cu.customer_id=t.customer_id JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps sr ON sr.rep_id=t.assigned_rep_id ORDER BY (t.status='done'), t.due_date")->fetchAll();
    }
    public function create(array $data): int
    {
        $stmt=$this->db->prepare('INSERT INTO follow_up_tasks (title,due_date,status,created_by,assigned_rep_id,customer_id) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$data['title'],$data['due_date'],$data['status'],$data['created_by'],$data['assigned_rep_id'],$data['customer_id']]);
        return (int)$this->db->lastInsertId();
    }
    public function updateStatus(int $id, string $status): void
    {
        $stmt=$this->db->prepare('UPDATE follow_up_tasks SET status=? WHERE task_id=?');
        $stmt->execute([$status,$id]);
    }
}
