<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — A-Boutik Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
    <div class="login-wrap">
        <div class="login-card">
            <p style="font-size:28px;font-weight:800;letter-spacing:-.03em">A<span style="color:var(--accent)">·</span>Boutik</p>
            <p style="color:var(--ink-soft);font-size:14px;margin:6px 0 26px">Connectez-vous à votre espace d'administration</p>

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="field">
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input" placeholder="admin@aboutik.com">
                </div>

                <div class="field">
                    <label class="label">Mot de passe</label>
                    <input type="password" name="password" required class="input" placeholder="••••••••">
                </div>

                <label class="check" style="margin-bottom:22px">
                    <input type="checkbox" name="remember"> Se souvenir de moi
                </label>

                <button type="submit" class="btn btn-primary btn-block" style="padding:14px">Se connecter</button>
            </form>
        </div>
    </div>
</body>
</html>