<?php
require "backend/connexion.php";

// Enregistrer les notifications automatiquement
$date_demain = date('Y-m-d', strtotime('+1 day'));

$sql = $db->prepare("SELECT * FROM rendez_vous WHERE `date_rendez-vous` = ?");
$sql->execute([$date_demain]);
$rendez_vous_proches = $sql->fetchAll(PDO::FETCH_ASSOC);

foreach ($rendez_vous_proches as $rdv) {
    $message = "Rendez-vous imminent avec " . htmlspecialchars($rdv['nom_client']) . " le " . $rdv['date_rendez-vous'];

    $check = $db->prepare("SELECT COUNT(*) FROM notifications WHERE message = ?");
    $check->execute([$message]);

    if ($check->fetchColumn() == 0) {
        $insert = $db->prepare("INSERT INTO notifications (message, statut, date_creation) VALUES (?, 'non_lu', NOW())");
        $insert->execute([$message]);
    }
}

//  Récupérer les notifications non lues
$sql = $db->query("SELECT id, message FROM notifications WHERE statut = 'non_lu' ORDER BY date_creation DESC");
$notifications = $sql->fetchAll(PDO::FETCH_ASSOC);
$notif_count = count($notifications);

//  Récupérer quelques statistiques générales
$stat_clients = $db->query("SELECT COUNT(*) FROM client")->fetchColumn();
$stat_commandes = $db->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
$stat_rdv = $db->query("SELECT COUNT(*) FROM rendez_vous")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<!-- Barre de navigation -->


<div class="container mt-4">

    <!-- 🔹 Notifications -->
    <div class="position-relative">
        <button class="btn btn-primary" id="notifBtn">
            <i class="fas fa-bell"></i>
            <span id="notifCount" class="badge bg-danger"><?= $notif_count ?></span>
        </button>
        <div id="notifContainer" class="dropdown-menu p-3 shadow" style="display: none; height:500px; width: 500px;">
            <div id="notifList">
                <?php if ($notif_count > 0): ?>
                    <?php foreach ($notifications as $notif): ?>
                        <div class="alert alert-info"><?= htmlspecialchars($notif['message']) ?></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-muted">Aucune nouvelle notification</div>
                <?php endif; ?>
            </div>
            <button class="btn btn-success w-100 mt-2" id="markReadBtn">Tout marquer comme lu</button>
        </div>
    </div>

    <!-- 🔹 Statistiques générales -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Clients</h5>
                    <p class="card-text display-4"><?= $stat_clients ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Commandes</h5>
                    <p class="card-text display-4"><?= $stat_commandes ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Rendez-vous</h5>
                    <p class="card-text display-4"><?= $stat_rdv ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔹 Liste des prochains rendez-vous -->
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            Prochains Rendez-vous
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Date</th>
                     
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rendez_vous_proches as $rdv): ?>
                        <tr>
                            <td><?= htmlspecialchars($rdv['nom_client']) ?></td>
                            <td><?= htmlspecialchars($rdv['date_rendez-vous']) ?></td>
                           
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    $(document).ready(function () {
        $("#notifBtn").click(function () {
            $("#notifContainer").toggle();
        });

        function loadNotifications() {
            $.get("backend/get_notifications.php", function (data) {
                $("#notifList").html(data.notifList);
                $("#notifCount").text(data.notifCount);
            }, "json");
        }

        $("#markReadBtn").click(function () {
            $.post("backend/mark_notifications.php", function () {
                loadNotifications();
            });
        });

        setInterval(loadNotifications, 60000);
    });
</script>

</body>
</html>
