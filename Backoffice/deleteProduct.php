<?php
include('../config.php');
if($_SERVER['REQUEST_METHOD'] !== "POST"){
    http_response_code(405);
    exit;
}
$id = $_POST['id'];
$check = $pdo->prepare('SELECT id from produits where id = ?');
$check->execute([$id]);
if(!$check->fetch()){
    exit('produit not found!');
}

$query = 'DELETE from produits_tags where produit_id=?';
$stmt = $pdo->prepare($query);
$stmt->execute([$_POST['id']]);

$query = 'DELETE From produits where id = ?';
$stmt = $pdo->prepare($query);
$stmt->execute([$id]);
header('location: index.php');
exit;