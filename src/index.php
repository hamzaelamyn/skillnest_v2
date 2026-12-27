<?php

require_once './config/database.php';

session_start();

$selectedCategory = isset($_GET["category_id"]) ? (int) $_GET["category_id"] : 0;

$CATEGORY = $pdo -> query("SELECT * FROM categories") -> fetchAll();

if (isset($_GET["category_id"]) && $selectedCategory === 0) {
    header("Location: index.php");
    exit;
}

if ($selectedCategory > 0) {

    $stmt = $pdo -> prepare("SELECT c.*, cat.nom AS category_name FROM courses AS c INNER JOIN categories AS cat ON c.category_id = cat.id WHERE c.status = 'publie' AND c.category_id = :category_id");
    $stmt -> execute(["category_id" => $selectedCategory]);

    $COURSES = $stmt -> fetchAll(PDO::FETCH_ASSOC);

} else {

    $COURSES = $pdo -> query("SELECT c.*, cat.nom AS category_name FROM courses AS c INNER JOIN categories AS cat ON c.category_id = cat.id WHERE c.status = 'publie'") -> fetchAll();

}

?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Catalogue des cours - SkillNest</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-slate-50 text-slate-900 min-h-screen">

        <header class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

                <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

                <nav class="flex items-center gap-4 text-sm font-medium">
                    <a href="index.php" class="text-indigo-600">Courses</a>
                    <?php if (isset($_SESSION["user_id"])): ?>
                        <a href="my_courses.php" class="text-slate-700 hover:text-indigo-600">Mes cours</a>
                        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
                            <a href="admin_add_course.php" class="text-slate-700 hover:text-indigo-600">Ajouter un cours</a>
                        <?php endif; ?>
                        <a href="logout.php" class="px-3.5 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800">Déconnexion</a>
                    <?php else: ?>
                        <a href="login.php" class="text-slate-700 hover:text-indigo-600">Connexion</a>
                        <a href="register.php" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white">Inscription</a>
                    <?php endif; ?>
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
                            <option value="<?= htmlspecialchars($category["id"]) ?>" <?= $selectedCategory === (int) $category["id"] ? "selected" : "" ?>><?= htmlspecialchars($category["nom"]) ?></option>
                        <?php endforeach; ?>

                    </select>

                    <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-sm font-medium">Filtrer</button>

                </form>
            </div>

            <?php if (empty($COURSES)): ?>
                <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">
                    Aucun cours publié dans cette catégorie.
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <?php foreach ($COURSES as $course): ?>

                        <article class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between shadow-sm hover:shadow-md transition">

                            <div>
                                <span class="inline-block text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full mb-3">
                                    <?= htmlspecialchars($course["category_name"]) ?>
                                </span>

                                <h2 class="text-lg font-semibold text-slate-900 mb-2">
                                    <a href="course.php?id=<?= htmlspecialchars($course["id"]) ?>" class="hover:text-indigo-600">
                                        <?= htmlspecialchars($course["titre"]) ?>
                                    </a>
                                </h2>

                                <p class="text-sm text-slate-600 line-clamp-3"><?= htmlspecialchars($course["description"]) ?></p>

                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-sm">
                                <span class="text-slate-500"><?= htmlspecialchars($course["formateur"]) ?></span>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-green-700"><?= htmlspecialchars($course["prix"]) ?> DH</span>
                                    <a href="course.php?id=<?= htmlspecialchars($course["id"]) ?>" class="text-indigo-600 font-medium hover:underline">Voir</a>
                                </div>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>
            <?php endif; ?>

        </main>

    </body>

</html>
