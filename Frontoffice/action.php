<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'delete' && $id && $id > 0) {
        unset($_SESSION['panier'][$id]);
    } elseif ($action === 'clear') {
        unset($_SESSION['panier']);
    }

    header('Location: ../frontoffice/panier.php');
    exit;
}