<div>
    <!-- Daily Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Today Total -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Inscriptions du jour</p>
                            <h2 class="mb-0 fw-bold">{{ $stats['today_total'] }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-day fa-2x text-primary"></i>
                        </div>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>{{ now()->format('d/m/Y') }}
                    </small>
                </div>
            </div>
        </div>

        <!-- My Inscriptions -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Mes inscriptions</p>
                            <h2 class="mb-0 fw-bold text-success">{{ $stats['today_mine'] }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-user-plus fa-2x text-success"></i>
                        </div>
                    </div>
                    <small class="text-muted">Clients inscrits par moi aujourd'hui</small>
                </div>
            </div>
        </div>

        <!-- Active Users -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Utilisateurs actifs</p>
                            <h2 class="mb-0 fw-bold text-info">{{ $stats['today_all_users'] }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-users-cog fa-2x text-info"></i>
                        </div>
                    </div>
                    <small class="text-muted">Ont inscrit des clients aujourd'hui</small>
                </div>
            </div>
        </div>

        <!-- Codes Remaining -->
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <p class="text-muted mb-1 small">Codes restants</p>
                            <h2
                                class="mb-0 fw-bold {{ $stats['codes_remaining'] > 0 ? 'text-warning' : 'text-danger' }}">
                                {{ $stats['codes_remaining'] }}
                            </h2>
                        </div>
                        <div
                            class="{{ $stats['codes_remaining'] > 0 ? 'bg-warning' : 'bg-danger' }} bg-opacity-10 rounded-3 p-3">
                            <i
                                class="fas fa-barcode fa-2x {{ $stats['codes_remaining'] > 0 ? 'text-warning' : 'text-danger' }}"></i>
                        </div>
                    </div>
                    <small class="text-muted">Codes disponibles pour inscription</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <!-- Header -->
        <div class="card-header bg-white border-0 py-3">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-plus text-primary me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0 fw-bold">Inscription du jour</h5>
                            <p class="text-muted small mb-0">Clients inscrits aujourd'hui — {{ now()->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        @if (count($availableCodes) == 0)
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>Aucun code disponible
                            </span>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                <i class="fas fa-barcode me-1"></i>{{ count($availableCodes) }} code(s)
                            </span>
                        @endif
                        @if (auth()->user()?->hasPermission('action.clients.create'))
                            <button class="btn btn-primary px-4 d-flex align-items-center" wire:click="openCreateModal">
                                <i class="fas fa-user-plus me-2"></i>
                                <span>Inscrire un client</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="card-body border-bottom">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="form-control border-0 bg-light"
                            placeholder="Rechercher par code, nom, email ou téléphone...">
                        @if ($search)
                            <button class="btn bg-light border-0" wire:click="$set('search', '')">
                                <i class="fas fa-times text-muted"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <span class="text-muted small">Afficher:</span>
                        <select wire:model.live="perPage" class="form-select form-select-sm w-auto">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clients Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Client</th>
                            <th>Contact</th>
                            <th>Parrain</th>
                            <th>État</th>
                            <th>Heure</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-gradient bg-primary me-3">
                                            <span class="text-white fw-bold">
                                                {{ substr($client->first_name, 0, 1) }}{{ substr($client->last_name, 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $client->first_name }}
                                                {{ $client->last_name }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-barcode me-1"></i>{{ $client->code }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        <div><i class="fas fa-envelope me-1 text-muted"></i>{{ $client->email }}</div>
                                        @if ($client->telephone)
                                            <div class="mt-1"><i
                                                    class="fas fa-phone me-1 text-muted"></i>{{ $client->telephone }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($client->parent)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-tie text-info me-2"></i>
                                            <div class="small">
                                                <div class="fw-semibold">{{ $client->parent->first_name }}
                                                    {{ $client->parent->last_name }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge px-3 py-2
                                        {{ $client->state === 'sécuriser' ? 'bg-warning' : ($client->state === 'suivre' ? 'bg-info' : 'bg-success') }}">
                                        <i
                                            class="fas fa-{{ $client->state === 'sécuriser' ? 'shield-alt' : ($client->state === 'suivre' ? 'eye' : 'check-circle') }} me-1"></i>
                                        à {{ ucfirst($client->state) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted small">
                                        <i class="fas fa-clock me-1"></i>{{ $client->created_at->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('clients.profile', $client->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Voir le profil">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-user-plus fa-3x mb-3 opacity-50"></i>
                                        <p class="mb-1 fw-semibold">Aucune inscription aujourd'hui</p>
                                        <p class="small">Inscrivez votre premier client de la journée</p>
                                        @if (count($availableCodes) > 0)
                                            <button class="btn btn-sm btn-primary mt-2" wire:click="openCreateModal">
                                                <i class="fas fa-user-plus me-1"></i> Inscrire un client
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if ($clients->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Affichage de {{ $clients->firstItem() ?? 0 }} à {{ $clients->lastItem() ?? 0 }}
                        sur {{ $clients->total() }} clients
                    </div>
                    <div>
                        {{ $clients->links(data: ['scrollTo' => false]) }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- ═══════════════ Create Client Modal ═══════════════ -->
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered modal-xxl">
                <div class="modal-content border-0 shadow-lg app-modal-content">
                    <div class="modal-header border-0 app-modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="fas fa-user-plus text-primary me-2"></i>Inscrire un nouveau client
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-4 app-modal-body">
                        <form wire:submit.prevent="save">
                            <div class="row g-3">
                                <!-- Client Code -->
                                <div class="col-12">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-barcode me-2"></i>Code Client
                                    </h6>
                                </div>
                                <div class="col-12 col-lg-8">
                                    <label class="form-label fw-semibold">
                                        Code <span class="text-muted small">(optionnel)</span>
                                    </label>
                                    <select class="form-select @error('client_code_id') is-invalid @enderror"
                                        wire:model="client_code_id">
                                        <option value="">Aucun (assigner plus tard)</option>
                                        @foreach ($availableCodes as $codeItem)
                                            <option value="{{ $codeItem->id }}">{{ $codeItem->code }}</option>
                                        @endforeach
                                    </select>
                                    @error('client_code_id')
                                        <div class="text-danger small mt-1">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>{{ count($availableCodes) }} code(s)
                                        disponible(s)
                                    </small>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="d-flex justify-content-lg-end">
                                        <div class="client-avatar-uploader" data-avatar-dropzone>
                                            <input id="inscription-avatar-input" type="file"
                                                class="d-none @error('avatar') is-invalid @enderror"
                                                wire:model="avatar" accept="image/*">
                                            <label for="inscription-avatar-input" class="client-avatar-dropzone">
                                                <div class="client-avatar-grid"></div>
                                                <div class="client-avatar-preview">
                                                    @if ($avatarPreview)
                                                        <img src="{{ $avatarPreview }}" alt="Avatar">
                                                    @else
                                                        <span class="client-avatar-initials">
                                                            {{ substr($first_name ?: '-', 0, 1) }}{{ substr($last_name ?: '-', 0, 1) }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="client-avatar-meta">
                                                    <div class="client-avatar-title">Avatar</div>
                                                    <div class="client-avatar-subtitle">Glisser-déposer ou cliquer
                                                    </div>
                                                    <div class="client-avatar-hint">PNG, JPG — max 2 Mo</div>
                                                </div>
                                            </label>
                                            @if ($avatarPreview)
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger client-avatar-remove"
                                                    wire:click="removeAvatar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    @error('avatar')
                                        <div class="text-danger small mt-2">
                                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Personal Information -->
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-user me-2"></i>Informations Personnelles
                                    </h6>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Prénom <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        wire:model="first_name" placeholder="Prénom">
                                    @error('first_name')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Nom <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        wire:model="last_name" placeholder="Nom">
                                    @error('last_name')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        wire:model="email" placeholder="email@exemple.com">
                                    @error('email')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Téléphone</label>
                                    <input type="text"
                                        class="form-control @error('telephone') is-invalid @enderror"
                                        wire:model="telephone" placeholder="Téléphone">
                                    @error('telephone')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Date de naissance</label>
                                    <input type="date"
                                        class="form-control @error('date_of_birth') is-invalid @enderror"
                                        wire:model="date_of_birth">
                                    @error('date_of_birth')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Profession</label>
                                    <input type="text"
                                        class="form-control @error('profession') is-invalid @enderror"
                                        wire:model="profession" placeholder="Profession">
                                    @error('profession')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Adresse</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        wire:model="address" placeholder="Adresse complète">
                                    @error('address')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Contact d'urgence -->
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-phone-alt me-2"></i>Contact d'urgence
                                    </h6>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nom du proche</label>
                                    <input type="text" class="form-control @error('relative') is-invalid @enderror"
                                        wire:model="relative" placeholder="Nom du proche">
                                    @error('relative')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Téléphone du proche</label>
                                    <input type="text"
                                        class="form-control @error('relative_telephone') is-invalid @enderror"
                                        wire:model="relative_telephone" placeholder="Téléphone du proche">
                                    @error('relative_telephone')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Options -->
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-sliders-h me-2"></i>Options
                                    </h6>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">État <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('state') is-invalid @enderror"
                                        wire:model="state">
                                        <option value="suivre">À Suivre</option>
                                        <option value="sécuriser">À Sécuriser</option>
                                        <option value="finaliser">À Finaliser</option>
                                    </select>
                                    @error('state')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Parrain</label>
                                    <select class="form-select @error('parent_id') is-invalid @enderror"
                                        wire:model="parent_id">
                                        <option value="">Aucun parrain</option>
                                        @foreach ($availableParents as $parentClient)
                                            <option value="{{ $parentClient->id }}">
                                                {{ $parentClient->first_name }} {{ $parentClient->last_name }}
                                                ({{ $parentClient->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('parent_id')
                                        <div class="text-danger small mt-1"><i
                                                class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="modal-footer border-0 app-modal-footer">
                        <button type="button" class="btn btn-outline-secondary px-4"
                            wire:click="closeModal">Annuler</button>
                        <button type="button" class="btn app-modal-primary-btn px-4" wire:click="save"
                            wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">
                                <i class="fas fa-check me-1"></i>Inscrire
                            </span>
                            <span wire:loading wire:target="save">
                                <span class="spinner-border spinner-border-sm me-1"></span>Inscription...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .client-avatar-uploader {
            position: relative;
            width: 100%;
            max-width: 320px;
        }

        .client-avatar-dropzone {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border-radius: 16px;
            border: 1px dashed rgba(78, 84, 200, 0.35);
            background: rgba(78, 84, 200, 0.06);
            cursor: pointer;
            overflow: hidden;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .client-avatar-dropzone:hover {
            border-color: rgba(78, 84, 200, 0.55);
            box-shadow: 0 10px 22px rgba(17, 24, 39, 0.08);
            transform: translateY(-1px);
        }

        .client-avatar-dropzone.is-dragover {
            border-color: rgba(16, 185, 129, 0.7);
            background: rgba(16, 185, 129, 0.08);
        }

        .client-avatar-grid {
            position: absolute;
            inset: 0;
            opacity: 0.35;
            background-image:
                linear-gradient(to right, rgba(78, 84, 200, 0.10) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(78, 84, 200, 0.10) 1px, transparent 1px);
            background-size: 16px 16px;
            pointer-events: none;
        }

        .client-avatar-preview {
            position: relative;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            overflow: hidden;
            background: var(--primary-gradient);
            box-shadow: 0 10px 18px rgba(17, 24, 39, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }

        .client-avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .client-avatar-initials {
            color: #fff;
            font-weight: 800;
            letter-spacing: 0.5px;
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        .client-avatar-meta {
            position: relative;
            min-width: 0;
        }

        .client-avatar-title {
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.1;
        }

        .client-avatar-subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .client-avatar-hint {
            color: var(--text-muted);
            font-size: 0.8rem;
            margin-top: 2px;
        }

        .client-avatar-remove {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
            background: rgba(255, 255, 255, 0.85);
            border-color: rgba(239, 68, 68, 0.35);
        }
    </style>

    @script
        <script>
            if (!window.__inscriptionAvatarDropzoneInit) {
                window.__inscriptionAvatarDropzoneInit = true;

                const resolveDropzone = (target) => target && target.closest ? target.closest('[data-avatar-dropzone]') : null;

                const setDragState = (dropzone, isDragOver) => {
                    const label = dropzone ? dropzone.querySelector('.client-avatar-dropzone') : null;
                    if (!label) return;
                    label.classList.toggle('is-dragover', isDragOver);
                };

                document.addEventListener('dragover', (e) => {
                    const dropzone = resolveDropzone(e.target);
                    if (!dropzone) return;
                    e.preventDefault();
                    setDragState(dropzone, true);
                });

                document.addEventListener('dragleave', (e) => {
                    const dropzone = resolveDropzone(e.target);
                    if (!dropzone) return;
                    setDragState(dropzone, false);
                });

                document.addEventListener('drop', (e) => {
                    const dropzone = resolveDropzone(e.target);
                    if (!dropzone) return;
                    e.preventDefault();
                    setDragState(dropzone, false);

                    const input = dropzone.querySelector('input[type="file"]');
                    if (!input || !e.dataTransfer || !e.dataTransfer.files || e.dataTransfer.files.length < 1) return;

                    const dt = new DataTransfer();
                    dt.items.add(e.dataTransfer.files[0]);
                    input.files = dt.files;
                    input.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                });
            }
        </script>
    @endscript
</div>
