<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

// Check Student ID
if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$id = intval($_GET['id']);

// Get Student Photo
$sql = "SELECT photo FROM students WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    // Delete Photo
    if (!empty($row['photo'])) {

        $photoPath = "../uploads/" . $row['photo'];

        if (file_exists($photoPath)) {
            unlink($photoPath);
        }

    }

    // Delete Student
    $delete = "DELETE FROM students WHERE id='$id'";

    if (mysqli_query($conn, $delete)) {

        echo "<script>

        alert('Student Deleted Successfully');

        window.location='students.php';

        </script>";

    } else {

        echo "<script>

        alert('Unable to Delete Student');

        window.location='students.php';

        </script>";

    }

} else {

    echo "<script>

    alert('Student Not Found');

    window.location='students.php';

    </script>";

}

mysqli_close($conn);
?>