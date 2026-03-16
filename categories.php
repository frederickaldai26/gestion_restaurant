<?php
require_once 'db.php';

// 1. Paramètres de pagination
$limit = 10; // Nou afiche 10 liy pa paj
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// 2. Gestion de la recherche
$search = isset($_GET['search']) ? $_GET['search'] : '';

// 3. Requête SQL avec filtrage et limite
$sql = "SELECT * FROM categories WHERE nom_cat LIKE ? LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$searchTerm = "%$search%";
$stmt->bind_param("sii", $searchTerm, $start, $limit);
$stmt->execute();
$result = $stmt->get_result();

// 4. Calcul du nombre total de pages pour la pagination
$countSql = "SELECT COUNT(*) AS total FROM categories WHERE nom_cat LIKE ?";
$stmtCount = $conn->prepare($countSql);
$stmtCount->bind_param("s", $searchTerm);
$stmtCount->execute();
$countRes = $stmtCount->get_result();
$totalRows = $countRes->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Catégories - Fred Création</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .page-link { color: #00a2e8; }
        .page-item.active .page-link { background-color: #00a2e8; border-color: #00a2e8; }
        .table thead { background-color: #00a2e8; color: white; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4">Liste des Catégories</h2>
            
            <div class="d-flex justify-content-between mb-3">
                <a href="ajouter_categorie.php" class="btn btn-success shadow-sm">
                    <i class="fas fa-plus"></i> Nouvelle Catégorie
                </a>
                
                <form class="form-inline" method="GET" action="categories.php">
                    <input class="form-control mr-sm-2 shadow-sm" type="search" name="search" placeholder="Rechercher..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </form>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom de la Catégorie</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id_cat']; ?></td>
                                    <td><?php echo $row['nom_cat']; ?></td>
                                    <td class="text-center">
                                        <a href="modifier_categorie.php?id=<?php echo $row['id_cat']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                                        <a href="supprimer_categorie.php?id=<?php echo $row['id_cat']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-4">Aucune catégorie trouvée.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="categories.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>