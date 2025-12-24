<?php
/**
 * Page de connexion pour TUNZA UI.
 * Permet à l'utilisateur de se connecter via l'API.
 */

// Démarrer la session
session_start();

require_once '../shared/Helpers/ApiHelper.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'] ?? '';
    $password = $_POST['password'] ?? '';
    $tenantId = $_POST['tenantId'] ?? 1;

    // Appel API de login
    $response = ApiHelper::post('/auth/login', [
        'identifiant' => $identifiant,
        'password' => $password,
        'tenantId' => $tenantId
    ]);

    if ($response['status'] === 200) {
        // TODO: Stocker le token JWT en session
        $_SESSION['token'] = $response['data']['token'] ?? '';
        $_SESSION['user'] = $response['data']['user'] ?? [];
        $_SESSION['tenantId'] = $tenantId;
        header('Location: index.php?page=dashboard');
        exit;
    } else {
        $message = 'Erreur de connexion : ' . ($response['data']['message'] ?? 'Inconnue');
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - TUNZA</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Connexion à TUNZA</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="identifiant" class="form-label">Identifiant</label>
                                <input type="text" class="form-control" id="identifiant" name="identifiant" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="tenantId" class="form-label">ID Établissement</label>
                                <input type="number" class="form-control" id="tenantId" name="tenantId" value="1" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Se connecter</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>