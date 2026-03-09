


    <?php
// Connexion à la base de données
require "backend/connexion.php"; // Inclure la connexion à la base de données

// Récupérer les données nécessaires depuis la base de données
$totalCommandes = $db->query("SELECT COUNT(*) FROM commandes")->fetchColumn(); // Total des commandes
$commandesEnCours = $db->query("SELECT COUNT(*) FROM commandes WHERE etat = 'en cours'")->fetchColumn(); // Commandes en cours
$commandesTerminees = $db->query("SELECT COUNT(*) FROM commandes WHERE etat = 'Terminée'")->fetchColumn(); // Commandes livrées
$commandesEnAttente = $db->query("SELECT COUNT(*) FROM commandes WHERE etat = 'en attente'")->fetchColumn(); // Commandes annulées
$commandesNonCommencees = $db->query("SELECT COUNT(*) FROM commandes WHERE etat = 'Non commencé'")->fetchColumn();

$revenusTotaux = $db->query("SELECT SUM(montant) FROM commandes WHERE etat = 'Terminée'")->fetchColumn(); // Revenus des commandes livrées
?>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js pour les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card-body {
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s;
        }
        .card-body:hover {
            transform: scale(1.05);
        }
        canvas {
            max-height: 400px;
        }
    </style>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">Commandes en Cours</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $commandesEnCours ?></h5>
                        <p class="card-text">Commandes actuellement en traitement.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-secondary mb-3">
                    <div class="card-header">Commandes en Attente</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $commandesEnAttente ?></h5>
                        <p class="card-text">Commandes actuellement en attente.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-header">Non commencées</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $commandesNonCommencees ?></h5>
                        <p class="card-text">Commandes non commencées.</p>
                    </div>
                </div>
            </div>
          
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Commandes Terminées/Livrées</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $commandesTerminees ?></h5>
                        <p class="card-text">Commandes qui sont terminés.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Total Commandes</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $totalCommandes ?></h5>
                        <p class="card-text">Total des commandes enregistrées.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-header">Revenus Totaux</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= number_format($revenusTotaux, 2) ?> FCFA</h5>
                        <p class="card-text">Revenus générés à partir des commandes livrées.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-3">
                    <div class="card-header">Répartition des Commandes</div>
                    <div class="card-body">
                        <canvas id="commandesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var ctx = document.getElementById('commandesChart').getContext('2d');
        var commandesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Terminées','En cours', 'En Attente', 'Non commencées'],
                datasets: [{
                    label: 'Répartition des commandes',
                    data: [ <?= $commandesTerminees ?>,<?= $commandesEnCours ?>, <?= $commandesEnAttente ?>,<?= $commandesNonCommencees ?>],
                    backgroundColor: ['#28a745', '#ffcc00', 'rgb(49, 47, 47)', 'rgba(250, 35, 56, 0.91)'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { enabled: true }
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
