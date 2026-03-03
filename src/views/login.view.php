<div>
        <h1 class="font-bold px-4 py-2">Acesse sua conta</h1>
        <form method="post" class="p-4 space-y-4">
            <?php if ($mensagem = flash()->get("mensagem_login")): ?>
                <div class="border-red-800 bg-red-900 text-red-400 px-4 py-1 rounded-md border-2 text-sm font-bold"><?= $mensagem ?></div>
            <?php endif; ?>
            <?php if ($validacoes = flash()->get('validacoes')): ?>
                <div class="border-red-800 bg-red-900 text-red-400 px-4 py-1 rounded-md border-2 text-sm font-bold">
                    <ul>
                        <?php foreach ($validacoes as $validacao): ?>
                            <li><?= $validacao ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="flex flex-col"> 
               
                <input type="email" name="email" placeholder="E-mail" class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1 w-full">
            </div>

            <div class="flex flex-col"> 
                <label class="text-stone-400 mb-1">Senha</label>
                <input type="password" name="password" placeholder="*** Senha" class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1 w-full">
            </div>

            <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-4 py-1 rounded-md border-2 hover:bg-stone-700">Entrar</button>
        </form>
    </div>