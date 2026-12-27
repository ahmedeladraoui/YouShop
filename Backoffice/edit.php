<?php
function editProduct($id,$pdo){
    $query = "SELECT p.*, GROUP_CONCAT(t.id SEPARATOR ',') AS tags FROM produits p JOIN produits_tags a ON p.id = a.produit_id LEFT JOIN tags t ON a.tag_id = t.id WHERE p.id = ? GROUP BY p.id, p.nom ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $produit = $stmt->fetch();

    if (!$produit) {
        exit('NOT FOUND');
    }

    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    $quantite = $_POST['quantite'];
    $categorie = $_POST['categorie'];


    $alltags = $_POST['tags'] ?? [];
    
    if (count($alltags) > 0) {
        $oldTags = explode(',', $produit['tags']);
        $newTags = array_diff($alltags, $oldTags);
        $removedTags = array_diff($oldTags, $alltags);
    }


    $check = $pdo->prepare('SELECT id from produits where id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) {
        exit('NOT FOUND');
    }

    $stmt = $pdo->prepare("UPDATE produits set nom=?,description=?, prix=?, quantite=?, categorie_id=? where id=?");
    $stmt->execute([$nom, $description, $prix, $quantite,$categorie, $id]);
    if (!empty($removedTags)) {
        $stmt = $pdo->prepare("DELETE FROM produits_tags WHERE produit_id = ? AND tag_id = ?");
        foreach ($removedTags as $tag) {
            $stmt->execute([$id, $tag]);
        }
    }

    if (!empty($newTags)) {
        $stmt = $pdo->prepare('INSERT into produits_tags(produit_id, tag_id) values(?,?)');
        foreach ($newTags as $tag) {
            $stmt->execute([$id, $tag]);
        }
    }

    
}
