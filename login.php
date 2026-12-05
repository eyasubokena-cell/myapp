
<?php
session_start();
require_once "db.php";

$message = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $message = "Please enter your email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "SELECT id, name, email, password, department
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result(
                $id,
                $name,
                $user_email,
                $hashed_password,
                $department
            );

            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                session_regenerate_id(true);

                $_SESSION["user_id"] = $id;
                $_SESSION["name"] = $name;
                $_SESSION["email"] = $user_email;
                $_SESSION["department"] = $department;

                $stmt->close();
                $conn->close();

                header("Location: login.php?success=1");
                exit;
            }
        }

        $message = "Invalid email or password.";
        $stmt->close();
    }
}

if (isset($_GET["success"]) && $_GET["success"] === "1"
    && isset($_SESSION["user_id"])) {
    $message = "Login successful! Welcome, "
        . ($_SESSION["name"] ?? "Student") . ".";
}

function escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px #00000012;
        }

        h2 {
            text-align: center;
            color: #1e293b;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            border: none;
            border-radius: 6px;
            color: white;
            background: #2563eb;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .message {
            padding: 10px;
            border-radius: 6px;
            margin: 15px 0;
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        p {
            text-align: center;
            margin-top: 20px;
        }

        a {
            color: #2563eb;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Student Login</h2>

    <?php if ($message !== ""): ?>
        <div class="message
            <?= isset($_GET["success"]) ? "" : "error" ?>">
            <?= escape($message) ?>
        </div>
    <?php endif; ?>

    <?php if (!isset($_SESSION["user_id"])): ?>
        <form action="login.php" method="post">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                value="<?= escape($email) ?>"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" name="submit">
                Login
            </button>
        </form>
    <?php else: ?>
        <p>
            You are logged in as
            <strong><?= escape($_SESSION["name"]) ?></strong>.
        </p>
        <p>
            Department:
            <?= escape($_SESSION["department"]) ?>
        </p>
        <p>
            <a href="login.php?logout=1">Logout</a>
        </p>
    <?php endif; ?>

    <p>
        Don't have an account?
        <a href="registration.php">Register here</a>
    </p>
</div>
</body>
</html>
