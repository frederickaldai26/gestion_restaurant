<?php
session_start();
require_once 'db.php';

// Nou fikse zòn lè a pou Ayiti pou "Bonjour/Bonsoir" la ka kòrèk
date_default_timezone_set('America/Port-au-Prince');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $compte = $_POST['compte'];
    $mdp = $_POST['password'];

    $sql = "SELECT * FROM utilisateurs WHERE compte = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $compte);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($mdp, $user['mot_de_passe']) || $mdp == $user['mot_de_passe']) {
            
            // --- ISIT LA NOU SERE TOUT ENFÒMASYON YO ---
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nom_compte'] = $user['compte'];
            $_SESSION['prenom'] = $user['prenom']; // Sa ap ranje erè a!
            $_SESSION['nom_user'] = $user['nom_user']; 
            $_SESSION['role'] = $user['role'];

            // Lojik pou Salitasyon (Bonjour/Bonsoir)
            $heure = date('H');
            if ($heure < 12) {
                $_SESSION['salutation'] = "Bonjou";
            } else {
                $_SESSION['salutation'] = "Bonswa";
            }

            header("Location: index.php");
            exit();
        } else {
            $error = "Modpas la pa kòrèk.";
        }
    } else {
        $error = "Itilizatè sa a pa egziste.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 20px; border-radius: 15px; border: none; }
        .btn-fred { background: #17a2b8; color: white; border: none; font-weight: bold; }
        .btn-fred:hover { background: #138496; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card login-card shadow mx-auto">
            <div class="card-body">
                <div class="text-center mb-4">
                    <h3 class="font-weight-bold">FRED CRÉATION</h3>
                    <p class="text-muted">Konekte pou w kòmanse travay</p>
                </div>
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Non itilizatè</label>
                        <input type="text" name="compte" class="form-control" placeholder="Ex: Fredadmin" required>
                    </div>
                    <div class="form-group">
                        <label>Modpas</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-fred btn-block shadow-sm">SE KONÈKTE</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>