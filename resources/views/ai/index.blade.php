@extends('layouts.main', ['title' => 'AI Chat - duit.ku'])

@push('styles')
<style>
/* Override main-content for full screen chat */
body:has(.chat-wrapper) .main-content {
    padding: 0;
    margin: 0;
}

/* Full Width Layout */
.chat-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    flex-direction: column;
    background: #000;
    z-index: 1;
}

/* Desktop: Account for sidebar */
@media (min-width: 1024px) {
    .chat-wrapper {
        left: 80px; /* Sidebar width */
    }
}

/* Mobile: Account for bottom nav */
@media (max-width: 1023px) {
    .chat-wrapper {
        bottom: 64px; /* Bottom nav height */
    }
}

/* Chat Container */
.chat-container {
    display: flex;
    flex-direction: column;
    height: 100%;
    width: 100%;
}

/* Chat Header */
.chat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid var(--color-border);
    background: var(--color-card);
    flex-shrink: 0;
    max-width: 100%;
}

.chat-header-content {
    max-width: 800px;
    width: 100%;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Messages Area */
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 2rem 1rem;
    background: #000;
}

.chat-messages-inner {
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
}

.message {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    animation: messageSlideIn 0.3s ease-out;
}

@keyframes messageSlideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 14px;
}

.message-avatar.user {
    background: #3b82f6;
    color: white;
}

.message-avatar.ai {
    background: var(--color-card);
    border: 1px solid var(--color-border);
    color: var(--color-muted);
}

.message-content {
    flex: 1;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    line-height: 1.6;
    max-width: 75%;
    word-wrap: break-word;
    white-space: pre-wrap;
}

.message.user .message-content {
    background: var(--color-card);
    border: 1px solid var(--color-border);
}

.message.ai .message-content {
    background: transparent;
    border: none;
    padding-left: 0;
    max-width: 85%;
}

/* Chat Input */
.chat-input-container {
    padding: 1.5rem 1rem;
    border-top: 1px solid var(--color-border);
    background: #000;
    flex-shrink: 0;
}

.chat-input-wrapper {
    display: flex;
    gap: 0.75rem;
    align-items: flex-end;
    max-width: 800px;
    margin: 0 auto;
    width: 100%;
}

.chat-input {
    flex: 1;
    background: var(--color-card);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 0.875rem 1rem;
    color: var(--color-text);
    resize: none;
    min-height: 52px;
    max-height: 200px;
    font-family: inherit;
    font-size: 0.9375rem;
    line-height: 1.5;
}

.chat-input:focus {
    outline: none;
    border-color: #555;
}

.chat-input::placeholder {
    color: var(--color-muted);
}

.chat-send-btn {
    background: var(--color-card);
    color: var(--color-muted);
    border: 1px solid var(--color-border);
    border-radius: 8px;
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    flex-shrink: 0;
}

.chat-send-btn:hover:not(:disabled) {
    background: var(--color-card-hover);
    border-color: #555;
}

.chat-send-btn:not(:disabled) {
    color: #000;
    background: white;
}

.chat-send-btn:not(:disabled):hover {
    background: #e5e5e5;
}

.chat-send-btn i {
    font-size: 1.125rem;
}

.chat-send-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    background: var(--color-card);
    color: var(--color-muted);
}

/* History Sidebar (Right) */
.history-sidebar {
    position: fixed;
    top: 0;
    right: -400px;
    width: 400px;
    height: 100vh;
    background: var(--color-card);
    border-left: 1px solid var(--color-border);
    z-index: 1000;
    transition: right 0.3s ease;
    display: flex;
    flex-direction: column;
}

.history-sidebar.open {
    right: 0;
}

.history-header {
    padding: 1rem;
    border-bottom: 1px solid var(--color-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.history-content {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
}

.history-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    border-radius: 8px;
    border: 1px solid var(--color-border);
    cursor: pointer;
    transition: all 0.2s;
}

.history-item:hover {
    background: #000;
}

.history-item.active {
    border-color: var(--color-primary);
    background: #000;
}

.history-item-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.history-item-date {
    font-size: 0.75rem;
    color: var(--color-muted);
}

.history-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
}

