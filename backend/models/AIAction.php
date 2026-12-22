<?php
class AIActionModel
{
    public function __construct(private PDO $db) {}
    public function all(): array
    {
        return $this->db->query('SELECT a.*, requester.full_name AS requested_by_name, approver.full_name AS approved_by_name FROM ai_actions a JOIN sales_reps requester ON requester.rep_id=a.requested_by_rep_id LEFT JOIN sales_reps approver ON approver.rep_id=a.approved_by_rep_id ORDER BY a.executed_at DESC')->fetchAll();
    }
    public function pending(): array
    {
        $stmt=$this->db->prepare("SELECT a.*, requester.full_name AS requested_by_name, approver.full_name AS approved_by_name FROM ai_actions a JOIN sales_reps requester ON requester.rep_id=a.requested_by_rep_id LEFT JOIN sales_reps approver ON approver.rep_id=a.approved_by_rep_id WHERE a.status='pending_approval' AND a.requires_approval=1 ORDER BY a.executed_at");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function review(int $id, string $decision, int $approvedBy): void
    {
        $stmt=$this->db->prepare("UPDATE ai_actions SET status=?, approved_by_rep_id=? WHERE ai_action_id=? AND status='pending_approval' AND requires_approval=1");
        $stmt->execute([$decision,$approvedBy,$id]);
        if ($stmt->rowCount() !== 1) {
            throw new DomainException('This action is no longer pending or does not require approval.');
        }
    }
}
