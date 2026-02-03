<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié | CRM</title>

    <!-- CSS sombre personnalisé -->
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
            <h1>Mot de passe oublié</h1>
            <p>Recevez un lien de réinitialisation par email.</p>
        </div>

        <!-- Message d'introduction -->
        <div class="login-field" style="margin-bottom: 10px;">
            <p style="font-size: 13px; color: #c7d2fe;">
                Entrez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.
            </p>
        </div>

        <!-- Status -->
        <x-auth-session-status class="login-error" :status="session('status')" />

        <!-- Formulaire -->
        <form method="POST" action="{{ route('password.email') }}" class="login-form">
            @csrf

            <!-- Email Address -->
            <div class="login-field">
                <label for="email">Adresse e-mail</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required autofocus
                    placeholder="vous@exemple.com"
                >

                <x-input-error :messages="$errors->get('email')" class="login-error-text" />
            </div>

            <!-- Bouton -->
            <button type="submit" class="login-button">
                Envoyer le lien de réinitialisation
            </button>
        </form>

        <!-- Séparateur -->
        <div class="login-divider">
            <span>ou</span>
        </div>

        <!-- Retour connexion -->
        <a href="{{ route('login') }}" class="login-secondary-button">
            Retour à la connexion
        </a>

        <p class="login-footer-text">
            CRM personnel • Sécurité avancée
        </p>

    </div>
</div>

</body>
</html>