.history-overlay.open {
    opacity: 1;
    visibility: visible;
}

/* Empty State */
.empty-chat {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    text-align: center;
    padding: 2rem;
    max-width: 700px;
    margin: 0 auto;
}

.empty-chat i {
    font-size: 3.5rem;
    color: var(--color-muted);
    margin-bottom: 1.5rem;
    opacity: 0.6;
}

/* API Key Banner */
.api-key-banner {
    padding: 1rem;
    background: #fee;
    border: 1px solid #fcc;
    border-radius: 8px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

@media (max-width: 768px) {
    .history-sidebar {
        width: 100%;
        right: -100%;
    }

    .message {
        gap: 0.5rem;
    }

    .message-avatar {
        width: 28px;
        height: 28px;
        font-size: 12px;
    }

    .message.user .message-content {
        max-width: 80%;
        padding: 0.625rem 0.875rem;
    }

    .message.ai .message-content {
        max-width: 90%;
    }

    .chat-header {
        padding: 0.75rem 1rem;
    }

    .chat-header h1 {
        font-size: 1rem;
    }

    .chat-header p {
        font-size: 0.75rem;
    }

    .chat-messages {
        padding: 1rem;
    }

    .chat-input-container {
        padding: 0.75rem 1rem;
    }

    .chat-input {
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
    }

    .chat-send-btn {
        width: 44px;
        height: 44px;
    }

    .empty-chat {
        padding: 1rem;
    }

    .empty-chat i {
        font-size: 2.5rem;
    }

    .empty-chat h2 {
        font-size: 1.125rem;
    }

    .empty-chat p {
        font-size: 0.875rem;
    }

    .filter-chip {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
    }
}
</style>
@endpush

@section('content')
<!-- Chat Wrapper - Full Screen -->
<div class="chat-wrapper">
    <!-- Chat Container -->
    <div class="chat-container">
        <!-- Header -->
        <div class="chat-header">
            <div class="chat-header-content">
                <div>
                    <h1 class="text-xl font-bold mb-xs">AI Asisten Keuangan</h1>
                    <p class="text-sm text-muted">Tanya apa saja tentang keuangan Anda</p>
                </div>
                <div class="flex gap-sm">
                    <button onclick="openApiKeyModal()" class="text-muted hover:text-white" title="API Key">
                        <i class="fas fa-key"></i>
                    </button>
                    <button onclick="toggleHistory()" class="text-muted hover:text-white" title="History">
                        <i class="fas fa-history"></i>
                    </button>
                    <button onclick="newChat()" class="text-muted hover:text-white" title="Chat Baru">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="chat-messages" id="chatMessages">
            <div class="chat-messages-inner" id="chatMessagesInner">
                <div class="empty-chat" id="emptyState">
                    <i class="fas fa-comments"></i>
                    <h2 class="text-xl font-bold mb-sm">Mulai Percakapan</h2>
                    <p class="text-muted mb-lg">Tanyakan tentang keuangan Anda, tips mengelola uang, atau analisis transaksi</p>

                    <!-- Suggestion Chips -->
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; justify-content: center;">
                        <button onclick="sendSuggestion('Berapa total pengeluaran saya bulan ini?')" class="filter-chip">
                            Berapa total pengeluaran bulan ini?
                        </button>
                        <button onclick="sendSuggestion('Tips mengelola hutang dengan baik?')" class="filter-chip">
                            Tips mengelola hutang
                        </button>
                        <button onclick="sendSuggestion('Analisis pola keuangan saya')" class="filter-chip">
                            Analisis pola keuangan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="chat-input-container">
            <div class="chat-input-wrapper">
                <textarea
                    id="chatInput"
                    class="chat-input"
                    placeholder="Ketik pesan Anda..."
                    rows="1"
                    onkeydown="handleInputKeydown(event)"
                ></textarea>
                <button id="sendBtn" class="chat-send-btn" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- History Sidebar -->
<div class="history-overlay" id="historyOverlay" onclick="toggleHistory()"></div>
<div class="history-sidebar" id="historySidebar">
    <div class="history-header">
        <h2 class="font-bold">Riwayat Chat</h2>
        <button onclick="toggleHistory()" class="text-muted hover:text-white">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="history-content" id="historyContent">
        <!-- Will be populated by JS -->
    </div>
</div>

<!-- API Key Modal -->
<x-modal id="apiKeyModal">
    <h2 class="text-xl font-bold mb-md">Pengaturan API Key</h2>
    <p class="text-sm text-muted mb-lg">Masukkan Gemini API key Anda untuk menggunakan fitur AI Chat</p>

    <x-field label="Gemini API Key" name="apiKey">
        <x-input
            type="password"
            id="apiKeyInput"
            placeholder="Masukkan API key Anda"
        />
    </x-field>

    <div class="flex gap-md mt-lg">
        <x-button variant="primary" onclick="saveApiKey()" fullWidth>
            Simpan
        </x-button>
        <x-button variant="ghost" onclick="closeModal('apiKeyModal')" fullWidth>
            Batal
        </x-button>
    </div>
</x-modal>
@endsection

@push('scripts')
<script>
// Chat State
let currentSessionId = null;
let chatSessions = [];
let isTyping = false;

document.addEventListener('DOMContentLoaded', function() {
    loadChatState();
    loadHistory();

    // Auto resize textarea
    const chatInput = document.getElementById('chatInput');
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 150) + 'px';
    });

    // Load API key if exists
    if (window.__state && window.__state.aiApiKey) {
        document.getElementById('apiKeyInput').value = window.__state.aiApiKey;
    }
});

