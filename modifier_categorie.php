<?php
require_once 'db.php';

// 1. Nou verifye si nou gen yon ID nan URL la
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Nou rale enfòmasyon kategori sa a
    $sql = "SELECT * FROM categories WHERE id_cat = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cat = $result->fetch_assoc();
}

// 2. Si itilizatè a klike sou bouton "Modifier"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nouveau_nom = $_POST['nom_cat'];
    $id_update = $_POST['id_cat'];
    
    $updateSql = "UPDATE categories SET nom_cat = ? WHERE id_cat = ?";
    $stmtUpdate = $conn->prepare($updateSql);
    $stmtUpdate->bind_param("si", $nouveau_nom, $id_update);
    
    if ($stmtUpdate->execute()) {
        header("Location: categories.php?msg=Modifié avec succès");
        exit();
    } else {
        $error = "Erreur lors de la modification.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Catégorie - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark font-weight-bold">
                        Modifier la Catégorie
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                        
                        <form method="POST">
                            <input type="hidden" name="id_cat" value="<?php echo $cat['id_cat']; ?>">
                            
                            <div class="form-group">
                                <label>Nom de la catégorie</label>
                                <input type="text" name="nom_cat" class="form-control" 
                                       value="<?php echo htmlspecialchars($cat['nom_cat']); ?>" required>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Enregistrer les changements</button>
                                <a href="categories.php" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>