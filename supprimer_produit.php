<?php
require_once 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // On prépare la suppression
    $sql = "DELETE FROM produits WHERE id_prod = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Redirection vers la liste des produits avec un message
        header("Location: produits.php?msg=Produit supprimé");
        exit();
    } else {
        echo "Erreur lors de la suppression du produit.";
    }
} else {
    header("Location: produits.php");
    exit();
}
?>