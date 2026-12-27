<?php

require_once './config/database.php';

session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$CATEGORY = $pdo -> query("SELECT * FROM categories") -> fetchAll();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category_id = (int) ($_POST["category_id"] ?? 0);
    $formateur = trim($_POST["formateur"] ?? "");
    $niveau = $_POST["niveau"] ?? "debutant";
    $langue = $_POST["langue"] ?? "fr";
    $hours = (int) ($_POST["hours"] ?? 0);
    $prix = (float) ($_POST["prix"] ?? 0);
    $status = $_POST["status"] ?? "brouillon";

    if (empty($titre) || empty($formateur) || $category_id <= 0) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {

        $date_publication = $status === "publie" ? date("Y-m-d H:i:s") : null;

        $stmt = $pdo -> prepare("
            INSERT INTO courses (category_id, titre, description, formateur, niveau, langue, hours, prix, status, date_publication)
            VALUES (:category_id, :titre, :description, :formateur, :niveau, :langue, :hours, :prix, :status, :date_publication)
        ");

        $stmt -> execute([
            "category_id" => $category_id,
            "titre" => $titre,
            "description" => $description,
            "formateur" => $formateur,
            "niveau" => $niveau,
            "langue" => $langue,
            "hours" => $hours,
            "prix" => $prix,
            "status" => $status,
            "date_publication" => $date_publication
        ]);

        $success = "Cours ajouté avec succès.";

    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un cours - SkillNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

            <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="index.php" class="text-slate-700 hover:text-indigo-600">Courses</a>
                <a href="my_courses.php" class="text-slate-700 hover:text-indigo-600">Mes cours</a>
                <a href="admin_add_course.php" class="text-indigo-600">Ajouter un cours</a>
                <a href="logout.php" class="px-3.5 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800">Déconnexion</a>
            </nav>

        </div>
    </header>

    <main class="max-w-2xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">

            <h1 class="text-2xl font-bold tracking-tight mb-1">Ajouter un cours</h1>
            <p class="text-sm text-slate-500 mb-6">Espace administrateur pour ajouter un nouveau cours au catalogue.</p>

            <?php if (!empty($error)): ?>
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-700">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="admin_add_course.php" class="space-y-4">

                <div>
                    <label for="titre" class="block text-sm font-medium text-slate-700 mb-1">Titre *</label>
                    <input id="titre" type="text" name="titre" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                    <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">Catégorie *</label>
                        <select id="category_id" name="category_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($CATEGORY as $category): ?>
                                <option value="<?= htmlspecialchars($category["id"]) ?>"><?= htmlspecialchars($category["nom"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="formateur" class="block text-sm font-medium text-slate-700 mb-1">Formateur *</label>
                        <input id="formateur" type="text" name="formateur" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="niveau" class="block text-sm font-medium text-slate-700 mb-1">Niveau</label>
                        <select id="niveau" name="niveau" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="debutant">Débutant</option>
                            <option value="intermediaire">Intermédiaire</option>
                            <option value="avance">Avancé</option>
                        </select>
                    </div>

                    <div>
                        <label for="langue" class="block text-sm font-medium text-slate-700 mb-1">Langue</label>
                        <select id="langue" name="langue" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="fr">Français</option>
                            <option value="ar">Arabe</option>
                            <option value="en">Anglais</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Statut</label>
                        <select id="status" name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="publie">Publié</option>
                            <option value="brouillon">Brouillon</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="hours" class="block text-sm font-medium text-slate-700 mb-1">Durée (heures)</label>
                        <input id="hours" type="number" name="hours" min="0" value="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label for="prix" class="block text-sm font-medium text-slate-700 mb-1">Prix (DH)</label>
                        <input id="prix" type="number" name="prix" min="0" step="0.01" value="0.00" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 text-sm font-medium transition">
                    Enregistrer le cours
                </button>

            </form>

        </div>

    </main>

</body>

</html>
