<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_once __DIR__ . '/../models/Dashboard.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Lead.php';
require_once __DIR__ . '/../models/Opportunity.php';
require_once __DIR__ . '/../models/Conversation.php';
require_once __DIR__ . '/../models/Meeting.php';
require_once __DIR__ . '/../models/FollowUpTask.php';
require_once __DIR__ . '/../models/AIAction.php';
require_once __DIR__ . '/../models/Reference.php';
require_once __DIR__ . '/../services/GeminiService.php';
require_once __DIR__ . '/../services/SalesContextService.php';

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$resource = strtolower(trim((string)($_GET['resource'] ?? '')));
$action = strtolower(trim((string)($_GET['action'] ?? '')));
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = $method === 'GET' ? [] : requestData();

try {
    if ($method !== 'GET') {
        requireCsrf($data);
    }

    switch ($resource) {
        case 'bootstrap':
            if ($method !== 'GET') errorResponse('Method not allowed.', 405);
            successResponse([
                'csrf_token' => $_SESSION['csrf_token'],
                'current_user' => $currentRep,
                'app_name' => APP_NAME,
                'demo_mode' => true,
            ]);

        case 'dashboard':
            if ($method !== 'GET') errorResponse('Method not allowed.', 405);
            successResponse((new DashboardModel($pdo))->summary());

        case 'customers':
            $model = new CustomerModel($pdo);
            if ($method === 'GET') {
                // Confidential customers are returned only to admin/manager roles.
                successResponse($model->all(in_array($currentRep['role'], ['admin','manager'], true)));
            }
            if ($method === 'POST' && $action === '') {
                $payload = customerPayload($data);
                if ($payload['is_confidential'] === 1 && !in_array($currentRep['role'], ['admin','manager'], true)) errorResponse('Only an admin or manager can create a confidential customer.', 403);
                $newId = $model->create($payload);
                successResponse(['customer_id' => $newId], 'Customer created.', 201);
            }
            if (($method === 'PUT' || $method === 'PATCH') && $id > 0) {
                $existing = $model->find($id);
                if (!$existing) errorResponse('Customer not found.', 404);
                if ((int)$existing['is_confidential'] === 1 && !in_array($currentRep['role'], ['admin','manager'], true)) errorResponse('You do not have permission to edit this confidential customer.', 403);
                $payload = customerPayload($data);
                $model->update($id, $payload);
                successResponse(['customer_id' => $id], 'Customer updated.');
            }
            if ($method === 'DELETE' && $id > 0) {
                $existing = $model->find($id);
                if (!$existing) errorResponse('Customer not found.', 404);
                if ((int)$existing['is_confidential'] === 1 && !in_array($currentRep['role'], ['admin','manager'], true)) errorResponse('You do not have permission to delete this confidential customer.', 403);
                $model->delete($id);
                successResponse(null, 'Customer deleted.');
            }
            errorResponse('Unsupported customer request.', 405);

        case 'leads':
            $model = new LeadModel($pdo);
            if ($method === 'GET') successResponse($model->all());
            if ($method === 'POST' && $action === 'convert') {
                $leadId = positiveInt($data, 'lead_id');
                $companyId = positiveInt($data, 'company_id');
                $ownerRep = isset($data['owner_rep_id']) ? positiveInt($data, 'owner_rep_id') : (int)$currentRep['rep_id'];
                $customerId = $model->convert($leadId, $companyId, isset($data['owner_rep_id']) ? $ownerRep : null);
                successResponse(['customer_id' => $customerId], 'Lead converted into a customer.', 201);
            }
            if ($method === 'POST' && $action === '') {
                $payload = leadPayload($data);
                $newId = $model->create($payload);
                successResponse(['lead_id' => $newId], 'Lead created.', 201);
            }
            if (($method === 'PUT' || $method === 'PATCH') && $id > 0) {
                $payload = leadPayload($data);
                $model->update($id, $payload);
                successResponse(['lead_id' => $id], 'Lead updated.');
            }
            errorResponse('Unsupported lead request.', 405);

        case 'opportunities':
            $model = new OpportunityModel($pdo);
            if ($method === 'GET') {
                if ($action === 'history') {
                    successResponse($model->history(isset($_GET['opportunity_id']) ? (int)$_GET['opportunity_id'] : null));
                }
                successResponse($model->all());
            }
            if ($method === 'POST' && $action === 'stage') {
                $opportunityId = positiveInt($data, 'opportunity_id');
                $stage = oneOf($data, 'stage', OpportunityModel::STAGES);
                $model->updateStage($opportunityId, $stage, (int)$currentRep['rep_id']);
                successResponse(['opportunity_id' => $opportunityId, 'stage' => $stage], 'Opportunity stage and history updated.');
            }
            if ($method === 'POST' && $action === '') {
                $payload = [
                    'name' => requiredString($data, 'name', 150),
                    'estimated_value' => validAmount($data, 'estimated_value'),
                    'stage' => oneOf($data, 'stage', OpportunityModel::STAGES),
                    'expected_close_date' => optionalDate($data, 'expected_close_date'),
                    'customer_id' => positiveInt($data, 'customer_id'),
                    'rep_id' => isset($data['rep_id']) ? positiveInt($data, 'rep_id') : (int)$currentRep['rep_id'],
                ];
                $newId = $model->create($payload);
                successResponse(['opportunity_id' => $newId], 'Opportunity created.', 201);
            }
            errorResponse('Unsupported opportunity request.', 405);

        case 'conversations':
            $model = new ConversationModel($pdo);
            if ($method === 'GET') {
                if ($action === 'messages') {
                    $conversationId = isset($_GET['conversation_id']) ? (int)$_GET['conversation_id'] : 0;
                    if ($conversationId < 1) errorResponse('conversation_id is required.', 422);
                    successResponse($model->messages($conversationId));
                }
                successResponse($model->all());
            }
            if ($method === 'POST' && $action === 'send-message') {
                $conversationId = positiveInt($data, 'conversation_id');
                $content = requiredString($data, 'content', 5000);
                $messageId = $model->sendMessage($conversationId, $content);
                successResponse(['message_id' => $messageId], 'Message saved to the conversation.', 201);
            }
            errorResponse('Unsupported conversation request.', 405);

        case 'meetings':
            $model = new MeetingModel($pdo);
            if ($method === 'GET') successResponse($model->all());
            if ($method === 'POST' && $action === 'status') {
                $meetingId = positiveInt($data, 'meeting_id');
                $status = oneOf($data, 'status', ['scheduled','completed','cancelled']);
                $model->updateStatus($meetingId, $status);
                successResponse(['meeting_id' => $meetingId, 'status' => $status], 'Meeting status updated.');
            }
            if ($method === 'POST' && $action === '') {
                $payload = [
                    'title' => requiredString($data, 'title', 150),
                    'scheduled_at' => requiredDateTime($data, 'scheduled_at'),
                    'status' => isset($data['status']) ? oneOf($data, 'status', ['scheduled','completed','cancelled']) : 'scheduled',
                    'customer_id' => positiveInt($data, 'customer_id'),
                    'rep_id' => isset($data['rep_id']) ? positiveInt($data, 'rep_id') : (int)$currentRep['rep_id'],
                ];
                $newId = $model->create($payload);
                successResponse(['meeting_id' => $newId], 'Meeting scheduled.', 201);
            }
            errorResponse('Unsupported meeting request.', 405);

        case 'tasks':
            $model = new FollowUpTaskModel($pdo);
            if ($method === 'GET') successResponse($model->all());
            if ($method === 'POST' && $action === 'status') {
                $taskId = positiveInt($data, 'task_id');
                $status = oneOf($data, 'status', ['pending','in_progress','done']);
                $model->updateStatus($taskId, $status);
                successResponse(['task_id' => $taskId, 'status' => $status], 'Follow-up task updated.');
            }
            if ($method === 'POST' && $action === '') {
                $payload = [
                    'title' => requiredString($data, 'title', 150),
                    'due_date' => optionalDate($data, 'due_date'),
                    'status' => isset($data['status']) ? oneOf($data, 'status', ['pending','in_progress','done']) : 'pending',
                    'created_by' => isset($data['created_by']) ? oneOf($data, 'created_by', ['rep','ai']) : 'rep',
                    'assigned_rep_id' => isset($data['assigned_rep_id']) ? positiveInt($data, 'assigned_rep_id') : (int)$currentRep['rep_id'],
                    'customer_id' => positiveInt($data, 'customer_id'),
                ];
                $newId = $model->create($payload);
                successResponse(['task_id' => $newId], 'Follow-up task created.', 201);
            }
            errorResponse('Unsupported task request.', 405);

        case 'ai-actions':
            $model = new AIActionModel($pdo);
            if ($method === 'GET') {
                $items = $action === 'pending' ? $model->pending() : $model->all();
                successResponse($items);
            }
            if ($method === 'POST' && $action === 'review') {
                requireManager($currentRep);
                $aiActionId = positiveInt($data, 'ai_action_id');
                $decision = oneOf($data, 'decision', ['approved','rejected']);
                $model->review($aiActionId, $decision, (int)$currentRep['rep_id']);
                successResponse(['ai_action_id' => $aiActionId, 'status' => $decision], 'Approval decision saved.');
            }
            errorResponse('Unsupported AI action request.', 405);

        case 'references':
            if ($method !== 'GET') errorResponse('Method not allowed.', 405);
            $reference = new ReferenceModel($pdo);
            $type = strtolower((string)($_GET['type'] ?? ''));
            if ($type === 'companies') successResponse($reference->companies());
            if ($type === 'sales-reps') successResponse($reference->salesReps());
            if ($type === 'all') successResponse(['companies' => $reference->companies(), 'sales_reps' => $reference->salesReps()]);
            errorResponse('Use type=companies, type=sales-reps or type=all.', 422);

        case 'assistant':
            if ($method !== 'POST') errorResponse('Use POST to send a message to the AI assistant.', 405);
            $query = requiredString($data, 'query', 2000);
            $history = assistantHistory($data['history'] ?? []);
            $context = (new SalesContextService($pdo))->build($query, $currentRep);
            $ai = new GeminiService();
            $answer = $ai->answer($query, $context, $history, $currentRep);
            successResponse([
                'answer' => $answer,
                'mode' => 'gemini_generate_content',
                'model' => $ai->modelName(),
                'context_sections' => array_values(array_filter(array_keys($context), fn($key) => !in_array($key, ['scope','search_terms'], true))),
            ], 'AI response generated.');

        default:
            errorResponse('Unknown API resource. See backend/README_BACKEND.txt for available routes.', 404);
    }
} catch (DomainException $e) {
    errorResponse($e->getMessage(), 422);
} catch (PDOException $e) {
    $message = match ((string)$e->getCode()) {
        '23000' => 'This record cannot be saved because it conflicts with an existing value or is linked to another record.',
        default => API_DEBUG ? $e->getMessage() : 'A database error occurred.',
    };
    errorResponse($message, 409);
} catch (Throwable $e) {
    errorResponse(API_DEBUG ? $e->getMessage() : 'An unexpected server error occurred.', 500);
}

