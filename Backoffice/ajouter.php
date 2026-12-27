<?php

function ajouterProduit($data,$pdo){
    require_once '../config.php';

    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $tags = $_POST['tags'];
    $categorie = $_POST['categorie'];
    $image = $_FILES['image'];

    move_uploaded_file($image['tmp_name'], '../images/' . $image['name']);

    try{
        $query = "INSERT into produits(nom,description,prix,quantite,image,categorie_id) values (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$nom, $description, $prix, $quantite,$image['name'],$categorie]);

        $last_id = $pdo->lastInsertId();

        
        $query = "INSERT into produits_tags(produit_id, tag_id) values(?,?)";
        $stmt = $pdo->prepare($query);

        foreach($tags as $tag){
            $stmt->execute([$last_id,$tag]);
        }
        
        
    }catch(Exception $e){
        exit('error');
    }
}

