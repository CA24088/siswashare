<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?> | SiswaShare</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>

<!-- Menu bar -->
<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
    <span class="navbar-brand">SiswaShare</span>

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $base; ?>collection_points/index.php">Collection points</a>
        </li>

        <?php if (isset($_SESSION["user_id"])): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base; ?>requests/create.php">Request an item</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base; ?>logout.php">Log out</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base; ?>login.php">Log in</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base; ?>register.php">Register</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<div class="container my-4">

<?php
// Show a one-time message, then remove it
if (isset($_SESSION["message"]))
{
    echo "<div class='alert alert-" . e($_SESSION["message_type"]) . "'>"
        . e($_SESSION["message"])
        . "</div>";

    unset($_SESSION["message"], $_SESSION["message_type"]);
}
?>