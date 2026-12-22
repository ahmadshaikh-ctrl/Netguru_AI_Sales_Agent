<?php
class ReferenceModel
{
    public function __construct(private PDO $db) {}
    public function companies(): array
    {
        return $this->db->query('SELECT company_id,name,industry,website FROM companies ORDER BY name')->fetchAll();
    }
    public function salesReps(): array
    {
        return $this->db->query('SELECT rep_id,full_name,email,role FROM sales_reps ORDER BY full_name')->fetchAll();
    }
}
