<?php
// =============================================
// DATABASE CONNECTION
// =============================================
$host     = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

// =============================================
// GET ANNOUNCEMENTS
// =============================================
$result = $conn->query(
    "SELECT id, title, announcement, created_at
     FROM announcements
     ORDER BY id DESC"
);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Announcements</title>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 30px;
        }

        .top-buttons { margin-bottom: 20px; }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            margin-right: 5px;
        }

        .add-btn { background: #2563eb; }
        .add-btn:hover { background: #1d4ed8; }

        .show-screen-btn { background: #16a34a; }
        .show-screen-btn:hover { background: #15803d; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2563eb;
            color: #fff;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        tr:hover { background: #f8fafc; }

        .announcement-text { white-space: pre-wrap; }

        .no-data {
            text-align: center;
            color: #6b7280;
            padding: 30px;
        }

        @media (max-width: 700px) {
            body { padding: 10px; }

            .container {
                padding: 15px;
                overflow-x: auto;
            }

            table { min-width: 800px; }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>School Announcements</h1>

    <div class="top-buttons">
        <a href="updateinfo.html" class="btn add-btn">+ Add Announcement</a>
        <a href="noticeboard.php" class="btn show-screen-btn" target="_blank">Show Screen</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Sl.No.</th>
                <th>Title</th>
                <th>Announcement</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td class="announcement-text"><?= nl2br(htmlspecialchars($row['announcement'], ENT_QUOTES, 'UTF-8')) ?></td>

                    <td><?= htmlspecialchars($row['created_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="no-data">No announcements found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
<?php
$result->free();
$conn->close();
?>
