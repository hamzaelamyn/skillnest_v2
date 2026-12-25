<?php

require './config/database.php';

if (isset($_GET["category_id"])) {

    $CATEGORY = $pdo -> query("SELECT * FROM categories") -> fetchAll();

    if ((int) $_GET["category_id"] === 0) {
        header("location: index.php");
    } else {

        $stmt = $pdo -> prepare("SELECT * FROM courses WHERE status='publie' AND category_id = :category_id");
        $stmt -> execute(["category_id" => (int) $_GET["category_id"]]);
    
        $COURSES = $stmt -> fetchAll(PDO::FETCH_ASSOC);
    
    }

} else {

    $CATEGORY = $pdo -> query("SELECT * FROM categories") -> fetchAll();
    $COURSES = $pdo -> query("SELECT * FROM courses WHERE status='publie'") -> fetchAll();

}

session_start();

?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Catalogue des cours</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-slate-50 text-slate-900 min-h-screen">

        <header class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

                <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

                <nav class="flex items-center gap-4 text-sm font-medium">
                    <a href="index.php" class="text-slate-700 hover:text-indigo-600">Courses</a>
                    <a href="login.php" class="text-slate-700 hover:text-indigo-600">Connexion</a>
                    <a href="#" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white">Inscription</a>
                </nav>

            </div>
        </header>

        <main class="max-w-6xl mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Cours Publiés</h1>
                    <p class="text-sm text-slate-500 mt-1">Filtrez par catégorie et ouvrez un cours pour voir ses leçons.</p>
                </div>

                <form method="get" action="index.php" class="flex items-center gap-2">

                    <select name="category_id" aria-label="Catégorie" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <option value="0">Toutes les catégories</option>

                        <?php foreach ($CATEGORY as $category): ?>
                            <option value="<?= htmlspecialchars($category["id"]) ?>"><?= htmlspecialchars($category["nom"]) ?></option>
                        <?php endforeach; ?>

                    </select>

                    <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-sm font-medium">Filtrer</button>

                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <?php foreach ($COURSES as $course): ?>

                    <article class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between shadow-sm hover:shadow-md transition">

                        <div>

                            <h2 class="text-lg font-semibold text-slate-900 mb-2">
                                <p><?= htmlspecialchars($course["titre"]) ?></p>
                            </h2>

                            <p class="text-sm text-slate-600 line-clamp-3"><?= htmlspecialchars($course["description"]) ?></p>

                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-sm">
                            <span class="text-slate-500"><?= htmlspecialchars($course["formateur"]) ?></span>
                            <span class="font-bold text-green-700"><?= htmlspecialchars($course["prix"]) ?> DH</span>
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </main>

    </body>

</html>