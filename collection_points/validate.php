<?php
function read_point_form()
{
    $point = array("name"=>"", "campus"=>"", "address"=>"", "latitude"=>"", "longitude"=>"", "status"=>"");
    foreach ($point as $x=>$x_value)
    {
        if (isset($_POST[$x]))
        {
            $point[$x] = trim($_POST[$x]);
        }
    }
    return $point;
}

function check_point($conn, $point, $id)
{
    $errors = array();

    if (strlen($point["name"]) < 3 || strlen($point["name"]) > 100)
    {
        $errors["name"] = "Name must be 3 to 100 characters.";
    }
    if ($point["campus"] != "Pekan" && $point["campus"] != "Gambang")
    {
        $errors["campus"] = "Choose a campus.";
    }
    if (strlen($point["address"]) < 5 || strlen($point["address"]) > 255)
    {
        $errors["address"] = "Address must be 5 to 255 characters.";
    }

    if (!is_numeric($point["latitude"]) || !is_numeric($point["longitude"]))
    {
        $errors["location"] = "Choose a location on the map.";
    }
    elseif ($point["latitude"] < 0.8 || $point["latitude"] > 7.5 || $point["longitude"] < 99 || $point["longitude"] > 120)
    {
        $errors["location"] = "The location must be in Malaysia.";
    }

    if ($point["status"] != "open" && $point["status"] != "closed")
    {
        $errors["status"] = "Choose a status.";
    }

    if (count($errors) == 0)
    {
        $strSQL = "SELECT id FROM collection_points WHERE name = ? AND campus = ? AND id <> ?";
        $stmt = mysqli_prepare($conn, $strSQL);
        if ($stmt)
        {
            mysqli_stmt_bind_param($stmt, "ssi", $point["name"], $point["campus"], $id);
            mysqli_stmt_execute($stmt);
            $rs = mysqli_stmt_get_result($stmt);
            if ($rs && mysqli_num_rows($rs) > 0)
            {
                $errors["name"] = "This campus already has a collection point with that name.";
            }
        }
    }
    return $errors;
}

function show_error($errors, $box)
{
    if (isset($errors[$box]))
    {
        echo e($errors[$box]);
    }
}
