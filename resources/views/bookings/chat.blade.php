@extends('layouts.app')

@section('title', __('app.chat_call_title') . ' — ' . $booking->booking_code)

@section('content')
<div class="max-w-[1170px] mx-auto px-5 sm:px-8 py-10 space-y-6">
    <!-- Top Booking & Calling Controls Bar -->
    <div class="v-card p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="rounded-[3px] border v-border v-surface-band px-2.5 py-1 text-xs font-mono v-text" dir="ltr">
                    {{ $booking->booking_code }}
                </span>
                <x-status-badge :status="$booking->status" />
            </div>
            <h1 class="mt-2.5 text-2xl font-light v-text">
                {{ $peerUser?->name }} — {{ $booking->service?->displayName() }}
            </h1>
            <p class="mt-1 text-xs v-muted" dir="ltr">
                {{ $booking->appointment_at->format('Y-m-d H:i') }}
            </p>
        </div>

        <!-- Option A (Direct Phone + Callback Request) + Option B (In-Browser WebRTC Voice Call) -->
        <div class="flex flex-wrap items-center gap-2.5">
            @if($peerPhone)
                <a href="tel:{{ $peerPhone }}" class="v-btn-outline px-4 py-2 text-xs inline-flex items-center gap-2" dir="ltr">
                    <span>📞</span>
                    <span>{{ $peerPhone }}</span>
                </a>
            @endif

            <button type="button" id="btn-request-callback" class="v-btn-outline px-4 py-2 text-xs">
                {{ __('app.request_callback_btn') }}
            </button>

            <button type="button" id="btn-start-voice-call" class="v-btn-primary px-5 py-2 text-xs font-normal inline-flex items-center gap-2">
                <span>🎙</span>
                <span>{{ __('app.start_voice_call_btn') }}</span>
            </button>
        </div>
    </div>

    <!-- Incoming / Active WebRTC Voice Call Panel -->
    <div id="webrtc-call-banner" class="hidden rounded-[3px] border v-border-strong v-surface-band p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div id="call-status-text" class="text-sm font-medium v-text">{{ __('app.call_connecting') }}</div>
            <div id="call-timer" class="text-xs font-mono v-muted mt-1" dir="ltr">00:00</div>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" id="btn-accept-call" class="hidden v-btn-primary px-4 py-2 text-xs font-normal">
                {{ __('app.accept_call_btn') }}
            </button>
            <button type="button" id="btn-reject-call" class="hidden v-btn-outline px-4 py-2 text-xs">
                {{ __('app.decline_call_btn') }}
            </button>
            <button type="button" id="btn-toggle-mute" class="hidden v-btn-outline px-4 py-2 text-xs">
                {{ __('app.mute_mic_btn') }}
            </button>
            <button type="button" id="btn-end-call" class="hidden v-btn-primary px-4 py-2 text-xs font-normal">
                {{ __('app.end_call_btn') }}
            </button>
        </div>
        <audio id="remote-audio" autoplay playsinline class="hidden"></audio>
    </div>

    <!-- Live Chat Thread -->
    <div class="v-card flex flex-col overflow-hidden">
        <div id="chat-messages-list" class="p-6 space-y-4 max-h-[460px] overflow-y-auto v-surface-alt">
            @forelse($messages as $msg)
                @php $isMine = (int) $msg->sender_id === (int) $user->id; @endphp
                <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $msg->id }}">
                    <div class="max-w-[78%] rounded-[3px] border p-3.5 text-sm {{ $isMine ? 'v-btn-primary border-transparent' : 'v-surface v-border v-text' }}">
                        <div class="text-[10px] opacity-75 mb-1 flex items-center justify-between gap-3">
                            <span>{{ $msg->sender->name }}</span>
                            <span dir="ltr">{{ $msg->created_at->format('H:i') }}</span>
                        </div>
                        @if($msg->message_type === 'call_request')
                            <div class="text-xs font-medium mb-1">📞 {{ __('app.callback_requested_badge') }}</div>
                        @endif
                        @if($msg->message)
                            <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                        @endif
                        @if($msg->attachment_path)
                            <a href="{{ route('bookings.chat.attachment', [$booking, $msg]) }}" target="_blank" class="block mt-2">
                                <img src="{{ route('bookings.chat.attachment', [$booking, $msg]) }}" alt="Attachment" class="max-h-44 rounded-[2px] border v-border">
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p id="empty-chat-hint" class="text-center text-sm v-muted py-8">{{ __('app.chat_empty_hint') }}</p>
            @endforelse
        </div>

        <form id="chat-send-form" class="p-4 border-t v-border v-surface flex flex-col gap-3">
            @csrf
            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <input type="text" id="chat-message-input" name="message" placeholder="{{ __('app.chat_input_placeholder') }}"
                       class="flex-1 vand-input px-4 py-2.5 text-sm">
                <button type="submit" class="btn s tap" style="white-space:nowrap">
                    {{ __('app.send_message_btn') }}
                </button>
            </div>
            <label class="nb-upload" data-nb-upload style="min-height:60px;padding:9px 14px"
                   data-change-label="{{ app()->getLocale() === 'fa' ? 'تغییر عکس' : 'Change Photo' }}"
                   data-ready-suffix="{{ app()->getLocale() === 'fa' ? ' • پیوست آماده ارسال' : ' • Ready to send' }}">
                <div class="nb-upload-thumb" data-nb-thumb style="width:40px;height:40px;border-radius:10px">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="M21 15l-5-5L5 21"/>
                    </svg>
                </div>
                <div class="grow" style="min-width:0">
                    <div class="b sm" data-nb-filename style="font-size:12.5px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                        {{ app()->getLocale() === 'fa' ? 'افزودن تصویر به پیام (اختیاری)' : 'Attach photo to message (optional)' }}
                    </div>
                    <div class="mute sm" data-nb-sub style="font-size:11px">JPG, PNG, WEBP</div>
                </div>
                <span class="nb-upload-btn" data-nb-btn style="padding:5px 12px;font-size:12px">{{ app()->getLocale() === 'fa' ? 'انتخاب تصویر' : 'Choose Photo' }}</span>
                <input type="file" id="chat-attachment-input" name="attachment" accept=".jpg,.jpeg,.png,.webp">
            </label>
        </form>
    </div>
