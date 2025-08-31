<?php
// show error for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// include database config
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Book Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>📚 Library Book Manager</h2>

    <!-- Search form -->
    <form method="GET" style="margin-bottom:15px;">
        <input type="text" name="search" placeholder="Search by title">
        <button type="submit">Search</button>
        <a href="add.php">➕ Add New Book</a>
    </form>

    <!-- Book Table -->
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Year</th>
            <th>Action</th>
        </tr>
        <?php
        // Search filter
        $search = $_GET['search'] ?? '';
        $sql = "SELECT * FROM books WHERE title LIKE '%$search%' ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['author']}</td>
                        <td>{$row['genre']}</td>
                        <td>{$row['year']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}'>✏ Edit</a> | 
                            <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Delete this book?');\">🗑 Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No books found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

