<?php
$router->get('/appointments/my-appointments', function() use ($pdo) {
    echo '<h1>My Appointments</h1>';
});