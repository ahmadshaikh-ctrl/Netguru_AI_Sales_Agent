<?php
class ConversationModel
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query("SELECT co.*, COALESCE(c.name, CONCAT(l.first_name,' ',COALESCE(l.last_name,''))) AS contact_name, sr.full_name AS rep_name, (SELECT m.content FROM messages m WHERE m.conversation_id=co.conversation_id ORDER BY m.sent_at DESC, m.message_id DESC LIMIT 1) AS latest_message, (SELECT m.sent_at FROM messages m WHERE m.conversation_id=co.conversation_id ORDER BY m.sent_at DESC, m.message_id DESC LIMIT 1) AS latest_message_at FROM conversations co LEFT JOIN customers cu ON cu.customer_id=co.customer_id LEFT JOIN companies c ON c.company_id=cu.company_id LEFT JOIN leads l ON l.lead_id=co.lead_id JOIN sales_reps sr ON sr.rep_id=co.rep_id ORDER BY co.started_at DESC")->fetchAll();
    }

    public function messages(int $conversationId): array
    {
        $stmt=$this->db->prepare('SELECT * FROM messages WHERE conversation_id=? ORDER BY sent_at, message_id');
        $stmt->execute([$conversationId]);
        return $stmt->fetchAll();
    }

    public function sendMessage(int $conversationId, string $content): int
    {
        $stmt=$this->db->prepare('INSERT INTO messages (sender_type,content,conversation_id) VALUES (\'rep\',?,?)');
        $stmt->execute([$content,$conversationId]);
        return (int)$this->db->lastInsertId();
    }
}
