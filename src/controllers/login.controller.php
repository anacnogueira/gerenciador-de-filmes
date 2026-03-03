<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $validacao = Validacao::validar([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ], $_POST);

    if ($validacao->naoPassou()) {
        flash()->push('validacoes', $validacao->validacoes);
        header("Location: /login");
        exit();
    }

    $user= $DB->query(
        query: "SELECT * FROM users WHERE email=:email",
        class: User::class,
        params: compact('email')    
    )->fetch();

    if ($user) {        
        if (!password_verify($password, $user->password)) {
            flash()->push('validacoes', ['Credenciais inválidas!']);
            header("Location: /login");
            exit();
        }
        $_SESSION['auth'] = $usuario;
        flash()->push('mensagem', "Seja bem-vindo " . $user->name . "!");
        header("Location: /");
        exit();
    } else {
        flash()->push('validacoes', ['Credenciais Inválidas!']);
        header("Location: /login");
        exit();
    }
}


view('login','login');