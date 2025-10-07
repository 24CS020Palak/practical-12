<?php
include 'db_connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $res = $conn->query("SELECT * FROM events WHERE id=$id");
    $event = $res->fetch_assoc();
}

if(isset($_POST['submit'])){
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $date = $_POST['date'];
    $status = $_POST['status'];

    $poster = $event['poster'];
    if(isset($_FILES['poster']) && $_FILES['poster']['name'] != ''){
        $poster = 'upload/'.basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], $poster);
    }

    $sql = "UPDATE events SET title='$title', description='$description', date='$date', status='$status', poster='$poster' WHERE id=$id";

    if($conn->query($sql) === TRUE){
        header("Location: index.php");
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Event</title></head>
<body>
<h2>Edit Event</h2>
<form method="POST" enctype="multipart/form-data">
    Title: <input type="text" name="title" value="<?php echo $event['title']; ?>" required><br><br>
    Description: <textarea name="description"><?php echo $event['description']; ?></textarea><br><br>
    Date: <input type="date" name="date" value="<?php echo $event['date']; ?>" required><br><br>
    Status: 
    <select name="status">
        <option value="open" <?php if($event['status']=='open') echo 'selected'; ?>>Open</option>
        <option value="closed" <?php if($event['status']=='closed') echo 'selected'; ?>>Closed</option>
    </select><br><br>
    Poster: <input type="file" name="poster"><br><br>
    <button type="submit" name="submit">Update Event</button>
</form>
</body>
</html>
