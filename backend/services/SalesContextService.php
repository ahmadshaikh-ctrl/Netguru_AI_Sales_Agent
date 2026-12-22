<?php

class SalesContextService
{
    public function __construct(private PDO $db) {}

    /** Build a small, role-aware snapshot relevant to the current question. */
    public function build(string $question, array $salesRep): array
    {
        // Login/registration is not implemented yet. Until real authentication exists,
        // the AI deliberately excludes confidential customer records.
        $terms = $this->searchTerms($question);
        $context = [
            'scope' => [
                'requested_by' => (string)($salesRep['full_name'] ?? 'Unknown rep'),
                'role' => (string)($salesRep['role'] ?? 'rep'),
                'confidential_customer_records' => 'excluded until login and role-based access are implemented',
                'data_policy' => 'Only selected records from the existing MySQL database are included.',
            ],
            'workspace_overview' => $this->workspaceOverview(),
            'search_terms' => $terms,
        ];

        $customerMatches = $this->searchCustomers($terms, $question);
        $leadMatches = $this->searchLeads($terms, $question);

        if ($customerMatches) {
            $context['matching_customers'] = $customerMatches;
        }
        if ($leadMatches) {
            $context['matching_leads'] = $leadMatches;
        }

        $customerIds = array_values(array_unique(array_map('intval', array_column($customerMatches, 'customer_id'))));
        $leadIds = array_values(array_unique(array_map('intval', array_column($leadMatches, 'lead_id'))));

        $lower = strtolower($question);
        $asksPipeline = $this->hasAny($lower, ['pipeline', 'opportunity', 'opportunities', 'deal', 'deals', 'revenue', 'sales performance', 'sales value']);
        $asksConversation = $this->hasAny($lower, ['conversation', 'conversations', 'message', 'messages', 'interaction', 'interactions', 'history', 'summarize']);
        $asksMeetings = $this->hasAny($lower, ['meeting', 'meetings', 'appointment', 'appointments', 'calendar', 'scheduled']);
        $asksTasks = $this->hasAny($lower, ['follow up', 'follow-up', 'followup', 'task', 'tasks', 'next step', 'next steps', 'remind', 'reminder']);
        $asksApprovals = $this->hasAny($lower, ['approval', 'approvals', 'pending action', 'pending actions', 'ai action']);
        $asksLeads = $this->hasAny($lower, ['lead', 'leads', 'prospect', 'prospects', 'potential client']);
        $asksCustomers = $this->hasAny($lower, ['customer', 'customers', 'client', 'clients', 'company', 'companies', 'contact', 'contacts']);

        if ($asksPipeline || $customerIds) {
            $context['opportunities'] = $this->opportunities($terms, $customerIds, $asksPipeline);
            $context['pipeline_by_stage'] = $this->pipelineByStage();
        }

        if ($asksConversation || $customerIds || $leadIds) {
            $context['conversations'] = $this->conversations($customerIds, $leadIds, $terms, $asksConversation);
        }

        if ($asksMeetings || $customerIds) {
            $context['meetings'] = $this->meetings($customerIds, $terms, $asksMeetings);
        }

        if ($asksTasks || $customerIds) {
            $context['follow_up_tasks'] = $this->followUpTasks($customerIds, $terms, $asksTasks);
        }

        if ($asksApprovals) {
            $context['pending_ai_approvals'] = $this->pendingApprovals();
        }

        if ($asksLeads && !$leadMatches) {
            $context['active_leads'] = $this->activeLeads();
        }

        if ($asksCustomers && !$customerMatches && !$terms) {
            $context['recent_customers'] = $this->recentCustomers();
        }

        if (!$asksPipeline && !$asksConversation && !$asksMeetings && !$asksTasks && !$asksApprovals && !$asksLeads && !$asksCustomers && !$customerIds && !$leadIds) {
            $context['suggested_questions'] = [
                'Summarize the current sales pipeline.',
                'Show active leads that need attention.',
                'Summarize recent customer conversations.',
                'Which follow-up tasks are pending?',
            ];
        }

        return $context;
    }

