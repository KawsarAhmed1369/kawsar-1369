<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add New Book</h2>
    <form method="POST">
        Title: <input type="text" name="title" required><br><br>
        Author: <input type="text" name="author" required><br><br>
        Genre: <input type="text" name="genre" required><br><br>
        Year: <input type="number" name="year" required><br><br>
        <button type="submit" name="submit">Add</button>
    </form>
    <a href="index.php">⬅ Back</a>

    <?php
    if (isset($_POST['submit'])) {
        $title  = $_POST['title'];
        $author = $_POST['author'];
        $genre  = $_POST['genre'];
        $year   = $_POST['year'];

        $sql = "INSERT INTO books (title, author, genre, year) VALUES ('$title', '$author', '$genre', '$year')";
        if ($conn->query($sql)) {
            header("Location: index.php");
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>
</body>
</html>
