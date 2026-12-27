<?php

require_once './config/database.php';

session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {

        $stmt = $pdo -> prepare("SELECT id FROM users WHERE email = :email");
        $stmt -> execute(["email" => $email]);
        $existingUser = $stmt -> fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            $error = "Cet email est déjà utilisé.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = $pdo -> prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $insertStmt -> execute([
                "username" => $username,
                "email" => $email,
                "password" => $hashedPassword
            ]);

            $success = "Compte créé avec succès. Vous pouvez vous connecter.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - SkillNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

            <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="index.php" class="text-slate-700 hover:text-indigo-600">Courses</a>
                <a href="login.php" class="text-slate-700 hover:text-indigo-600">Connexion</a>
                <a href="register.php" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white">Inscription</a>
            </nav>

        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md bg-white rounded-xl border border-slate-200 p-6 shadow-sm">

            <h1 class="text-2xl font-bold tracking-tight mb-1">Inscription</h1>
            <p class="text-sm text-slate-500 mb-6">Créez votre compte apprenant SkillNest.</p>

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

            <form method="post" action="register.php" class="space-y-4">

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
                    <input id="username" type="text" name="username" value="<?= htmlspecialchars($_POST["username"] ?? "") ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input id="email" type="text" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                    <input id="password" type="password" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 text-sm font-medium transition">Créer mon compte</button>

            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-600">
                <a href="login.php" class="text-indigo-600 font-medium hover:underline">Déjà inscrit ? Connexion</a>
                <a href="index.php" class="hover:text-slate-900">Retour au courses</a>
            </div>

        </div>

    </main>

</body>

</html>