    private function workspaceOverview(): array
    {
        return [
            'customers_visible_to_ai' => (int)$this->db->query('SELECT COUNT(*) FROM customers WHERE is_confidential = 0')->fetchColumn(),
            'leads' => (int)$this->db->query('SELECT COUNT(*) FROM leads')->fetchColumn(),
            'open_opportunities' => (int)$this->db->query("SELECT COUNT(*) FROM opportunities WHERE stage NOT IN ('won','lost')")->fetchColumn(),
            'open_pipeline_value' => (float)$this->db->query("SELECT COALESCE(SUM(estimated_value), 0) FROM opportunities WHERE stage NOT IN ('won','lost')")->fetchColumn(),
            'pending_follow_up_tasks' => (int)$this->db->query("SELECT COUNT(*) FROM follow_up_tasks WHERE status <> 'done'")->fetchColumn(),
            'pending_ai_approvals' => (int)$this->db->query("SELECT COUNT(*) FROM ai_actions WHERE status='pending_approval' AND requires_approval=1")->fetchColumn(),
        ];
    }

    private function searchCustomers(array $terms, string $question): array
    {
        $lower = strtolower($question);
        $asksCustomers = $this->hasAny($lower, ['customer', 'customers', 'client', 'clients', 'company', 'companies', 'contact', 'contacts']);
        $asksAnotherDataset = $this->hasAny($lower, ['conversation', 'conversations', 'message', 'messages', 'interaction', 'interactions', 'summary', 'summarize', 'pipeline', 'opportunity', 'opportunities', 'deal', 'deals', 'meeting', 'meetings', 'task', 'tasks', 'follow up', 'follow-up', 'approval', 'approvals', 'lead', 'leads']);
        if (!$terms && (!$asksCustomers || $asksAnotherDataset)) return [];

        $sql = "SELECT cu.customer_id, cu.first_name, cu.last_name, cu.is_confidential, c.name AS company_name, sr.full_name AS owner_name
                FROM customers cu
                LEFT JOIN companies c ON c.company_id = cu.company_id
                LEFT JOIN sales_reps sr ON sr.rep_id = cu.owner_rep_id
                WHERE cu.is_confidential = 0";
        $params = [];
        if ($terms) {
            $likeParts = [];
            foreach ($terms as $term) {
                $like = '%' . $term . '%';
                $likeParts[] = '(cu.first_name LIKE ? OR cu.last_name LIKE ? OR CONCAT(cu.first_name, " ", COALESCE(cu.last_name, "")) LIKE ? OR c.name LIKE ?)';
                array_push($params, $like, $like, $like, $like);
            }
            $sql .= ' AND (' . implode(' OR ', $likeParts) . ')';
        }
        $sql .= ' ORDER BY cu.customer_id DESC LIMIT 8';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function searchLeads(array $terms, string $question): array
    {
        $asksLeads = $this->hasAny(strtolower($question), ['lead', 'leads', 'prospect', 'prospects', 'potential client']);
        if (!$terms && !$asksLeads) return [];

        $sql = "SELECT l.lead_id, l.first_name, l.last_name, l.source, l.status, c.name AS company_name, sr.full_name AS assigned_rep
                FROM leads l
                LEFT JOIN companies c ON c.company_id = l.company_id
                LEFT JOIN sales_reps sr ON sr.rep_id = l.assigned_rep_id";
        $params = [];
        if ($terms) {
            $parts = [];
            foreach ($terms as $term) {
                $like = '%' . $term . '%';
                $parts[] = '(l.first_name LIKE ? OR l.last_name LIKE ? OR CONCAT(l.first_name, " ", COALESCE(l.last_name, "")) LIKE ? OR c.name LIKE ?)';
                array_push($params, $like, $like, $like, $like);
            }
            $sql .= ' WHERE (' . implode(' OR ', $parts) . ')';
        } else {
            $sql .= " WHERE l.status IN ('new','contacted','qualified')";
        }
        $sql .= ' ORDER BY FIELD(l.status, "qualified", "new", "contacted", "converted", "disqualified"), l.lead_id DESC LIMIT 10';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function opportunities(array $terms, array $customerIds, bool $asksPipeline): array
    {
        $sql = "SELECT o.opportunity_id, o.name, o.estimated_value, o.stage, o.expected_close_date,
                       CONCAT(cu.first_name, ' ', COALESCE(cu.last_name, '')) AS customer_name,
                       c.name AS company_name, sr.full_name AS sales_rep
                FROM opportunities o
                JOIN customers cu ON cu.customer_id = o.customer_id
                LEFT JOIN companies c ON c.company_id = cu.company_id
                LEFT JOIN sales_reps sr ON sr.rep_id = o.rep_id
                WHERE cu.is_confidential = 0";
        $params = [];
        if ($customerIds) {
            $sql .= ' AND o.customer_id IN (' . implode(',', array_fill(0, count($customerIds), '?')) . ')';
            array_push($params, ...$customerIds);
        } elseif ($terms && !$asksPipeline) {
            $parts = [];
            foreach ($terms as $term) {
                $like = '%' . $term . '%';
                $parts[] = '(o.name LIKE ? OR cu.first_name LIKE ? OR cu.last_name LIKE ? OR c.name LIKE ?)';
                array_push($params, $like, $like, $like, $like);
            }
            $sql .= ' AND (' . implode(' OR ', $parts) . ')';
        } elseif (!$asksPipeline) {
            return [];
        }
        $sql .= ' ORDER BY FIELD(o.stage, "negotiation", "proposal", "prospecting", "won", "lost"), o.expected_close_date LIMIT 12';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function pipelineByStage(): array
    {
        return $this->db->query('SELECT stage, COUNT(*) AS opportunity_count, COALESCE(SUM(estimated_value),0) AS total_value FROM opportunities GROUP BY stage ORDER BY stage')->fetchAll();
    }

    private function conversations(array $customerIds, array $leadIds, array $terms, bool $asksConversation): array
    {
        $sql = "SELECT co.conversation_id, co.channel, co.summary, co.started_at,
                       COALESCE(CONCAT(cu.first_name, ' ', COALESCE(cu.last_name, '')), CONCAT(l.first_name, ' ', COALESCE(l.last_name, ''))) AS contact_name,
                       sr.full_name AS sales_rep
                FROM conversations co
                LEFT JOIN customers cu ON cu.customer_id = co.customer_id
                LEFT JOIN leads l ON l.lead_id = co.lead_id
                LEFT JOIN sales_reps sr ON sr.rep_id = co.rep_id
                WHERE (cu.customer_id IS NULL OR cu.is_confidential = 0)";
        $params = [];
        if ($customerIds || $leadIds) {
            $conditions = [];
            if ($customerIds) {
                $conditions[] = 'co.customer_id IN (' . implode(',', array_fill(0, count($customerIds), '?')) . ')';
                array_push($params, ...$customerIds);
            }
            if ($leadIds) {
                $conditions[] = 'co.lead_id IN (' . implode(',', array_fill(0, count($leadIds), '?')) . ')';
                array_push($params, ...$leadIds);
            }
            $sql .= ' AND (' . implode(' OR ', $conditions) . ')';
        } elseif ($asksConversation) {
            $sql .= ' AND (cu.customer_id IS NULL OR cu.is_confidential = 0)';
        } elseif ($terms) {
            $parts = [];
            foreach ($terms as $term) {
                $like = '%' . $term . '%';
                $parts[] = '(co.summary LIKE ? OR cu.first_name LIKE ? OR cu.last_name LIKE ? OR l.first_name LIKE ? OR l.last_name LIKE ?)';
                array_push($params, $like, $like, $like, $like, $like);
            }
            $sql .= ' AND (' . implode(' OR ', $parts) . ')';
        } else {
            return [];
        }
        $sql .= ' ORDER BY co.started_at DESC LIMIT 6';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $conversations = $stmt->fetchAll();

        foreach ($conversations as &$conversation) {
            $messageStmt = $this->db->prepare('SELECT sender_type, content, sent_at FROM messages WHERE conversation_id = ? ORDER BY sent_at DESC, message_id DESC LIMIT 5');
            $messageStmt->execute([(int)$conversation['conversation_id']]);
            $conversation['recent_messages'] = array_reverse($messageStmt->fetchAll());
        }
        unset($conversation);
        return $conversations;
    }

    private function meetings(array $customerIds, array $terms, bool $asksMeetings): array
    {
        $sql = "SELECT m.meeting_id, m.title, m.scheduled_at, m.status,
                       CONCAT(cu.first_name, ' ', COALESCE(cu.last_name, '')) AS customer_name,
                       sr.full_name AS sales_rep
                FROM meetings m
                JOIN customers cu ON cu.customer_id = m.customer_id
                LEFT JOIN sales_reps sr ON sr.rep_id = m.rep_id
                WHERE cu.is_confidential = 0";
        $params = [];
        if ($customerIds) {
            $sql .= ' AND m.customer_id IN (' . implode(',', array_fill(0, count($customerIds), '?')) . ')';
            array_push($params, ...$customerIds);
        } elseif (!$asksMeetings) {
            return [];
        }
        $sql .= ' ORDER BY CASE WHEN m.scheduled_at >= NOW() THEN 0 ELSE 1 END, m.scheduled_at ASC LIMIT 8';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function followUpTasks(array $customerIds, array $terms, bool $asksTasks): array
    {
        $sql = "SELECT t.task_id, t.title, t.due_date, t.status, t.created_by,
                       CONCAT(cu.first_name, ' ', COALESCE(cu.last_name, '')) AS customer_name,
                       sr.full_name AS assigned_rep
                FROM follow_up_tasks t
                JOIN customers cu ON cu.customer_id = t.customer_id
                LEFT JOIN sales_reps sr ON sr.rep_id = t.assigned_rep_id
                WHERE cu.is_confidential = 0";
        $params = [];
        if ($customerIds) {
            $sql .= ' AND t.customer_id IN (' . implode(',', array_fill(0, count($customerIds), '?')) . ')';
            array_push($params, ...$customerIds);
        } elseif (!$asksTasks) {
            return [];
        }
        $sql .= " ORDER BY (t.status='done'), t.due_date ASC LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function pendingApprovals(): array
    {
        $sql = "SELECT a.ai_action_id, a.action_type, a.target_table, a.target_id, a.status,
                       a.requires_approval, a.executed_at, sr.full_name AS requested_by
                FROM ai_actions a
                LEFT JOIN sales_reps sr ON sr.rep_id = a.requested_by_rep_id
                WHERE a.status = 'pending_approval' AND a.requires_approval = 1
                ORDER BY a.executed_at ASC LIMIT 20";
        return $this->db->query($sql)->fetchAll();
    }

    private function activeLeads(): array
    {
        $sql = "SELECT l.lead_id, l.first_name, l.last_name, l.source, l.status,
                       c.name AS company_name, sr.full_name AS assigned_rep
                FROM leads l
                LEFT JOIN companies c ON c.company_id = l.company_id
                LEFT JOIN sales_reps sr ON sr.rep_id = l.assigned_rep_id
                WHERE l.status IN ('new','contacted','qualified')
                ORDER BY FIELD(l.status, 'qualified','new','contacted'), l.lead_id DESC LIMIT 10";
        return $this->db->query($sql)->fetchAll();
    }

    private function recentCustomers(): array
    {
        $sql = "SELECT cu.customer_id, cu.first_name, cu.last_name, c.name AS company_name,
                       sr.full_name AS owner_name
                FROM customers cu
                LEFT JOIN companies c ON c.company_id = cu.company_id
                LEFT JOIN sales_reps sr ON sr.rep_id = cu.owner_rep_id
                WHERE cu.is_confidential = 0 ORDER BY cu.customer_id DESC LIMIT 8";
        return $this->db->query($sql)->fetchAll();
    }

    private function searchTerms(string $question): array
    {
        $normalized = strtolower(preg_replace('/[^\p{L}\p{N}\s-]/u', ' ', $question) ?? $question);
        $words = preg_split('/\s+/', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $stopWords = [
            'what','who','when','where','why','which','how','can','could','would','should','please','tell','show','find','get','give','me','my','our','your','the','a','an','of','to','for','from','about','with','and','or','is','are','was','were','be','been','being','has','have','had','do','does','did','in','on','at','by','as','it','this','that','these','those','i','we','you','they',
            'customer','customers','client','clients','company','companies','contact','contacts','lead','leads','prospect','prospects','opportunity','opportunities','deal','deals','pipeline','sales','performance','conversation','conversations','message','messages','interaction','interactions','history','summary','summarize','meeting','meetings','appointment','appointments','calendar','scheduled','task','tasks','follow','up','follow-up','followup','next','step','steps','remind','reminder','pending','approval','approvals','action','actions','active','current','latest','previous','past','all','list','status','stage','value','worth','open','recent','identify','potential','need','needs','attention','tomorrow','today','yesterday','mine','assigned','owner','rep','representative',
        ];
        $terms = [];
        foreach ($words as $word) {
            $word = trim($word, '-');
            if (mb_strlen($word) < 3 || in_array($word, $stopWords, true)) continue;
            if (!in_array($word, $terms, true)) $terms[] = $word;
            if (count($terms) >= 4) break;
        }
        return $terms;
    }

    private function hasAny(string $text, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($text, $needle)) return true;
        }
        return false;
    }
}
