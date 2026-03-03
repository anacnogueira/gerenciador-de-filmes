<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $validacoes = [];

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $validacao = Validacao::validar([
        'name' => ['required'],
        'email' => ['required', 'email', 'unique:users'],
        'password' => ['required', 'min:8', 'max:30', 'strong'],
    ], $_POST);

    if ($validacao->naoPassou()) {
        flash()->push('validacoes', $validacao->validacoes);
        header("Location: /cadastro");
        exit();
    }

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $DB->query(
        query: "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)",
        params: compact('name', 'email', 'password')
    );

    flash()->push('mensagem', 'Usuário registrado com sucesso');

    header('location: /login');

    exit();
};

view('login','cadastro');