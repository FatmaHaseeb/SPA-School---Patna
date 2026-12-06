<?php

// ==================================================
// DATABASE CONNECTION
// ==================================================

$host = "localhost";
$username = "root";
$password = "";
$database = "school_db";
$port     = 3306;

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);


// Check database connection

if ($conn->connect_error) {

    die(
        "Database connection failed: "
        . $conn->connect_error
    );

}


// ==================================================
// ADD / SUBMIT ANNOUNCEMENT
// ==================================================

if (isset($_POST['submit'])) {

    // Get form data

    $title = trim(
        $_POST['title'] ?? ''
    );

    $announcement = trim(
        $_POST['announcement'] ?? ''
    );


    // Validate form

    if (
        empty($title) ||
        empty($announcement)
    ) {

        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Error</title>

            <style>

                body {
                    font-family: Arial;
                    background: #f3f4f6;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                }

                .message {
                    background: white;
                    padding: 30px;
                    border-radius: 10px;
                    text-align: center;
                    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                }

                h2 {
                    color: #dc2626;
                }

                a {
                    display: inline-block;
                    margin-top: 15px;
                    padding: 10px 20px;
                    background: #2563eb;
                    color: white;
                    text-decoration: none;
                    border-radius: 5px;
                }

            </style>

        </head>

        <body>

            <div class='message'>

                <h2>
                    ❌ Please fill all fields.
                </h2>

                <a href='updateinfo.html'>
                    Go Back
                </a>

            </div>

        </body>
        </html>
        ";

        exit;
    }


    // Prepare INSERT query

    $stmt = $conn->prepare(
        "INSERT INTO announcements
        (title, announcement)
        VALUES (?, ?)"
    );


    if (!$stmt) {

        die(
            "Prepare failed: "
            . $conn->error
        );

    }


    // Bind values

    $stmt->bind_param(
        "ss",
        $title,
        $announcement
    );


    // Execute INSERT

    if ($stmt->execute()) {

        // Successful submission

        echo "
        <!DOCTYPE html>
        <html>
        <head>

            <meta charset='UTF-8'>

            <meta name='viewport'
                  content='width=device-width, initial-scale=1.0'>

            <title>Information Submitted</title>

            <style>

                body {
                    font-family: Arial, sans-serif;
                    background: #f3f4f6;

                    display: flex;
                    justify-content: center;
                    align-items: center;

                    height: 100vh;
                    margin: 0;
                }

                .success-box {
                    background: white;

                    padding: 40px;

                    border-radius: 12px;

                    text-align: center;

                    box-shadow:
                        0 5px 25px
                        rgba(0,0,0,0.12);

                    max-width: 500px;
                }

                .success-box h1 {
                    color: #16a34a;
                    margin-bottom: 15px;
                }

                .success-box p {
                    color: #555;
                    font-size: 16px;
                }

                .btn {
                    display: inline-block;

                    margin-top: 20px;

                    padding: 12px 20px;

                    background: #2563eb;

                    color: white;

                    text-decoration: none;

                    border-radius: 6px;
                }

                .btn:hover {
                    background: #1d4ed8;
                }

            </style>

        </head>

        <body>

            <div class='success-box'>

                <h1>
                    ✅ Information Submitted Successfully!
                </h1>

                <p>
                    Your announcement has been saved
                    successfully.
                </p>

                <a
                    href='announcements.php'
                    class='btn'>

                    View Announcements

                </a>

            </div>

        </body>

        </html>
        ";

    } else {

        echo "
        <h2>
            Error submitting announcement:
        </h2>";

        echo htmlspecialchars(
            $stmt->error
        );

    }


    $stmt->close();

}


// ==================================================
// UPDATE ANNOUNCEMENT
// ==================================================

if (isset($_POST['update'])) {

    $id = intval(
        $_POST['id'] ?? 0
    );

    $title = trim(
        $_POST['title'] ?? ''
    );

    $announcement = trim(
        $_POST['announcement'] ?? ''
    );


    // Validate

    if (
        $id <= 0 ||
        empty($title) ||
        empty($announcement)
    ) {

        echo "<script>

                alert(
                    'Please select an announcement and fill all fields.'
                );

                window.history.back();

              </script>";

        exit;
    }


    // Prepare UPDATE

    $stmt = $conn->prepare(
        "UPDATE announcements
         SET title = ?, announcement = ?
         WHERE id = ?"
    );


    if (!$stmt) {

        die(
            "Prepare failed: "
            . $conn->error
        );

    }


    $stmt->bind_param(
        "ssi",
        $title,
        $announcement,
        $id
    );


    // Execute UPDATE

    if ($stmt->execute()) {

        echo "<script>

                alert(
                    'Information updated successfully!'
                );

                window.location.href =
                    'announcements.php';

              </script>";

    } else {

        echo "Error: "
            . htmlspecialchars(
                $stmt->error
            );
    }


    $stmt->close();

}


// ==================================================
// DELETE ANNOUNCEMENT
// ==================================================

if (isset($_POST['delete'])) {

    $id = intval(
        $_POST['id'] ?? 0
    );


    if ($id <= 0) {

        echo "<script>

                alert(
                    'Please select an announcement first.'
                );

                window.history.back();

              </script>";

        exit;
    }


    // Prepare DELETE

    $stmt = $conn->prepare(
        "DELETE FROM announcements
         WHERE id = ?"
    );


    if (!$stmt) {

        die(
            "Prepare failed: "
            . $conn->error
        );

    }


    $stmt->bind_param(
        "i",
        $id
    );


    // Execute DELETE

    if ($stmt->execute()) {

        echo "<script>

                alert(
                    'Information deleted successfully!'
                );

                window.location.href =
                    'announcements.php';

              </script>";

    } else {

        echo "Error: "
            . htmlspecialchars(
                $stmt->error
            );
    }


    $stmt->close();

}


// ==================================================
// CLOSE DATABASE
// ==================================================

$conn->close();

?>
