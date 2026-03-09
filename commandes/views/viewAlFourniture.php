<?php
require "backend/connexion.php";

// Récupération des accessoires
try {
    $sql = $db->prepare("SELECT * FROM accessoire");
    $sql->execute();
    $fournitures = $sql->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<script>Swal.fire('Erreur', 'Erreur de récupération des fournitures: " . $e->getMessage() . "', 'error');</script>";
    exit();
}

// Suppression d'un accessoire
if (isset($_GET['deleteF'])) {
    $id = (int) $_GET['deleteF'];
    try {
        $db->prepare("DELETE FROM accessoire WHERE id = ?")->execute([$id]);
        echo "<script>Swal.fire('Supprimé', 'Accessoire supprimé avec succès', 'success');</script>";
    } catch (PDOException $e) {
        echo "<script>Swal.fire('Erreur', 'Échec de suppression', 'error');</script>";
    }
}

// Mise à jour d'un accessoire
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_fnt'])) {
    $id = (int) $_POST['id'];
    if ($id > 0) {
        try {
            $stmt = $db->prepare("UPDATE accessoire SET nom_article=?, qte=?, founisseur=?, email_four=?, tel_fourn=? WHERE id=?");
            $stmt->execute([
                $_POST['nom_article'],
                $_POST['qte'],
                $_POST['founisseur'],
                $_POST['email_four'],
                $_POST['tel_fourn'],
                $id
            ]);
            echo "<script>Swal.fire('Mis à jour', 'Accessoire mis à jour avec succès', 'success');</script>";
        } catch (PDOException $e) {
            echo "<script>Swal.fire('Erreur', 'Mise à jour échouée', 'error');</script>";
        }
    }
}
?>



<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="text-primary">📦 Mes Fournitures</h2>
            <a href="indx.php?page=addFourniture" class="btn btn-success">➕ Nouvel accessoire</a>
        </div>

        <table id="fournituresTable" class="table table-striped">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Quantité</th>
                    <th>Prix xaf</th>
                    <th>Fournisseur</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fournitures as $fnt): ?>
                    <tr>
                        <td><?= htmlspecialchars($fnt['nom_article']) ?></td>
                        <td class="qte-cell" data-qte="<?= $fnt['qte'] ?>"> <?= htmlspecialchars($fnt['qte']) ?> </td>
                        <td><?= htmlspecialchars($fnt['montant']) ?></td>
                        <td><?= htmlspecialchars($fnt['founisseur']) ?></td>
                        <td>
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModalF<?= $fnt['id'] ?>" onclick="voirDetails(<?= $fnt['id'] ?>)">👁️ Voir</button>
                            <button class="btn btn-warning btn-sm"data-bs-toggle="modal" data-bs-target="#editModalF<?= $fnt['id'] ?> " id="fa-action" onclick="modifier(<?= $fnt['id'] ?>)">✏️ Modifier</button>
                            <a href="indx.php?page=viewAlFourniture&deleteF=<?= $fnt['id'] ?>" class="btn btn-danger btn-sm">🗑️ Supprimer</a>
                           
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            $('#fournituresTable').DataTable();
            $('.qte-cell').each(function() {
                let qte = $(this).data('qte');
                if (qte <= 5) {
                    $(this).css('color', 'red').css('font-weight', 'bold');
                } else if (qte <= 10) {
                    $(this).css('color', 'orange');
                } else {
                    $(this).css('color', 'green');
                }
            });
        });

        function voirDetails(id) {
            Swal.fire({
                title: 'Détails Accessoire',
                text: 'Affichage des détails de l\'accessoire ID: ' + id,
                icon: 'info'
            });
        }

        function modifier(id) {
            Swal.fire({
                title: 'Modification',
                text: 'Modifier l\'accessoire ID: ' + id,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        }

    </script>

