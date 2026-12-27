<?php
include '../config.php';
$query = "SELECT p.*,COUNT(p.id) as nombreProduit,c.nom as categorie, GROUP_CONCAT(t.nom SEPARATOR ', ') AS tags FROM produits p JOIN produits_tags a ON p.id = a.produit_id LEFT JOIN tags t ON a.tag_id = t.id left join categories c on p.categorie_id = c.id GROUP BY p.id, p.nom";
$stmt = $pdo->prepare($query);
$stmt->execute();
$produits = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT count(*) as nbr from produits');
$stmt->execute();
$nombreProduit = $stmt->fetch();

$stmt = $pdo->prepare("SELECT count(*) as nbr from tags");
$stmt->execute();
$nombreTags = $stmt->fetch();

$stmt = $pdo->prepare("SELECT count(*) as nbr from categories");
$stmt->execute();
$nombrecategories = $stmt->fetch();


$stmt = $pdo->prepare("SELECT * from categories");
$stmt->execute();
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>YOUSHOP</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-900 font-sans antialiased">

  <!-- Barre latérale -->
  <aside class="bg-slate-900 text-slate-300 lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-64 lg:flex-col">
    <div class="flex h-16 items-center gap-3 border-b border-slate-800 px-5">
      <span class="grid h-9 w-9 place-items-center rounded-lg bg-indigo-500 font-black text-white">S</span>
      <span class="text-lg font-bold text-white">ShopManager</span>
    </div>
    <nav aria-label="Navigation principale" class="flex gap-1 overflow-x-auto p-3 text-sm font-medium lg:flex-1 lg:flex-col">
      <a href="#dashboard" class="whitespace-nowrap rounded-lg bg-slate-800 px-3 py-2 text-white">Tableau de bord</a>
      <a href="#produits" class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-800 hover:text-white">Produits</a>
      <a href="#categories" class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-800 hover:text-white">Catégories</a>
      <a href="#tags" class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-800 hover:text-white">Tags</a>
      <div class="flex gap-1 lg:mt-auto lg:flex-col lg:border-t lg:border-slate-800 lg:pt-3">
        <a href="index.html" class="whitespace-nowrap rounded-lg px-3 py-2 hover:bg-slate-800 hover:text-white">Voir la boutique</a>
      </div>
    </nav>
  </aside>

  <div class="lg:pl-64">
    <!-- Barre supérieure -->
    <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-8">
      <h1 class="text-lg font-bold sm:text-xl">Tableau de bord</h1>
      <div class="flex items-center gap-3">
        <div class="hidden text-right sm:block">
          <p class="text-sm font-semibold">Administrateur</p>
          <p class="text-xs text-slate-500">Back office</p>
        </div>
        <span class="grid h-10 w-10 place-items-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">AD</span>
      </div>
    </header>

    <main id="dashboard" class="mx-auto max-w-7xl space-y-8 p-4 sm:p-8">

      <!-- Indicateurs (valeurs de démonstration) -->
      <section aria-label="Indicateurs" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl border border-slate-200 border-l-4 border-l-indigo-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium text-slate-500">Total de Produits</p>
          <p class="mt-2 text-3xl font-bold tabular-nums"><?= $nombreProduit['nbr'] ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 border-l-4 border-l-emerald-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium text-slate-500">Total catégories</p>
          <p class="mt-2 text-3xl font-bold tabular-nums"><?= $nombrecategories['nbr'] ?></p>
        </div>
        <div class="rounded-xl border border-slate-200 border-l-4 border-l-amber-500 bg-white p-5 shadow-sm">
          <p class="text-sm font-medium text-slate-500">Total tags</p>
          <p class="mt-2 text-3xl font-bold tabular-nums"><?= $nombreTags['nbr'] ?></p>
        </div>

      </section>

      <section id="produits" class="scroll-mt-20 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
          <div>
            <h2 class="text-lg font-bold">Produits</h2>
            <p class="text-sm text-slate-500">Gérez votre catalogue et votre stock.</p>
          </div>
          <a href="form.php" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ Ajouter un produit</a>
        </div>

        <form action="index.html" method="get" class="grid items-end gap-3 border-b border-slate-200 bg-slate-50 p-5 md:grid-cols-[2fr_1fr_1fr_auto]">
          <div>
            <label for="q" class="mb-1 block text-sm font-medium text-slate-700">Nom du produit</label>
            <input id="q" name="q" type="search" value="" placeholder="Rechercher" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
          </div>
          <div>
            <label for="categorie" class="mb-1 block text-sm font-medium text-slate-700">Catégorie</label>
            <select id="categorie" name="categorie" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
              <option>Toutes</option>
              <option>Électronique</option>
              <option>Accessoires</option>
              <option>Maison</option>
            </select>
          </div>
          <div>
            <label for="tag" class="mb-1 block text-sm font-medium text-slate-700">Tag</label>
            <select id="tag" name="tag" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
              <option>Tous</option>
              <option>Nouveau</option>
              <option>Promo</option>
              <option>Sans fil</option>
            </select>
          </div>
          <button class="h-10 rounded-lg bg-slate-800 px-5 text-sm font-semibold text-white hover:bg-slate-900">Filtrer</button>
        </form>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[60rem] text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
              <tr>
                <th scope="col" class="px-5 py-3 font-semibold">Produit</th>
                <th scope="col" class="px-5 py-3 font-semibold">Catégorie</th>
                <th scope="col" class="px-5 py-3 font-semibold">Tags</th>
                <th scope="col" class="px-5 py-3 text-right font-semibold">Prix</th>
                <th scope="col" class="px-5 py-3 text-right font-semibold">Quantité</th>
                <th scope="col" class="px-5 py-3 text-right font-semibold">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">

              <?php foreach ($produits as $p): ?>

                <tr class="hover:bg-slate-50">
                  <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                      <img src="../images/<?= $p['image'] ?>" alt="<?php echo htmlspecialchars($p['nom']) ?>" class="h-14 w-14 shrink-0 rounded-lg border border-slate-200 bg-slate-100 object-cover" />
                      <div class="max-w-xs">
                        <a href="produit.html" class="font-semibold text-slate-900 hover:text-indigo-600"><?= htmlspecialchars($p['nom']) ?></a>
                        <p class="line-clamp-2 text-xs text-slate-500">
                          <?= htmlspecialchars($p['description']) ?>
                        </p>
                      </div>
                    </div>
                  </td>
                  <td class="px-5 py-4">
                    <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700"><?= htmlspecialchars($p['categorie']) ?></span>
                  </td>
                  <td class="px-5 py-4">
                    <div class="flex max-w-[12rem] flex-wrap gap-1">
                      <?php $tags_produit = explode(', ', $p['tags']);
                      foreach ($tags_produit as $tag):;

                      ?>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200"><?= htmlspecialchars($tag) ?></span>

                      <?php endforeach ?>
                    </div>
                  </td>
                  <td class="whitespace-nowrap px-5 py-4 text-right font-semibold tabular-nums"><?= htmlspecialchars($p['prix']) ?> DH</td>
                  <td class="px-5 py-4 text-right tabular-nums"><?= htmlspecialchars($p['quantite']) ?></td>
                  <td class="px-5 py-4">
                    <div class="flex justify-end gap-2">
                      <form action="form.php" method="post">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($p['id']) ?>">
                        <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-indigo-600 hover:text-indigo-600">Modifier</button>
                      </form>
                      <form action="deleteProduct.php" method="post"
                        onsubmit="return confirm('Supprimer ce produit ?')">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($p['id']) ?>">
                        <button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-600 hover:text-white">Supprimer</button>
                      </form>
                    </div>
                  </td>
                </tr>

              <?php endforeach ?>

            </tbody>
          </table>
        </div>
      </section>

      <div class="grid gap-8 xl:grid-cols-2">

        <!-- Catégories (design uniquement) -->
        <section id="categories" class="scroll-mt-20 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
          <h2 class="text-lg font-bold">Catégories</h2>
          <p class="text-sm text-slate-500">Organisez vos produits par famille.</p>
          <div class="mt-4 flex gap-2">
            <input type="text" aria-label="Nom de la catégorie" placeholder="Nom de la catégorie" class="h-10 min-w-0 flex-1 rounded-lg border border-slate-300 px-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            <a href="./categorie/form.php" class=" pt-4 rounded-lg bg-indigo-600 px-4 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</a>
          </div>
          <ul class="mt-4 divide-y divide-slate-100 rounded-lg border border-slate-200 text-sm">
            <?php foreach ($categories as $categorie): ?>
              <li class="flex items-center justify-between p-3">
                <span class="font-medium"><?= $categorie['nom'] ?></span>
                <span class="flex gap-3">
                  <form action="./categorie/form.php" method="post">
                    <input type="hidden" name="idcat" value="<?= $categorie['id'] ?? '' ?>">
                    <button class="text-slate-600 hover:text-indigo-600 hover:underline cursor-pointer">Modifier</button>
                  </form>
                  <form action="./categorie/delete.php" method="post" onsubmit="return confirm('Supprimer ce produit ?')">
                    <input type="hidden" name="id" value="<?= $categorie['id'] ?>">
                    <button class="text-red-600 hover:underline">Supprimer</button>
                  </form>
                </span>
              </li>
            <?php endforeach ?>
          </ul>
        </section>

        <!-- Tags (design uniquement) -->
        <section id="tags" class="scroll-mt-20 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
          <h2 class="text-lg font-bold">Tags</h2>
          <p class="text-sm text-slate-500">Mettez en avant les caractéristiques de vos produits.</p>
          <div class="mt-4 flex gap-2">
            <input type="text" aria-label="Nom du tag" placeholder="Nom du tag" class="h-10 min-w-0 flex-1 rounded-lg border border-slate-300 px-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            <button type="button" class="h-10 rounded-lg bg-indigo-600 px-4 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter</button>
          </div>
          <div class="mt-4 flex flex-wrap gap-2 text-sm font-medium">
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 py-1 pl-3 pr-2 text-emerald-800 ring-1 ring-emerald-200">Nouveau <button type="button" aria-label="Supprimer le tag Nouveau" class="px-1">×</button></span>
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 py-1 pl-3 pr-2 text-amber-800 ring-1 ring-amber-200">Promo <button type="button" aria-label="Supprimer le tag Promo" class="px-1">×</button></span>
            <span class="inline-flex items-center gap-2 rounded-full bg-sky-50 py-1 pl-3 pr-2 text-sky-800 ring-1 ring-sky-200">Sans fil <button type="button" aria-label="Supprimer le tag Sans fil" class="px-1">×</button></span>
          </div>
        </section>

      </div>
    </main>
  </div>
</body>

</html>