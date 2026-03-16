<?php
session_start();
require_once 'db.php';

// Sekirite: Sèlman Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?msg=accès_refusé");
    exit();
}

// Rale tout lavant yo ak non pwodwi ak non moun ki vann li a
$sql = "SELECT v.*, p.nom_prod, u.prenom 
        FROM ventes v 
        JOIN produits p ON v.id_prod = p.id_prod 
        JOIN utilisateurs u ON v.id_user = u.id_user 
        ORDER BY v.date_v DESC";
$res = $conn->query($sql);

// Kalkile gwo total la
$total_general = $conn->query("SELECT SUM(total) as gran_total FROM ventes")->fetch_assoc()['gran_total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Comptabilité - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Rapport Général des Ventes</h2>
            <div class="h4 bg-success text-white p-2 rounded">
                Total Recettes: <?php echo number_format($total_general, 2); ?> HTG
            </div>
        </div>

        <div class="card shadow-sm">
            <table class="table table-hover mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>Date & Heure</th>
                        <th>Vendeur</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($v = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $v['date_v']; ?></td>
                        <td><?php echo $v['prenom']; ?></td>
                        <td><?php echo $v['nom_prod']; ?></td>
                        <td><?php echo $v['qte']; ?></td>
                        <td><?php echo $v['total']; ?> HTG</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3 no-print">
            <button onclick="window.print()" class="btn btn-secondary">Imprimer le rapport complet</button>
        </div>
    </div>
</body>
</html>