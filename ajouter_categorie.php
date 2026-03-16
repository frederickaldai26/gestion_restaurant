<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom_cat'];
    
    $sql = "INSERT INTO categories (nom_cat) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $nom);
    
    if ($stmt->execute()) {
        header("Location: categories.php?msg=Ajouté avec succès");
    } else {
        $error = "Erreur lors de l'ajout.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Catégorie - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white"><h5>Nouvelle Catégorie</h5></div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Nom de la catégorie</label>
                                <input type="text" name="nom_cat" class="form-control" placeholder="Ex: Boissons, Plats Chauds..." required>
                            </div>
                            <button type="submit" class="btn btn-success">Enregistrer</button>
                            <a href="categories.php" class="btn btn-secondary">Annuler</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>