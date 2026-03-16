<?php
session_start();
require_once 'db.php';

// Verifye si nou gen ID lavant yo
if (!isset($_GET['ids'])) { 
    header("Location: commandes.php"); 
    exit(); 
}

$ids = $_GET['ids'];
// Nou rale detay lavant yo ak non pwodwi yo
$sql = "SELECT v.*, p.nom_prod 
        FROM ventes v 
        JOIN produits p ON v.id_prod = p.id_prod 
        WHERE v.id_vente IN ($ids)";
$res = $conn->query($sql);

$date_vente = "";
$items = [];
$gran_total = 0;

while($row = $res->fetch_assoc()) {
    $items[] = $row;
    $gran_total += $row['total'];
    $date_vente = $row['date_v'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture - Fred Création</title>
    <style>
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 80mm; /* Lajè nòmal pou ti enprimant resi */
            margin: auto; 
            padding: 10px;
            font-size: 14px;
        }
        .text-center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; }
        .total { font-size: 18px; font-weight: bold; margin-top: 10px; }
        .btn-print { 
            background: #007bff; color: white; padding: 10px; 
            text-decoration: none; border-radius: 5px; margin-top: 20px; display: inline-block;
        }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()"> <div class="text-center">
        <h2 style="margin-bottom: 5px;">FRED CRÉATION</h2>
        <p style="margin-top: 0;">Kalite ak Kreyativite se priyorite nou</p>
        <p>Tel: +509 XXXX-XXXX</p>
    </div>

    <div class="line"></div>
    <p><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($date_vente)) ?></p>
    <p><strong>Client:</strong> Comptant</p>
    <div class="line"></div>

    <table>
        <thead>
            <tr>
                <th>Atik</th>
                <th>Qté</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= $item['nom_prod'] ?></td>
                <td><?= $item['qte'] ?></td>
                <td><?= number_format($item['total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="line"></div>
    <div class="text-center total">
        TOTAL: <?= number_format($gran_total, 2) ?> HTG
    </div>
    <div class="line"></div>

    <p class="text-center" style="font-size: 12px;">Mèsi paske ou chwazi nou!</p>

    <div class="no-print text-center">
        <br>
        <button onclick="window.print()" class="btn-print">Re-enprime</button>
        <br><br>
        <a href="commandes.php" style="color: #666;">Retounen nan Kès</a>
    </div>

</body>
</html>