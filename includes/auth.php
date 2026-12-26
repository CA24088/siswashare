<?php
// TEMPORARY version. Qis will replace this file, but must keep the same
// function names and the same session names: user_id, name, role.
if (session_status() == PHP_SESSION_NONE)
{
    session_start();
}

function is_admin()
{
    if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin")
    {
        return true;
    }
    return false;
}

function require_admin()
{
    if (!is_admin())
    {
        http_response_code(403);
        die("Only administrators can open this page.");
    }
}

// Safe output: stops text typed by a user from running as HTML.
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES);
}
