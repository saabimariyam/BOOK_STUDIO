<?php
include "../connect.php";

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="adminpage.css">
</head>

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
            <h1>Edit Book</h1>

            <form class="card" method="POST" enctype="multipart/form-data">

                <input type="text" name="title"
                    value="<?php echo $data['title']; ?>" required><br><br>

                <input type="text" name="author"
                    value="<?php echo $data['author']; ?>" required><br><br>


                <p>Current Image:</p>
                <img src="../admin_area/uploads/<?php echo $data['image']; ?>" width="120"><br><br>

                <input type="file" name="image"><br><br>

                <button class="btn" name="update">Update Book</button>

            </form>

            <?php
            if (isset($_POST['update'])) {

                $title = $_POST['title'];
                $author = $_POST['author'];

                if ($_FILES['image']['name'] != "") {

                    $img = $_FILES['image']['name'];
                    $tmp = $_FILES['image']['tmp_name'];
                    move_uploaded_file($tmp, "../admin_area/uploads/" . $img);

                    mysqli_query($conn, "
            UPDATE books SET
            title='$title',
            author='$author',
            image='$img'
            WHERE id=$id
        ");
                } else {

                    mysqli_query($conn, "
            UPDATE books SET
            title='$title',
            author='$author'
            WHERE id=$id
        ");
                }

                echo "<script>window.location='show_book.php'</script>";
            }
            ?>


        </main>

    </div>

</body>

</html>