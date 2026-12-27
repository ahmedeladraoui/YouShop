<?php
require '../../config.php';
$id = $_POST['idcat'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $pdo->prepare("SELECT * from categories where id =?");
    $stmt->execute([$id]);
    $categorie = $stmt->fetch();
    if (!$categorie) {
        header('location: ../');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODDIFER CATEGORIE</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <form action="action.php" method="post"
        class="mx-auto max-w-lg space-y-5 rounded-2xl border border-slate-200 bg-white p-8 shadow-lg">
        <input type="hidden" name="id" value="<?= $categorie['id'] ?? '' ?>">
        <div class="border-b border-slate-100 pb-5">
            <p class="mt-1 text-sm text-slate-500">
                Ajouter ou modifiez les informations de categorie.
            </p>
        </div>
        <label class="block text-sm font-semibold text-slate-700">
            Nom de Categorie
            <input type="text" name="nom" id="nom" required value="<?= $categorie['nom'] ?? '' ?>"
                class="mt-2 w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
        </label>
        <div class="border-t border-slate-100 pt-5">
            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-200 transition hover:bg-indigo-700 active:scale-[0.98]">
                Enregistrer
            </button>
        </div>
    </form>
</body>

</html>