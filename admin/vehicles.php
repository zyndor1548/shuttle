<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

$db = new SQLite3('../assets/db/database.sqlite');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_vehicle'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $vehicle_count = $_POST['vehicle_count'];
        $passenger_count = $_POST['passenger_count'];
        $class_name = $_POST['class_name'];
        $image = $_FILES['image'];

        if ($image['error'] === UPLOAD_ERR_OK) {
            $targetDir = '../assets/vehicle_images/';
            $targetFile = $targetDir . basename($image['name']);
            move_uploaded_file($image['tmp_name'], $targetFile);

            $stmt = $db->prepare('INSERT INTO vehicles (name, description, image, vehicle_count, passenger_count, class_name) VALUES (:name, :description, :image, :vehicle_count, :passenger_count, :class_name)');
            $stmt->bindValue(':name', $name, SQLITE3_TEXT);
            $stmt->bindValue(':description', $description, SQLITE3_TEXT);
            $stmt->bindValue(':image', $targetFile, SQLITE3_TEXT);
            $stmt->bindValue(':vehicle_count', $vehicle_count, SQLITE3_INTEGER);
            $stmt->bindValue(':passenger_count', $passenger_count, SQLITE3_INTEGER);
            $stmt->bindValue(':class_name', $class_name, SQLITE3_TEXT);
            $stmt->execute();
        }
    }

    if (isset($_POST['edit_vehicle'])) {
        $id = $_POST['vehicle_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $vehicle_count = $_POST['vehicle_count'];
        $passenger_count = $_POST['passenger_count'];
        $class_name = $_POST['class_name'];
        $image = $_FILES['image'];

        $sql = 'UPDATE vehicles SET name = :name, description = :description, vehicle_count = :vehicle_count, passenger_count = :passenger_count, class_name = :class_name';
        if ($image['error'] === UPLOAD_ERR_OK) {
            $sql .= ', image = :image';
        }
        $sql .= ' WHERE id = :id';

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':name', $name, SQLITE3_TEXT);
        $stmt->bindValue(':description', $description, SQLITE3_TEXT);
        $stmt->bindValue(':vehicle_count', $vehicle_count, SQLITE3_INTEGER);
        $stmt->bindValue(':passenger_count', $passenger_count, SQLITE3_INTEGER);
        $stmt->bindValue(':class_name', $class_name, SQLITE3_TEXT);

        if ($image['error'] === UPLOAD_ERR_OK) {
            $targetDir = '../assets/vehicle_images/';
            $targetFile = $targetDir . basename($image['name']);
            move_uploaded_file($image['tmp_name'], $targetFile);
            $stmt->bindValue(':image', $targetFile, SQLITE3_TEXT);
        }

        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();
    }

    if (isset($_POST['delete_vehicle'])) {
        $id = $_POST['vehicle_id'];
        $stmt = $db->prepare('DELETE FROM vehicles WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->execute();
    }
}

$vehicles = $db->query('SELECT * FROM vehicles');
?>

<h1>Manage Vehicles</h1>

<!-- Add Vehicle -->
<form method="POST" enctype="multipart/form-data">
    <h2>Add Vehicle</h2>
    <input type="text" name="name" placeholder="Vehicle Name" required>
    <textarea name="description" placeholder="Vehicle Description" required></textarea>
    <input type="number" name="vehicle_count" placeholder="Number of Vehicles" required>
    <input type="number" name="passenger_count" placeholder="Passenger Capacity" required>
    <input type="text" name="class_name" placeholder="Class Name (e.g., Economy, Business)" required>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit" name="add_vehicle">Add Vehicle</button>
</form>

<!-- Existing Vehicles -->
<h2>Existing Vehicles</h2>
<ul>
    <?php while ($vehicle = $vehicles->fetchArray(SQLITE3_ASSOC)): ?>
        <li>
            <form method="POST" enctype="multipart/form-data" style="display:inline;">
                <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['id']; ?>">

                <input type="text" name="name" value="<?php echo htmlspecialchars($vehicle['name']); ?>" required>
                <textarea name="description" required><?php echo htmlspecialchars($vehicle['description']); ?></textarea>
                
                <input type="number" name="vehicle_count" value="<?php echo htmlspecialchars($vehicle['vehicle_count']); ?>" required>
                <input type="number" name="passenger_count" value="<?php echo htmlspecialchars($vehicle['passenger_count']); ?>" required>
                <input type="text" name="class_name" value="<?php echo htmlspecialchars($vehicle['class_name']); ?>" required>

                <img src="<?php echo htmlspecialchars($vehicle['image']); ?>" alt="<?php echo htmlspecialchars($vehicle['name']); ?>" width="100">
                <input type="file" name="image" accept="image/*">

                <button type="submit" name="edit_vehicle">Edit</button>
                <button type="submit" name="delete_vehicle">Delete</button>
            </form>
        </li>
    <?php endwhile; ?>
</ul>
