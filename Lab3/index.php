<?php
include './database/db_connection.php';
session_start();
require './jwt_helper.php';

//if(!isset($_SESSION['user'])){
//    $_SESSION['error_message']="Немате пристап";
//    header("Location: ../pages/auth/login.php");
//    exit();
//}


if (!isset($_SESSION['jwt']) || !decodeJWT($_SESSION['jwt'])) {

    header("Location: ../pages/auth/login.php?error=Nemate pristap.");
    exit;
}


$db = connectDatabase();

$query = "SELECT * FROM events";
$result = $db->query($query);

if (!$result) {
    die("Error fetching events: " . $db->lastErrorMsg());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Tasks</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
<div>
    <h1>Events List</h1>
     <div style="display: flex; align-items: center; justify-content: space-between; margin: 20px; font-size: 18px">

    <a href="pages/create.php">
        Add Event
    </a>
    <a href="handlers/auth/logout_handler.php">
         Log Out
    </a>
     </div>
</div>
<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Location</th>
        <th>Date</th>
        <th>Type</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($result): ?>
        <?php while ($event = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($event['id']); ?></td>
                <td><?php echo htmlspecialchars($event['name']); ?></td>
                <td><?php echo htmlspecialchars($event['location']); ?></td>
                <td><?php echo htmlspecialchars($event['date']); ?></td>
                <td><?php echo htmlspecialchars($event['type']); ?></td>
                <td>
                        <form action="handlers/delete_handler.php" method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                            <button type="submit">Delete</button>
                        </form>
                    <form action="pages/edit.php" method="get" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No event found.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
