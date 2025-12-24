<?php
/**
 * Page de gestion des consultations pour TUNZA UI.
 * Affiche les consultations et permet d'en ajouter.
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
$patientId = $_GET['patientId'] ?? null;

// Gestion de l'ajout de consultation
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_consultation'])) {
    $consultationData = [
        'patientId' => $_POST['patientId'],
        'userId' => $_POST['userId'], // TODO: Récupérer depuis session
        'dateConsultation' => $_POST['dateConsultation'],
        'diagnostic' => $_POST['diagnostic'],
        'actesMedicaux' => $_POST['actesMedicaux'],
        'observationMedicale' => $_POST['observationMedicale']
    ];

    $response = ApiHelper::post('/consultations', $consultationData, $token);
    if ($response['status'] === 200) {
        $message = 'Consultation ajoutée avec succès.';
    } else {
        $message = 'Erreur lors de l\'ajout : ' . ($response['data']['message'] ?? 'Inconnue');
    }
}

// Récupération des consultations
if ($patientId) {
    $consultationsResponse = ApiHelper::get('/consultations/patient/' . $patientId, [], $token);
} else {
    $consultationsResponse = ApiHelper::get('/consultations', [], $token);
}
$consultations = $consultationsResponse['data'] ?? [];

// Récupération des patients pour le dropdown
$patientsResponse = ApiHelper::get('/patients', [], $token);
$patients = $patientsResponse['data'] ?? [];
?>

<div class="app-body">
    <div class="container">
        <h1>Gestion des Consultations</h1>
        <?php if ($patientId): ?>
            <p>Consultations pour le patient ID: <?php echo htmlspecialchars($patientId); ?></p>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Bouton pour ajouter une consultation -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addConsultationModal">Ajouter une Consultation</button>

        <!-- Table des consultations -->
        <div class="card">
            <div class="card-header">
                <h5>Liste des Consultations</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Diagnostic</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultations as $consultation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($consultation['id']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['patientId']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['dateConsultation']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['diagnostic']); ?></td>
                                <td><?php echo htmlspecialchars($consultation['statut']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajouter une consultation -->
<div class="modal fade" id="addConsultationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter une Consultation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="patientId" class="form-label">Patient</label>
                        <select class="form-control" id="patientId" name="patientId" required>
                            <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['id']; ?>" <?php echo ($patientId == $patient['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($patient['nom'] . ' ' . $patient['prenom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="userId" class="form-label">Médecin (ID)</label>
                        <input type="number" class="form-control" id="userId" name="userId" value="1" required> <!-- TODO: Liste des médecins -->
                    </div>
                    <div class="mb-3">
                        <label for="dateConsultation" class="form-label">Date de Consultation</label>
                        <input type="datetime-local" class="form-control" id="dateConsultation" name="dateConsultation" required>
                    </div>
                    <div class="mb-3">
                        <label for="diagnostic" class="form-label">Diagnostic</label>
                        <textarea class="form-control" id="diagnostic" name="diagnostic"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="actesMedicaux" class="form-label">Actes Médicaux</label>
                        <textarea class="form-control" id="actesMedicaux" name="actesMedicaux"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="observationMedicale" class="form-label">Observation Médicale</label>
                        <textarea class="form-control" id="observationMedicale" name="observationMedicale"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" name="add_consultation" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="assets/js/bootstrap.bundle.min.js"></script>