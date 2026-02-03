<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | CRM</title>

    <!-- Ton CSS sombre personnalisé -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body class="login-body">

<div class="login-overlay"></div>

<div class="login-container">
    <div class="login-card">

        <!-- Logo + titre -->
        <div class="login-header">
            <div class="login-logo">
                <span>C</span>
            </div>
            <h1>Connexion à votre CRM</h1>
            <p>Accédez à vos clients, votre pipeline et vos tâches.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="login-error" :status="session('status')" />

        <!-- Formulaire -->
        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <!-- Email Address -->
            <div class="login-field">
                <label for="email">Adresse e-mail</label>

                <input id="email" type="email" name="email"
                       value="{{ old('email') }}" required autofocus
                       placeholder="vous@exemple.com">

                <x-input-error :messages="$errors->get('email')" class="login-error-text" />
            </div>

            <!-- Password -->
            <div class="login-field">
                <label for="password">Mot de passe</label>

                <input id="password" type="password" name="password" required
                       placeholder="Votre mot de passe">

                <x-input-error :messages="$errors->get('password')" class="login-error-text" />
            </div>

            <!-- Remember Me -->
            <div class="login-row">
                <label class="login-remember">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Se souvenir de moi</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="login-link" href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <!-- Bouton connexion -->
            <button type="submit" class="login-button">
                Se connecter
            </button>
        </form>

        <!-- Séparateur -->
        <div class="login-divider">
            <span>ou</span>
        </div>

        <!-- Lien inscription -->
        <a href="{{ route('register') }}" class="login-secondary-button">
            Créer un compte
        </a>

        <p class="login-footer-text">
            CRM personnel • Interface sécurisée
        </p>

    </div>
</div>

</body>
</html>