</div>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const listEl = document.getElementById('chat-messages-list');
    const formEl = document.getElementById('chat-send-form');
    const msgInput = document.getElementById('chat-message-input');
    const fileInput = document.getElementById('chat-attachment-input');
    const callbackBtn = document.getElementById('btn-request-callback');

    const messagesUrl = @json(route('bookings.chat.messages', $booking));
    const storeUrl = @json(route('bookings.chat.store', $booking));
    const signalSendUrl = @json(route('bookings.call.signal', $booking));
    const signalPollUrl = @json(route('bookings.call.signals', $booking));

    let lastMsgId = {{ $messages->last()?->id ?? 0 }};

    function scrollBottom() {
        listEl.scrollTop = listEl.scrollHeight;
    }
    scrollBottom();

    function appendMessage(m) {
        if (document.querySelector(`[data-message-id="${m.id}"]`)) return;
        const hint = document.getElementById('empty-chat-hint');
        if (hint) hint.remove();

        const wrap = document.createElement('div');
        wrap.className = 'flex ' + (m.is_mine ? 'justify-end' : 'justify-start');
        wrap.setAttribute('data-message-id', m.id);

        const bubble = document.createElement('div');
        bubble.className = 'max-w-[78%] rounded-[3px] border p-3.5 text-sm ' + (m.is_mine ? 'v-btn-primary border-transparent' : 'v-surface v-border v-text');

        const meta = document.createElement('div');
        meta.className = 'text-[10px] opacity-75 mb-1 flex items-center justify-between gap-3';
        meta.innerHTML = `<span></span><span dir="ltr">${m.created_at}</span>`;
        meta.firstChild.textContent = m.sender_name;
        bubble.appendChild(meta);

        if (m.message_type === 'call_request') {
            const badge = document.createElement('div');
            badge.className = 'text-xs font-medium mb-1';
            badge.textContent = '📞 {{ __("app.callback_requested_badge") }}';
            bubble.appendChild(badge);
        }

        if (m.message) {
            const p = document.createElement('p');
            p.className = 'leading-relaxed whitespace-pre-line';
            p.textContent = m.message;
            bubble.appendChild(p);
        }

        if (m.attachment_url) {
            const a = document.createElement('a');
            a.href = m.attachment_url;
            a.target = '_blank';
            a.className = 'block mt-2';
            const img = document.createElement('img');
            img.src = m.attachment_url;
            img.className = 'max-h-44 rounded-[2px] border v-border';
            a.appendChild(img);
            bubble.appendChild(a);
        }

        wrap.appendChild(bubble);
        listEl.appendChild(wrap);
        lastMsgId = Math.max(lastMsgId, m.id);
        scrollBottom();
    }

    async function sendChat(type) {
        const fd = new FormData();
        fd.append('message_type', type);
        fd.append('message', msgInput.value);
        if (type === 'text' && fileInput.files[0]) {
            fd.append('attachment', fileInput.files[0]);
        }

        const res = await fetch(storeUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd,
        });
        if (res.ok) {
            const data = await res.json();
            appendMessage(data.message);
            if (type === 'text') {
                msgInput.value = '';
                fileInput.value = '';
                fileInput.dispatchEvent(new Event('nb-reset'));
            }
        }
    }

    formEl.addEventListener('submit', function (e) {
        e.preventDefault();
        sendChat('text');
    });

    if (callbackBtn) {
        callbackBtn.addEventListener('click', function () {
            sendChat('call_request');
        });
    }

    // Poll new messages every 2.5s
    setInterval(async function () {
        try {
            const res = await fetch(`${messagesUrl}?after_id=${lastMsgId}`, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            (data.messages || []).forEach(appendMessage);
        } catch (e) {}
    }, 2500);

    // WebRTC Voice Call State & Signaling
    const banner = document.getElementById('webrtc-call-banner');
    const statusText = document.getElementById('call-status-text');
    const timerEl = document.getElementById('call-timer');
    const startCallBtn = document.getElementById('btn-start-voice-call');
    const acceptBtn = document.getElementById('btn-accept-call');
    const rejectBtn = document.getElementById('btn-reject-call');
    const muteBtn = document.getElementById('btn-toggle-mute');
    const endBtn = document.getElementById('btn-end-call');
    const remoteAudio = document.getElementById('remote-audio');

    let pc = null;
    let localStream = null;
    let pendingOffer = null;
    let pendingIce = [];
    let timerInterval = null;
    let seconds = 0;

    function startTimer() {
        seconds = 0;
        clearInterval(timerInterval);
        timerInterval = setInterval(function () {
            seconds++;
            const m = String(Math.floor(seconds / 60)).padStart(2, '0');
            const s = String(seconds % 60).padStart(2, '0');
            timerEl.textContent = `${m}:${s}`;
        }, 1000);
    }

    function resetCallUi() {
        clearInterval(timerInterval);
        timerEl.textContent = '00:00';
        banner.classList.add('hidden');
        acceptBtn.classList.add('hidden');
        rejectBtn.classList.add('hidden');
        muteBtn.classList.add('hidden');
        endBtn.classList.add('hidden');
        pendingOffer = null;
        pendingIce = [];
        if (localStream) {
            localStream.getTracks().forEach(t => t.stop());
            localStream = null;
        }
        if (pc) {
            pc.close();
            pc = null;
        }
    }

    async function sendSignal(signalType, payloadObj) {
        await fetch(signalSendUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                signal_type: signalType,
                payload: payloadObj ? JSON.stringify(payloadObj) : null,
            }),
        });
    }

    async function initPeerConnection() {
        pc = new RTCPeerConnection({
            iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
        });

        localStream = await navigator.mediaDevices.getUserMedia({ audio: true });
        localStream.getTracks().forEach(track => pc.addTrack(track, localStream));

        pc.ontrack = function (event) {
            remoteAudio.srcObject = event.streams[0];
        };

        pc.onicecandidate = function (event) {
            if (event.candidate) {
                sendSignal('ice', event.candidate);
            }
        };
    }

    startCallBtn.addEventListener('click', async function () {
        try {
            banner.classList.remove('hidden');
            statusText.textContent = '{{ __("app.call_calling") }}';
            endBtn.classList.remove('hidden');
            muteBtn.classList.remove('hidden');

            await initPeerConnection();
            await sendSignal('ringing', {});
            const offer = await pc.createOffer();
            await pc.setLocalDescription(offer);
            await sendSignal('offer', offer);
        } catch (err) {
            statusText.textContent = '{{ __("app.mic_permission_error") }}';
            setTimeout(resetCallUi, 2500);
        }
    });

    acceptBtn.addEventListener('click', async function () {
        try {
            acceptBtn.classList.add('hidden');
            rejectBtn.classList.add('hidden');
            endBtn.classList.remove('hidden');
            muteBtn.classList.remove('hidden');
            statusText.textContent = '{{ __("app.call_connected") }}';

            await initPeerConnection();
            await pc.setRemoteDescription(new RTCSessionDescription(pendingOffer));
            for (const c of pendingIce) {
                await pc.addIceCandidate(new RTCIceCandidate(c));
            }
            pendingIce = [];
            const answer = await pc.createAnswer();
            await pc.setLocalDescription(answer);
            await sendSignal('answer', answer);
            startTimer();
        } catch (err) {
            statusText.textContent = '{{ __("app.mic_permission_error") }}';
            setTimeout(resetCallUi, 2500);
        }
    });

    rejectBtn.addEventListener('click', async function () {
        await sendSignal('reject', {});
        resetCallUi();
    });

    endBtn.addEventListener('click', async function () {
        await sendSignal('hangup', {});
        resetCallUi();
    });

    muteBtn.addEventListener('click', function () {
        if (!localStream) return;
        const track = localStream.getAudioTracks()[0];
        if (!track) return;
        track.enabled = !track.enabled;
        muteBtn.textContent = track.enabled ? '{{ __("app.mute_mic_btn") }}' : '{{ __("app.unmute_mic_btn") }}';
    });

    // Poll WebRTC signals every 2s
    setInterval(async function () {
        try {
            const res = await fetch(signalPollUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            for (const sig of (data.signals || [])) {
                const payload = sig.payload ? JSON.parse(sig.payload) : null;
                if (sig.signal_type === 'ringing') {
                    banner.classList.remove('hidden');
                    statusText.textContent = '{{ __("app.incoming_voice_call") }}';
                    acceptBtn.classList.remove('hidden');
                    rejectBtn.classList.remove('hidden');
                } else if (sig.signal_type === 'offer') {
                    pendingOffer = payload;
                    banner.classList.remove('hidden');
                    statusText.textContent = '{{ __("app.incoming_voice_call") }}';
                    acceptBtn.classList.remove('hidden');
                    rejectBtn.classList.remove('hidden');
                } else if (sig.signal_type === 'answer' && pc) {
                    await pc.setRemoteDescription(new RTCSessionDescription(payload));
                    statusText.textContent = '{{ __("app.call_connected") }}';
                    startTimer();
                } else if (sig.signal_type === 'ice' && payload) {
                    if (pc && pc.remoteDescription) {
                        await pc.addIceCandidate(new RTCIceCandidate(payload));
                    } else {
                        pendingIce.push(payload);
                    }
                } else if (sig.signal_type === 'hangup' || sig.signal_type === 'reject') {
                    resetCallUi();
                }
            }
        } catch (e) {}
    }, 2000);
})();
</script>
@endsection
