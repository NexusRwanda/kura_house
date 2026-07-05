<?php
/**
 * Admin Logout
 */

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

// Destroy session
session_unset();
session_destroy();

// Redirect to login page
redirect(SITE_URL . '/auth/login.php');
