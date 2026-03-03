<?php
if (!auth()) {
    header("location: /");
    exit();
}
$user_id = auth()->id;
$search = "";

$movies = Movie::getByUserId($user_id);

view('default', 'meus-filmes', compact("movies","search"));