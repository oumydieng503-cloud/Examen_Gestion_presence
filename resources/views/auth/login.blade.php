<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Université Digitale</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(13,27,42,0.9), rgba(13,27,42,0.9)),
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            padding: 40px;
            width: 400px;
            background: white;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            animation: fadeIn 0.6s ease-in-out;
        }

        .btn-premium {
            border-radius: 30px;
            padding: 8px 25px;
        }

        @keyframes fadeIn {
            from {opacity:0; transform: translateY(20px);}
            to {opacity:1; transform: translateY(0);}
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h4 class="fw-bold">🎓 Lycée Amdy Dieng</h4>
        <p class="text-muted">Connexion à votre espace</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <input type="checkbox" name="remember">
                <small>Se souvenir</small>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-dark btn-premium">
                Se connecter
            </button>
        </div>
    </form>

</div>

</body>
</html>