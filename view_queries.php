<?php
session_start();

// Protect the page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login_view.php");
    exit;
}

// Optional: Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login_view.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "employee_queries");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM queries ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submitted Queries</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }

        h2 {
            text-align: center;
            color: #333;
            padding: 20px 0;
        }

        .top-bar {
            width: 95%;
            margin: 10px auto;
            display: flex;
            justify-content: flex-end;
        }

        .logout-btn {
            padding: 8px 14px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .delete-btn {
            padding: 6px 12px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }

        .delete-btn:hover {
            background: #c82333;
        }

        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }

            .delete-btn, .logout-btn {
                padding: 4px 8px;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <a class="logout-btn" href="view_queries.php?logout=true">Logout</a>
</div>

<h2>Submitted Employee Queries</h2>

<table>
    <tr>
        <th>S. No.</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Query</th>
        <th>Submitted At</th>
        <th>Action</th>
    </tr>

    <?php 
    $sn = 1; // Serial number starts from 1
    while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $sn++ ?></td>
        <td><?= htmlspecialchars($row["name"]) ?></td>
        <td><?= htmlspecialchars($row["email"]) ?></td>
        <td><?= htmlspecialchars($row["department"]) ?></td>
        <td><?= nl2br(htmlspecialchars($row["query"])) ?></td>
        <td><?= $row["submitted_at"] ?></td>
        <td>
            <a class="delete-btn" 
               href="delete.php?id=<?= $row['id'] ?>" 
               onclick="return confirm('Are you sure you want to delete this entry?');">
               Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php $conn->close(); ?>

</body>
</html>
