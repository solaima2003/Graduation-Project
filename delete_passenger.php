

<?php
if (isset($_GET['id'])) {
    include('connection.php');

    $id = $_GET['id'];
    $query = "DELETE FROM passengers WHERE id = ?";
    $stmt = $conn->prepare($query);

    if (!$stmt->execute([$id])) {
        die('Error while deleting the record.');
    } else {
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Success</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: linear-gradient(135deg, #1f293a, #2c4766);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }
                .message-box {
                    background: #1a1a1a;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.5);
                    flex: 1;
                    max-width: 500px;
                    text-align: center;
                    transition: transform 0.3s ease;
                }
                .message-box h1 {
                    color: #0ef;
                    margin-bottom: 10px;
                }
                .message-box p {
                    color: white;
                }
            </style>
        </head>
        <body>
            <div class="message-box">
                <h1>Successfully Deleted</h1>
                <p>The record has been removed from the database.</p>
            </div>
        </body>
        </html>';
    }
}
?>