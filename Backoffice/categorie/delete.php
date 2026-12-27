<?php
require '../../config.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];

    $stmt = $pdo->prepare("SELECT id from categories where id=?");
    $stmt->execute([$id]);
    $check_categorie = $stmt->fetch();
    if (!$check_categorie) {
        exit('categorie non valid!');
    }

    $stmt = $pdo->prepare("SELECT id from produits where categorie_id =?");
    $stmt->execute([$check_categorie['id']]);
    $check_produit = $stmt->fetch();
    if ($check_produit) {
        echo "<script>
        alert('Cette categorie contient des produits !');
        window.history.back();
        </script>";
        exit;
    }

    $stmt = $pdo->prepare("DELETE from categories where id = ?");
    $stmt->execute([$check_categorie['id']]);
    header('location: ../');
    exit;
}
