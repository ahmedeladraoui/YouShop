<?php
require '../config.php';

$id = $_GET['id'] ?? '';

if ($id !== '') {
  $query = "SELECT p.*,COUNT(p.id) as nombreProduit,c.nom as categorie, GROUP_CONCAT(t.nom SEPARATOR ', ') AS tags FROM produits p JOIN produits_tags a ON p.id = a.produit_id LEFT JOIN tags t ON a.tag_id = t.id left join categories c on p.categorie_id = c.id where p.id =? GROUP BY p.id, p.nom";
  $stmt = $pdo->prepare($query);
  $stmt->execute([$id]);
  $produit = $stmt->fetch();
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($produit['nom']) ?? '' ?> | ShopManager</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 font-sans">
  <header class="bg-indigo-800 text-white">
    <div class="mx-auto max-w-6xl flex flex-wrap items-center justify-between gap-3 p-4">
      <span class="text-xl font-black">ShopManager</span>
      <nav class="flex flex-wrap gap-5 text-sm"><a href="index.html" class="hover:underline underline-offset-8 ">Catalogue</a><a href="panier.php" class="hover:underline underline-offset-8 ">Panier (3)</a></nav>
    </div>
  </header>
  <main class="mx-auto max-w-6xl p-4 py-8">
    <a href="./" class="text-indigo-800 hover:underline">Retour au catalogue</a>
    <div class="mt-4 grid gap-8 md:grid-cols-2">
      <img src="../images/<?= htmlspecialchars($produit['image'] ?? '') ?>" alt="<?= htmlspecialchars($produit['nom'] ?? '') ?>" class="mx-auto h-80 w-full max-w-sm rounded-2xl border border-slate-200 bg-slate-100 object-cover">
      <div class="space-y-4">
        <p class="text-slate-500"><?= $produit['categorie'] ?? '' ?></p>
        <h1 class="text-4xl font-black"><?= $produit['nom'] ?? '' ?></h1>
        <div class="flex gap-1">
          <?php $tags_produit = explode(',', $produit['tags']);
          foreach ($tags_produit as $tag): ?>
            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200"><?= htmlspecialchars($tag) ?? '' ?></span>

          <?php endforeach ?>
        </div>
        <p class="text-3xl font-black"><?= htmlspecialchars($produit['prix']) ?? '' ?> DH</p>
        <p class="leading-relaxed"><?= htmlspecialchars($produit['description']) ?? '' ?></p>
        <form action="panier.html" class="flex items-end gap-3">
          <div class="w-24">
            <div><label for="quantite" class="mb-1 block text-sm font-semibold">Quantité</label><input id="quantite" name="quantite" type="number" value="1" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2" min="1"></div>
          </div>
          <form action="" method="post">
            <input type="hidden" name="id" value="<?= $produit['id'] ?>">
            <button class="inline-block rounded-md bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-900">Ajouter au panier</button>
          </form>
        </form>
      </div>
    </div>
  </main>
</body>

</html>