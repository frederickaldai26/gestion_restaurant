<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Accès refusé");
}

$id = $_GET['id'];
$user = $conn->query("SELECT * FROM utilisateurs WHERE id_user = $id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $compte = $_POST['compte'];
    
    // Si yo ranpli modpas la, nou chanje l. Si yo kite l vid, nou pa manyen l.
    if (!empty($_POST['new_password'])) {
        $pass = $_POST['new_password']; // Ou ka mete password_hash isit la
        $sql = "UPDATE utilisateurs SET compte=?, role=?, mot_de_passe=? WHERE id_user=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $compte, $role, $pass, $id);
    } else {
        $sql = "UPDATE utilisateurs SET compte=?, role=? WHERE id_user=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $compte, $role, $id);
    }
    
    if ($stmt->execute()) {
        header("Location: utilisateurs.php?msg=Mise à jour réussie");
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Accès</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="card col-md-5 mx-auto shadow border-0">
            <div class="card-body">
                <h4 class="mb-4">Modifier le compte</h4>
                <form method="POST">
                    <div class="form-group">
                        <label>Nom d'utilisateur</label>
                        <input type="text" name="compte" class="form-control" value="<?php echo $user['compte']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Nouveau Mot de passe (Laisser vide pour ne pas changer)</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Rôle</label>
                        <select name="role" class="form-control">
                            <option value="vendeur" <?php if($user['role']=='vendeur') echo 'selected'; ?>>Vendeur</option>
                            <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Administrateur</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Sauvegarder</button>
                    <a href="utilisateurs.php" class="btn btn-link btn-block text-muted">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>