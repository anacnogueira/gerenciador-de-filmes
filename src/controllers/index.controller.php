<?php
$search = $_REQUEST['search'] ?? '';

$movies = Movie::all($search);

view('default','index', compact('movies','search'));