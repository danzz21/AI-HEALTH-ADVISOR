<?= $this->include('templates/header') ?>

<div class="max-w-4xl mx-auto h-screen flex flex-col">
    <!-- Header -->
    <div class="bg-white rounded-t-xl shadow-lg p-6 border-b">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                <i class="fas fa-robot text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Health Assistant AI</h1>
                <p class="text-gray-600">Tanya apapun tentang kesehatan Anda</p>
            </div>
            <div class="ml-auto">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <i class="fas fa-circle text-green-500 mr-2 animate-pulse"></i>
                    Online
                </span>
            </div>
        </div>
    </div>

    <!-- Chat Container -->
    <div class="flex-1 bg-gray-50 p-4 overflow-y-auto" id="chatContainer">
        <div class="space-y-4" id="messagesContainer">
            <!-- Welcome Message -->
            <div class="flex justify-start">
                <div class="flex items-start space-x-3 max-w-3/4">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <div class="bg-white rounded-2xl rounded-tl-none px-4 py-3 shadow-sm">
                        <p class="text-gray-800">
                            Halo! 👋 Saya AI Health Advisor. Saya di sini untuk membantu Anda dengan pertanyaan seputar kesehatan, 
                            kebugaran, nutrisi, dan gaya hidup sehat. Apa yang bisa saya bantu hari ini?
                        </p>
                        <div class="mt-3 text-xs text-gray-500">
                            <p class="font-semibold">Contoh pertanyaan:</p>
                            <ul class="list-disc list-inside mt-1 space-y-1">
                                <li>"Bagaimana cara menurunkan berat badan?"</li>
                                <li>"Berapa jam tidur yang ideal?"</li>
                                <li>"Apa makanan sehat untuk jantung?"</li>
                                <li>"Cara mengatur tekanan darah tinggi?"</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conversation History -->
            <?php if (!empty($conversationHistory)): ?>
                <?php foreach ($conversationHistory as $chat): ?>
                    <!-- User Message -->
                    <div class="flex justify-end">
                        <div class="max-w-3/4">
                            <div class="bg-blue-600 text-white rounded-2xl rounded-br-none px-4 py-3 shadow-sm">
                                <p><?= $chat['user_message'] ?></p>
                            </div>
                            <div class="text-xs text-gray-500 text-right mt-1">
                                <?= date('H:i', strtotime($chat['created_at'])) ?>
                            </div>
                        </div>
                    </div>

                    <!-- AI Response -->
                    <div class="flex justify-start">
                        <div class="flex items-start space-x-3 max-w-3/4">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-robot text-white text-sm"></i>
                            </div>
                            <div class="bg-white rounded-2xl rounded-tl-none px-4 py-3 shadow-sm">
                                <p class="text-gray-800"><?= $chat['ai_response'] ?></p>
                                <div class="text-xs text-gray-500 mt-1">
                                    <?= date('H:i', strtotime($chat['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Input Area -->
    <div class="bg-white rounded-b-xl shadow-lg p-4 border-t">
        <form id="chatForm" class="flex space-x-4">
            <?= csrf_field() ?>
            <div class="flex-1">
                <input type="text" 
                       id="messageInput"
                       placeholder="Ketik pertanyaan kesehatan Anda..."
                       class="w-full px-4 py-3 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       required>
            </div>
            <button type="submit" 
                    class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
        
        <!-- Quick Actions -->
        <div class="flex flex-wrap gap-2 mt-3">
            <button onclick="quickQuestion('Bagaimana cara menurunkan berat badan?')" 
                    class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full hover:bg-gray-200 transition">
                💪 Turunkan Berat
            </button>
            <button onclick="quickQuestion('Berapa jam tidur yang ideal?')" 
                    class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full hover:bg-gray-200 transition">
                😴 Pola Tidur
            </button>
            <button onclick="quickQuestion('Makanan sehat untuk jantung?')" 
                    class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full hover:bg-gray-200 transition">
                ❤️ Makanan Sehat
            </button>
            <button onclick="quickQuestion('Cara mengatur tekanan darah?')" 
                    class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full hover:bg-gray-200 transition">
                🩸 Tekanan Darah
            </button>
        </div>
    </div>
</div>

<!-- Loading Indicator -->
<div id="typingIndicator" class="hidden flex justify-start mb-4">
    <div class="flex items-start space-x-3 max-w-3/4">
        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-robot text-white text-sm"></i>
        </div>
        <div class="bg-white rounded-2xl rounded-tl-none px-4 py-3 shadow-sm">
            <div class="flex space-x-1">
                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatContainer = document.getElementById('chatContainer');
    const messagesContainer = document.getElementById('messagesContainer');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const typingIndicator = document.getElementById('typingIndicator');

    // Scroll to bottom
    function scrollToBottom() {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    // Add message to chat
    function addMessage(message, isUser = false) {
        const messageDiv = document.createElement('div');
        const timestamp = new Date().toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });

        if (isUser) {
            messageDiv.className = 'flex justify-end';
            messageDiv.innerHTML = `
                <div class="max-w-3/4">
                    <div class="bg-blue-600 text-white rounded-2xl rounded-br-none px-4 py-3 shadow-sm">
                        <p>${message}</p>
                    </div>
                    <div class="text-xs text-gray-500 text-right mt-1">
                        ${timestamp}
                    </div>
                </div>
            `;
        } else {
            messageDiv.className = 'flex justify-start';
            messageDiv.innerHTML = `
                <div class="flex items-start space-x-3 max-w-3/4">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <div class="bg-white rounded-2xl rounded-tl-none px-4 py-3 shadow-sm">
                        <p class="text-gray-800">${message}</p>
                        <div class="text-xs text-gray-500 mt-1">
                            ${timestamp}
                        </div>
                    </div>
                </div>
            `;
        }

        messagesContainer.appendChild(messageDiv);
        scrollToBottom();
    }

    // Send message
    async function sendMessage(message) {
    // Add user message
    addMessage(message, true);
    messageInput.value = '';

    // Get CSRF token
    const csrfToken = document.querySelector('input[name="<?= csrf_token() ?>"]')?.value;
    
    // Show typing indicator
    messagesContainer.appendChild(typingIndicator);
    typingIndicator.classList.remove('hidden');
    scrollToBottom();

    try {
        // Prepare form data with CSRF protection
        const formData = new FormData();
        formData.append('message', message);
        if (csrfToken) {
            formData.append('<?= csrf_token() ?>', csrfToken);
        }

        const response = await fetch('/chatbot/send', {
            method: 'POST',
            body: formData
        });

        // Check if response is OK
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        // Remove typing indicator
        typingIndicator.classList.add('hidden');
        typingIndicator.remove();

        if (data.success) {
            addMessage(data.ai_response);
        } else {
            addMessage('Maaf, terjadi kesalahan: ' + (data.error || 'Silakan coba lagi.'));
        }
    } catch (error) {
        console.error('Error:', error);
        typingIndicator.classList.add('hidden');
        typingIndicator.remove();
        
        // More specific error messages
        if (error.name === 'TypeError' && error.message.includes('fetch')) {
            addMessage('Maaf, terjadi kesalahan koneksi. Periksa internet Anda dan coba lagi.');
        } else if (error.message.includes('HTTP error')) {
            addMessage('Maaf, server sedang sibuk. Silakan coba lagi dalam beberapa saat.');
        } else {
            addMessage('Maaf, terjadi kesalahan. Silakan coba lagi.');
        }
    }
}

// Improved addMessage function dengan better formatting
function addMessage(message, isUser = false) {
    const messageDiv = document.createElement('div');
    const timestamp = new Date().toLocaleTimeString('id-ID', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });

    if (isUser) {
        messageDiv.className = 'flex justify-end mb-4';
        messageDiv.innerHTML = `
            <div class="max-w-[80%]">
                <div class="bg-blue-600 text-white rounded-2xl rounded-br-none px-4 py-3 shadow-sm">
                    <p class="whitespace-pre-wrap break-words">${message}</p>
                </div>
                <div class="text-xs text-gray-500 text-right mt-1">
                    ${timestamp}
                </div>
            </div>
        `;
    } else {
        messageDiv.className = 'flex justify-start mb-4';
        messageDiv.innerHTML = `
            <div class="flex items-start space-x-3 max-w-[80%]">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-robot text-white text-sm"></i>
                </div>
                <div class="bg-white rounded-2xl rounded-tl-none px-4 py-3 shadow-sm flex-1">
                    <p class="text-gray-800 whitespace-pre-wrap break-words">${message}</p>
                    <div class="text-xs text-gray-500 mt-2 flex justify-between items-center">
                        <span class="text-green-600 flex items-center">
                            <i class="fas fa-shield-check mr-1 text-xs"></i>
                            AI Health Advisor
                        </span>
                        <span>${timestamp}</span>
                    </div>
                </div>
            </div>
        `;
    }

    messagesContainer.appendChild(messageDiv);
    scrollToBottom();
}

// Improved scroll function
function scrollToBottom() {
    setTimeout(() => {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }, 100);
}

// Enhanced quick question function dengan loading state
function quickQuestion(question) {
    messageInput.value = question;
    
    // Trigger send after a short delay
    setTimeout(() => {
        if (messageInput.value.trim()) {
            sendMessage(messageInput.value);
        }
    }, 100);
}

// Add input validation and enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Enter key to send message
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            const message = this.value.trim();
            if (message) {
                sendMessage(message);
            }
        }
    });

    // Auto-resize textarea (if using textarea instead of input)
    if (messageInput.tagName === 'TEXTAREA') {
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    }

    // Focus input on load
    messageInput.focus();

    // Add paste event handler
    messageInput.addEventListener('paste', function(e) {
        setTimeout(() => {
            this.value = this.value.trim();
        }, 10);
    });
});

