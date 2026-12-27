<?php

function ajouter($nom, $pdo){
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        try {
            if ($nom === '') {
                exit('invalid nom!');
            }
            $stmt = $pdo->prepare('SELECT id from categories where nom=?');
            $stmt->execute([$nom]);
            $check = $stmt->fetch();
            if($check){
                echo "<script>
                window.alert('categorie est deja exist');
                window.history.back();
                </script>";
                exit;
            }
            $stmt = $pdo->prepare("INSERT into categories(nom) values(?)");
            $stmt->execute([$nom]);
        } catch (Exception) {
            echo "ERROR";
        }
    }
}
