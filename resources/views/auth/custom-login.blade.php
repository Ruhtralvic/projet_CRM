<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | CRM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body class="login-body">

<div class="login-overlay"></div>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <span>C</span>
            </div>
            <h1>Connexion à votre CRM</h1>
            <p>Gérez vos clients, votre pipeline et vos tâches dans une interface sécurisée.</p>
        </div>

        @if ($errors->any())
            <div class="login-error">
                Identifiants incorrects. Vérifiez votre e-mail et votre mot de passe.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <div class="login-field">
                <label for="email">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="vous@exemple.com"
                >
            </div>

            <div class="login-field">
                <label for="password">Mot de passe</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="Votre mot de passe"
                >
            </div>

            <div class="login-row">
                <label class="login-remember">
                    <input type="checkbox" name="remember">
                    <span>Se souvenir de moi</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="login-link">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <button type="submit" class="login-button">
                Se connecter
            </button>
        </form>

        <div class="login-divider">
            <span>ou</span>
        </div>

        <a href="{{ route('register') }}" class="login-secondary-button">
            Créer un nouveau compte
        </a>

        <p class="login-footer-text">
            Cet espace est réservé à votre CRM personnel. Gardez vos identifiants confidentiels.
        </p>
    </div>
</div>

</body>
</html>
