<?php

function update($nom,$id, $pdo){
    try {
        $stmt = $pdo->prepare("UPDATE categories set nom=? where id=?");
        $stmt->execute([$nom,$id]);
    } catch (Exception) {
        echo "error";
    }
}
