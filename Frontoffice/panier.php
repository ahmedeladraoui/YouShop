<?php
session_start();
require '../config.php';

$panier = $_SESSION['panier'] ?? [];

$produits = [];

foreach ($panier as $id => $quantite) {
  $stmt = $pdo->prepare('SELECT id,nom,prix,image from produits where id=?');
  $stmt->execute([$id]);

  $produit = $stmt->fetch();

  if ($produit) {
    $produit['quantite_produit'] = $quantite;
    $produits[] = $produit;
  }
}

if (count($produits) > 0) {
  $total = array_reduce($produits, fn($carry, $item) => $carry + ($item['prix'] * $item['quantite_produit']), 0);
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panier | ShopManager</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 font-sans">
  <header class="bg-indigo-800 text-white">
    <div class="mx-auto max-w-6xl flex flex-wrap items-center justify-between gap-3 p-4">
      <span class="text-xl font-black">ShopManager</span>
      <nav class="flex flex-wrap gap-5 text-sm"><a href="index.html" class="hover:underline underline-offset-8 ">Catalogue</a><a href="panier.html" class="hover:underline underline-offset-8 font-bold underline">Panier </a></nav>
    </div>
  </header>
  <main class="mx-auto max-w-6xl p-4 py-8">
    <h1 class="mb-5 text-3xl font-black">Votre panier</h1>
    <?php if (empty($produits)): ?>

      <div class="rounded-lg border border-slate-200 bg-white p-8 text-center">
        <p class="text-lg text-slate-600">Votre panier est vide.</p>
        <a href="index.php" class="mt-4 inline-block rounded-md bg-indigo-700 px-4 py-2 font-semibold text-white hover:bg-indigo-900">Découvrir le catalogue</a>
      </div>
    <?php else: ?>
      <div class="grid items-start gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
          <ul class="divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">

            <?php foreach ($produits as $produit): ?>
              <li class="flex flex-wrap items-center gap-4 p-4">
                <img src="../images/<?= htmlspecialchars($produit['image'] ?? '') ?>" class="h-16 w-16 shrink-0 rounded-md bg-sky-100 object-cover">
                <div class="grow">
                  <a href="../Frontoffice/produit.php?id=<?= $produit['id'] ?>" class="hover:text-indigo-600"><?= htmlspecialchars($produit['nom']) ?></a>
                  <p class="text-sm text-slate-500"><?= $produit['prix'] ?? 0 ?> DH</p>
                </div>

                <form action="action.php" method="post">
                  <button class="text-red-700 hover:underline">Supprimer</button>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $produit['id'] ?? '' ?>">
                </form>


              </li>
            <?php endforeach ?>
          </ul>
          <div class="mt-4 flex justify-between"><a href="index.html" class="text-indigo-800 hover:underline">Continuer mes achats</a>
            <form action="action.php" method="post">
              <input type="hidden" name="action" value="clear">
              <button type="submit">Vider le panier</button>
            </form>
          </div>
        </div>
        <aside class="rounded-lg bg-indigo-800 p-6 text-white">
          <p>Nombre d’articles : <?= count($produits); ?></p>
          <p class="mt-3 text-sm">Montant total</p>
          <p class="text-4xl font-black"><?= $total ?? 0 ?> DH</p>
        </aside>
      </div>
    <?php endif ?>
  </main>
</body>

</html>