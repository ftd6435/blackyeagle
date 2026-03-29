<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - BlackyEagle</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-container">
        <!-- Left Panel - Branding (same as login) -->
        <div class="auth-left">
            <div class="brand-content">
                <div class="brand-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="BlackyEagle">
                    <h1>Gestion BlackyEagle</h1>
                    <p>Solution de gestion professionnelle</p>
                </div>

                <div class="features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Analyses en temps réel</h3>
                            <p>Suivez vos performances</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Sécurité renforcée</h3>
                            <p>Vos données protégées</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="feature-text">
                            <h3>Gestion multi-utilisateurs</h3>
                            <p>Collaborez efficacement</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Register Form -->
        <div class="auth-right">
            <!-- Mobile Logo -->
            <div class="mobile-logo">
                <img src="{{ asset('images/logo.png') }}" alt="BlackyEagle">
                <h2>Gestion BlackyEagle</h2>
                <p>Créez votre compte</p>
            </div>

            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Inscription</h2>
                    <p>Rejoignez BlackyEagle</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        Veuillez corriger les erreurs ci-dessous
                        <button class="btn-close">&times;</button>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                    @csrf

                    <!-- Nom -->
                    <div class="form-group">
                        <label class="form-label">
                            Nom complet <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Votre nom complet"
                                required
                                autofocus
                            >
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div class="form-group">
                        <label class="form-label">
                            Téléphone <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone input-icon"></i>
                            <input
                                type="text"
                                name="telephone"
                                value="{{ old('telephone') }}"
                                class="form-control @error('telephone') is-invalid @enderror"
                                placeholder="Votre numéro de téléphone"
                                required
                            >
                        </div>
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label class="form-label">
                            Mot de passe <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Créez un mot de passe"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <!-- Password Strength -->
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <span class="strength-text" id="strengthText"></span>
                        </div>
                    </div>

                    <!-- Confirmation -->
                    <div class="form-group">
                        <label class="form-label">
                            Confirmer le mot de passe <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Confirmez votre mot de passe"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="toggleConfirmPassword()">
                                <i class="fas fa-eye" id="toggleConfirmIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-plus"></i>
                        Créer mon compte
                    </button>
                </form>

                <div class="auth-link">
                    Déjà inscrit ?
                    <a href="{{ route('login') }}">Connectez-vous</a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
