<?php

require_once './config/database.php';

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo -> prepare("
    SELECT c.id, c.titre, c.description, c.formateur, cat.nom AS category_name, e.progress, e.date_inscription
    FROM enrollments AS e
    INNER JOIN courses AS c ON e.course_id = c.id
    INNER JOIN categories AS cat ON c.category_id = cat.id
    WHERE e.user_id = :user_id
    ORDER BY e.date_inscription DESC
");
$stmt -> execute(["user_id" => $_SESSION["user_id"]]);
$MY_COURSES = $stmt -> fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes cours - SkillNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

            <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="index.php" class="text-slate-700 hover:text-indigo-600">Courses</a>
                <a href="my_courses.php" class="text-indigo-600">Mes cours</a>
                <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
                    <a href="admin_add_course.php" class="text-slate-700 hover:text-indigo-600">Ajouter un cours</a>
                <?php endif; ?>
                <a href="logout.php" class="px-3.5 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800">Déconnexion</a>
            </nav>

        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">

        <div class="mb-8">
            <h1 class="text-2xl font-bold tracking-tight">Mes cours</h1>
            <p class="text-sm text-slate-500 mt-1">Suivez votre progression dans vos formations.</p>
        </div>

        <?php if (empty($MY_COURSES)): ?>
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center">
                <p class="text-slate-500 mb-4">Vous n'êtes inscrit à aucun cours pour le moment.</p>
                <a href="index.php" class="inline-block rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-sm font-medium">Découvrir le catalogue</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($MY_COURSES as $course): ?>
                    <article class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between shadow-sm">
                        <div>
                            <span class="inline-block text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full mb-3">
                                <?= htmlspecialchars($course["category_name"]) ?>
                            </span>

                            <h2 class="text-lg font-semibold text-slate-900 mb-2">
                                <a href="course.php?id=<?= htmlspecialchars($course["id"]) ?>" class="hover:text-indigo-600">
                                    <?= htmlspecialchars($course["titre"]) ?>
                                </a>
                            </h2>

                            <p class="text-sm text-slate-600 mb-4"><?= htmlspecialchars($course["description"]) ?></p>
                        </div>

                        <div>
                            <div class="flex justify-between text-xs font-medium text-slate-600 mb-1">
                                <span>Progression</span>
                                <span><?= htmlspecialchars($course["progress"]) ?>%</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2 mb-4">
                                <div class="bg-indigo-600 h-2 rounded-full" style="width: <?= (int) $course["progress"] ?>%"></div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-sm">
                                <span class="text-slate-500"><?= htmlspecialchars($course["formateur"]) ?></span>
                                <a href="course.php?id=<?= htmlspecialchars($course["id"]) ?>" class="text-indigo-600 font-medium hover:underline">Ouvrir</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

</body>

</html>
