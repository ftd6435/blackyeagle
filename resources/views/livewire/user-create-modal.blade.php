        <div x-data="{ open: @entangle('showCreateModal') }" x-show="open" x-cloak x-transition.opacity.duration.180ms
            class="modal-backdrop-custom" @keydown.escape.window="open && $wire.closeCreateModal()">
            <div class="modal-dialog modal-dialog-centered"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95">
                <div class="modal-content shadow-lg bg-white rounded app-modal-content">
                    <div class="modal-header border-0 app-modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-user-plus me-2"></i> Nouvel utilisateur
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeCreateModal"></button>
                    </div>

                    <div class="modal-body p-4 app-modal-body">
                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Fanta Diallo">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" wire:model="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="Ex: fanta@gmail.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Telephone -->
                        <div class="mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" wire:model="telephone"
                                class="form-control @error('telephone') is-invalid @enderror"
                                placeholder="Ex: 620000000">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div class="mb-3">
                            <label class="form-label">Rôle <span class="text-danger">*</span></label>
                            <select wire:model="role" class="form-select @error('role') is-invalid @enderror">
                                <option value="user">Utilisateur</option>
                                @if ($currentUser->isSuperAdmin())
                                    <option value="admin">Administrateur</option>
                                    <option value="super_admin">Super Administrateur</option>
                                @endif
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                            <input type="password" wire:model="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimum 8 caractères">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Confirmation -->
                        <div class="mb-3">
                            <label class="form-label">Confirmer le mot de passe <span
                                    class="text-danger">*</span></label>
                            <input type="password" wire:model="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                placeholder="Répétez le mot de passe">
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer app-modal-footer">
                        <button class="btn btn-outline-secondary me-2" wire:click="closeCreateModal">Annuler</button>
                        <button class="btn app-modal-primary-btn" wire:click="createUser" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="createUser">Créer</span>
                            <span wire:loading wire:target="createUser">
                                <span class="spinner-border spinner-border-sm me-1" role="status"
                                    aria-hidden="true"></span>
                                Création...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
