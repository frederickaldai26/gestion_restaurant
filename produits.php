<?php
require_once 'db.php';

// Pagination 10 pa paj
$limit = 10;
$page = isset($_GET['page']) ? (int)$GET['page'] : 1;
$start = ($page - 1) * $limit;

// Rechèch
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Requête SQL avec JOIN pou rale non kategori a
$sql = "SELECT p.*, c.nom_cat 
        FROM produits p 
        INNER JOIN categories c ON p.id_cat = c.id_cat 
        WHERE p.nom_prod LIKE ? 
        LIMIT ?, ?";

$stmt = $conn->prepare($sql);
$searchTerm = "%$search%";
$stmt->bind_param("sii", $searchTerm, $start, $limit);
$stmt->execute();
$result = $stmt->get_result();

// Kalkil total paj
$countRes = $conn->query("SELECT COUNT(*) AS total FROM produits WHERE nom_prod LIKE '%$search%'");
$totalRows = $countRes->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h2>Produits (Plats & Boissons)</h2>
        <div class="d-flex justify-content-between mb-3">
            <a href="ajouter_produit.php" class="btn btn-success">+ Nouveau Produit</a>
            <form class="form-inline" method="GET">
                <input class="form-control mr-sm-2" type="search" name="search" placeholder="Nom du produit..." value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-primary" type="submit">Rechercher</button>
            </form>
        </div>

        <table class="table table-striped shadow-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix (HTG)</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['nom_prod']); ?></td>
        <td><span class="badge badge-info"><?php echo htmlspecialchars($row['nom_cat']); ?></span></td>
        <td><?php echo number_format($row['prix_prod'], 2); ?> HTG</td>
        <td>--</td> <td>
            <a href="modifier_produit.php?id=<?php echo $row['id_prod']; ?>" class="btn btn-sm btn-warning">Modifier</a>
            <a href="supprimer_produit.php?id=<?php echo $row['id_prod']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
        </table>

        <nav><ul class="pagination justify-content-center">
            <?php for($i=1; $i<=$totalPages; $i++): ?>
                <li class="page-item <?php echo ($page==$i)?'active':''; ?>">
                    <a class="page-link" href="produits.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul></nav>
    </div>
</body>
</html>