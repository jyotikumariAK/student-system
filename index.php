<?php
include "config.php";

$search = "";

if (isset($_GET["search"])) {
    $search = $_GET["search"];

    $sql = "SELECT * FROM students 
            WHERE name LIKE '%$search%' 
            OR email LIKE '%$search%' 
            OR phone LIKE '%$search%' 
            OR course LIKE '%$search%' 
            ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM students ORDER BY id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>

    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Student Registration System</h1>
            <p>PHP + MySQL beginner CRUD project</p>
        </div>

        <div class="top-bar">
            <form method="GET" class="search-form">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by name, email, phone or course"
                    value="<?php echo $search; ?>">
                <button type="submit">Search</button>
                <a href="index.php" class="reset-btn">Reset</a>
            </form>

            <a href="add.php" class="add-btn">+ Add Student</a>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Address</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo $row["name"]; ?></td>
                                <td><?php echo $row["email"]; ?></td>
                                <td><?php echo $row["phone"]; ?></td>
                                <td><?php echo $row["course"]; ?></td>
                                <td><?php echo $row["address"]; ?></td>
                                <td><?php echo $row["created_at"]; ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>

                                    <a
                                        href="delete.php?id=<?php echo $row['id']; ?>"
                                        class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this student?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>

                        <?php
                        }
                    } else {
                        ?>

                        <tr>
                            <td colspan="8" class="no-data">No students found</td>
                        </tr>

                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>