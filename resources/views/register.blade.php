<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <!-- Lien vers le CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-gradient" style="background: linear-gradient(135deg, #ff7eb9, #ff65a3);">

    <!-- Formulaire centré -->
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 400px; border-radius: 15px;">
            <div class="card-body">
                <h2 class="text-center text-danger mb-4">S'inscrire</h2>

                <!-- Formulaire Laravel -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf <!-- Sécurité CSRF pour Laravel -->

                    <div class="mb-3">
                        <label for="name" class="form-label">Nom & Prénom</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Entrez votre nom et votre prénom" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre adresse mail" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">S'inscrire</button>
                    </div>
                </form>

                <!-- Liens -->
                <div class="text-center mt-3">
                    <p class="mb-0">Vous avez déjà un compte ?</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-danger">Se connecter</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
