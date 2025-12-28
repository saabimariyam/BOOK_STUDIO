<?php include "../connect.php"; ?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="adminpage.css">
</head>

<body>

    <body>

        <div class="admin-wrapper">

            <!-- sidebar -->
            <aside class="sidebar">
                <h2>Book Studio</h2>

                <a href="dashboard.php">Dashboard</a>
                <a class="active">Add Book</a>
                <a href="show_book.php">Books</a>
            </aside>

            <!-- main -->
            <main class="main">
                <h1>Add Book</h1>

                <form class="card" method="POST" enctype="multipart/form-data">
                    <input type="text" name="title" placeholder="Book Title" required><br><br>
                    <input type="text" name="author" placeholder="Author Name" required><br><br>
                    <input type="file" name="image" required><br><br>
                    <button class="btn" name="add">Add Book</button>
                </form>

                <?php
                if (isset($_POST['add'])) {
                    $title = $_POST['title'];
                    $author = $_POST['author'];

                    $img = $_FILES['image']['name'];
                    $tmp = $_FILES['image']['tmp_name'];

                    move_uploaded_file($tmp, "../admin_area/uploads/" . $img);

                    mysqli_query(
                        $conn,
                        "INSERT INTO books(title,author,image) VALUES('$title','$author','$img')"
                    );

                    echo "<script>window.location='show_book.php'</script>";
                }
                ?>
            </main>

        </div>
    </body>

</html>