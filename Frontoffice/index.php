<?php
require '../config.php';
$query = "SELECT p.*,c.nom as categorie, GROUP_CONCAT(t.nom SEPARATOR ', ') AS tags FROM produits p JOIN produits_tags a ON p.id = a.produit_id LEFT JOIN tags t ON a.tag_id = t.id left join categories c on p.categorie_id = c.id GROUP BY p.id, p.nom";
$stmt = $pdo->prepare($query);
$stmt->execute();
$produits = $stmt->fetchAll();




?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>YOUSHOP</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased">
  <header class="sticky top-0 z-20 border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 p-4">
      <span class="text-xl font-black text-indigo-700">ShopManager</span>
      <nav class="flex gap-2 text-sm font-semibold">
        <a href="../Frontoffice/index.php" class="rounded-full bg-indigo-50 px-4 py-2 text-indigo-700">Catalogue</a>
        <a href="../Frontoffice/panier.php" class="rounded-full px-4 py-2 text-slate-600 hover:bg-slate-100">Panier</a>
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-6xl p-4 py-8">
    <div class="mb-8 rounded-2xl bg-gradient-to-r from-indigo-700 to-indigo-500 p-8 text-white">
      <h1 class="text-3xl font-black sm:text-4xl">Catalogue</h1>
      <p class="mt-2 text-indigo-100">Découvrez nos produits.</p>
    </div>

    <form action="index.html" method="get" class="mb-8 grid items-end gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-4">
      <div>
        <label for="q" class="mb-1 block text-sm font-semibold">Nom du produit</label>
        <input id="q" name="q" type="search" value="" placeholder="Rechercher" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3">
      </div>
      <div>
        <label for="categorie" class="mb-1 block text-sm font-semibold">Catégorie</label>
        <select id="categorie" name="categorie" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3">
          <option>Toutes</option>
          <option>Électronique</option>
          <option>Accessoires</option>
          <option>Maison</option>
        </select>
      </div>
      <div>
        <label for="tag" class="mb-1 block text-sm font-semibold">Tag</label>
        <select id="tag" name="tag" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3">
          <option>Tous</option>
          <option>Nouveau</option>
          <option>Promo</option>
          <option>Sans fil</option>
        </select>
      </div>
      <button class="h-10 rounded-lg bg-indigo-600 px-4 font-semibold text-white hover:bg-indigo-700">Filtrer</button>
    </form>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

      <?php foreach ($produits as $p): ?>

        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:shadow-lg">
          <div class="relative aspect-square overflow-hidden bg-slate-100">
            <img src="../images/<?= $p['image'] ?>" alt="<?php echo htmlspecialchars($p['nom']) ?>" class="h-full w-full object-cover transition group-hover:scale-105" />
            <p class="absolute left-3 top-3 rounded-full bg-white px-3 py-1 text-xs font-semibold text-indigo-800 shadow">
              <?= htmlspecialchars($p['categorie']) ?>
            </p>
          </div>
          <div class="flex flex-1 flex-col gap-3 p-4">
            <h2 class="font-bold">
              <a href="../Frontoffice/produit.php?id=<?= $p['id'] ?>" class="hover:text-indigo-600"><?= htmlspecialchars($p['nom']) ?></a>
            </h2>
            <p class="line-clamp-2 text-sm text-slate-600">
              <?= htmlspecialchars($p['description']) ?>
            </p>
            <div class="flex flex-wrap gap-1">
              <?php $tags_produit = explode(',', $p['tags']);
              foreach ($tags_produit as $tag):;

              ?>
                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs text-indigo-700"><?= htmlspecialchars($tag) ?></span>

              <?php endforeach ?>
            </div>
            <div class="mt-auto flex items-center justify-between">
              <p class="text-xl font-black"><?= htmlspecialchars($p['prix']) ?> DH</p>
              <p class="text-xs text-slate-500">Quantité : <?= htmlspecialchars($p['quantite']) ?></p>
            </div>
            <form action="../Frontoffice/add_to_cart.php" method="post">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700">Ajouter au panier</button>
            </form>
          </div>
        </article>

      <?php endforeach ?>

    </div>
  </main>

  <footer class="mt-8 border-t border-slate-200 bg-white p-6 text-center text-sm text-slate-500">ShopManager</footer>
</body>

</html>