<?php
session_start();
require_once 'config.php';

$email = $passwords = "";
$email_err = $passwords_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter email.";
    } else {
        $email = trim($_POST["email"]);
    }

    if (empty(trim($_POST["passwords"]))) {
        $passwords_err = "Please enter your password.";
    } else {
        $passwords = trim($_POST["passwords"]);
    }

    if (empty($email_err) && empty($passwords_err)) {
        $userTypes = [
            'admin' => [
                'table' => 'admin',
                'id_field' => 'id',
                'password_field' => 'passwords',
                'redirect' => 'admin/dashboard.php'
            ],
            'lecturer' => [
                'table' => 'lecturer',
                'id_field' => 'id',
                'password_field' => 'passwords',
                'redirect' => 'lecturer/dashboard.php'
            ],
            'student' => [
                'table' => 'student',
                'id_field' => 'id',
                'password_field' => 'passwords',
                'redirect' => 'student/dashboard.php'
            ]
        ];

        foreach ($userTypes as $role_key => $info) {
            $sql = "SELECT {$info['id_field']} AS id, email, {$info['password_field']} AS passwords, role, fullName 
        FROM {$info['table']} 
        WHERE email = ? LIMIT 1";

            if ($stmt = $mysqli->prepare($sql)) {
                $stmt->bind_param("s", $email);
                if ($stmt->execute()) {
                    $stmt->store_result();
                    if ($stmt->num_rows == 1) {
                        $stmt->bind_result($id, $db_email, $db_password, $db_role, $db_fullName);
                        if ($stmt->fetch()) {
                            if ($passwords === $db_password) { // If password is plain text
                                session_regenerate_id();
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = $id;
                                $_SESSION["email"] = $db_email;
                                $_SESSION["role"] = ucfirst(strtolower($db_role));
                                $_SESSION["fullName"] = $db_fullName;

                                header("Location: " . $info['redirect']);
                                exit;
                            }
                        }
                    }
                }
                $stmt->close();
            }
        }

        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Invalid email or password.'];
    }

    if (!empty($email_err) || !empty($passwords_err)) {
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Please correct the errors below.'];
        $_SESSION['email_err'] = $email_err;
        $_SESSION['passwords_err'] = $passwords_err;
    }
}
$mysqli->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Distance Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(rgba(5, 157, 0, 0.9), rgba(2, 11, 3, 0.9)), url("images/jail.jpg");
            background-size: cover;
            background-repeat: no-repeat;
        }
        .login-container {
            background: linear-gradient(rgba(5, 157, 0, 0.9), rgba(2, 11, 3, 0.9)), url("images/jail.jpg");
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
            width: 100%;
            max-width: 400px;
            color: white;
            text-align: center;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            border-color: #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            width: 100%;
            margin-top: 15px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h4>Login to Distant Learning System</h4>

        <?php
        if (isset($_SESSION['flash_message'])) {
            $msg_type = $_SESSION['flash_message']['type'];
            $msg_text = $_SESSION['flash_message']['message'];
            echo '<div class="alert alert-' . $msg_type . ' alert-dismissible fade show" role="alert">' . $msg_text . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            unset($_SESSION['flash_message']);
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control <?php echo (!empty($_SESSION['email_err'])) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['email_err'] ?? ''; unset($_SESSION['email_err']); ?>
                </div>
            </div>
            <div class="mb-3 text-start">
                <label for="passwords" class="form-label">Password</label>
                <input type="password" class="form-control <?php echo (!empty($_SESSION['passwords_err'])) ? 'is-invalid' : ''; ?>" id="passwords" name="passwords" required>
                <div class="invalid-feedback">
                    <?php echo $_SESSION['passwords_err'] ?? ''; unset($_SESSION['passwords_err']); ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
