<?php
require_once "includes/db.php";
require_once "includes/auth.php";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email == "" || $password == "")
    {
        $error = "Enter your email and password.";
    }
    else
    {
        // Look for an account with this email
        $sql  = "SELECT id, name, password_hash, role FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($password, $user["password_hash"]))
        {
            // Start a fresh session and remember the user
            session_regenerate_id(true);
            $_SESSION["user_id"]      = $user["id"];
            $_SESSION["name"]         = $user["name"];
            $_SESSION["role"]         = $user["role"];
            $_SESSION["message"]      = "Welcome, " . $user["name"] . ".";
            $_SESSION["message_type"] = "success";

            header("Location: collection_points/index.php");
            exit;
        }

        $error = "Wrong email or password.";
    }
}

$base       = "";
$page_title = "Log in";
require "includes/header.php";
?>

<h1 class="h3">Log in</h1>

<?php if ($error != ""): ?>
    <div class="alert alert-danger"><?php echo e($error); ?></div>
<?php endif; ?>

<form method="post">
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email"
               value="<?php echo e($email); ?>" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-success">Log in</button>
</form>

<?php require "includes/footer.php"; ?>