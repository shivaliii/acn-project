<?php

/**
 * Logout Page
 * Destroys session and redirects to login
 */

require_once __DIR__ . '/includes/auth_session.php';

// Call logout function
logoutUser();
