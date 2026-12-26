<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_login();

$user_id = $_SESSION["user_id"];
$item_id = 0;
$message = "";
$error   = "";


/* ---------- 1. Get the items that can be requested ---------- */

$sql = "SELECT i.id, i.name, i.description, i.item_condition, i.expiry_date,
               cat.name AS category,
               c.name AS place, c.latitude, c.longitude
        FROM items i
        JOIN categories cat ON cat.id = i.category_id
        JOIN collection_points c ON c.id = i.collection_point_id
        WHERE i.status = 'available'
          AND i.user_id <> ?
          AND (i.expiry_date IS NULL OR i.expiry_date >= CURDATE())
        ORDER BY i.name";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$items = array();

while ($row = mysqli_fetch_assoc($result))
{
    $items[$row["id"]] = $row;
}


/* ---------- 2. Handle the submitted form ---------- */

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $item_id = (int)($_POST["item_id"] ?? 0);
    $message = trim($_POST["message"] ?? "");

    // Check the input
    if (!isset($items[$item_id]))
    {
        $error = "Choose an item from the list.";
    }
    elseif (strlen($message) < 5 || strlen($message) > 255)
    {
        $error = "Your message must be 5 to 255 characters.";
    }
    else
    {
        // Save the request
        $sql = "INSERT INTO item_requests (user_id, item_id, message)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iis", $user_id, $item_id, $message);

        if (mysqli_stmt_execute($stmt))
        {
            $_SESSION["message"]      = "Request sent.";
            $_SESSION["message_type"] = "success";

            header("Location: create.php");
            exit;
        }

        // 1062 is the MySQL code for a duplicate record
        if (mysqli_errno($conn) == 1062)
        {
            $error = "You have already requested this item.";
        }
        else
        {
            $error = "Sorry, your request could not be saved.";
        }
    }
}


/* ---------- 3. Show the page ---------- */

$base       = "../";
$page_title = "Request an item";
require "../includes/header.php";
?>

<h1 class="h3">Request an item</h1>

<?php if ($error != ""): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>

<form method="post" onsubmit="return checkRequest()" novalidate>

    <!-- Item list -->
    <div class="form-group">
        <label for="item_id">Item</label>
        <select class="form-control" id="item_id" name="item_id" onchange="showItem()">
            <option value="">Choose an item</option>

            <?php foreach ($items as $item): ?>
                <option value="<?php echo $item["id"]; ?>"
                        data-description="<?php echo e($item["description"] ?? ""); ?>"
                        data-category="<?php echo e($item["category"]); ?>"
                        data-condition="<?php echo e(ucfirst($item["item_condition"])); ?>"
                        data-expiry="<?php echo e($item["expiry_date"] ?? ""); ?>"
                        data-place="<?php echo e($item["place"]); ?>"
                        data-lat="<?php echo e($item["latitude"]); ?>"
                        data-lng="<?php echo e($item["longitude"]); ?>"
                        <?php if ($item["id"] == $item_id) echo "selected"; ?>>
                    <?php echo e($item["name"]); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Item details, hidden until an item is chosen -->
    <div id="details" class="card mb-3 d-none">
        <div class="card-body">
            <p id="description" style="white-space: pre-line;"></p>
            <p id="category" class="mb-1"></p>
            <p id="condition" class="mb-1"></p>
            <p id="expiry" class="mb-1"></p>
            <p id="place" class="mb-0"></p>
        </div>
    </div>

    <!-- Map -->
    <div id="map" class="map mb-3"></div>

    <!-- Message -->
    <div class="form-group">
        <label for="message">Message to the owner</label>
        <textarea class="form-control" id="message" name="message"><?php echo e($message); ?></textarea>
    </div>

    <p id="form-error" class="text-danger"></p>
    <button type="submit" class="btn btn-success">Send request</button>

</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="../js/request.js"></script>

<?php require "../includes/footer.php"; ?>