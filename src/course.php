<?php

require_once './config/database.php';

session_start();

$courseId = $_GET["id"] ?? "";
$course = null;
$LESSONS = [];
$message = "";
$messageType = "";

if ($courseId !== "") {

    $stmt = $pdo -> prepare("SELECT c.*, cat.nom AS category_name FROM courses AS c INNER JOIN categories AS cat ON c.category_id = cat.id WHERE c.id = :id AND c.status = 'publie'");
    $stmt -> execute(["id" => $courseId]);
    $course = $stmt -> fetch(PDO::FETCH_ASSOC);

    if ($course) {

        $lessonStmt = $pdo -> prepare("SELECT * FROM lessons WHERE course_id = :course_id ORDER BY position ASC");
        $lessonStmt -> execute(["course_id" => $course["id"]]);
        $LESSONS = $lessonStmt -> fetchAll(PDO::FETCH_ASSOC);

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enroll"])) {

            if (!isset($_SESSION["user_id"])) {
                header("Location: login.php");
                exit;
            }

            $checkStmt = $pdo -> prepare("SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id");
            $checkStmt -> execute([
                "user_id" => $_SESSION["user_id"],
                "course_id" => $course["id"]
            ]);

            if ($checkStmt -> fetch(PDO::FETCH_ASSOC)) {
                $message = "Vous êtes déjà inscrit à ce cours.";
                $messageType = "warning";
            } else {

                $enrollStmt = $pdo -> prepare("INSERT INTO enrollments (user_id, course_id, progress) VALUES (:user_id, :course_id, 0)");
                $enrollStmt -> execute([
                    "user_id" => $_SESSION["user_id"],
                    "course_id" => $course["id"]
                ]);

                $message = "Inscription réussie !";
                $messageType = "success";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $course ? htmlspecialchars($course["titre"]) : "Cours introuvable" ?> - SkillNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

            <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="index.php" class="text-slate-700 hover:text-indigo-600">Courses</a>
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

    <main class="max-w-4xl mx-auto px-4 py-8">

        <a href="index.php" class="inline-block text-sm text-indigo-600 hover:underline mb-6">Retour au catalogue</a>

        <?php if (!$course): ?>
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center">
                <h1 class="text-xl font-bold mb-2">Cours introuvable</h1>
                <p class="text-sm text-slate-500">Le cours demandé n'existe pas ou n'est pas publié.</p>
            </div>
        <?php else: ?>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-8">

                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                        <?= htmlspecialchars($course["category_name"]) ?>
                    </span>
                    <span class="text-sm font-bold text-green-700"><?= htmlspecialchars($course["prix"]) ?> DH</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight mb-2"><?= htmlspecialchars($course["titre"]) ?></h1>
                <p class="text-slate-600 mb-4"><?= htmlspecialchars($course["description"]) ?></p>

                <div class="flex flex-wrap gap-4 text-sm text-slate-500 mb-6">
                    <span>Formateur : <strong class="text-slate-700"><?= htmlspecialchars($course["formateur"]) ?></strong></span>
                    <span>Niveau : <strong class="text-slate-700"><?= htmlspecialchars($course["niveau"]) ?></strong></span>
                    <span>Langue : <strong class="text-slate-700"><?= htmlspecialchars($course["langue"]) ?></strong></span>
                    <span>Durée : <strong class="text-slate-700"><?= htmlspecialchars($course["hours"]) ?>h</strong></span>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="mb-4 rounded-lg border px-3 py-2 text-sm <?= $messageType === "success" ? "border-green-200 bg-green-50 text-green-700" : "border-amber-200 bg-amber-50 text-amber-800" ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="course.php?id=<?= htmlspecialchars($course["id"]) ?>">
                    <button type="submit" name="enroll" value="1" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 text-sm font-medium transition">
                        S'inscrire à ce cours
                    </button>
                </form>

            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold mb-4">Leçons du cours</h2>

                <?php if (empty($LESSONS)): ?>
                    <p class="text-sm text-slate-500">Aucune leçon disponible pour ce cours.</p>
                <?php else: ?>
                    <ul class="divide-y divide-slate-100">
                        <?php foreach ($LESSONS as $lesson): ?>
                            <li class="py-3 flex items-center justify-between text-sm">
                                <div>
                                    <span class="font-semibold text-indigo-600 mr-2"><?= htmlspecialchars($lesson["position"]) ?>.</span>
                                    <span class="font-medium text-slate-800"><?= htmlspecialchars($lesson["titre"]) ?></span>
                                </div>
                                <span class="text-slate-500"><?= htmlspecialchars($lesson["minutes"]) ?> min</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </main>

</body>

</html>
