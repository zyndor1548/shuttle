<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$db = new SQLite3('../assets/db/database.sqlite');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_service'])) {
        $name = $_POST['service_name'];
        $content = $_POST['service_content'];
        $stmt = $db->prepare('INSERT INTO services (name, content) VALUES (:name, :content)');
        $stmt->bindValue(':name', $name, SQLITE3_TEXT);
        $stmt->bindValue(':content', $content, SQLITE3_TEXT);
        $stmt->execute();
    }

    if (isset($_POST['edit_service'])) {
        $id = $_POST['service_id'];
        $name = $_POST['service_name'];
        $content = $_POST['service_content'];
        $stmt = $db->prepare('UPDATE services SET name = :name, content = :content WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->bindValue(':name', $name, SQLITE3_TEXT);
        $stmt->bindValue(':content', $content, SQLITE3_TEXT);
        $stmt->execute();
    }

    if (isset($_POST['delete_service'])) {
        $id = $_POST['service_id'];
        $stmt = $db->prepare('DELETE FROM services WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();
    }
}

$services = $db->query('SELECT * FROM services');
?>
<h2>Manage Services</h2>
<form method="POST">
    <input type="text" name="service_name" placeholder="Service Name" required>
    <textarea name="service_content" placeholder="Service Content" required></textarea>
    <button type="submit" name="add_service">Add Service</button>
</form>
<h3>Existing Services</h3>
<ul>
    <?php while ($service = $services->fetchArray(SQLITE3_ASSOC)): ?>
        <li>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                <input type="text" name="service_name" value="<?php echo $service['name']; ?>" required>
                <textarea name="service_content" required><?php echo $service['content']; ?></textarea>
                <button type="submit" name="edit_service">Edit</button>
                <button type="submit" name="delete_service">Delete</button>
            </form>
        </li>
    <?php endwhile; ?>
</ul>
