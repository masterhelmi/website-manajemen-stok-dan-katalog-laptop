const Chatbot = (() => {
    const STORAGE_KEY = 'chatbot_history';
    const MAX_HISTORY = 20;

    const widget = document.getElementById('chatbot-widget');
    if (!widget) return;

    const endpoint = widget.dataset.endpoint;
    const toggleBtn = document.getElementById('chatbot-toggle');
    const closeBtn = document.getElementById('chatbot-close');
    const resetBtn = document.getElementById('chatbot-reset');
    const chatWindow = document.getElementById('chatbot-window');
    const messagesContainer = document.getElementById('chatbot-messages');
    const loadingEl = document.getElementById('chatbot-loading');
    const form = document.getElementById('chatbot-form');
    const input = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send');

    const openIcon = toggleBtn.querySelector('.fa-comment-dots');
    const closeIcon = toggleBtn.querySelector('.fa-times');

    let isOpen = false;

    function loadHistory() {
        try {
            const data = sessionStorage.getItem(STORAGE_KEY);
            return data ? JSON.parse(data) : [];
        } catch {
            return [];
        }
    }

    function saveHistory(history) {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
        } catch {}
    }

    function renderHistory() {
        const history = loadHistory();

        messagesContainer.innerHTML = '';

        const greeting = document.createElement('div');
        greeting.className = 'chat-message bot-message';
        greeting.innerHTML = `<div class="message-content">Halo! 👋 Saya asisten rekomendasi laptop dari <strong>Karya Notebook Komputer</strong>.<br><br>Ceritakan kebutuhan Anda, dan saya akan bantu menemukan laptop yang tepat! 😊<br><br><em>Contoh: "Saya cari laptop untuk desain grafis budget 10 jutaan"</em></div>`;
        messagesContainer.appendChild(greeting);

        history.forEach(entry => {
            addMessage(entry.user, 'user');
            if (entry.assistant) {
                addMessage(entry.assistant, 'bot');
            }
        });

        scrollToBottom();
    }

    function addMessage(text, sender) {
        const div = document.createElement('div');
        div.className = `chat-message ${sender}-message`;

        if (sender === 'bot') {
            const formatted = formatBotMessage(text);
            div.innerHTML = `<div class="message-content">${formatted}</div>`;
        } else {
            div.innerHTML = `<div class="message-content">${escapeHtml(text)}</div>`;
        }

        messagesContainer.appendChild(div);
        scrollToBottom();
    }

    function formatBotMessage(text) {
        let html = escapeHtml(text);

        html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
        html = html.replace(/\n/g, '<br>');

        return html;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function scrollToBottom() {
        const body = document.getElementById('chatbot-body');
        body.scrollTop = body.scrollHeight;
    }

    function setLoading(isLoading) {
        loadingEl.style.display = isLoading ? 'flex' : 'none';
        sendBtn.disabled = isLoading;
        input.disabled = isLoading;
    }

    async function sendMessage(message) {
        if (!message.trim()) return;

        addMessage(message.trim(), 'user');
        input.value = '';
        setLoading(true);

        const history = loadHistory();

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    message: message.trim(),
                    history: history,
                }),
            });

            if (!response.ok) {
                throw new Error('Network error: ' + response.status);
            }

            const data = await response.json();
            const reply = data.reply || 'Maaf, tidak ada respons. Silakan coba lagi.';

            addMessage(reply, 'bot');

            history.push({ user: message.trim(), assistant: reply });
            if (history.length > MAX_HISTORY) {
                history.splice(0, history.length - MAX_HISTORY);
            }
            saveHistory(history);

        } catch (err) {
            console.error('Chatbot error:', err);
            addMessage('Maaf, terjadi kesalahan. Silakan coba lagi nanti.', 'bot');
        } finally {
            setLoading(false);
        }
    }

    function toggleChat() {
        isOpen = !isOpen;
        chatWindow.style.display = isOpen ? 'flex' : 'none';
        openIcon.style.display = isOpen ? 'none' : 'block';
        closeIcon.style.display = isOpen ? 'block' : 'none';

        if (isOpen) {
            renderHistory();
            input.focus();
        }
    }

    function closeChat() {
        isOpen = false;
        chatWindow.style.display = 'none';
        openIcon.style.display = 'block';
        closeIcon.style.display = 'none';
    }

    function resetChat() {
        if (confirm('Hapus percakapan ini?')) {
            sessionStorage.removeItem(STORAGE_KEY);
            renderHistory();
        }
    }

    function init() {
        toggleBtn.addEventListener('click', toggleChat);
        closeBtn.addEventListener('click', closeChat);
        resetBtn.addEventListener('click', resetChat);

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            sendMessage(input.value);
        });
    }

    document.addEventListener('DOMContentLoaded', init);

    return { toggle: toggleChat, reset: resetChat };
})();
