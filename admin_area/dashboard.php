<?php
include("../connect.php");

// total books
$books = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM books"));


$users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="adminpage.css">

    <!-- font awsome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- sidebar -->
    <aside class="sidebar">
        <h2>Book Studio</h2>
        <a class="active">Dashboard</a>
        <a href="add_book.php">Add Book</a>
        <a href="show_book.php">Books</a>
    </aside>

    <!-- main -->
    <div class="main">

        <header class="topbar">
            <h1>Admin Dashboard</h1>
        </header>

        <!-- cards -->
        <section class="cards">
            <div class="card">
                <h3>Total Books</h3>
                <p><?php echo $books ?></p>
            </div>

            <div class="card">
                <h3>Users</h3>
                <p><?php echo $users ?></p>
            </div>
        </section>

    </div>

</body>

</html>