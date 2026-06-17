<?php
include "config.php";

$error = "";
$success = "";

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $course = $_POST["course"];
    $address = $_POST["address"];

    if ($name == "" || $email == "" || $phone == "" || $course == "" || $address == "") {
        $error = "All fields are required.";
    } else {
        $sql = "INSERT INTO students (name, email, phone, course, address)
                VALUES ('$name', '$email', '$phone', '$course', '$address')";

        if (mysqli_query($conn, $sql)) {
            $success = "Student added successfully.";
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
    <title>Add Student</title>

    <link rel="stylesheet" href="styles/style.css">
</head>

<body>

    <div class="container small-container">

        <div class="header">
            <h1>Add Student</h1>
            <p>Fill the form to register a new student</p>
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
                    <input type="text" name="name" placeholder="Enter student name">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter email">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="Enter phone number">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input type="text" name="course" placeholder="Enter course name">
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" placeholder="Enter address"></textarea>
                </div>

                <button type="submit" name="submit" class="submit-btn">Add Student</button>

                <a href="index.php" class="back-btn">Back to Home</a>
            </form>

        </div>

    </div>

</body>

</html>