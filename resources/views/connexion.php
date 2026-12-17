<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <!-- Lien vers le CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-gradient" style="background: linear-gradient(135deg, #ff7eb9, #ff65a3);">

    <!-- Formulaire centré -->
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 400px; border-radius: 15px;">
            <div class="card-body">
                <h2 class="text-center text-danger mb-4">Se connecter</h2>

                <!-- Formulaire -->
                <form method="POST" action="traitement_connexion.php">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" placeholder="Entrez votre email" required>
                    </div>

                    <div class="mb-3">
                        <label for="mdp" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="mdp" placeholder="Entrez votre mot de passe" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">Connexion</button>
                    </div>
                </form>

                <!-- Liens -->
                <div class="text-center mt-3">
                    <a href="#" class="text-danger">Mot de passe oublié ?</a>
                </div>

                <div class="d-flex justify-content-center align-items-center mt-4">
                    <p class="mb-0 me-2">Vous n'avez pas de compte ?</p>
                    <a href="inscription.php" class="btn btn-outline-danger">S'inscrire</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Lien vers le JS de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
