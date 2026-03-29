<?php
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    if (empty($name) || empty($email) || empty($course)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        $conn->query("INSERT INTO students (name, email, course)
                      VALUES ('$name', '$email', '$course')");
        header("Location: index.php");
    }
}
?>

<h2>Add Student</h2>

<p style="color:red;"><?php echo $error; ?></p>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Course: <input type="text" name="course"><br><br>
    <button type="submit">Save</button>
</form>