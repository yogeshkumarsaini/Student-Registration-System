<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $conn->query("UPDATE students SET 
        name='$name', email='$email', course='$course' 
        WHERE id=$id");

    header("Location: index.php");
}
?>

<h2>Edit Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $data['name']; ?>"><br><br>
    Email: <input type="text" name="email" value="<?php echo $data['email']; ?>"><br><br>
    Course: <input type="text" name="course" value="<?php echo $data['course']; ?>"><br><br>
    <button type="submit">Update</button>
</form>