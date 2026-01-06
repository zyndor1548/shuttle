<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$db = new SQLite3('../assets/db/database.sqlite');

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $queryId = $_POST['query_id'];
    if (isset($_POST['delete'])) {
        $stmt = $db->prepare('DELETE FROM contact_queries WHERE id = :id');
        $stmt->bindValue(':id', $queryId, SQLITE3_INTEGER);
        $stmt->execute();
    } elseif (isset($_POST['done'])) {
        $stmt = $db->prepare('UPDATE contact_queries SET check_status = "done" WHERE id = :id');
        $stmt->bindValue(':id', $queryId, SQLITE3_INTEGER);
        $stmt->execute();
    } elseif (isset($_POST['discard'])) {
        $stmt = $db->prepare('UPDATE contact_queries SET check_status = "discarded" WHERE id = :id');
        $stmt->bindValue(':id', $queryId, SQLITE3_INTEGER);
        $stmt->execute();
    } elseif (isset($_POST['respond'])) {
        $stmt = $db->prepare('SELECT email FROM contact_queries WHERE id = :id');
        $stmt->bindValue(':id', $queryId, SQLITE3_INTEGER);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $email = $row['email'];
        $subject = urlencode('Response to Your Query');
        echo "<script>
        window.open('https://mail.google.com/mail/u/0/?to={$email}&su={$subject}&tf=cm', '_blank');
        </script>";
        $stmt = $db->prepare('UPDATE contact_queries SET check_status = "done" WHERE id = :id');
        $stmt->bindValue(':id', $queryId, SQLITE3_INTEGER);
        $stmt->execute();
    }
}

$unchecked = $db->query('SELECT * FROM contact_queries WHERE check_status = "unchecked" ORDER BY created_at DESC');
$done = $db->query('SELECT * FROM contact_queries WHERE check_status = "done" ORDER BY created_at DESC');
$discarded = $db->query('SELECT * FROM contact_queries WHERE check_status = "discarded" ORDER BY created_at DESC');
?>

<h2>User Queries</h2>

<h3>Unchecked Queries</h3>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $unchecked->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['content']); ?></td>
                <td>
                    <form method="post" action="" style="display:inline;">
                        <input type="hidden" name="query_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <?php if (!empty($row['email'])): ?>
                            <button type="submit" name="respond">Reply</button>
                            <button type="submit" name="discard">Discard</button>
                            <button type="submit" name="done">Done</button>
                        <?php else: ?>
                            <button type="submit" name="discard">Discard</button>
                            <button type="submit" name="done">Done</button>
                        <?php endif; ?>
                        <button type="submit" name="delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h3>Done Queries</h3>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $done->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['content']); ?></td>
                <td>
                    <form method="post" action="" style="display:inline;">
                        <input type="hidden" name="query_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <button type="submit" name="delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h3>Discarded Queries</h3>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $discarded->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['content']); ?></td>
                <td>
                    <form method="post" action="" style="display:inline;">
                        <input type="hidden" name="query_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <button type="submit" name="delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>