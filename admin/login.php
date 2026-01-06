<?php
session_start();

$valid_users = [
    'admin' => 'password123',
    'manager' => 'managerpass',
    'staff' => 'staffpass'
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($valid_users[$username]) && $valid_users[$username] === $password) {
        $_SESSION['loggedin'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S&S Suttle Admin Login</title>
    <style>
        body {
            background-color: #181a20;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #f3f3f3;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: #23272f;
            padding: 40px 32px;
            border-radius: 18px;
            box-shadow: 0 4px 32px rgba(0, 0, 0, 0.18);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 24px;
            color: #e8491d;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #e8491d;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1.5px solid #393e46;
            background: #181a20;
            color: #f3f3f3;
            font-size: 1rem;
            transition: border 0.2s;
        }

        .form-group input:focus {
            border-color: #e8491d;
            outline: none;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px 0;
            background: linear-gradient(90deg, #e8491d 0%, #ff7e5f 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(232, 73, 29, 0.10);
        }

        button[type="submit"]:hover {
            background: linear-gradient(90deg, #ff7e5f 0%, #e8491d 100%);
            box-shadow: 0 4px 16px rgba(232, 73, 29, 0.14);
        }

        .error {
            color: #e8491d;
            margin-bottom: 18px;
            font-weight: 600;
        }

        @media (max-width: 500px) {
            .login-container {
                padding: 24px 8px;
                border-radius: 10px;
            }

            .login-container h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>S&S Suttle Admin Login</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <button type="submit">Login</button>
        </form>
    </div>
</body>

</html>