<main class="mx-auto max-w-screen-lg">
    <div class="flex justify-between mb-10">
        <h1 class="font-['Rammetto_One'] text-2xl">Meus Filmes</h1>
        <div>
            <form class="w-full flex space-x-2 mt-6">
                <input
                    type="search"
                    class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1 w-full"
                    placeholder="Pesquisar..."
                    name="search">
            </form>
        </div>
        <di>
            <a href="/cadastrar-filme">Novo</a>
        </di>
    </div>
    <?php if ($movies): ?>
        <div class="grid grid-cols-4 gap-4">
            <?php foreach ($movies as $movie): ?>
                <div>
                    <a href="filme?id=<?= $movie->id ?>">
                        <div>4,5/5 ⭐</div>
                        <img src="<?= $movie->image ?>" alt="Capa de <?= $movie->title ?>" />
                        <span><?= $movie->title ?></span>
                        <span><?= $movie->category ?></span>
                        <span><?= $movie->year ?></span>
                    </a>    
                </div>
            <?php endforeach; ?>           
        </div>
    <?php else: ?>
        <?php if ($search): ?>
            <div>
                <p>Nenhum filme encontrado com a busca "<?= $search ?>"</p>
                <p>Que tal tentar outra busca?</p>
                <a href="/">Limpar Filtro</a>
            </div>
        <?php else: ?>
            <p>Nennhum filme registrado</p>
            <p>Que tal começar cadastrando seu primeiro filme?</p>
            <a href="/cadastrar-filme">Cadastrar Novo</a>
        <?php endif; ?>
    <?php endif; ?>
</main>