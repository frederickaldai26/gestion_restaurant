<?php
session_start();
require_once 'db.php';

// 1. Tcheke si moun nan konekte
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// 2. Kalkile total kòb ki antre jodi a
$res_ventes = $conn->query("SELECT SUM(total) as total_jou FROM ventes WHERE DATE(date_v) = '$today'");
$data_v = $res_ventes->fetch_assoc();
$total_jou = $data_v['total_jou'] ?? 0;

// 3. Konte konbe vant ki fèt jodi a
$res_count = $conn->query("SELECT COUNT(*) as nb_ventes FROM ventes WHERE DATE(date_v) = '$today'");
$nb_ventes = $res_count->fetch_assoc()['nb_ventes'];

// 4. Rale alèt pou pwodwi ki gen mwens pase 5 nan stock
$alerte_stock = $conn->query("SELECT nom_prod, qte_stock FROM produits WHERE qte_stock < 5");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .card-stat { border-radius: 15px; border: none; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .bg-fred { background-color: #17a2b8; color: white; }
    </style>
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2 class="font-weight-bold text-dark"><?=$_SESSION ['salutation'] ?>, <?= $_SESSION['prenom'] ?? 'Utilisateur' ?>! 👋</h2>
                <p class="text-muted">Men sitiyasyon biznis la pou jodi a, <strong><?= date('d/m/Y') ?></strong>.</p>
            </div>
        </div>

        <?php if($alerte_stock->num_rows > 0): ?>
        <div class="alert alert-warning shadow-sm border-0 mb-4">
            <h5 class="font-weight-bold"><i class="fas fa-exclamation-triangle text-danger"></i> Atansyon: Stock ba!</h5>
            <ul class="mb-0">
                <?php while($st = $alerte_stock->fetch_assoc()): ?>
                    <li>Atik <strong><?= $st['nom_prod'] ?></strong> prèt pou fini (Rete <?= $st['qte_stock'] ?>).</li>
                <?php endwhile; ?>
            </ul>
            <a href="stock.php" class="btn btn-sm btn-dark mt-2">Mete stock ajou</a>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card card-stat bg-success text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-uppercase">Vant Jodi a</h6>
                                <h2 class="font-weight-bold"><?= number_format($total_jou, 2) ?> HTG</h2>
                            </div>
                            <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card card-stat bg-info text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-uppercase">Kantite Tranzaksyon</h6>
                                <h2 class="font-weight-bold"><?= $nb_ventes ?></h2>
                            </div>
                            <i class="fas fa-shopping-basket fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card card-stat border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="text-uppercase font-weight-bold text-secondary">Aksyon Rapid</h6>
                        <div class="btn-group-vertical w-100">
                            <a href="commandes.php" class="btn btn-outline-primary mb-2 text-left">
                                <i class="fas fa-cart-plus"></i> Fè yon nouvo vant
                            </a>
                            <a href="rapport_vendeur.php" class="btn btn-warning text-left font-weight-bold">
                                <i class="fas fa-print"></i> Soti rapò m pou m ale
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white font-weight-bold">
                        <i class="fas fa-history text-primary"></i> 5 Dènye vant ki fèt yo
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Lè</th>
                                        <th>Pwodwi</th>
                                        <th>Kantite</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $dernieres_v = $conn->query("SELECT v.*, p.nom_prod FROM ventes v JOIN produits p ON v.id_prod = p.id_prod WHERE DATE(v.date_v) = '$today' ORDER BY v.date_v DESC LIMIT 5");
                                    if($dernieres_v->num_rows > 0):
                                        while($dv = $dernieres_v->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= date('H:i', strtotime($dv['date_v'])) ?></td>
                                            <td><?= $dv['nom_prod'] ?></td>
                                            <td><?= $dv['qte'] ?></td>
                                            <td class="font-weight-bold"><?= number_format($dv['total'], 2) ?> HTG</td>
                                        </tr>
                                        <?php endwhile; 
                                    else: ?>
                                        <tr><td colspan="4" class="text-center py-3">Poko gen vant pou jodi a.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>