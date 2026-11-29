<?php

require_once __DIR__ . '/models/db_model.php';

if (isLoggedIn()) {
    redirect('controllers/cdrrmo/cdrrmo_controller.php?page=dashboard');
}

redirect('controllers/auth_controller.php');
