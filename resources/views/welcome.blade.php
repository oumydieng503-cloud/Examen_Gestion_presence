<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Université - Gestion des Présences</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
        }

        .navbar {
            background: #0d1b2a;
        }

        .navbar-brand {
            font-weight: 700;
            color: white !important;
        }

        .hero {
            background: linear-gradient(rgba(13,27,42,0.85), rgba(13,27,42,0.85)),
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }

        .role-card {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
        }

        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .btn-premium {
            border-radius: 30px;
            padding: 8px 25px;
        }

        footer {
            background: #0d1b2a;
            color: white;
            padding: 20px 0;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">🎓 Lycée Amdy Dieng</a>

    <div class="ms-auto">
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Connexion</a>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold mb-3">Plateforme de Gestion des Présences</h1>
        <p class="mb-4">Une solution moderne pour administrer efficacement votre établissement.</p>
    </div>
</section>

<!-- ROLES SECTION -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">

            <!-- Admin -->
            <div class="col-md-4">
                <div class="card role-card p-4">
                    <h4>🛡️ Administration</h4>
                    <p>Gestion des classes, utilisateurs et matières.</p>
                    <a href="{{ route('login') }}" class="btn btn-dark btn-premium">
                        Accéder
                    </a>
                </div>
            </div>

            <!-- Enseignant -->
            <div class="col-md-4">
                <div class="card role-card p-4">
                    <h4>👨‍🏫 Enseignant</h4>
                    <p>Marquage et suivi des présences.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-premium">
                        Accéder
                    </a>
                </div>
            </div>

            <!-- Étudiant -->
            <div class="col-md-4">
                <div class="card role-card p-4">
                    <h4>👩‍🎓 Étudiant</h4>
                    <p>Consultation des absences et statistiques.</p>
                    <a href="{{ route('login') }}" class="btn btn-success btn-premium">
                        Accéder
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    © {{ date('Y') }} Université Digitale - Tous droits réservés
</footer>

</body>
</html>