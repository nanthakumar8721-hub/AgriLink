<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';
logout_user();
set_flash('success', 'You have been logged out.');
redirect('index.php');


