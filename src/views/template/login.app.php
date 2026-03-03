<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AB Filmes - O guia definitivo para amantes de cinema</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-stone-400">
   <main class="flex">
        <aside class="w-1/2">
            <img class="w-30%" src="images/logo.png" alt="Logo de AB Filmes" />
        </aside>
        <section class="w-1/2 mt-4">
            <div class="flex">
                <a href="/login">Login</a>
                <a href="/cadastro">Cadastro</a>
            </div>
            <?php require "../views/{$view}.view.php"; ?>
        </section>
   </main>
</body>
</html>