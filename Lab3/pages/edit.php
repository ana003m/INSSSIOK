<?php
include '../database/db_connection.php';
session_start();
require '../jwt_helper.php';

if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {
    header("Location: ../pages/auth/login.php?error=Nemate pristap.");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = connectDatabase();

    $stmt = $db->prepare("SELECT * FROM events WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $expense = $result->fetchArray(SQLITE3_ASSOC);

    $db->close();
} else {
    die("Invalid event ID.");
}
?>

    <h1>Update Event</h1>

<?php if ($expense): ?>
    <form action="../handlers/edit_handler.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($expense['id']); ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($expense['name']); ?>" required>
        <br>
        <label for="location">Location:</label>
        <input type="text" name="location" id="location" value="<?php echo htmlspecialchars($expense['location']); ?>" required>
        <br>
        <label for="date">Date:</label>
        <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($expense['date']); ?>" required>
        <br>
        <label for="type">Event type</label>
        <select name="type" id="type">
            <option <?php echo htmlspecialchars($expense['type']) === 'public' ? 'selected=true' : ''; ?> value="public">public</option>
            <option <?php echo htmlspecialchars($expense['type']) === 'private' ? 'selected=true' : ''; ?> value="private">private</option>
        </select>
        <br/>
        <button type="submit">Update Event</button>
    </form>
<?php else: ?>
    <p>Event not found.</p>
<?php endif; ?>