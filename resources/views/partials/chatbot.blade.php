<div id="chatbot-widget" data-endpoint="{{ $chatbotEndpoint ?? route('chatbot.ask') }}">
    <button id="chatbot-toggle" class="btn rounded-circle shadow d-flex align-items-center justify-content-center" type="button">
        <i class="fas fa-comment-dots fs-4"></i>
        <i class="fas fa-times fs-4" style="display: none;"></i>
    </button>

    <div id="chatbot-window" class="shadow-lg rounded-3" style="display: none;">
        <div id="chatbot-header" class="rounded-top d-flex align-items-center justify-content-between px-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-robot"></i>
                <span class="fw-semibold">Rekomendasi Laptop</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button id="chatbot-reset" class="btn btn-sm text-white" title="Reset percakapan">
                    <i class="fas fa-rotate-right"></i>
                </button>
                <button id="chatbot-close" class="btn btn-sm text-white" title="Tutup">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>

        <div id="chatbot-body" class="px-3 py-2">
            <div id="chatbot-messages">
                <div class="chat-message bot-message">
                    <div class="message-content">
                        Halo! 👋 Saya asisten rekomendasi laptop dari <strong>Karya Notebook Komputer</strong>.
                        <br><br>
                        Ceritakan kebutuhan Anda, dan saya akan bantu menemukan laptop yang tepat! 😊
                        <br><br>
                        <em>Contoh: "Saya cari laptop untuk desain grafis budget 10 jutaan"</em>
                    </div>
                </div>
            </div>
            <div id="chatbot-loading" style="display: none;">
                <div class="d-flex align-items-center gap-2 text-secondary">
                    <div class="spinner-border spinner-border-sm" role="status"></div>
                    <small>Mengetik...</small>
                </div>
            </div>
        </div>

        <div id="chatbot-footer" class="px-3 py-2 border-top">
            <form id="chatbot-form" class="d-flex gap-2">
                <input type="text" id="chatbot-input" class="form-control form-control-sm" placeholder="Ketik pesan..." autocomplete="off">
                <button type="submit" id="chatbot-send" class="btn btn-sm d-flex align-items-center justify-content-center">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>


