<div class="chat-shell" id="chat-page-root" data-active-chat-id="{{ $chatId ?? '' }}">
    <div class="chat-sidebar-overlay" id="chat-sidebar-overlay"></div>

    <div class="chat-sidebar-panel" id="chat-sidebar-panel">
        <div class="chat-sidebar-header">
            <div>
                <h2>Messages</h2>
                <p>Instantane, prive, groupe</p>
            </div>
            <div class="chat-header-actions">
                <button type="button" class="chat-icon-button" wire:click="toggleGroupCreator" title="Creer un groupe">
                    <i class="fas fa-user-group"></i>
                </button>
                <button type="button" class="chat-icon-button chat-bell-button" id="enable-chat-push" title="Activer les notifications">
                    <i class="bi bi-bell-fill" id="chat-push-icon"></i>
                </button>
            </div>
        </div>

        @if ($showGroupCreator)
            <div class="chat-group-builder">
                <div class="chat-section-label">Nouveau groupe</div>
                <input type="text" wire:model.live="groupName" class="chat-group-input" placeholder="Nom du groupe">
                @error('groupName')
                    <div class="chat-error">{{ $message }}</div>
                @enderror

                <div class="chat-group-members">
                    @foreach ($directoryUsers as $person)
                        <label class="chat-member-option">
                            <input type="checkbox" wire:model="groupMembers" value="{{ $person->id }}">
                            <span>{{ $person->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('groupMembers')
                    <div class="chat-error">{{ $message }}</div>
                @enderror

                <div class="chat-group-actions">
                    <button type="button" class="chat-secondary-button" wire:click="toggleGroupCreator">Annuler</button>
                    <button type="button" class="chat-primary-button" wire:click="createGroup">Creer</button>
                </div>
            </div>
        @endif

        <div class="chat-search-box">
            <i class="fas fa-search"></i>
            <input type="search" wire:model.live="search" placeholder="Rechercher un utilisateur ou un groupe">
        </div>

        <div class="chat-conversation-list">
            @forelse ($sidebarItems as $item)
                <button type="button" class="chat-conversation-card {{ $item['source'] === 'chat' && $chatId === $item['id'] ? 'active' : '' }}"
                    wire:click="{{ $item['source'] === 'chat' ? "selectChat({$item['id']})" : "startConversation({$item['id']})" }}">
                    <img src="{{ $item['avatar'] }}" alt="{{ $item['name'] }}">
                    <div class="chat-conversation-body">
                        <div class="chat-conversation-topline">
                            <span class="chat-conversation-name">{{ $item['name'] }}</span>
                            <span class="chat-conversation-time">{{ $item['last_message_at'] ?? '' }}</span>
                        </div>
                        <div class="chat-conversation-meta">
                            <span class="chat-conversation-preview">{{ $item['last_message'] }}</span>
                            @if ($item['unread_count'] > 0)
                                <span class="chat-unread-badge">{{ $item['unread_count'] }}</span>
                            @endif
                        </div>
                        <div class="chat-presence-line">
                            <span class="chat-presence-dot {{ $item['is_online'] ? 'online' : '' }}"></span>
                            <span>
                                @if ($item['type'] === 'group')
                                    {{ $item['last_seen_at'] }}
                                @else
                                    {{ $item['is_online'] ? 'En ligne' : ($item['last_seen_at'] ?? 'Hors ligne') }}
                                @endif
                            </span>
                        </div>
                    </div>
                </button>
            @empty
                <div class="chat-empty-panel">
                    Aucune conversation pour le moment.
                </div>
            @endforelse
        </div>

    </div>

    <div class="chat-main-panel">
        @if ($activeChat)
            @php
                $otherParticipant = $activeChat->type === 'private' ? $activeChat->otherParticipant(auth()->user()) : null;
            @endphp

            <div class="chat-main-header">
                <button type="button" class="chat-icon-button chat-mobile-sidebar-toggle" id="chat-mobile-sidebar-toggle" title="Ouvrir les conversations">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="chat-main-user">
                    <img src="{{ $activeChat->type === 'group'
                        ? ($activeChat->logo_path ? asset('storage/' . $activeChat->logo_path) : asset('images/logo.png'))
                        : ($otherParticipant?->image ? asset($otherParticipant->image) : asset('images/avatar.png')) }}"
                        alt="{{ $activeChat->displayNameFor(auth()->user()) }}">
                    <div>
                        <h3>{{ $activeChat->displayNameFor(auth()->user()) }}</h3>
                        <p>
                            @if ($activeChat->type === 'group')
                                {{ $activeChat->participants->count() }} membres
                            @elseif ($otherParticipant?->is_online)
                                En ligne
                            @else
                                {{ $otherParticipant?->last_seen_at?->diffForHumans() ?? 'Hors ligne' }}
                            @endif
                        </p>
                    </div>
                </div>
                @if ($groupIsCreator)
                    <div class="chat-main-actions">
                        <button type="button" class="chat-icon-button" wire:click="toggleGroupSettings" title="Parametres du groupe">
                            <i class="fas fa-gear"></i>
                        </button>
                    </div>
                @endif
            </div>

            @if ($groupIsCreator && $showGroupSettings)
                <div class="chat-group-settings">
                    <div class="chat-section-label">Parametres du groupe</div>

                    <div class="chat-group-settings-row">
                        <div class="chat-group-logo">
                            <img src="{{ $activeChat->logo_path ? asset('storage/' . $activeChat->logo_path) : asset('images/logo.png') }}" alt="Logo du groupe">
                        </div>
                        <div class="chat-group-settings-fields">
                            <label class="chat-section-label mb-1">Nom</label>
                            <input type="text" wire:model.live="groupEditName" class="chat-group-input" placeholder="Nom du groupe">
                            @error('groupEditName')
                                <div class="chat-error">{{ $message }}</div>
                            @enderror

                            <label class="chat-section-label mt-2 mb-1">Logo (image)</label>
                            <input type="file" wire:model="groupLogo" accept="image/*" class="form-control form-control-sm">
                            @error('groupLogo')
                                <div class="chat-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="chat-group-actions">
                        <button type="button" class="chat-secondary-button" wire:click="toggleGroupSettings">Fermer</button>
                        <button type="button" class="chat-primary-button" wire:click="updateGroupDetails">Enregistrer</button>
                    </div>

                    <div class="chat-group-divider"></div>

                    <div class="chat-section-label">Ajouter des membres</div>
                    <input type="search" wire:model.live="memberSearch" class="chat-group-input" placeholder="Rechercher un utilisateur">

                    <div class="chat-group-members">
                        @foreach ($groupAddableUsers as $person)
                            <label class="chat-member-option">
                                <input type="checkbox" wire:model="groupAddMembers" value="{{ $person->id }}">
                                <span>{{ $person->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('groupAddMembers')
                        <div class="chat-error">{{ $message }}</div>
                    @enderror

                    <div class="chat-group-actions">
                        <button type="button" class="chat-primary-button" wire:click="addGroupMembers">Ajouter</button>
                    </div>

                    <div class="chat-group-divider"></div>

                    <div class="chat-section-label">Membres</div>
                    <div class="chat-group-member-list">
                        @foreach ($activeChat->participants as $member)
                            <div class="chat-group-member-row">
                                <div class="chat-group-member-info">
                                    <img src="{{ $member->image ? asset($member->image) : asset('images/avatar.png') }}" alt="{{ $member->name }}">
                                    <div>
                                        <div class="chat-group-member-name">{{ $member->name }}</div>
                                        <div class="chat-group-member-meta">
                                            @if ((int) $member->id === (int) $activeChat->created_by)
                                                Createur
                                            @else
                                                Membre
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if ((int) $member->id !== (int) $activeChat->created_by)
                                    <button type="button" class="chat-member-remove" wire:click="removeGroupMember({{ $member->id }})" title="Retirer">
                                        <i class="fas fa-user-minus"></i>
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="chat-message-stream" id="chat-message-stream">
                @foreach ($messages as $chatMessage)
                    @php $ownMessage = $chatMessage->sender_id === auth()->id(); @endphp
                    <div class="chat-bubble-row {{ $ownMessage ? 'outgoing' : 'incoming' }}" wire:key="message-{{ $chatMessage->id }}" data-message-id="{{ $chatMessage->id }}">
                        <div class="chat-bubble {{ $ownMessage ? 'outgoing' : 'incoming' }}">
                            @if ($chatMessage->type === 'image' && $chatMessage->attachment_path)
                                <a href="{{ asset('storage/' . $chatMessage->attachment_path) }}" target="_blank" class="chat-attachment-preview image">
                                    <img src="{{ asset('storage/' . $chatMessage->attachment_path) }}" alt="{{ $chatMessage->attachment_name ?? 'Image' }}">
                                </a>
                            @elseif ($chatMessage->type === 'voice' && ($chatMessage->audio_path || $chatMessage->attachment_path))
                                <div class="chat-attachment-preview voice">
                                    <audio controls preload="metadata">
                                        <source src="{{ asset('storage/' . ($chatMessage->audio_path ?: $chatMessage->attachment_path)) }}">
                                    </audio>
                                </div>
                            @elseif ($chatMessage->type === 'file' && $chatMessage->attachment_path)
                                <a href="{{ asset('storage/' . $chatMessage->attachment_path) }}" target="_blank" class="chat-attachment-preview file">
                                    <i class="fas fa-file-arrow-down"></i>
                                    <span>{{ $chatMessage->attachment_name ?? 'Fichier joint' }}</span>
                                </a>
                            @endif

                            @if ($chatMessage->content)
                                <div class="chat-bubble-content">{{ $chatMessage->content }}</div>
                            @endif

                            <div class="chat-bubble-meta">
                                <span>{{ $chatMessage->sender->name }}</span>
                                <span>{{ $chatMessage->created_at?->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="chat-indicator-row">
                @if ($recordingLabel !== '')
                    <span>{{ $recordingLabel }} enregistre un message vocal...</span>
                @elseif ($typingLabel !== '')
                    <span>{{ $typingLabel }} est en train d'ecrire...</span>
                @else
                    <span>&nbsp;</span>
                @endif
            </div>

            <button type="button" class="chat-scroll-bottom-fab" id="chat-scroll-bottom-fab" aria-label="Aller en bas" title="Aller en bas">
                <i class="fas fa-arrow-down"></i>
            </button>

            <form wire:submit.prevent="sendMessage" class="chat-composer">
                <div class="chat-composer-main">
                    <div class="chat-composer-toolbar">
                        <div class="chat-attach-menu">
                            <button type="button" class="chat-tool-button" id="chat-attach-toggle" title="Joindre">
                                <i class="fas fa-plus"></i>
                            </button>
                            <div class="chat-attach-dropdown" id="chat-attach-dropdown">
                                <button type="button" class="chat-attach-option" data-attach-kind="image">
                                    <span class="chat-attach-icon image"><i class="fas fa-image"></i></span>
                                    <span>Image</span>
                                </button>
                                <button type="button" class="chat-attach-option" data-attach-kind="file">
                                    <span class="chat-attach-icon file"><i class="fas fa-file-lines"></i></span>
                                    <span>Fichier</span>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="chat-tool-button" id="chat-record-toggle" title="Demarrer un enregistrement">
                            <i class="fas fa-microphone" id="chat-record-icon"></i>
                        </button>
                        <span class="chat-recording-status" id="chat-recording-status"></span>
                    </div>

                    <input id="chat-attachment-input" type="file" class="d-none" wire:model="attachment">

                    @if ($attachment)
                        <div class="chat-upload-chip">
                            <i class="fas fa-paperclip"></i>
                            <span>{{ $attachment->getClientOriginalName() }}</span>
                            <button type="button" wire:click="removeAttachment"><i class="fas fa-xmark"></i></button>
                        </div>
                    @endif

                    @if ($voiceNote)
                        <div class="chat-voice-pending">
                            <div class="chat-voice-pending-main">
                                <div class="chat-voice-bars static">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                                <div>
                                    <div class="chat-voice-title">Note vocale prete</div>
                                    <div class="chat-voice-duration" id="chat-voice-duration">00:00</div>
                                </div>
                            </div>
                            <div class="chat-voice-actions">
                                <button type="button" class="chat-voice-cancel" wire:click="removeVoiceNote" title="Supprimer la note vocale">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button type="submit" class="chat-voice-send">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @error('attachment')
                        <div class="chat-error">{{ $message }}</div>
                    @enderror
                    @error('voiceNote')
                        <div class="chat-error">{{ $message }}</div>
                    @enderror

                    <div class="chat-recording-live" id="chat-recording-live" @if (!$isRecordingVoice) hidden @endif>
                        <div class="chat-voice-bars live">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="chat-recording-live-meta">
                            <span class="chat-recording-dot"></span>
                            <span>Enregistrement...</span>
                            <strong id="chat-recording-live-time">00:00</strong>
                        </div>
                    </div>

                    @if (!$voiceNote && !$isRecordingVoice)
                        <input type="text" id="chat-message-input" wire:model.defer="message" wire:keydown.debounce.500ms="notifyTyping($event.target.value)"
                            autocomplete="off" placeholder="Ecrivez un message et appuyez sur Entrer">
                    @endif
                </div>
            </form>
        @else
            <div class="chat-empty-state">
                <div class="chat-empty-state-card">
                    <h3>Choisissez une conversation</h3>
                    <p>Selectionnez un contact a gauche ou creez un groupe pour lancer une discussion.</p>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            (function() {
                const publicKey = @js($webPushPublicKey);
                const subscribeUrl = @js(route('push.subscribe'));
                const unsubscribeUrl = @js(route('push.unsubscribe'));
                let mediaRecorder = null;
                let recordedChunks = [];
                let recordingStream = null;
                let recordingStartedAt = null;
                let recordingTimer = null;
                let lastRecordedDuration = 0;

                function syncChatLayoutMetrics() {
                    const root = document.getElementById('chat-page-root');
                    const header = document.getElementById('mainHeader');

                    if (!root) {
                        return;
                    }

                    const headerHeight = header ? header.offsetHeight : 70;
                    root.style.setProperty('--chat-app-header-height', `${headerHeight}px`);
                }

                function setPushStatus(message, type = 'info') {
                    const status = document.getElementById('chat-push-status');
                    const bellButton = document.getElementById('enable-chat-push');

                    if (bellButton) {
                        bellButton.dataset.state = type;
                    }

                    if (!status) {
                        return;
                    }

                    status.textContent = message;
                    status.dataset.state = type;
                }

                function setPushIcon(isActive) {
                    const icon = document.getElementById('chat-push-icon');

                    if (!icon) {
                        return;
                    }

                    icon.className = isActive ? 'bi bi-bell-slash-fill' : 'bi bi-bell-fill';
                }

                function showPushToast(message, icon = 'success') {
                    if (typeof Swal === 'undefined') {
                        return;
                    }

                    const toast = Swal.mixin({
                        toast: true,
                        position: 'bottom',
                        backdrop: false,
                        showConfirmButton: false,
                        showCloseButton: true,
                        timer: 3200,
                        timerProgressBar: true,
                        iconColor: '#ffffff',
                        background: '#111827',
                        color: '#ffffff',
                        customClass: {
                            popup: 'shadow-lg rounded-3 py-3 px-4',
                            title: 'fw-semibold',
                        },
                        didOpen: (node) => {
                            const container = node.closest('.swal2-container');
                            if (container) {
                                container.style.setProperty('background', 'transparent', 'important');
                                container.style.setProperty('background-color', 'transparent', 'important');
                                container.style.setProperty('backdrop-filter', 'none', 'important');
                                container.style.setProperty('-webkit-backdrop-filter', 'none', 'important');
                                container.style.setProperty('pointer-events', 'none', 'important');
                                container.style.setProperty('box-shadow', 'none', 'important');
                            }

                            node.style.setProperty('pointer-events', 'auto', 'important');
                            node.addEventListener('mouseenter', Swal.stopTimer);
                            node.addEventListener('mouseleave', Swal.resumeTimer);
                        },
                    });

                    toast.fire({
                        icon,
                        title: message,
                    });
                }

                function setRecordingStatus(message, isActive = false) {
                    const label = document.getElementById('chat-recording-status');
                    const icon = document.getElementById('chat-record-icon');
                    const button = document.getElementById('chat-record-toggle');
                    const liveBox = document.getElementById('chat-recording-live');

                    if (!label || !icon || !button) {
                        return;
                    }

                    label.textContent = message || '';
                    button.classList.toggle('is-recording', isActive);
                    icon.className = isActive ? 'fas fa-stop' : 'fas fa-microphone';

                    if (liveBox) {
                        liveBox.hidden = !isActive;
                    }
                }

                function updateVoiceDurationDisplay(seconds) {
                    const durationLabel = document.getElementById('chat-voice-duration');
                    const liveDurationLabel = document.getElementById('chat-recording-live-time');

                    const safeSeconds = Math.max(0, seconds);
                    const mins = String(Math.floor(safeSeconds / 60)).padStart(2, '0');
                    const secs = String(safeSeconds % 60).padStart(2, '0');
                    const formatted = `${mins}:${secs}`;

                    if (durationLabel) {
                        durationLabel.textContent = formatted;
                    }

                    if (liveDurationLabel) {
                        liveDurationLabel.textContent = formatted;
                    }
                }

                function getChatComponent() {
                    const root = document.querySelector('#chat-page-root[wire\\:id]');

                    if (!root || !window.Livewire) {
                        return null;
                    }

                    return window.Livewire.find(root.getAttribute('wire:id'));
                }

                function urlBase64ToUint8Array(base64String) {
                    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
                    const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
                    const rawData = window.atob(base64);
                    const outputArray = new Uint8Array(rawData.length);

                    for (let i = 0; i < rawData.length; ++i) {
                        outputArray[i] = rawData.charCodeAt(i);
                    }

                    return outputArray;
                }

                async function updatePushStatusFromBrowser() {
                    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                        setPushStatus('Ce navigateur ne supporte pas les notifications push.', 'error');
                        setPushIcon(false);
                        return;
                    }

                    if (!publicKey) {
                        setPushStatus('La cle VAPID publique est absente. Configurez VAPID_PUBLIC_KEY dans .env.', 'error');
                        setPushIcon(false);
                        return;
                    }

                    if (Notification.permission === 'granted') {
                        const registration = await navigator.serviceWorker.getRegistration('/service-worker.js');
                        const subscription = await registration?.pushManager.getSubscription();
                        setPushStatus(subscription ? 'Notifications actives.' : 'Autorisation accordee, abonnement non enregistre.', subscription ? 'success' : 'warning');
                        setPushIcon(Boolean(subscription));
                        return;
                    }

                    if (Notification.permission === 'denied') {
                        setPushStatus('Les notifications sont bloquees par le navigateur.', 'error');
                        setPushIcon(false);
                        return;
                    }

                    setPushStatus('Les notifications ne sont pas encore activees.', 'info');
                    setPushIcon(false);
                }

                async function enablePushNotifications() {
                    try {
                        if (!publicKey) {
                            setPushStatus('Impossible d activer les notifications: VAPID_PUBLIC_KEY manquant.', 'error');
                            return;
                        }

                        // Push notifications require a secure context (HTTPS), except for localhost.
                        if (!window.isSecureContext && location.hostname !== 'localhost') {
                            setPushStatus('Les notifications push necessitent HTTPS (ou localhost).', 'error');
                            return;
                        }

                        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                            setPushStatus('Le navigateur ne supporte pas les notifications push.', 'error');
                            return;
                        }

                        const registration = await navigator.serviceWorker.register('/service-worker.js');
                        await navigator.serviceWorker.ready;
                        let permission = Notification.permission;

                        if (permission === 'default') {
                            permission = await Notification.requestPermission();
                        }

                        if (permission !== 'granted') {
                            setPushStatus('Autorisation refusee. Verifiez les permissions du navigateur.', 'warning');
                            return;
                        }

                        let subscription = await registration.pushManager.getSubscription();
                        const storedVapidKey = (() => {
                            try {
                                return localStorage.getItem('chat_webpush_vapid_public_key');
                            } catch (e) {
                                return null;
                            }
                        })();

                        // If the VAPID key changed, existing subscriptions become invalid.
                        if (subscription && storedVapidKey && storedVapidKey !== publicKey) {
                            try {
                                await window.axios.delete(unsubscribeUrl, {
                                    data: { endpoint: subscription.endpoint },
                                });
                            } catch (e) {
                                // ignore
                            }

                            try {
                                await subscription.unsubscribe();
                            } catch (e) {
                                // ignore
                            }

                            subscription = null;
                        }

                        if (!subscription) {
                            subscription = await registration.pushManager.subscribe({
                                userVisibleOnly: true,
                                applicationServerKey: urlBase64ToUint8Array(publicKey),
                            });
                        }

                        await window.axios.post(subscribeUrl, subscription.toJSON());
                        try {
                            localStorage.setItem('chat_webpush_vapid_public_key', publicKey);
                        } catch (e) {
                            // ignore
                        }
                        setPushStatus('Notifications activees avec succes.', 'success');
                        await updatePushStatusFromBrowser();
                        showPushToast('Notification active avec succes', 'success');
                    } catch (error) {
                        console.error(error);
                        setPushStatus('Activation echouee. Ouvrez la console pour le detail.', 'error');
                        showPushToast('Activation des notifications echouee', 'error');
                    }
                }

                function toggleAttachMenu(forceState = null) {
                    const dropdown = document.getElementById('chat-attach-dropdown');

                    if (!dropdown) {
                        return;
                    }

                    const nextState = forceState === null ? !dropdown.classList.contains('open') : forceState;
                    dropdown.classList.toggle('open', nextState);
                }

                function openAttachmentPicker(kind) {
                    const input = document.getElementById('chat-attachment-input');

                    if (!input) {
                        return;
                    }

                    input.value = '';
                    input.accept = kind === 'image' ? 'image/*' : '.pdf,.doc,.docx,.xls,.xlsx,.zip,.txt,.csv';
                    input.click();
                    toggleAttachMenu(false);
                }

                async function uploadRecordedAudio(blob) {
                    const chatComponent = getChatComponent();

                    if (!chatComponent) {
                        setRecordingStatus('Upload impossible.', false);
                        return;
                    }

                    const extension = blob.type.includes('ogg') ? 'ogg' : blob.type.includes('mp4') ? 'm4a' : 'webm';
                    const normalizedType = (blob.type || 'audio/webm').split(';')[0];
                    const file = new File([blob], `voice-note-${Date.now()}.${extension}`, {
                        type: normalizedType
                    });

                    chatComponent.upload('voiceNote', file, () => {
                        setRecordingStatus('Note vocale ajoutee.', false);
                        updateVoiceDurationDisplay(lastRecordedDuration);
                    }, () => {
                        setRecordingStatus('Echec de l envoi de la note vocale.', false);
                    });
                }

                async function startRecording() {
                    try {
                        if (!navigator.mediaDevices?.getUserMedia) {
                            setRecordingStatus('Enregistrement non supporte par le navigateur.', false);
                            return;
                        }

                        recordingStream = await navigator.mediaDevices.getUserMedia({
                            audio: true
                        });

                        const mimeType = MediaRecorder.isTypeSupported('audio/webm;codecs=opus') ?
                            'audio/webm;codecs=opus' :
                            (MediaRecorder.isTypeSupported('audio/mp4') ? 'audio/mp4' : '');

                        recordedChunks = [];
                        mediaRecorder = new MediaRecorder(recordingStream, mimeType ? {
                            mimeType
                        } : undefined);
                        recordingStartedAt = Date.now();
                        lastRecordedDuration = 0;

                        mediaRecorder.addEventListener('dataavailable', (event) => {
                            if (event.data.size > 0) {
                                recordedChunks.push(event.data);
                            }
                        });

                        mediaRecorder.addEventListener('stop', async () => {
                            window.clearInterval(recordingTimer);
                            recordingTimer = null;
                            lastRecordedDuration = Math.max(1, Math.round((Date.now() - recordingStartedAt) / 1000));

                            const blob = new Blob(recordedChunks, {
                                type: (mediaRecorder.mimeType || 'audio/webm').split(';')[0]
                            });

                            recordingStream?.getTracks().forEach(track => track.stop());
                            recordingStream = null;
                            mediaRecorder = null;
                            recordingStartedAt = null;

                            if (blob.size > 0) {
                                await uploadRecordedAudio(blob);
                            } else {
                                setRecordingStatus('Aucun son detecte.', false);
                            }
                        });

                        mediaRecorder.start();
                        getChatComponent()?.call('broadcastRecordingState', true);
                        setRecordingStatus('Enregistrement...', true);
                        updateVoiceDurationDisplay(0);
                        recordingTimer = window.setInterval(() => {
                            const elapsed = Math.round((Date.now() - recordingStartedAt) / 1000);
                            updateVoiceDurationDisplay(elapsed);
                        }, 1000);
                    } catch (error) {
                        console.error(error);
                        setRecordingStatus('Impossible de demarrer le micro.', false);
                    }
                }

                function stopRecording() {
                    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                        getChatComponent()?.call('broadcastRecordingState', false);
                        mediaRecorder.stop();
                        setRecordingStatus('Traitement de la note vocale...', false);
                    }
                }

                async function removePushNotifications() {
                    if (!('serviceWorker' in navigator)) {
                        return;
                    }

                    const registration = await navigator.serviceWorker.getRegistration('/service-worker.js');
                    const subscription = await registration?.pushManager.getSubscription();

                    if (!subscription) {
                        return;
                    }

                    await window.axios.delete(unsubscribeUrl, {
                        data: {
                            endpoint: subscription.endpoint,
                        }
                    });

                    await subscription.unsubscribe();
                    try {
                        localStorage.removeItem('chat_webpush_vapid_public_key');
                    } catch (e) {
                        // ignore
                    }
                    setPushStatus('Notifications desactivees.', 'info');
                    await updatePushStatusFromBrowser();
                    showPushToast('Notification desactivee', 'info');
                }

                async function togglePushNotifications() {
                    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                        setPushStatus('Le navigateur ne supporte pas les notifications push.', 'error');
                        return;
                    }

                    const registration = await navigator.serviceWorker.getRegistration('/service-worker.js');
                    const subscription = await registration?.pushManager.getSubscription();

                    if (subscription) {
                        await removePushNotifications();
                        return;
                    }

                    await enablePushNotifications();
                }

                function updateScrollBottomFabVisibility() {
                    const stream = document.getElementById('chat-message-stream');
                    const fab = document.getElementById('chat-scroll-bottom-fab');

                    if (!stream || !fab) {
                        return;
                    }

                    const remaining = stream.scrollHeight - stream.scrollTop - stream.clientHeight;
                    const shouldShow = remaining > 80;
                    fab.classList.toggle('is-visible', shouldShow);
                }

                function ensureScrollBottomFab() {
                    const stream = document.getElementById('chat-message-stream');
                    const fab = document.getElementById('chat-scroll-bottom-fab');

                    if (!stream || !fab) {
                        return;
                    }

                    if (!stream.__chatScrollFabInstalled) {
                        stream.__chatScrollFabInstalled = true;
                        stream.addEventListener('scroll', updateScrollBottomFabVisibility, { passive: true });
                    }

                    updateScrollBottomFabVisibility();
                }

                function ensureMessageStreamObserver() {
                    const stream = document.getElementById('chat-message-stream');

                    if (!stream) {
                        return;
                    }

                    if (stream.__chatObserverInstalled) {
                        return;
                    }

                    stream.__chatObserverInstalled = true;

                    let lastAnimatedId = Number(stream.querySelector('.chat-bubble-row[data-message-id]:last-child')?.dataset.messageId || 0);

                    const animateLastIfNew = () => {
                        const lastRow = stream.querySelector('.chat-bubble-row[data-message-id]:last-child');

                        if (!lastRow) {
                            return;
                        }

                        const messageId = Number(lastRow.dataset.messageId || 0);

                        if (messageId <= lastAnimatedId) {
                            return;
                        }

                        lastAnimatedId = messageId;
                        lastRow.classList.add('chat-bubble-row--enter');
                        lastRow.addEventListener('animationend', () => lastRow.classList.remove('chat-bubble-row--enter'), { once: true });
                    };

                    const observer = new MutationObserver(() => animateLastIfNew());
                    observer.observe(stream, { childList: true });
                }

                document.addEventListener('click', function(event) {
                    if (event.target.closest('#enable-chat-push')) {
                        togglePushNotifications();
                        return;
                    }

                    if (event.target.closest('#chat-scroll-bottom-fab')) {
                        const stream = document.getElementById('chat-message-stream');

                        if (stream) {
                            try {
                                stream.scrollTo({ top: stream.scrollHeight, behavior: 'smooth' });
                            } catch (e) {
                                stream.scrollTop = stream.scrollHeight;
                            }
                        }

                        updateScrollBottomFabVisibility();
                        return;
                    }

                    if (event.target.closest('#chat-mobile-sidebar-toggle')) {
                        document.getElementById('chat-sidebar-panel')?.classList.add('mobile-open');
                        document.getElementById('chat-sidebar-overlay')?.classList.add('visible');
                        return;
                    }

                    if (event.target.closest('#chat-sidebar-overlay')) {
                        document.getElementById('chat-sidebar-panel')?.classList.remove('mobile-open');
                        document.getElementById('chat-sidebar-overlay')?.classList.remove('visible');
                        return;
                    }

                    if (event.target.closest('#chat-attach-toggle')) {
                        toggleAttachMenu();
                        return;
                    }

                    if (event.target.closest('#chat-record-toggle')) {
                        if (mediaRecorder && mediaRecorder.state === 'recording') {
                            stopRecording();
                        } else {
                            startRecording();
                        }
                        return;
                    }

                    const attachOption = event.target.closest('[data-attach-kind]');

                    if (attachOption) {
                        openAttachmentPicker(attachOption.getAttribute('data-attach-kind'));
                        return;
                    }

                    if (!event.target.closest('.chat-attach-menu')) {
                        toggleAttachMenu(false);
                    }

                    if (event.target.closest('.chat-conversation-card')) {
                        document.getElementById('chat-sidebar-panel')?.classList.remove('mobile-open');
                        document.getElementById('chat-sidebar-overlay')?.classList.remove('visible');
                    }
                });

                window.addEventListener('resize', syncChatLayoutMetrics);

                document.addEventListener('livewire:init', () => {
                    syncChatLayoutMetrics();
                    updatePushStatusFromBrowser();
                    setRecordingStatus('', false);
                    updateVoiceDurationDisplay(0);
                    ensureMessageStreamObserver();
                    ensureScrollBottomFab();

                    // Ensure the global unread badges drop immediately on first open,
                    // even if the server marked messages as read during initial mount.
                    getChatComponent()?.call('markAsRead');

                    Livewire.on('chat-scroll-bottom', () => {
                        const stream = document.getElementById('chat-message-stream');

                        if (stream) {
                            ensureMessageStreamObserver();
                            ensureScrollBottomFab();
                            requestAnimationFrame(() => {
                                stream.scrollTop = stream.scrollHeight;
                            });
                        }
                    });

                    Livewire.on('chat-typing-received', (payload) => {
                        const details = Array.isArray(payload) ? payload[0] : payload;
                        window.setTimeout(() => {
                            Livewire.dispatch('chat-typing-expired', {
                                chatId: details.chatId,
                                userId: details.userId,
                            });
                        }, 2200);
                    });
                });

                document.addEventListener('DOMContentLoaded', syncChatLayoutMetrics);
            })();
        </script>
    @endpush
</div>
