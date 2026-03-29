<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    <link rel="icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link rel="stylesheet" href="{{ asset('css/sweetalert-custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @if (request()->is('chat*'))
        <link rel="stylesheet" href="{{ asset('css/chat.css') }}?v={{ @filemtime(public_path('css/chat.css')) }}">
    @endif
    @livewireStyles
</head>

<body>

    <!-- App Loader -->
    <div id="app-loader" class="loader-visible">
        <div class="app-loader-content">
            <div class="app-loader-logo">
                <i class="fas fa-cube pulse"></i>
            </div>
            <div class="app-loader-spinner"></div>
            <div class="app-loader-text" id="loader-text">Initialisation...</div>
            <div class="app-loader-progress">
                <div class="app-loader-progress-bar" id="loader-progress"></div>
            </div>
        </div>
    </div>

    @include('partials.sidebar')
    @include('partials.sidebar-overlay')

    <div class="main-content" id="mainContent">
        @include('partials.header')
        <main class="p-4">
            {{ $slot }}
        </main>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @livewireScripts
    @vite(['resources/js/app.js'])
    <script src="{{ asset('js/sweetalert-custom.js') }}"></script>
    <script src="{{ asset('js/print.js') }}"></script>
    <script src="{{ asset('js/chart.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/loader.js') }}"></script>

    <script>
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                // Create a new Alert instance
                const alertInstance = new bootstrap.Alert(alert);
                // Trigger the close method
                alertInstance.close();
            });
        }, 5000);
    </script>

    @stack('scripts')

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const userId = {{ auth()->id() }};
                const recentChatToastIds = new Set();
                const pendingChatToastKey = `chat_pending_toast_${userId}`;

                const updateChatUnreadBadges = (total) => {
                    const safeTotal = Math.max(0, Number(total) || 0);
                    const targets = [
                        document.getElementById('header-chat-unread-badge'),
                        document.getElementById('sidebar-chat-unread-badge'),
                    ];

                    targets.forEach((target) => {
                        if (!target) {
                            return;
                        }

                        target.textContent = safeTotal;
                        target.classList.toggle('d-none', safeTotal < 1);
                    });
                };

                document.addEventListener('livewire:init', () => {
                    Livewire.on('chat-unread-updated', (payload) => {
                        const details = Array.isArray(payload) ? payload[0] : payload;
                        updateChatUnreadBadges(details.total ?? 0);
                    });
                });

                if (typeof Echo !== 'undefined') {
                    const showChatToast = (event) => {
                        if (typeof Swal === 'undefined') {
                            return;
                        }

                        const messageId = Number(event.message_id || 0);

                        if (messageId > 0) {
                            if (recentChatToastIds.has(messageId)) {
                                return;
                            }

                            recentChatToastIds.add(messageId);
                            window.setTimeout(() => recentChatToastIds.delete(messageId), 8000);
                        }

                        if (document.visibilityState !== 'visible') {
                            // If the tab isn't visible, the service worker push notification should cover it.
                            // As a fallback, remember the latest event and show it when the user comes back.
                            try {
                                sessionStorage.setItem(pendingChatToastKey, JSON.stringify(event));
                            } catch (e) {
                                // ignore
                            }
                            return;
                        }

                        const preview = event.message_type === 'image'
                            ? 'Image'
                            : event.message_type === 'file'
                                ? 'Fichier'
                                : event.message_type === 'voice'
                                    ? 'Note vocale'
                                    : (event.message || 'Nouveau message');

                        const chatToast = Swal.mixin({
                            toast: true,
                            position: 'bottom',
                            backdrop: false,
                            showConfirmButton: false,
                            showCloseButton: true,
                            timer: 5000,
                            timerProgressBar: true,
                            iconColor: '#ffffff',
                            background: '#111827',
                            color: '#ffffff',
                            customClass: {
                                popup: 'shadow-lg rounded-3 py-3 px-4',
                                title: 'fw-semibold',
                            },
                            didOpen: (toast) => {
                                const container = toast.closest('.swal2-container');
                                if (container) {
                                    container.style.setProperty('background', 'transparent', 'important');
                                    container.style.setProperty('background-color', 'transparent', 'important');
                                    container.style.setProperty('backdrop-filter', 'none', 'important');
                                    container.style.setProperty('-webkit-backdrop-filter', 'none', 'important');
                                    container.style.setProperty('pointer-events', 'none', 'important');
                                    container.style.setProperty('box-shadow', 'none', 'important');
                                }

                                toast.style.setProperty('pointer-events', 'auto', 'important');
                                toast.addEventListener('mouseenter', Swal.stopTimer);
                                toast.addEventListener('mouseleave', Swal.resumeTimer);
                            },
                        });

                        chatToast.fire({
                            icon: 'info',
                            title: event.sender_name || 'Nouveau message',
                            html: `<small style="color: #cbd5e1;">${preview}</small>`,
                        });
                    };

                    Echo.private(`App.Models.User.${userId}`)
                        .listen('.codes.assigned', (e) => {
                            if (typeof Swal !== 'undefined') {
                                const ForgeToast = Swal.mixin({
                                    toast: true,
                                    position: 'bottom',
                                    backdrop: false,
                                    showConfirmButton: false,
                                    showCloseButton: true,
                                    timer: 6000,
                                    timerProgressBar: true,
                                    iconColor: '#ffffff',
                                    background: '#111827',
                                    color: '#ffffff',
                                    customClass: {
                                        popup: 'shadow-lg rounded-3 py-3 px-4',
                                        title: 'fw-semibold',
                                    },
                                    didOpen: (toast) => {
                                        const container = toast.closest('.swal2-container');
                                        if (container) {
                                            container.style.setProperty('background', 'transparent',
                                                'important');
                                            container.style.setProperty('background-color',
                                                'transparent', 'important');
                                            container.style.setProperty('backdrop-filter', 'none',
                                                'important');
                                            container.style.setProperty('-webkit-backdrop-filter',
                                                'none', 'important');
                                            container.style.setProperty('pointer-events', 'none',
                                                'important');
                                            container.style.setProperty('box-shadow', 'none',
                                                'important');
                                        }
                                        toast.style.setProperty('pointer-events', 'auto', 'important');
                                        toast.addEventListener('mouseenter', Swal.stopTimer);
                                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                                    },
                                });

                                ForgeToast.fire({
                                    icon: 'success',
                                    title: `${e.count} code(s) vous ont été assignés`,
                                    html: `<small style="color: #9ca3af;">Par: <strong>${e.assigned_by}</strong> à ${e.assigned_at}</small>`,
                                });
                            }
                        });

                    Echo.private(`user.chat.${userId}`)
                        .listen('.conversation.updated', (e) => {
                            updateChatUnreadBadges(e.unread_total ?? 0);
                            showChatToast(e);
                        })
                        .listen('.group.membership.updated', (e) => {
                            updateChatUnreadBadges(e.unread_total ?? 0);

                            if (typeof Swal === 'undefined') {
                                return;
                            }

                            const action = (e.action || '').toString();
                            const title = action === 'added'
                                ? 'Ajoute au groupe'
                                : action === 'removed'
                                    ? 'Retire du groupe'
                                    : 'Groupe mis a jour';

                            const chatToast = Swal.mixin({
                                toast: true,
                                position: 'bottom',
                                backdrop: false,
                                showConfirmButton: false,
                                showCloseButton: true,
                                timer: 4500,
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

                            chatToast.fire({
                                icon: 'info',
                                title,
                                html: `<small style="color: #cbd5e1;">${e.group_name || 'Groupe'}</small>`,
                            });
                        })
                        .listen('.chat.read.updated', () => {
                            const activeChatId = Number(document.querySelector('#chat-page-root')?.dataset.activeChatId || 0);

                            if (activeChatId > 0) {
                                return;
                            }
                        });

                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') {
                            recentChatToastIds.clear();

                            try {
                                const pending = sessionStorage.getItem(pendingChatToastKey);
                                if (pending) {
                                    sessionStorage.removeItem(pendingChatToastKey);
                                    showChatToast(JSON.parse(pending));
                                }
                            } catch (e) {
                                // ignore
                            }
                        }
                    });
                }
            });
        </script>
    @endauth
</body>

</html>
