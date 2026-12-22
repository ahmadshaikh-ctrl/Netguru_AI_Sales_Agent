<?php
class LeadModel
{
    private const STATUSES = ['new','contacted','qualified','disqualified','converted'];
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query("SELECT l.*, c.name AS company_name, sr.full_name AS rep_name FROM leads l LEFT JOIN companies c ON c.company_id=l.company_id JOIN sales_reps sr ON sr.rep_id=l.assigned_rep_id ORDER BY l.lead_id")->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt=$this->db->prepare('INSERT INTO leads (first_name,last_name,email,phone,source,status,assigned_rep_id,company_id) VALUES (?,?,?,?,?,?,?,?)');
        $stmt->execute([$data['first_name'],$data['last_name'],$data['email'],$data['phone'],$data['source'],$data['status'],$data['assigned_rep_id'],$data['company_id']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt=$this->db->prepare('UPDATE leads SET first_name=?,last_name=?,email=?,phone=?,source=?,status=?,assigned_rep_id=?,company_id=? WHERE lead_id=?');
        $stmt->execute([$data['first_name'],$data['last_name'],$data['email'],$data['phone'],$data['source'],$data['status'],$data['assigned_rep_id'],$data['company_id'],$id]);
    }

    public function convert(int $leadId, int $companyId, ?int $ownerRepId = null): int
    {
        $this->db->beginTransaction();
        try {
            $stmt=$this->db->prepare('SELECT * FROM leads WHERE lead_id=? FOR UPDATE');
            $stmt->execute([$leadId]);
            $lead=$stmt->fetch();
            if (!$lead) {
                throw new DomainException('Lead not found.');
            }
            if ($lead['status'] === 'converted') {
                throw new DomainException('This lead is already converted.');
            }
            $check=$this->db->prepare('SELECT customer_id FROM customers WHERE email=? OR lead_id=?');
            $check->execute([$lead['email'],$leadId]);
            if ($check->fetch()) {
                throw new DomainException('A customer record already exists for this lead or email.');
            }
            $ownerRepId = $ownerRepId ?? (int)$lead['assigned_rep_id'];
            $insert=$this->db->prepare('INSERT INTO customers (first_name,last_name,email,phone,is_confidential,company_id,owner_rep_id,lead_id) VALUES (?,?,?,?,0,?,?,?)');
            $insert->execute([$lead['first_name'],$lead['last_name'],$lead['email'],$lead['phone'],$companyId,$ownerRepId,$leadId]);
            $customerId=(int)$this->db->lastInsertId();
            $update=$this->db->prepare("UPDATE leads SET status='converted' WHERE lead_id=?");
            $update->execute([$leadId]);
            $this->db->commit();
            return $customerId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
