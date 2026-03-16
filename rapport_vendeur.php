<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$today = date('Y-m-d');

$sql = "SELECT v.*, p.nom_prod FROM ventes v 
        JOIN produits p ON v.id_prod = p.id_prod 
        WHERE v.id_user = $u_id AND DATE(v.date_v) = '$today' 
        ORDER BY v.date_v DESC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mon Rapport - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>@media print { .no-print { display: none; } }</style>
</head>
<body class="bg-white">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="text-center">
            <h3>FRED CRÉATION</h3>
            <h4>RAPPORT DE VENTE JOURNALIER</h4>
            <p>Vendeur: <strong><?= $_SESSION['prenom'] . " " . ($_SESSION['nom_user'] ?? '') ?></strong> | Date: <?= date('d/m/Y') ?></p>
        </div>
        <hr>
        <table class="table table-bordered">
            <thead>
                <tr><th>Lè</th><th>Atik</th><th>Qté</th><th>Total</th></tr>
            </thead>
            <tbody>
                <?php $total_final = 0; while($v = $res->fetch_assoc()): $total_final += $v['total']; ?>
                <tr>
                    <td><?= date('H:i', strtotime($v['date_v'])) ?></td>
                    <td><?= $v['nom_prod'] ?></td>
                    <td><?= $v['qte'] ?></td>
                    <td><?= number_format($v['total'], 2) ?> HTG</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <h3 class="text-right">TOTAL: <?= number_format($total_final, 2) ?> HTG</h3>
        <div class="no-print mt-4 text-center">
            <button onclick="window.print()" class="btn btn-success btn-lg px-5">ENPRIMER RAPÒ A</button>
        </div>
    </div>
</body>
</html>