<?php

require_once __DIR__ . '/models/db_model.php';

if (isLoggedIn()) {
    redirect(dashboardUrlForRole(currentUser()['role'] ?? 'cdrrmo'));
}

redirect('controllers/auth_controller.php');
