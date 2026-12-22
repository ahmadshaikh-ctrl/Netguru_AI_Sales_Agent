<?php
class DashboardModel
{
    public function __construct(private PDO $db) {}

    public function summary(): array
    {
        $scalar = function (string $sql): int|float {
            return $this->db->query($sql)->fetchColumn() * 1;
        };

        $stages = $this->db->query("SELECT stage, COUNT(*) AS deal_count, COALESCE(SUM(estimated_value), 0) AS total_value FROM opportunities GROUP BY stage ORDER BY FIELD(stage, 'prospecting','proposal','negotiation','won','lost')")->fetchAll();
        $openPipeline = $this->db->query("SELECT COALESCE(SUM(estimated_value),0) FROM opportunities WHERE stage NOT IN ('won','lost')")->fetchColumn();
        $recent = $this->db->query("SELECT o.opportunity_id, o.name, o.estimated_value, o.stage, o.expected_close_date, c.name AS company_name, sr.full_name AS rep_name FROM opportunities o JOIN customers cu ON cu.customer_id=o.customer_id JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps sr ON sr.rep_id=o.rep_id ORDER BY o.opportunity_id DESC LIMIT 5")->fetchAll();
        $meetings = $this->db->query("SELECT m.meeting_id, m.title, m.scheduled_at, m.status, c.name AS company_name, sr.full_name AS rep_name FROM meetings m JOIN customers cu ON cu.customer_id=m.customer_id JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps sr ON sr.rep_id=m.rep_id WHERE m.scheduled_at >= NOW() AND m.status <> 'cancelled' ORDER BY m.scheduled_at LIMIT 5")->fetchAll();

        return [
            'total_customers' => (int)$scalar('SELECT COUNT(*) FROM customers'),
            'total_leads' => (int)$scalar('SELECT COUNT(*) FROM leads'),
            'open_pipeline' => (float)$openPipeline,
            'pending_approvals' => (int)$scalar("SELECT COUNT(*) FROM ai_actions WHERE status='pending_approval' AND requires_approval=1"),
            'overdue_tasks' => (int)$scalar("SELECT COUNT(*) FROM follow_up_tasks WHERE status <> 'done' AND due_date < CURDATE()"),
            'total_companies' => (int)$scalar('SELECT COUNT(*) FROM companies'),
            'stage_summary' => $stages,
            'recent_opportunities' => $recent,
            'upcoming_meetings' => $meetings,
        ];
    }
}
