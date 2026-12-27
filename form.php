<?php require 'remplirForm.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODDIFER PRODUIT</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

    <form action="action.php" method="post" id="form" enctype="multipart/form-data"
        class="mx-auto max-w-lg space-y-5 rounded-2xl border border-slate-200 bg-white p-8 shadow-lg">
        <input type="hidden" name="id" value="<?= $produit['id'] ?? '' ?>">
        <div class="border-b border-slate-100 pb-5">
            <p class="mt-1 text-sm text-slate-500">
                Ajouter ou modifiez les informations de votre produit.
            </p>
        </div>

        <label class="block text-sm font-semibold text-slate-700">
            Nom du produit
            <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($produit['nom'] ?? '') ?>" required
                class="mt-2 w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
        </label>

        <label class="block text-sm font-semibold text-slate-700">
            Prix (DH)
            <input type="number" name="prix" id="prix" value="<?= htmlspecialchars($produit['prix'] ?? '') ?>" min="0" step="0.01" required
                class="mt-2 w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
        </label>

        <label class="block text-sm font-semibold text-slate-700">
            Description
            <textarea name="description" rows="4"
                class="mt-2 w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea>
        </label>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <label class="block text-sm font-semibold text-slate-700">
                Quantité
                <input type="number" name="quantite" value="<?= htmlspecialchars($produit['quantite'] ?? '') ?>" min="0" required
                    class="mt-2 w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Catégorie
                <select name="categorie"
                    class="mt-2 w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100">
                    <?php foreach ($category as $c): ?>
                        <option value='<?= htmlspecialchars($c['id'] ?? '') ?>'><?= htmlspecialchars($c['nom'] ?? '') ?></option>
                    <?php endforeach ?>
                </select>
            </label>

        </div>

        <fieldset>
            <legend class="mb-2 text-sm font-semibold">Tags</legend>

            <div class="flex flex-wrap gap-2">
                <?php foreach ($tags as $t): ?>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="tags[]" value="<?= $t['id'] ?>" class="peer sr-only" <?= in_array($t['nom'], $tags_produit) ? 'checked' : '' ?>>
                        <span class="inline-block rounded-full border border-indigo-300 px-3 py-1 text-sm text-indigo-800 peer-checked:bg-indigo-700 peer-checked:text-white peer-focus-visible:ring-2"><?= htmlspecialchars($t['nom']) ?></span>
                    </label>
                <?php endforeach ?>
            </div>
        </fieldset>

        <div>
            <label for="image" class="block text-sm font-semibold text-slate-700">Image du produit</label>
            <div class="mt-2 rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 p-4 transition focus-within:border-indigo-500 hover:border-indigo-400">
                <input type="file" name="image" id="image" 
                    class="w-full cursor-pointer text-sm text-slate-500 file:mr-4 file:cursor-pointer file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-200 transition hover:bg-indigo-700 active:scale-[0.98]">
                Enregistrer
            </button>
        </div>

    </form>
</body>

</html>