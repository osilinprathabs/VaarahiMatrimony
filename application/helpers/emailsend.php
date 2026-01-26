<?php
$servername = "localhost";
$username = "dakshinakamma_mat";

$password = "dakshinakamma_mat";

// Database Connection Code
$conn = new mysqli($servername, $username, $password, "dakshinakamma_matrimony");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); // in case of error
}

// Verify if the database exists
if (!$conn->select_db("dakshinakamma_matrimony")) {
    die("Database does not exist: " . $conn->error);
}

$sql = "SELECT a.emailid, a.password FROM free_user a ORDER BY a.id DESC";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fromEmail = "sivaraj201199@gmail.com";
            $toEmail = $row['emailid'];

            $subject = 'Matrimony'; // subject
            $from = "From:" . $fromEmail;
            $to = $row['emailid'];

            $headers = "From: " . strip_tags($fromEmail) . "\r\n";
            //$headers .= "CC: susan@example.com\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

            // output data of each row
            $message = '<html>
                <head>
                    <title>Welcome to matrimony</title>
                </head>
                <body>
                    <h1>Thanks for joining with us!</h1>
                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;">
                        <tr>
                            <th>Name:</th><td>CodexWorld</td>
                        </tr>
                        <tr style="background-color: #e0e0e0;">
                            <th>Email:</th><td>contact@codexworld.com</td>
                        </tr>
                        <tr>
                            <th>Website:</th><td><a href="http://www.codexworld.com">www.codexworld.com</a></td>
                        </tr>
                    </table>
                </body>
            </html>';
          
            if (mail($to, $subject, $message, $headers)) {
                echo 'Email sent successfully to ' . $to . '<br>';
            } else {
                
                echo 'Unable to send email to ' . $to . '<br>';
            }
        }
    } else {
        echo "No email addresses found.";
    }
} else {
    echo "Query failed: " . $conn->error;
}

$conn->close();
?>
