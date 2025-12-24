<?php
/**
 * Page de gestion des patients pour TUNZA UI.
 * Affiche la liste des patients et permet d'en ajouter.
 */

// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['token']) || empty($_SESSION['token'])) {
    header('Location: login.php');
    exit;
}

include 'header.php';
require_once '../shared/Helpers/ApiHelper.php';

// TODO: Vérifier la session
$token = $_SESSION['token'];
$tenantId = $_SESSION['tenantId'] ?? 1;

// Gestion de l'ajout de patient
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_patient'])) {
    $patientData = [
        'numeroDossier' => $_POST['numeroDossier'],
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'sexe' => $_POST['sexe'],
        'dateNaissance' => $_POST['dateNaissance'],
        'contact' => $_POST['contact'],
        'adresse' => $_POST['adresse']
    ];

    $response = ApiHelper::post('/patients', $patientData, $token);
    if ($response['status'] === 200) {
        $message = 'Patient ajouté avec succès.';
    } else {
        $message = 'Erreur lors de l\'ajout : ' . ($response['data']['message'] ?? 'Inconnue');
    }
}

// Récupération de la liste des patients
$patientsResponse = ApiHelper::get('/patients', [], $token);
$patients = $patientsResponse['data'] ?? [];
?>

<div class="app-body">
    <div class="container">
        <h1>Gestion des Patients</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Bouton pour ajouter un patient -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addPatientModal">Ajouter un Patient</button>

        <!-- Table des patients -->
        <div class="card">
            <div class="card-header">
                <h5>Liste des Patients</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Numéro Dossier</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Sexe</th>
                            <th>Date Naissance</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($patients as $patient): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($patient['id']); ?></td>
                                <td><?php echo htmlspecialchars($patient['numeroDossier']); ?></td>
                                <td><?php echo htmlspecialchars($patient['nom']); ?></td>
                                <td><?php echo htmlspecialchars($patient['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($patient['sexe']); ?></td>
                                <td><?php echo htmlspecialchars($patient['dateNaissance']); ?></td>
                                <td><?php echo htmlspecialchars($patient['contact']); ?></td>
                                <td>
                                    <a href="?page=consultations&patientId=<?php echo $patient['id']; ?>" class="btn btn-sm btn-info">Consultations</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajouter un patient -->
<div class="modal fade" id="addPatientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="numeroDossier" class="form-label">Numéro Dossier</label>
                        <input type="text" class="form-control" id="numeroDossier" name="numeroDossier" required>
                    </div>
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" required>
                    </div>
                    <div class="mb-3">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" required>
                    </div>
                    <div class="mb-3">
                        <label for="sexe" class="form-label">Sexe</label>
                        <select class="form-control" id="sexe" name="sexe" required>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="dateNaissance" class="form-label">Date de Naissance</label>
                        <input type="date" class="form-control" id="dateNaissance" name="dateNaissance" required>
                    </div>
                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact</label>
                        <input type="text" class="form-control" id="contact" name="contact">
                    </div>
                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse</label>
                        <textarea class="form-control" id="adresse" name="adresse"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" name="add_patient" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="assets/js/bootstrap.bundle.min.js"></script>