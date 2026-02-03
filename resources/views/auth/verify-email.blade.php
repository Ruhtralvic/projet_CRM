<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification Email | CRM</title>

    <!-- Ton thème sombre -->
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
            <h1>Vérifiez votre email</h1>
            <p>Un lien de confirmation vous a été envoyé par email.</p>
        </div>

        <!-- message -->
        <div class="login-field" style="margin-bottom: 12px;">
            <p style="font-size: 13px; color: #c7d2fe;">
                Merci de votre inscription !  
                Cliquez sur le lien reçu dans votre boîte mail pour activer votre compte.
            </p>
        </div>

        <!-- statut -->
        @if (session('status') == 'verification-link-sent')
            <div class="login-error" style="border-color: rgba(56, 189, 248, 0.6); background: rgba(30, 58, 138, 0.4); color: #bae6fd;">
                Un nouveau lien de vérification vous a été envoyé.
            </div>
        @endif

        <!-- Resend -->
        <form method="POST" action="{{ route('verification.send') }}" class="login-form">
            @csrf

            <button type="submit" class="login-button">
                Renvoyer le lien de vérification
            </button>
        </form>

        <!-- séparateur -->
        <div class="login-divider">
            <span>ou</span>
        </div>

        <!-- Déconnexion -->
        <form method="POST" action="{{ route('logout') }}" style="margin-top: 6px;">
            @csrf

            <button type="submit" class="login-secondary-button">
                Se déconnecter
            </button>
        </form>

        <p class="login-footer-text">
            CRM personnel • Vérification d’identité
        </p>

    </div>
</div>

</body>
</html>