function loadChatState() {
    if (!window.__state.chatSessions) {
        window.__state.chatSessions = [];
    }
    chatSessions = window.__state.chatSessions;

    // Start new session if none exists
    if (chatSessions.length === 0) {
        newChat();
    } else {
        // Load last session
        loadSession(chatSessions[0].id);
    }
}

function newChat() {
    currentSessionId = Date.now();
    const newSession = {
        id: currentSessionId,
        title: 'Chat Baru',
        messages: [],
        createdAt: new Date().toISOString()
    };

    chatSessions.unshift(newSession);
    window.__state.chatSessions = chatSessions;
    window.saveState();

    renderMessages([]);
    loadHistory();
}

function loadSession(sessionId) {
    currentSessionId = sessionId;
    const session = chatSessions.find(s => s.id === sessionId);
    if (session) {
        renderMessages(session.messages);
    }
    loadHistory();
}

function renderMessages(messages) {
    const container = document.getElementById('chatMessagesInner');
    const emptyState = document.getElementById('emptyState');

    if (messages.length === 0) {
        emptyState.style.display = 'flex';
        container.innerHTML = '';
        return;
    }

    emptyState.style.display = 'none';

    let html = '';
    messages.forEach(msg => {
        html += `
            <div class="message ${msg.role}">
                <div class="message-avatar ${msg.role}">
                    <i class="fas fa-${msg.role === 'user' ? 'user' : 'robot'}"></i>
                </div>
                <div class="message-content">
                    ${msg.content}
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    scrollToBottom();
}

function scrollToBottom() {
    const container = document.getElementById('chatMessages');
    setTimeout(() => {
        container.scrollTop = container.scrollHeight;
    }, 100);
}

function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();

    if (!message || isTyping) return;

    // Add user message
    addMessage('user', message);
    input.value = '';
    input.style.height = 'auto';

    // Simulate AI response
    isTyping = true;
    document.getElementById('sendBtn').disabled = true;

    setTimeout(() => {
        const response = generateDummyResponse(message);
        addMessage('ai', response);
        isTyping = false;
        document.getElementById('sendBtn').disabled = false;
    }, 1500);
}

function sendSuggestion(text) {
    document.getElementById('chatInput').value = text;
    sendMessage();
}

function addMessage(role, content) {
    const session = chatSessions.find(s => s.id === currentSessionId);
    if (!session) return;

    const message = { role, content, timestamp: new Date().toISOString() };
    session.messages.push(message);

    // Update session title from first message
    if (session.messages.length === 1 && role === 'user') {
        session.title = content.substring(0, 50) + (content.length > 50 ? '...' : '');
    }

    window.__state.chatSessions = chatSessions;
    window.saveState();

    renderMessages(session.messages);
    loadHistory();
}

function generateDummyResponse(userMessage) {
    const lowerMsg = userMessage.toLowerCase();

    if (lowerMsg.includes('pengeluaran') || lowerMsg.includes('expense')) {
        const totalExpense = window.__state.transactions
            ?.filter(t => t.type === 'expense')
            .reduce((sum, t) => sum + t.amount, 0) || 0;
        return `Berdasarkan data Anda, total pengeluaran Anda adalah ${window.formatRupiah(totalExpense)}. Pengeluaran terbesar Anda ada di kategori Makanan dan Utilitas.`;
    }

    if (lowerMsg.includes('hutang') || lowerMsg.includes('debt')) {
        const totalDebt = window.calculateTotalDebts ? window.calculateTotalDebts() : 0;
        return `Anda memiliki total hutang sebesar ${window.formatRupiah(totalDebt)}. Saya sarankan untuk membuat prioritas pelunasan dimulai dari hutang dengan bunga tertinggi.`;
    }

    if (lowerMsg.includes('tips') || lowerMsg.includes('saran')) {
        return `Berikut beberapa tips mengelola keuangan:\n\n1. Buat anggaran bulanan dan patuhi 50/30/20 rule\n2. Sisihkan minimal 20% penghasilan untuk tabungan\n3. Lunasi hutang dengan bunga tinggi terlebih dahulu\n4. Hindari hutang konsumtif\n5. Bangun dana darurat minimal 3-6 bulan pengeluaran`;
    }

    if (lowerMsg.includes('analisis') || lowerMsg.includes('laporan')) {
        return `Analisis keuangan Anda:\n\n📊 Total Aset: ${window.formatRupiah((window.__state.bank || 0) + (window.__state.cash || 0))}\n💰 Bank: ${window.formatRupiah(window.__state.bank || 0)}\n💵 Cash: ${window.formatRupiah(window.__state.cash || 0)}\n\n📈 Kesehatan finansial Anda tergolong baik. Pertahankan pola menabung dan hindari hutang konsumtif.`;
    }

    return `Terima kasih atas pertanyaan Anda! Saya adalah asisten AI keuangan untuk membantu Anda mengelola keuangan dengan lebih baik. Saya dapat membantu:\n\n- Analisis transaksi dan pola pengeluaran\n- Tips mengelola hutang dan tabungan\n- Saran perencanaan keuangan\n- Menjawab pertanyaan umum tentang keuangan\n\nAda yang bisa saya bantu?`;
}

function handleInputKeydown(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
    }
}

// History Functions
function toggleHistory() {
    const sidebar = document.getElementById('historySidebar');
    const overlay = document.getElementById('historyOverlay');

    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
}

function loadHistory() {
    const container = document.getElementById('historyContent');

    if (chatSessions.length === 0) {
        container.innerHTML = '<p class="text-muted text-center">Belum ada riwayat chat</p>';
        return;
    }

    let html = '';
    chatSessions.forEach(session => {
        const isActive = session.id === currentSessionId;
        const date = new Date(session.createdAt);
        const dateStr = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

        html += `
            <div class="history-item ${isActive ? 'active' : ''}" onclick="loadSession(${session.id})">
                <div class="history-item-title">${session.title}</div>
                <div class="history-item-date">${dateStr} • ${session.messages.length} pesan</div>
            </div>
        `;
    });

    container.innerHTML = html;
}

// API Key Functions
function openApiKeyModal() {
    const modal = document.getElementById('apiKeyModal');
    if (modal) {
        modal.style.display = 'block';
    }
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'none';
    }
}

function saveApiKey() {
    const apiKey = document.getElementById('apiKeyInput').value.trim();

    if (!apiKey) {
        window.showToast('API Key tidak boleh kosong', 'error', 2000);
        return;
    }

    if (!window.__state) {
        window.__state = {};
    }

    window.__state.aiApiKey = apiKey;
    window.saveState();

    window.showToast('API Key berhasil disimpan', 'success', 2000);
    closeModal('apiKeyModal');
}
</script>
@endpush
