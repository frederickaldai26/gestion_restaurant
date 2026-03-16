<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM produits WHERE id_prod = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
}

$cats = $conn->query("SELECT * FROM categories ORDER BY nom_cat ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_p = $_POST['id_prod'];
    $nom = $_POST['nom_prod'];
    $id_c = $_POST['id_cat'];
    $prix = $_POST['prix_prod'];

    $sqlUp = "UPDATE produits SET nom_prod = ?, id_cat = ?, prix_prod = ? WHERE id_prod = ?";
    $stmtUp = $conn->prepare($sqlUp);
    $stmtUp->bind_param("sidi", $nom, $id_c, $prix, $id_p);
    
    if ($stmtUp->execute()) {
        header("Location: produits.php?msg=Modifié");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="card shadow col-md-6 mx-auto p-0">
            <div class="card-header bg-warning text-dark"><h5>Modifier le produit</h5></div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="id_prod" value="<?php echo $prod['id_prod']; ?>">
                    <div class="form-group">
                        <label>Nom du produit</label>
                        <input type="text" name="nom_prod" class="form-control" value="<?php echo $prod['nom_prod']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Catégorie</label>
                        <select name="id_cat" class="form-control">
                            <?php while($c = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $c['id_cat']; ?>" <?php if($c['id_cat'] == $prod['id_cat']) echo 'selected'; ?>>
                                    <?php echo $c['nom_cat']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prix (HTG)</label>
                        <input type="number" step="0.01" name="prix_prod" class="form-control" value="<?php echo $prod['prix_prod']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Enregistrer les modifications</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>