<?php
require_once 'db.php';


function current_student_id()
{
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function require_login()
{
    $id = current_student_id();
    if ($id === null) {
        respond(401, ['error' => 'Please log in first.']);
    }
    return $id;
}
