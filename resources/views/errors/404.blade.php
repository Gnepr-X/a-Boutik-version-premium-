<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable — A-Boutik</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="shop" style="min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:20px">
    <div>
        <p style="font-size:96px;font-weight:800;letter-spacing:-.05em;color:var(--accent);line-height:1">404</p>
        <h1 style="font-size:26px;font-weight:800;margin:14px 0 8px">Oups, page introuvable</h1>
        <p style="color:var(--ink-soft);margin-bottom:26px">La page que vous cherchez n'existe pas ou n'est plus disponible.</p>
        <a href="{{ route('shop.home') }}" class="btn btn-primary">← Retour à la boutique</a>
    </div>
</body>
</html>