<?php
include "config.php";

$error = "";
$success = "";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_GET["id"];

$student_sql = "SELECT * FROM students WHERE id = $id";
$student_result = mysqli_query($conn, $student_sql);

if (mysqli_num_rows($student_result) == 0) {
    header("Location: index.php");
    exit();
}

$student = mysqli_fetch_assoc($student_result);

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $course = $_POST["course"];
    $address = $_POST["address"];

    if ($name == "" || $email == "" || $phone == "" || $course == "" || $address == "") {
        $error = "All fields are required.";
    } else {
        $update_sql = "UPDATE students SET 
                        name = '$name',
                        email = '$email',
                        phone = '$phone',
                        course = '$course',
                        address = '$address'
                       WHERE id = $id";

        if (mysqli_query($conn, $update_sql)) {
            $success = "Student updated successfully.";

            $student_sql = "SELECT * FROM students WHERE id = $id";
            $student_result = mysqli_query($conn, $student_sql);
            $student = mysqli_fetch_assoc($student_result);
        } else {
            $error = "Something went wrong: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>

    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

    <div class="container small-container">

        <div class="header">
            <h1>Edit Student</h1>
            <p>Update student information</p>
        </div>

        <div class="form-box">

            <?php if ($error != "") { ?>
                <p class="error-message"><?php echo $error; ?></p>
            <?php } ?>

            <?php if ($success != "") { ?>
                <p class="success-message"><?php echo $success; ?></p>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Student Name</label>
                    <input
                        type="text"
                        name="name"
                        value="<?php echo $student['name']; ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo $student['email']; ?>">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input
                        type="text"
                        name="phone"
                        value="<?php echo $student['phone']; ?>">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input
                        type="text"
                        name="course"
                        value="<?php echo $student['course']; ?>">
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address"><?php echo $student['address']; ?></textarea>
                </div>

                <button type="submit" name="update" class="submit-btn">Update Student</button>

                <a href="index.php" class="back-btn">Back to Home</a>
            </form>

        </div>

    </div>

</body>

</html>