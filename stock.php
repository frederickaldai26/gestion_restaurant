<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if (isset($_POST['update_stock'])) {
    $id = (int)$_POST['id_prod'];
    $kantite_ajoute = (int)$_POST['kantite'];
    $conn->query("UPDATE produits SET qte_stock = qte_stock + $kantite_ajoute WHERE id_prod = $id");
    $msg = "Stock la mete ajou ak siksè!";
}

$produits = $conn->query("SELECT * FROM produits ORDER BY nom_prod ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h2 class="font-weight-bold">📦 Jesyon Stock</h2>
            <p class="text-muted">Ajoute kantite atik ki fenk antre yo isit la.</p>
            <hr>
            <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
            <table class="table table-hover">
                <thead class="thead-dark">
                    <tr><th>Pwodwi</th><th>Stock Aktiyèl</th><th>Ajoute Kantite</th></tr>
                </thead>
                <tbody>
                    <?php while($p = $produits->fetch_assoc()): ?>
                    <tr>
                        <td><?= $p['nom_prod'] ?></td>
                        <td class="font-weight-bold <?= ($p['qte_stock'] < 5) ? 'text-danger' : 'text-success' ?>">
                            <?= $p['qte_stock'] ?>
                        </td>
                        <td>
                            <form method="POST" class="form-inline">
                                <input type="hidden" name="id_prod" value="<?= $p['id_prod'] ?>">
                                <input type="number" name="kantite" class="form-control mr-2" placeholder="Ex: 10" required>
                                <button type="submit" name="update_stock" class="btn btn-primary">Mete ajou</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>