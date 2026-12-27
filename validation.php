<?php
function validateProduct($data)
{
    $nom = trim($data['nom'] ?? '');
    $prix = filter_var($data['prix'] ?? null, FILTER_VALIDATE_FLOAT);
    $quantite = filter_var($data['quantite'] ?? null, FILTER_VALIDATE_INT);
    $categorie = filter_var($data['categorie']??'', FILTER_VALIDATE_INT);

    if ($nom === '' || $prix === false || $prix <= 0 || $quantite === false || $quantite < 0 || $categorie === false ) {
        return false;
    }

    return true;
}
