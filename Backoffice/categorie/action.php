<?php
require '../../config.php';
require 'ajouter.php';
require 'update.php';

$id = $_POST['id'];
$nom = trim($_POST['nom']);

var_dump("id=>",$id);

if($id !== ''){
    update($nom,$id,$pdo);
    header('location: ../');
    exit;
}

// var_dump($nom);
ajouter($nom,$pdo);

header('location: ../');
exit;