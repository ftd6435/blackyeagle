<div x-data="{ open: @entangle('isOpen') }">
    <!-- Search Modal -->
    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="search-modal-backdrop"
        @click="$wire.closeResults()">

        <div class="search-modal-container" @click.stop x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-4">

            <!-- Search Header -->
            <div class="search-modal-header">
                <div class="search-input-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Rechercher des pages, fonctionnalités..." class="search-modal-input"
                        x-ref="searchInput" @keydown.escape="$wire.closeResults()" autofocus>
                    @if ($search)
                        <button type="button" wire:click="$set('search', '')" class="search-clear-btn">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif

                    <!-- Loading Spinner -->
                    <div wire:loading class="search-loading-spinner">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Recherche...</span>
                        </div>
                    </div>
                </div>

                <button type="button" @click="$wire.closeResults()" class="search-close-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Search Results -->
            <div class="search-modal-body">
                @if (strlen($search) >= 2)
                    @if (count($results) > 0)
                        <div class="search-results-info">
                            <span class="results-count">{{ count($results) }} résultat(s) trouvé(s)</span>
                        </div>

                        @php
                            $groupedResults = collect($results)->groupBy('category');
                        @endphp

                        @foreach ($groupedResults as $category => $items)
                            <div class="search-category-section">
                                <div class="search-category-header">
                                    <i class="fas fa-folder"></i>
                                    <span>{{ $category }}</span>
                                </div>

                                <div class="search-results-list">
                                    @foreach ($items as $result)
                                        <a href="{{ $result['url'] }}" class="search-result-card"
                                            wire:click="navigateTo('{{ $result['url'] }}')">
                                            <div class="result-icon">
                                                <i class="{{ $result['icon'] }}"></i>
                                            </div>
                                            <div class="result-content">
                                                <div class="result-title">{{ $result['name'] }}</div>
                                                <div class="result-description">{{ $result['description'] }}</div>
                                            </div>
                                            <i class="fas fa-arrow-right result-arrow"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="search-empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <div class="empty-state-text">
                                <h6>Aucun résultat trouvé</h6>
                                <p>Aucune page ne correspond à "<strong>{{ $search }}</strong>"</p>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="search-suggestions">
                        <div class="suggestions-header">
                            <i class="fas fa-lightbulb"></i>
                            <span>Suggestions</span>
                        </div>
                        <p class="suggestions-text">Tapez au moins 2 caractères pour rechercher des pages et
                            fonctionnalités.</p>

                        <div class="quick-links">
                            <div class="quick-link-label">Accès rapide:</div>
                            <a href="/dashboard" class="quick-link-item">
                                <i class="fas fa-home"></i>
                                <span>Tableau de bord</span>
                            </a>
                            <a href="/products" class="quick-link-item">
                                <i class="fas fa-box"></i>
                                <span>Packages</span>
                            </a>
                            <a href="/clients" class="quick-link-item">
                                <i class="fas fa-users"></i>
                                <span>Clients</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Search Footer -->
            <div class="search-modal-footer">
                <div class="search-shortcuts">
                    <span class="shortcut-item">
                        <kbd>↵</kbd> Ouvrir
                    </span>
                    <span class="shortcut-item">
                        <kbd>ESC</kbd> Fermer
                    </span>
                    <span class="shortcut-item">
                        <kbd>Ctrl</kbd> + <kbd>K</kbd> Recherche rapide
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        // Keyboard shortcut Ctrl+K to open search modal
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                // Trigger Livewire to open the modal
                Livewire.dispatch('openSearch');
            }
        });

        // Focus input when modal opens
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('searchOpened', () => {
                setTimeout(() => {
                    const searchInput = document.querySelector('.search-modal-input');
                    if (searchInput) {
                        searchInput.focus();
                    }
                }, 100);
            });
        });
    </script>
@endpush
