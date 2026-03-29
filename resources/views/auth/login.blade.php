<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - BlackyEagle</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-container">
        <!-- Left Panel - Branding -->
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

        <!-- Right Panel - Form -->
        <div class="auth-right">
            <!-- Mobile Logo -->
            <div class="mobile-logo">
                <img src="{{ asset('images/logo.png') }}" alt="BlackyEagle">
                <h2>Gestion BlackyEagle</h2>
                <p>Connectez-vous à votre compte</p>
            </div>

            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Connexion</h2>
                    <p>Accédez à votre tableau de bord</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $errors->first() }}
                        <button class="btn-close">&times;</button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                        <button class="btn-close">&times;</button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="auth-form">
                    @csrf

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
                                autofocus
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
                                placeholder="Votre mot de passe"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="form-row">
                        <label class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input">
                            <span class="form-check-label">Se souvenir de moi</span>
                        </label>
                        <a href="#" class="forgot-link">Mot de passe oublié ?</a>
                    </div>

                    <button type="submit" class="btn-auth">
                        Se connecter
                    </button>
                </form>

                <div class="auth-link">
                    Pas encore de compte ?
                    <a href="{{ route('settings.register') }}">Créer un compte</a>
                </div>

                <div class="auth-footer">
                    <p>&copy; 2026 BlackyEagle. Tous droits réservés.</p>
                    <div class="footer-links">
                        <a href="#">Confidentialité</a>
                        <span>•</span>
                        <a href="#">Conditions</a>
                        <span>•</span>
                        <a href="#">Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
