<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $sexe = $_POST['sexe'];
    $compte = $_POST['compte'];
    $pass = $_POST['password']; 
    $role = $_POST['role'];
    $droits = ($role == 'admin') ? 'Administrateur' : 'Vendeur';

    // SQL ki koresponn ak kolòn nan foto ou a
    $sql = "INSERT INTO utilisateurs (nom, prenom, sexe, droits, compte, mot_de_passe, role) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $nom, $prenom, $sexe, $droits, $compte, $pass, $role);
    
    if ($stmt->execute()) {
        header("Location: utilisateurs.php?msg=succes");
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Utilisateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-5">
    <?php include 'navbar.php'; ?>
    <div class="card col-md-5 mx-auto shadow border-0">
        <div class="card-body">
            <h4>Nouvel Utilisateur</h4>
            <form method="POST">
                <input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>
                <input type="text" name="prenom" class="form-control mb-2" placeholder="Prénom" required>
                <select name="sexe" class="form-control mb-2">
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                </select>
                <input type="text" name="compte" class="form-control mb-2" placeholder="Nom d'utilisateur" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe" required>
                <select name="role" class="form-control mb-3">
                    <option value="vendeur">Vendeur</option>
                    <option value="admin">Administrateur</option>
                </select>
                <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
            </form>
        </div>
    </div>
</body>
</html>