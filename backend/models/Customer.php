<?php
class CustomerModel
{
    public function __construct(private PDO $db) {}

    public function all(bool $showConfidential = true): array
    {
        $sql = "SELECT cu.customer_id, cu.first_name, cu.last_name, cu.email, cu.phone, cu.is_confidential, cu.company_id, cu.owner_rep_id, cu.lead_id, c.name AS company_name, sr.full_name AS owner_name FROM customers cu JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps sr ON sr.rep_id=cu.owner_rep_id";
        if (!$showConfidential) {
            $sql .= ' WHERE cu.is_confidential = 0';
        }
        $sql .= ' ORDER BY cu.customer_id';
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM customers WHERE customer_id=?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO customers (first_name,last_name,email,phone,is_confidential,company_id,owner_rep_id,lead_id) VALUES (?,?,?,?,?,?,?,NULL)');
        $stmt->execute([$data['first_name'],$data['last_name'],$data['email'],$data['phone'],$data['is_confidential'],$data['company_id'],$data['owner_rep_id']]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE customers SET first_name=?,last_name=?,email=?,phone=?,is_confidential=?,company_id=?,owner_rep_id=? WHERE customer_id=?');
        $stmt->execute([$data['first_name'],$data['last_name'],$data['email'],$data['phone'],$data['is_confidential'],$data['company_id'],$data['owner_rep_id'],$id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM customers WHERE customer_id=?');
        $stmt->execute([$id]);
    }
}
