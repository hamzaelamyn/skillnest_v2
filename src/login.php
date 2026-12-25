<?php 

require './config/database.php';

session_start();

if (isset($_POST["email"]) && isset($_POST["password"])) {

    $stmt = $pdo -> prepare("SELECT id, password FROM users WHERE email = :email");
    $stmt -> execute(["email" => (string) $_POST["email"]]);

    $foundUser = $stmt -> fetch(PDO::FETCH_ASSOC);

    if (isset($foundUser["id"])) {
        if (password_verify($_POST["password"], $foundUser["password"])) {

            $_SESSION["user_id"] = $foundUser["id"];

        } else {
            echo("Password not correct !");
        }
    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SkillNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">

            <a href="index.php" class="text-lg font-bold text-indigo-600">SkillNest</a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="index.php" class="text-slate-700 hover:text-indigo-600">Courses</a>
                <a href="login.php" class="text-indigo-600">Connexion</a>
                <a href="#" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white">Inscription</a>
            </nav>

        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md bg-white rounded-xl border border-slate-200 p-6 shadow-sm">

            <h1 class="text-2xl font-bold tracking-tight mb-1">Connexion</h1>
            <p class="text-sm text-slate-500 mb-6">Accédez à votre espace SkillNest.</p>

            <form method="post" action="login.php" class="space-y-4">

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                    <input type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 text-sm font-medium transition">Se connecter</button>

            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-600">
                <a href="#" class="text-indigo-600 font-medium hover:underline">Créer un compte</a>
                <a href="index.php" class="hover:text-slate-900">Retour au courses</a>
            </div>

        </div>

    </main>

</body>

</html>