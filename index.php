<?php
include 'db_connect.php';

$result = $conn->query("SELECT * FROM events ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head><title>Event List</title></head>
<body>
<h2>Event List</h2>
<a href="add_event.php">Add New Event</a><br><br>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Date</th>
    <th>Status</th>
    <th>Poster</th>
    <th>Actions</th>
</tr>
<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['description']}</td>
            <td>{$row['date']}</td>
            <td>{$row['status']}</td>
            <td>".($row['poster'] ? "<img src='{$row['poster']}' width='50'>" : "")."</td>
            <td>
                <a href='edit_event.php?id={$row['id']}'>Edit</a> | 
                <a href='delete_event.php?id={$row['id']}'>Delete</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No events found</td></tr>";
}
?>
</table>
</body>
</html>
