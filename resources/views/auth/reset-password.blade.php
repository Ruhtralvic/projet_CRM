<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau mot de passe | CRM</title>

    <!-- Ton style sombre -->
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
            <h1>Réinitialiser votre mot de passe</h1>
            <p>Définissez un nouveau mot de passe pour continuer.</p>
        </div>

        <!-- Erreurs -->
        @if ($errors->any())
            <div class="login-error">
                Certains champs sont invalides. Vérifiez le formulaire.
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="login-form">
            @csrf

            <!-- Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email -->
            <div class="login-field">
                <label for="email">Adresse e-mail</label>

                <input id="email" type="email" name="email"
                       value="{{ old('email', $request->email) }}"
                       required autofocus>

                <x-input-error :messages="$errors->get('email')" class="login-error-text" />
            </div>

            <!-- Password -->
            <div class="login-field">
                <label for="password">Nouveau mot de passe</label>

                <input id="password" type="password" name="password"
                       required placeholder="••••••••">

                <x-input-error :messages="$errors->get('password')" class="login-error-text" />
            </div>

            <!-- Confirm Password -->
            <div class="login-field">
                <label for="password_confirmation">Confirmer le mot de passe</label>

                <input id="password_confirmation" type="password"
                       name="password_confirmation" required placeholder="••••••••">

                <x-input-error :messages="$errors->get('password_confirmation')" class="login-error-text" />
            </div>

            <!-- Bouton -->
            <button class="login-button" type="submit">
                Réinitialiser le mot de passe
            </button>
        </form>

        <!-- "Retour connexion" -->
        <div class="login-divider">
            <span>ou</span>
        </div>

        <a href="{{ route('login') }}" class="login-secondary-button">
            Retour à la connexion
        </a>

        <p class="login-footer-text">
            CRM personnel • Interface sécurisée
        </p>

    </div>
</div>

</body>
</html>
