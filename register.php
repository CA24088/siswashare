<?php
require_once "includes/db.php";
require_once "includes/auth.php";

$errors = array();
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Read the form
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    // Check the input
    if (strlen($name) < 3 || strlen($name) > 100)
    {
        $errors["name"] = "Name must be 3 to 100 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150)
    {
        $errors["email"] = "Enter a valid email address.";
    }
    if (strlen($password) < 8)
    {
        $errors["password"] = "Password must be at least 8 characters.";
    }
    if ($password != $confirm)
    {
        $errors["confirm"] = "The passwords do not match.";
    }

    // Check for a duplicate email
    if (count($errors) == 0)
    {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0)
        {
            $errors["email"] = "This email is already registered.";
        }
    }

    // Save the new account
    if (count($errors) == 0)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql  = "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);

        if (mysqli_stmt_execute($stmt))
        {
            $_SESSION["message"] = "Account created. You can now log in.";
            $_SESSION["message_type"] = "success";
            header("Location: login.php");
            exit;
        }

        $errors["save"] = "Sorry, your account could not be created.";
    }
}

// Form fields: id => label, input type, value to keep
$fields = array(
    "name"     => array("Full name", "text", $name),
    "email"    => array("Email", "email", $email),
    "password" => array("Password", "password", ""),
    "confirm"  => array("Confirm password", "password", "")
);

$base = "";
$page_title = "Register";
require "includes/header.php";
?>

<h1 class="h3">Register</h1>

<?php if (isset($errors["save"])) { ?>
    <div class="alert alert-danger"><?php echo e($errors["save"]); ?></div>
<?php } ?>

<form method="post" onsubmit="return checkRegister()" novalidate>
    <?php foreach ($fields as $id => list($label, $type, $value)) { ?>
        <div class="form-group">
            <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
            <input type="<?php echo $type; ?>" class="form-control"
                   id="<?php echo $id; ?>" name="<?php echo $id; ?>"
                   value="<?php echo e($value); ?>">
            <small class="text-danger" id="<?php echo $id; ?>-error">
                <?php echo e($errors[$id] ?? ""); ?>
            </small>
        </div>
    <?php } ?>

    <button type="submit" class="btn btn-success">Register</button>
</form>

<script src="js/register.js"></script>
<?php require "includes/footer.php"; ?>