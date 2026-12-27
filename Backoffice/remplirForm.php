<?php
include('../config.php');
$id = $_POST['id'] ?? '';
if ($id !== '') {
    $check = $pdo->prepare('SELECT id from produits where id = ? ');

    $check->execute([$id]);
    if (!$check->fetch()) {
        http_response_code(405);
        exit;
    }
    $query = "SELECT p.*,t.nom as categorie ,GROUP_CONCAT(t.nom SEPARATOR ', ') AS tags FROM produits p JOIN produits_tags a ON p.id = a.produit_id  JOIN tags t ON a.tag_id = t.id GROUP BY p.id, p.nom HAVING p.id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
}


$query = 'SELECT * from categories';
$stmt = $pdo->prepare($query);
$stmt->execute();
$category = $stmt->fetchAll();


$query = 'SELECT * from tags';
$stmt = $pdo->prepare($query);
$stmt->execute();
$tags = $stmt->fetchAll();

$tags_produit = explode(', ', $produit['tags']??'');
 ?>