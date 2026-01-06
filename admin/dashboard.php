<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$db = new SQLite3('../assets/db/database.sqlite');

if (!$db) {
    die("Database connection failed: " . $db->lastErrorMsg());
}

$services = $db->query('SELECT * FROM services');
$vehicles = $db->query('SELECT * FROM vehicles');
$queries = $db->query('SELECT * FROM contact_queries WHERE check_status = "unchecked" ORDER BY created_at DESC');
$text = $db->query('SELECT * FROM settings');
$textRow = $text->fetchArray(SQLITE3_ASSOC);
?>

<section>
    <h3>main text</h3>
    <ul>
        <li><?php echo htmlspecialchars($textRow['main_text']); ?></li>
    </ul>
    <h3>Services</h3>
    <ul>
        <?php while ($service = $services->fetchArray(SQLITE3_ASSOC)): ?>
            <li><?php echo htmlspecialchars($service['name']); ?>&nbsp;&nbsp;&nbsp;: <?php echo htmlspecialchars($service['content']); ?></li>
        <?php endwhile; ?>
    </ul>
    <h3>Vehicles</h3>
    <ul>
        <?php while ($vehicle = $vehicles->fetchArray(SQLITE3_ASSOC)): ?>
            <li><?php echo htmlspecialchars($vehicle['name']); ?>&nbsp;&nbsp;&nbsp;: <?php echo htmlspecialchars($vehicle['description']); ?></li>
        <?php endwhile; ?>
    </ul>
    <h3>User Queries</h3>
    <ol>
        <?php while ($query = $queries->fetchArray(SQLITE3_ASSOC)): ?>
            <li><?php echo htmlspecialchars($query['name']); ?>&nbsp;&nbsp;&nbsp;:  <?php echo htmlspecialchars($query['content']); ?></li>
        <?php endwhile; ?>
    </ol>
</section>