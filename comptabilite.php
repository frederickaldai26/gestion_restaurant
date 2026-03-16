<?php
session_start();
require_once 'db.php';

// Sèlman admin ka wè paj sa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?msg=interdit");
    exit();
}

$sql = "SELECT v.*, p.nom_prod, u.prenom 
        FROM ventes v 
        JOIN produits p ON v.id_prod = p.id_prod 
        JOIN utilisateurs u ON v.id_user = u.id_user 
        ORDER BY v.date_v DESC";
$res = $conn->query($sql);
$total = $conn->query("SELECT SUM(total) as gran_total FROM ventes")->fetch_assoc()['gran_total'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Compta - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <div class="card p-4 shadow-sm">
            <h2 class="text-center mb-4">Rapport Général des Ventes</h2>
            <div class="alert alert-success text-center h4">Recette Totale: <?= number_format($total, 2) ?> HTG</div>
            <table class="table table-bordered bg-white">
                <thead class="thead-dark">
                    <tr><th>Date</th><th>Vendeur</th><th>Produit</th><th>Qté</th><th>Total</th></tr>
                </thead>
                <tbody>
                    <?php while($v = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $v['date_v'] ?></td>
                        <td><?= $v['prenom'] ?></td>
                        <td><?= $v['nom_prod'] ?></td>
                        <td><?= $v['qte'] ?></td>
                        <td><?= number_format($v['total'], 2) ?> HTG</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button onclick="window.print()" class="btn btn-primary mt-3">Imprimer le rapport</button>
        </div>
    </div>
</body>
</html>