/**
 * TruequeRD - Módulo de Chat y Negociación en Tiempo Real
 * Polling cada 4s y envío asíncrono con clases puras (Cero inline styles).
 */

import { api } from '../api.js';

export function initChat() {
    const chatContainer = document.getElementById('chatMessages');
    const sendForm = document.getElementById('sendMessageForm');
    const chatInput = document.getElementById('chatInputMessage');

    if (!chatContainer) return;

    const proposalId = parseInt(chatContainer.getAttribute('data-proposal-id') || 0, 10);
    const currentUserId = parseInt(chatContainer.getAttribute('data-user-id') || 0, 10);
    const baseUrl = document.body.getAttribute('data-base-url') || '';

    if (!proposalId) return;

    function scrollChatToBottom() {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
    scrollChatToBottom();

    function getLastMessageId() {
        const msgs = chatContainer.querySelectorAll('.msg-item');
        if (msgs.length === 0) return 0;
        return parseInt(msgs[msgs.length - 1].getAttribute('data-id') || 0, 10);
    }

    if (sendForm && chatInput) {
        sendForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const text = chatInput.value.trim();
            if (!text) return;

            chatInput.value = '';
            chatInput.disabled = true;

            try {
                const endpoint = `${baseUrl}/api/chat/${proposalId}/enviar`;
                await api.post(endpoint, { mensaje: text });
                chatInput.disabled = false;
                chatInput.focus();
                await fetchNewMessages();
            } catch (err) {
                console.error('Error al enviar mensaje:', err);
                chatInput.disabled = false;
            }
        });
    }

    async function fetchNewMessages() {
        const lastId = getLastMessageId();
        try {
            const endpoint = `${baseUrl}/api/chat/${proposalId}/mensajes?after_id=${lastId}`;
            const data = await api.get(endpoint);

            if (data.success && Array.isArray(data.messages) && data.messages.length > 0) {
                data.messages.forEach(msg => {
                    const esMio = (parseInt(msg.emisor_id, 10) === currentUserId);
                    const esSistema = (msg.tipo_mensaje === 'sistema' || msg.tipo_mensaje === 'proposicion_zona_segura');

                    const div = document.createElement('div');
                    div.className = 'msg-item';
                    div.setAttribute('data-id', msg.id);

                    if (esSistema) {
                        div.classList.add('msg-system');
                        div.textContent = msg.mensaje;
                    } else {
                        div.classList.add(esMio ? 'msg-mine' : 'msg-other');

                        const textDiv = document.createElement('div');
                        textDiv.className = 'msg-text';
                        textDiv.textContent = msg.mensaje;

                        const timeDiv = document.createElement('div');
                        timeDiv.className = 'msg-time';
                        const date = new Date(msg.creado_en);
                        timeDiv.textContent = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                        div.appendChild(textDiv);
                        div.appendChild(timeDiv);
                    }

                    chatContainer.appendChild(div);
                });
                scrollChatToBottom();
            }
        } catch (err) {
            // Silenciar fallos de red transitorios en polling
        }
    }

    // Polling cada 4 segundos
    const pollInterval = setInterval(fetchNewMessages, 4000);

    // Limpiar intervalo si la página se descarga
    window.addEventListener('beforeunload', () => clearInterval(pollInterval));
}
