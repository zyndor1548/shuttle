<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shuttle Admin</title>
    <link rel="stylesheet" href="../assets/styles/admin_styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Shuttle Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="index.php?page=home">Home</a></li>
                    <li><a href="index.php?page=edit_main_text">Edit Main Text</a></li>
                    <li><a href="index.php?page=services">Manage Services</a></li>
                    <li><a href="index.php?page=vehicles">Manage Vehicles</a></li>
                    <li><a href="index.php?page=contact_queries">User Queries</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <?php
            switch ($page) {
                case 'edit_main_text':
                    include 'edit_main_text.php';
                    break;
                case 'services':
                    include 'services.php';
                    break;
                case 'vehicles':
                    include 'vehicles.php';
                    break;
                case 'contact_queries':
                    include 'contact_queries.php';
                    break;
                case 'home':
                default:
                    include 'dashboard.php';
                    break;
            }
            ?>
        </main>
    </div>
</body>
</html>