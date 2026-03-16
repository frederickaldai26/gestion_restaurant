<?php
session_start();
require_once 'db.php';

// Sekirite: Sèlman admin ki konekte ki ka efase
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Pou sekirite, nou tcheke si se pa tèt pa li l ap efase
    if ($id != $_SESSION['user_id']) {
        $sql = "DELETE FROM utilisateurs WHERE id_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header("Location: utilisateurs.php?msg=deleted");
        } else {
            echo "Erreur lors de la suppression : " . $conn->error;
        }
    } else {
        header("Location: utilisateurs.php?error=self_delete");
    }
} else {
    header("Location: utilisateurs.php");
}
exit();