// Add network status indicator
function updateNetworkStatus() {
    const statusElement = document.getElementById('networkStatus');
    if (statusElement) {
        if (navigator.onLine) {
            statusElement.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800';
            statusElement.innerHTML = '<i class="fas fa-wifi mr-2"></i>Online';
        } else {
            statusElement.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800';
            statusElement.innerHTML = '<i class="fas fa-wifi-slash mr-2"></i>Offline';
        }
    }
}

// Listen to online/offline events
window.addEventListener('online', updateNetworkStatus);
window.addEventListener('offline', updateNetworkStatus);

// Initial network status check
updateNetworkStatus();

// Add retry functionality for failed messages
function retryLastMessage() {
    const lastUserMessage = messagesContainer.querySelector('.flex.justify-end:last-child p');
    if (lastUserMessage) {
        const message = lastUserMessage.textContent;
        sendMessage(message);
    }
}

// Add clear conversation function
function clearConversation() {
    if (confirm('Apakah Anda yakin ingin menghapus riwayat percakapan?')) {
        messagesContainer.innerHTML = `
            <div class="flex justify-start">
                <div class="flex items-start space-x-3 max-w-3/4">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <div class="bg-white rounded-2xl rounded-tl-none px-4 py-3 shadow-sm">
                        <p class="text-gray-800">
                            Halo! 👋 Percakapan telah dibersihkan. Saya AI Health Advisor siap membantu Anda dengan pertanyaan seputar kesehatan!
                        </p>
                    </div>
                </div>
            </div>
        `;
        scrollToBottom();
    }
}

    // Form submission
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = messageInput.value.trim();
        
        if (message) {
            sendMessage(message);
        }
    });

    // Quick question function
    window.quickQuestion = function(question) {
        messageInput.value = question;
        sendMessage(question);
    }

    // Auto-focus input
    messageInput.focus();

    // Scroll to bottom on load
    scrollToBottom();
});
</script>

<?= $this->include('templates/footer') ?>