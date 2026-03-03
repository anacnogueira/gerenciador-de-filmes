<?php

require "../models/User.php";

session_start();

require "../Flash.php";
require "../functions.php";

require "../Validacao.php";

$config = require('../config.php');

require "../Database.php";

require "../routes.php";