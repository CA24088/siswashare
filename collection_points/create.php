<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_once "validate.php";
require_admin();

$errors = array();
$point = array("name"=>"", "campus"=>"", "address"=>"", "latitude"=>"", "longitude"=>"", "status"=>"open");

// This part runs only after the Save button is clicked.
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $point = read_point_form();
    $errors = check_point($conn, $point, 0);

    if (count($errors) == 0)
    {
        $strSQL = "INSERT INTO collection_points (name, campus, address, latitude, longitude, status)
                   VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $strSQL);
        $saved = false;
        if ($stmt)
        {
            // s = string, d = decimal number
            mysqli_stmt_bind_param($stmt, "sssdds", $point["name"], $point["campus"], $point["address"],
                $point["latitude"], $point["longitude"], $point["status"]);
            $saved = mysqli_stmt_execute($stmt);
        }

        if ($saved)
        {
            $_SESSION["message"] = "Collection point added.";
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
$page_title = "Add collection point";
require "../includes/header.php";
?>
<h1 class="h3">Add collection point</h1>
<?php
require "form.php";
require "../includes/footer.php";
mysqli_close($conn);
?>
