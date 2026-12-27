<?php
require_once '../config.php';
require_once 'validation.php';
require_once 'edit.php';
require_once 'ajouter.php';


if(!validateProduct($_POST)){
    exit("Donnees invalides");
}

$id = $_POST['id'];
if($id){
    editProduct($id,$pdo);
    header('location: index.php');
    exit;
}

ajouterProduit($_POST,$pdo);
header('location: ./');