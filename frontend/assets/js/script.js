(function () {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
    const apiMeta = $('meta[name="backend-api"]');
    const csrfMeta = $('meta[name="csrf-token"]');
    const API_URL = apiMeta ? apiMeta.content : '../../backend/api/index.php';

    function refreshIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function showToast(message) {
        const region = $('#toastRegion');
        if (!region || !message) return;
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.textContent = message;
        region.appendChild(toast);
        window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(6px)';
            window.setTimeout(() => toast.remove(), 220);
        }, 3200);
    }

    async function apiRequest(resource, { action = '', method = 'GET', data = {}, query = {} } = {}) {
        const url = new URL(API_URL, window.location.href);
        url.searchParams.set('resource', resource);
        if (action) url.searchParams.set('action', action);
        Object.entries(query).forEach(([key, value]) => url.searchParams.set(key, value));
        const options = { method, headers: { 'Accept': 'application/json' } };
        if (method !== 'GET') {
            options.headers['Content-Type'] = 'application/json';
            options.headers['X-CSRF-Token'] = csrfMeta ? csrfMeta.content : '';
            options.body = JSON.stringify(data);
        }
        const response = await fetch(url.toString(), options);
        let payload;
        try { payload = await response.json(); }
        catch { throw new Error('Server did not return a valid JSON response.'); }
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || `Request failed (${response.status}).`);
        }
        return payload.data;
    }

    function setupToasts() {
        $$('[data-toast]').forEach((element) => {
            element.addEventListener('click', (event) => {
                if (element.matches('a')) event.preventDefault();
                showToast(element.getAttribute('data-toast'));
            });
        });
    }

    function setupMobileSidebar() {
        const sidebar = $('#sidebar');
        const menuButton = $('#mobileMenuButton');
        if (!sidebar || !menuButton) return;
        menuButton.addEventListener('click', () => sidebar.classList.toggle('open'));
        document.addEventListener('click', (event) => {
            if (window.innerWidth > 760 || !sidebar.classList.contains('open')) return;
            if (!sidebar.contains(event.target) && !menuButton.contains(event.target)) sidebar.classList.remove('open');
        });
    }

    function setupModal() {
        $$('[data-open-modal]').forEach((button) => {
            button.addEventListener('click', () => {
                const modal = document.getElementById(button.dataset.openModal);
                if (!modal) return;
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
            });
        });
        $$('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', () => {
                const modal = button.closest('.modal-backdrop');
                if (modal) { modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true'); }
            });
        });
        $$('.modal-backdrop').forEach((modal) => modal.addEventListener('click', (event) => {
            if (event.target === modal) { modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true'); }
        }));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') $$('.modal-backdrop.open').forEach((modal) => modal.classList.remove('open'));
        });
    }

    function filterItems(input, items) {
        const query = input.value.trim().toLowerCase();
        items.forEach((item) => { item.hidden = !item.textContent.toLowerCase().includes(query); });
    }

    function setupTableSearch() {
        $$('[data-table-search]').forEach((input) => {
            const target = document.getElementById(input.dataset.tableSearch);
            if (!target) return;
            const getItems = () => target.matches('table') ? $$('tbody tr', target) : $$('[data-conversation-row]', target);
            input.addEventListener('input', () => filterItems(input, getItems()));
        });
        $$('[data-global-search]').forEach((input) => {
            input.addEventListener('input', () => {
                const rows = $$('table.data-table tbody tr');
                const conversations = $$('[data-conversation-row]');
                if (rows.length) filterItems(input, rows);
                if (conversations.length) filterItems(input, conversations);
            });
            input.addEventListener('keydown', (event) => { if (event.key === 'Escape') input.value = ''; });
        });
    }

    async function setupDataActions() {
        $$('[data-approve], [data-reject]').forEach((button) => {
            button.addEventListener('click', async () => {
                const item = button.closest('[data-approval-item]');
                if (!item) return;
                const id = Number(item.dataset.aiActionId);
                const decision = button.hasAttribute('data-approve') ? 'approved' : 'rejected';
                if (!id) return showToast('Approval record ID is missing.');
                button.disabled = true;
                try {
                    await apiRequest('ai-actions', { action: 'review', method: 'POST', data: { ai_action_id: id, decision } });
                    showToast(`Action ${decision} and saved to MySQL.`);
                    window.setTimeout(() => window.location.reload(), 650);
                } catch (error) {
                    button.disabled = false;
                    showToast(error.message);
                }
            });
        });

        $$('[data-task-toggle]').forEach((input) => {
            input.addEventListener('change', async () => {
                const id = Number(input.dataset.taskToggle);
                const status = input.checked ? 'done' : 'pending';
                input.disabled = true;
                try {
                    await apiRequest('tasks', { action: 'status', method: 'POST', data: { task_id: id, status } });
                    showToast('Task status saved to MySQL.');
                    window.setTimeout(() => window.location.reload(), 450);
                } catch (error) {
                    input.checked = !input.checked;
                    input.disabled = false;
                    showToast(error.message);
                }
            });
        });

        $$('[data-meeting-status]').forEach((select) => {
            select.addEventListener('change', async () => {
                const id = Number(select.dataset.meetingStatus);
                select.disabled = true;
                try {
                    await apiRequest('meetings', { action: 'status', method: 'POST', data: { meeting_id: id, status: select.value } });
                    showToast('Meeting status saved to MySQL.');
                    window.setTimeout(() => window.location.reload(), 450);
                } catch (error) { select.disabled = false; showToast(error.message); }
            });
        });

        $$('[data-opportunity-stage]').forEach((select) => {
            select.addEventListener('change', async () => {
                const id = Number(select.dataset.opportunityStage);
                select.disabled = true;
                try {
                    await apiRequest('opportunities', { action: 'stage', method: 'POST', data: { opportunity_id: id, stage: select.value } });
                    showToast('Opportunity stage and history saved to MySQL.');
                    window.setTimeout(() => window.location.reload(), 450);
                } catch (error) { select.disabled = false; showToast(error.message); }
            });
        });

        $$('[data-convert-lead]').forEach((button) => {
            button.addEventListener('click', async () => {
                const id = Number(button.dataset.convertLead);
                const selector = $(`[data-convert-company="${id}"]`);
                const companyId = Number(selector ? selector.value : 0);
                if (!companyId) return showToast('Select a company before converting this lead.');
                button.disabled = true;
                try {
                    await apiRequest('leads', { action: 'convert', method: 'POST', data: { lead_id: id, company_id: companyId } });
                    showToast('Lead converted into a customer.');
                    window.setTimeout(() => window.location.reload(), 500);
                } catch (error) { button.disabled = false; showToast(error.message); }
            });
        });

        $$('[data-api-form]').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const resource = form.dataset.apiForm;
                const submit = $('button[type="submit"]', form);
                const formData = new FormData(form);
                const data = Object.fromEntries(formData.entries());
                if (form.querySelector('[name="is_confidential"]')) {
                    data.is_confidential = form.querySelector('[name="is_confidential"]').checked;
                }
                if (resource === 'tasks') data.created_by = 'rep';
                if (submit) { submit.disabled = true; submit.dataset.originalText = submit.textContent; submit.textContent = 'Saving...'; }
                try {
                    await apiRequest(resource, { method: 'POST', data });
                    showToast('Record saved to MySQL.');
                    window.setTimeout(() => window.location.reload(), 500);
                } catch (error) {
                    if (submit) { submit.disabled = false; submit.textContent = submit.dataset.originalText || 'Save'; }
                    showToast(error.message);
                }
            });
        });
    }

    function appendAiMessage(text, isUser) {
        const body = $('#aiChatBody');
        if (!body) return;
        const welcome = $('.ai-welcome', body);
        if (welcome) welcome.remove();
        const row = document.createElement('div');
        row.className = `chat-message-row ${isUser ? 'user-message' : 'ai-message'}`;
        if (!isUser) {
            const icon = document.createElement('span'); icon.className = 'chat-ai-avatar'; icon.textContent = '✦'; row.appendChild(icon);
        }
        const content = document.createElement('div'); content.className = 'ai-message-content';
        const label = document.createElement('small'); label.textContent = isUser ? 'YOU · JUST NOW' : 'NETGURU AI · GEMINI + MYSQL';
        const bubble = document.createElement('div'); bubble.className = `ai-message-bubble${isUser ? ' user-ai-bubble' : ''}`; bubble.textContent = text;
        content.append(label, bubble); row.appendChild(content); body.appendChild(row); body.scrollTop = body.scrollHeight; return row;
    }

    function setupAiChat() {
        const form = $('#aiChatForm');
        const input = $('#aiPromptInput');
        const body = $('#aiChatBody');
        if (!form || !input || !body) return;

        // The recent turns stay in this browser tab and are sent to PHP with each question.
        // The server trims and validates the history before passing it to Gemini.
        let chatHistory = [];

        const submitPrompt = async (prompt) => {
            const query = (prompt || input.value).trim();
            if (!query) return;
            if (query.length > 2000) {
                appendAiMessage('Please keep each question under 2,000 characters.', false);
                return;
            }

            appendAiMessage(query, true);
            input.value = '';
            const submit = $('button[type="submit"]', form);
            if (submit) submit.disabled = true;

            // Show a temporary typing response while the PHP server calls the LLM.
            const waitingRow = appendAiMessage('Thinking through your sales data…', false);
            if (waitingRow) waitingRow.classList.add('ai-message-pending');

            try {
                const data = await apiRequest('assistant', {
                    method: 'POST',
                    data: { query, history: chatHistory.slice(-8) }
                });
                if (waitingRow) waitingRow.remove();
                const answer = data.answer || 'I could not generate a response for that question.';
                appendAiMessage(answer, false);
                chatHistory.push({ role: 'user', content: query });
                chatHistory.push({ role: 'assistant', content: answer });
                chatHistory = chatHistory.slice(-8);
            } catch (error) {
                if (waitingRow) waitingRow.remove();
                appendAiMessage(`I could not generate an AI response: ${error.message}`, false);
            } finally {
                if (submit) submit.disabled = false;
                input.focus();
            }
        };

        form.addEventListener('submit', (event) => { event.preventDefault(); submitPrompt(); });
        $$('[data-prompt]').forEach((button) => button.addEventListener('click', () => submitPrompt(button.dataset.prompt)));
        const incomingPrompt = new URLSearchParams(window.location.search).get('prompt');
        if (incomingPrompt) { input.value = incomingPrompt; submitPrompt(incomingPrompt); }
        const clear = $('#clearAiChat');
        if (clear) clear.addEventListener('click', () => {
            chatHistory = [];
            body.innerHTML = '<div class="chat-message-row ai-message"><span class="chat-ai-avatar">✦</span><div class="ai-message-content"><small>NETGURU AI · GEMINI + MYSQL</small><div class="ai-message-bubble">New conversation started. Ask me about customers, leads, sales pipeline, previous interactions or follow-up activities.</div></div></div>';
            refreshIcons();
        });
    }

    function setupMessageForm() {
        const form = $('#messageForm');
        if (!form) return;
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const input = $('#messageInput');
            const content = input ? input.value.trim() : '';
            if (!content) return;
            const button = $('button[type="submit"]', form);
            if (button) button.disabled = true;
            try {
                await apiRequest('conversations', { action: 'send-message', method: 'POST', data: { conversation_id: Number(form.dataset.conversationId), content } });
                showToast('Message saved to the conversation.');
                window.setTimeout(() => window.location.reload(), 450);
            } catch (error) { showToast(error.message); if (button) button.disabled = false; }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        refreshIcons();
        setupToasts();
        setupMobileSidebar();
        setupModal();
        setupTableSearch();
        setupDataActions();
        $$('[data-ai-prompt-link]').forEach((button) => button.addEventListener('click', () => {
            const prompt = button.dataset.prompt || '';
            window.location.href = `ai-assistant.php?prompt=${encodeURIComponent(prompt)}`;
        }));
        setupAiChat();
        setupMessageForm();
        window.setTimeout(refreshIcons, 100);
    });
})();
