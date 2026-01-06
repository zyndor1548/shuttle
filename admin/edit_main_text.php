<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$db = new SQLite3('../assets/db/database.sqlite');

/* ---- Handle Updates ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update main text
    if (isset($_POST['update_main_text'])) {
        $mainText = $_POST['main_text'];
        $stmt = $db->prepare('UPDATE settings SET main_text = :main_text WHERE id = 1');
        $stmt->bindValue(':main_text', $mainText, SQLITE3_TEXT);
        $stmt->execute();
    }

    // Add social media
    if (isset($_POST['add_social'])) {
        $name = $_POST['social_name'];
        $link = $_POST['social_link'];
        $stmt = $db->prepare('INSERT INTO social_links (name, link) VALUES (:name, :link)');
        $stmt->bindValue(':name', $name, SQLITE3_TEXT);
        $stmt->bindValue(':link', $link, SQLITE3_TEXT);
        $stmt->execute();
    }

    // Edit social media
    if (isset($_POST['edit_social'])) {
        $id = $_POST['social_id'];
        $name = $_POST['social_name'];
        $link = $_POST['social_link'];
        $stmt = $db->prepare('UPDATE social_links SET name = :name, link = :link WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->bindValue(':name', $name, SQLITE3_TEXT);
        $stmt->bindValue(':link', $link, SQLITE3_TEXT);
        $stmt->execute();
    }

    // Delete social media
    if (isset($_POST['delete_social'])) {
        $id = $_POST['social_id'];
        $stmt = $db->prepare('DELETE FROM social_links WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();
    }
}

/* ---- Fetch Current Data ---- */
$result = $db->query('SELECT main_text FROM settings WHERE id = 1');
$row = $result->fetchArray(SQLITE3_ASSOC);
$currentMainText = $row['main_text'] ?? '';

$socials = $db->query('SELECT * FROM social_links');
?>

<h2>Manage Main Text & Social Media</h2>

<!-- Main Text -->
<form method="POST">
    <textarea name="main_text" rows="5" required><?php echo htmlspecialchars($currentMainText); ?></textarea>
    <button type="submit" name="update_main_text">Save Main Text</button>
</form>

<hr>

<!-- Add Social Media -->
<form method="POST">
    <input type="text" name="social_name" placeholder="Social Media Name (e.g. Facebook)" required>
    <input type="url" name="social_link" placeholder="Link (https://...)" required>
    <button type="submit" name="add_social">Add Social Media</button>
</form>

<h3>Social Media</h3>
<ul>
    <?php while ($social = $socials->fetchArray(SQLITE3_ASSOC)): ?>
        <li>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="social_id" value="<?php echo $social['id']; ?>">
                <input type="text" name="social_name" value="<?php echo htmlspecialchars($social['name']); ?>" required>
                <input type="url" name="social_link" value="<?php echo htmlspecialchars($social['link']); ?>" required>
                <button type="submit" name="edit_social">Edit</button>
                <button type="submit" name="delete_social">Delete</button>
            </form>
        </li>
    <?php endwhile; ?>
</ul>
