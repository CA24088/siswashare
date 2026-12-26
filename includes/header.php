<?php // TEMPORARY version. Aqila will replace the design. Pages set $base and $page_title first. ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?php echo e($page_title); ?> | SiswaShare</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <span class="navbar-brand">SiswaShare</span>
  <ul class="navbar-nav">
    <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>collection_points/index.php">Collection points</a></li>
  </ul>
</nav>
<div class="container my-4">
<?php
// Show the success or error message once, then remove it.
if (isset($_SESSION["message"]))
{
    echo "<div class='alert alert-" . e($_SESSION["message_type"]) . "'>" . e($_SESSION["message"]) . "</div>";
    unset($_SESSION["message"]);
    unset($_SESSION["message_type"]);
}
?>
