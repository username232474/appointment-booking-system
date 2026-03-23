<?php
/**
 * Landing page - redirects based on user role
 */
$router->get('/' . $moduleSlug, function () use ($auth, $moduleSlug) {
    if (!$auth->isLoggedIn()) {
        header('Location: /login');
        exit;
    }

    // Admin goes to schedule, users go to booking page
    if ($auth->hasPermission($moduleSlug . '.view_schedule')) {
        header('Location: /' . $moduleSlug . '/admin/schedule');
    } else {
        header('Location: /' . $moduleSlug . '/book');
    }
    exit;
});