function customerPayload(array $data): array
{
    $confidential = filter_var($data['is_confidential'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
    return [
        'first_name' => requiredString($data, 'first_name', 50),
        'last_name' => optionalString($data, 'last_name', 50),
        'email' => validEmail($data),
        'phone' => optionalString($data, 'phone', 20),
        'is_confidential' => $confidential,
        'company_id' => positiveInt($data, 'company_id'),
        'owner_rep_id' => isset($data['owner_rep_id']) ? positiveInt($data, 'owner_rep_id') : DEMO_REP_ID,
    ];
}

function leadPayload(array $data): array
{
    return [
        'first_name' => requiredString($data, 'first_name', 50),
        'last_name' => optionalString($data, 'last_name', 50),
        'email' => validEmail($data),
        'phone' => optionalString($data, 'phone', 20),
        'source' => optionalString($data, 'source', 50),
        'status' => isset($data['status']) ? oneOf($data, 'status', ['new','contacted','qualified','disqualified','converted']) : 'new',
        'assigned_rep_id' => isset($data['assigned_rep_id']) ? positiveInt($data, 'assigned_rep_id') : DEMO_REP_ID,
        'company_id' => !empty($data['company_id']) ? positiveInt($data, 'company_id') : null,
    ];
}

function validAmount(array $data, string $key): float
{
    $value = $data[$key] ?? null;
    if (!is_numeric($value) || (float)$value < 0) errorResponse("The {$key} field must be a non-negative number.", 422);
    return (float)$value;
}

function optionalDate(array $data, string $key): ?string
{
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '') return null;
    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) errorResponse("The {$key} field must use YYYY-MM-DD format.", 422);
    return $value;
}

function requiredDateTime(array $data, string $key): string
{
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '') errorResponse("The {$key} field is required.", 422);
    $value = str_replace('T', ' ', $value);
    if (strlen($value) === 16) $value .= ':00';
    $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
    if (!$date || $date->format('Y-m-d H:i:s') !== $value) errorResponse("The {$key} field must be a valid date and time.", 422);
    return $value;
}

function assistantHistory(mixed $history): array
{
    if (!is_array($history)) {
        return [];
    }

    $clean = [];
    foreach (array_slice($history, -8) as $turn) {
        if (!is_array($turn)) {
            continue;
        }
        $role = ($turn['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
        $content = trim((string)($turn['content'] ?? ''));
        if ($content === '') {
            continue;
        }
        if (mb_strlen($content) > 2000) {
            $content = mb_substr($content, 0, 2000);
        }
        $clean[] = ['role' => $role, 'content' => $content];
    }

    return $clean;
}
