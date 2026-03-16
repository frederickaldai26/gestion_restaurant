<?php
session_start();
require_once 'db.php';

// Verifikasyon si itilizatè a konekte epi si li se Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Rale lis tout itilizatè yo
$sql = "SELECT * FROM utilisateurs ORDER BY nom ASC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fred Création - Liste du Personnel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="font-weight-bold">Personnel du Système</h2>
            <a href="ajouter_utilisateur.php" class="btn btn-primary shadow-sm">
                <i class="fas fa-user-plus"></i> Nouvel Utilisateur
            </a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Action effectuée avec succès !
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nom complet</th>
                            <th>Nom d'utilisateur</th>
                            <th>Sexe</th>
                            <th>Rôle</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $user['prenom'] . " " . $user['nom']; ?></td>
                            <td><code><?php echo $user['compte']; ?></code></td>
                            <td><?php echo $user['sexe']; ?></td>
                            <td>
                                <span class="badge <?php echo ($user['role'] == 'admin') ? 'badge-danger' : 'badge-info'; ?>">
                                    <?php echo ($user['role'] == 'admin') ? 'Administrateur' : 'Vendeur'; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="modifier_utilisateur.php?id=<?php echo $user['id_user']; ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if($user['id_user'] != $_SESSION['user_id']): ?>
                                    <a href="supprimer_utilisateur.php?id=<?php echo $user['id_user']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Èske ou sèten ou vle efase aksè sa a?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>