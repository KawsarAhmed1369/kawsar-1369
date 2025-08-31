<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Book Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>📚 Library Book Manager</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Search by title">
        <button type="submit">Search</button>
        <a href="add.php">➕ Add New Book</a>
    </form>

    <table>
        <tr>
            <th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Year</th><th>Action</th>
        </tr>
        <?php
        $search = $_GET['search'] ?? '';
        $sql = "SELECT * FROM books WHERE title LIKE '%$search%'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['genre']}</td>
                    <td>{$row['year']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}'>✏️ Edit</a> | 
                        <a href='delete.php?id={$row['id']}'>🗑 Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No books found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
