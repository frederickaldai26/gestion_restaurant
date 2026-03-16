<?php
session_start();
require_once 'db.php';

// 1. Sekirite: Moun nan dwe konekte
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// 2. Inisyalize Pannier a si l poko la
if (!isset($_SESSION['pannier'])) { 
    $_SESSION['pannier'] = []; 
}

// 3. AJOUTE OUBYEN MODIFYE YON ATIK NAN PANNIER
if (isset($_POST['ajouter_atik'])) {
    $id_prod = (int)$_POST['id_prod'];
    $qte = (int)$_POST['qte'];
    
    // Nou rale enfòmasyon pwodwi a
    $res = $conn->query("SELECT * FROM produits WHERE id_prod = $id_prod");
    $p = $res->fetch_assoc();
    
    if ($p) {
        // Sa a pèmèt nou modifye kantite a si ID a te deja la
        $_SESSION['pannier'][$id_prod] = [
            'id' => $p['id_prod'],
            'nom' => $p['nom_prod'],
            'prix' => $p['prix_prod'],
            'qte' => $qte,
            'total' => $p['prix_prod'] * $qte
        ];
    }
}

// 4. ANILE YON ATIK NAN LIS LA
if (isset($_GET['retire'])) {
    $id_retire = (int)$_GET['retire'];
    unset($_SESSION['pannier'][$id_retire]);
    header("Location: commandes.php"); 
    exit();
}

// 5. VALIDE VANT LAN EPI JENERE FAKTI
if (isset($_POST['finaliser_vente']) && !empty($_SESSION['pannier'])) {
    $u = $_SESSION['user_id'];
    $vente_ids = [];

    foreach ($_SESSION['pannier'] as $item) {
        $id_p = $item['id']; 
        $q = $item['qte']; 
        $tot = $item['total'];
        
        // Nou anrejistre chak liy vant nan baz done a
        $sqlv = "INSERT INTO ventes (id_prod, id_user, qte, total, date_v) VALUES ($id_p, $u, $q, $tot, NOW())";
        if ($conn->query($sqlv)) {
            $vente_ids[] = $conn->insert_id;
            // Nou desann stock la sèlman si kolòn nan egziste
            $conn->query("UPDATE produits SET qte_stock = qte_stock - $q WHERE id_prod = $id_p");
        }
    }
    
    unset($_SESSION['pannier']);
    // Voye sou paj enpresyon resi a
    header("Location: facture.php?ids=" . implode(',', $vente_ids)); 
    exit();
}

// KOREKSYON: Nou rale TOUT pwodwi pou lis la pa vid
$produits = $conn->query("SELECT * FROM produits ORDER BY nom_prod ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Caisse - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <h2 class="text-center mb-4 font-weight-bold">🛒 VENDRE / CAISSE</h2>

        <div class="row">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm border-0">
                    <h5 class="font-weight-bold">Ajouter un article</h5>
                    <form method="POST">
                        <div class="form-group">
                            <label>Produit :</label>
                            <select name="id_prod" class="form-control" required>
                                <option value=""> Choisir le produit </option>
                                <?php while($prod = $produits->fetch_assoc()): ?>
                                    <option value="<?= $prod['id_prod'] ?>">
                                        <?= $prod['nom_prod'] ?> (<?= $prod['prix_prod'] ?> HTG)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Quantité :</label>
                            <input type="number" name="qte" class="form-control" value="1" min="1">
                        </div>
                        <button type="submit" name="ajouter_atik" class="btn btn-primary btn-block shadow-sm">
                            <i class="fas fa-plus"></i> Ajouter / Modifier
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-3 shadow-sm border-0">
                    <h5 class="font-weight-bold">Panier de vente</h5>
                    <table class="table table-striped mt-3">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prix</th>
                                <th>Qté</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $gt = 0; foreach($_SESSION['pannier'] as $i): $gt += $i['total']; ?>
                            <tr>
                                <td><?= $i['nom'] ?></td>
                                <td><?= number_format($i['prix'], 2) ?></td>
                                <td><?= $i['qte'] ?></td>
                                <td><?= number_format($i['total'], 2) ?> HTG</td>
                                <td>
                                    <a href="commandes.php?retire=<?= $i['id'] ?>" class="text-danger">
                                        <i class="fas fa-times-circle"></i> Anile
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <hr>
                    <h3 class="text-right text-success font-weight-bold">Total: <?= number_format($gt, 2) ?> HTG</h3>
                    
                    <form method="POST">
                        <button type="submit" name="finaliser_vente" class="btn btn-success btn-lg btn-block shadow" <?= empty($_SESSION['pannier'])?'disabled':'' ?>>
                            <i class="fas fa-print"></i> VALIDER ET IMPRIMER
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>