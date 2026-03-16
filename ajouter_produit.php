<?php
require_once 'db.php';

// Rale tout kategori pou mete nan Select la
$cats = $conn->query("SELECT * FROM categories ORDER BY nom_cat ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom_prod'];
    $id_cat = $_POST['id_cat'];
    $prix = $_POST['prix_prod']; // Nou itilize non kolòn ou an

    // Nou retire qte_stock paske li pa egziste nan baz done w la
    $sql = "INSERT INTO produits (nom_prod, id_cat, prix_prod) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sid", $nom, $id_cat, $prix);
    
    if ($stmt->execute()) {
        header("Location: produits.php?msg=Produit ajouté avec succès");
        exit();
    } else {
        $error = "Erreur lors de l'ajout du produit.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Produit - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="card shadow col-md-6 mx-auto p-0 border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Ajouter un nouveau plat/boisson</h5>
            </div>
            <div class="card-body">
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Nom du produit</label>
                        <input type="text" name="nom_prod" class="form-control" placeholder="Ex: Pizza, Jus d'Orange..." required>
                    </div>
                    
                    <div class="form-group">
                        <label>Catégorie</label>
                        <select name="id_cat" class="form-control" required>
                            <option value=""> Choisir une catégorie </option>
                            <?php while($c = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $c['id_cat']; ?>"><?php echo $c['nom_cat']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Prix (HTG)</label>
                        <input type="number" step="0.01" name="prix_prod" class="form-control" placeholder="0.00" required>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-block shadow-sm">Enregistrer le produit</button>
                        <a href="produits.php" class="btn btn-light btn-block">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>