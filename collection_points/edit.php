<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_once "validate.php";
require_admin();

$errors = array();

// 1. Get the id from the address, for example edit.php?id=2
$id = 0;
if (isset($_GET["id"]))
{
    $id = (int)$_GET["id"];
}

// 2. Load that one record.
$point = null;
$stmt = mysqli_prepare($conn, "SELECT * FROM collection_points WHERE id = ?");
if ($stmt)
{
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $rs = mysqli_stmt_get_result($stmt);
    if ($rs)
    {
        $point = mysqli_fetch_array($rs);
    }
}

if (!$point)
{
    $_SESSION["message"] = "That collection point was not found.";
    $_SESSION["message_type"] = "danger";
    header("Location: index.php");
    exit;
}

// 3. This part runs only after the Save button is clicked.
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $point = read_point_form();
    $errors = check_point($conn, $point, $id);

    if (count($errors) == 0)
    {
        $strSQL = "UPDATE collection_points
                   SET name = ?, campus = ?, address = ?, latitude = ?, longitude = ?, status = ?
                   WHERE id = ?";
        $stmt = mysqli_prepare($conn, $strSQL);
        $saved = false;
        if ($stmt)
        {
            // s = string, d = decimal number, i = integer
            mysqli_stmt_bind_param($stmt, "sssddsi", $point["name"], $point["campus"], $point["address"],
                $point["latitude"], $point["longitude"], $point["status"], $id);
            $saved = mysqli_stmt_execute($stmt);
        }

        if ($saved)
        {
            $_SESSION["message"] = "Collection point updated.";
            $_SESSION["message_type"] = "success";
            header("Location: index.php");
            exit;
        }
        else
        {
            $errors["save"] = "Sorry, the collection point could not be saved.";
        }
    }
}

$base = "../";
$page_title = "Edit collection point";
require "../includes/header.php";
?>
<h1 class="h3">Edit collection point</h1>
<?php
require "form.php";
require "../includes/footer.php";
mysqli_close($conn);
?>
