<?php include "../connect.php"; ?>

<!DOCTYPE html>
<html>

<head>
    <title>Books</title>
    <link rel="stylesheet" href="adminpage.css">
</head>

<body>
    <div class="admin-wrapper">

        <!-- sidebar -->
        <aside class="sidebar">
            <h2>Book Studio</h2>

            <a href="dashboard.php">Dashboard</a>
            <a href="add_book.php">Add Book</a>
            <a class="active">Books</a>
        </aside>

        <!-- main -->
        <main class="main">
            <h1>All Books</h1>

            <div class="cards">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM books");

                while ($row = mysqli_fetch_assoc($res)) {
                ?>
                    <div class="card">
                        <img src="../admin_area/uploads/<?php echo $row['image']; ?>" width="120"><br><br>
                        <strong><?php echo $row['title']; ?></strong><br>
                        <small><?php echo $row['author']; ?></small><br><br>
                        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </div>
                <?php } ?>
            </div>

        </main>
    </div>
</body>

</html>