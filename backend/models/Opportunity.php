<?php
class OpportunityModel
{
    public const STAGES = ['prospecting','proposal','negotiation','won','lost'];
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT o.*, CONCAT(cu.first_name,\' \',COALESCE(cu.last_name,\'\')) AS customer_name, c.name AS company_name, sr.full_name AS rep_name FROM opportunities o JOIN customers cu ON cu.customer_id=o.customer_id JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps sr ON sr.rep_id=o.rep_id ORDER BY o.opportunity_id')->fetchAll();
    }

    public function history(?int $opportunityId = null): array
    {
        $sql='SELECT h.*, o.name AS opportunity_name, sr.full_name AS changed_by_name FROM opportunity_history h JOIN opportunities o ON o.opportunity_id=h.opportunity_id LEFT JOIN sales_reps sr ON sr.rep_id=h.changed_by_rep_id';
        if ($opportunityId) {
            $stmt=$this->db->prepare($sql.' WHERE h.opportunity_id=? ORDER BY h.changed_at DESC');
            $stmt->execute([$opportunityId]);
            return $stmt->fetchAll();
        }
        return $this->db->query($sql.' ORDER BY h.changed_at DESC LIMIT 15')->fetchAll();
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $stmt=$this->db->prepare('INSERT INTO opportunities (name,estimated_value,stage,expected_close_date,customer_id,rep_id) VALUES (?,?,?,?,?,?)');
            $stmt->execute([$data['name'],$data['estimated_value'],$data['stage'],$data['expected_close_date'],$data['customer_id'],$data['rep_id']]);
            $id=(int)$this->db->lastInsertId();
            $history=$this->db->prepare('INSERT INTO opportunity_history (old_stage,new_stage,opportunity_id,changed_by_rep_id) VALUES (NULL,?,?,?)');
            $history->execute([$data['stage'],$id,$data['rep_id']]);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function updateStage(int $id, string $newStage, int $changedBy): void
    {
        $this->db->beginTransaction();
        try {
            $stmt=$this->db->prepare('SELECT stage FROM opportunities WHERE opportunity_id=? FOR UPDATE');
            $stmt->execute([$id]);
            $current=$stmt->fetchColumn();
            if ($current === false) throw new DomainException('Opportunity not found.');
            if ($current === $newStage) {
                $this->db->commit();
                return;
            }
            $update=$this->db->prepare('UPDATE opportunities SET stage=? WHERE opportunity_id=?');
            $update->execute([$newStage,$id]);
            $history=$this->db->prepare('INSERT INTO opportunity_history (old_stage,new_stage,opportunity_id,changed_by_rep_id) VALUES (?,?,?,?)');
            $history->execute([$current,$newStage,$id,$changedBy]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
