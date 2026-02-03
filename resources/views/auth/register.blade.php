<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | CRM</title>

    <!-- Ton CSS sombre -->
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
            <h1>Créer un compte</h1>
            <p>Inscrivez-vous pour accéder à votre CRM personnalisé.</p>
        </div>

        <!-- erreurs -->
        @if ($errors->any())
            <div class="login-error">
                Certains champs sont invalides. Vérifiez le formulaire.
            </div>
        @endif

        <!-- formulaire -->
        <form method="POST" action="{{ route('register') }}" class="login-form">
            @csrf

            <!-- Name -->
            <div class="login-field">
                <label for="name">Nom complet</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name') }}"
                       required autofocus placeholder="Jean Dupont">
                <x-input-error :messages="$errors->get('name')" class="login-error-text" />
            </div>

            <!-- Email -->
            <div class="login-field">
                <label for="email">Adresse e-mail</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}"
                       required placeholder="vous@exemple.com">
                <x-input-error :messages="$errors->get('email')" class="login-error-text" />
            </div>

            <!-- Password -->
            <div class="login-field">
                <label for="password">Mot de passe</label>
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

            <!-- bouton -->
            <button type="submit" class="login-button">
                Créer le compte
            </button>
        </form>

        <!-- séparateur -->
        <div class="login-divider">
            <span>ou</span>
        </div>

        <!-- lien retour connexion -->
        <a href="{{ route('login') }}" class="login-secondary-button">
            Déjà inscrit ? Se connecter
        </a>

        <p class="login-footer-text">
            CRM personnel • Interface sécurisée
        </p>

    </div>
</div>

</body>
</html>
