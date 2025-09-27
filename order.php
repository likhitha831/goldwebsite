<?php
$servername = "localhost"; // Your server name
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "project"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['retrieve'])) {
        // Handle retrieval
        $retrievePhone = $_POST['retrievePhone'];
        $stmt = $conn->prepare("SELECT * FROM customers WHERE phone = ?");
        $stmt->bind_param("s", $retrievePhone);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $record = $result->fetch_assoc();
        } else {
            echo "<script>alert('No record found for this phone number.');</script>";
        }
        $stmt->close();
    } else {
        // Insert new registration
        $cname = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $schemeid = $_POST['model'];
        $Date = $_POST['date'];
        $amount = $Date * 7500; // Base calculation
            if (in_array($schemeid, ['r2', 'c3', 'w3'])) {
                $amount += 100000;
            } elseif (in_array($schemeid, ['s1', 's2', 's3', 's4', 's5', 's6'])) {
                $amount = $Date * 700 + 300;
            }
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO customers (cname, email, phone, model, weight) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $cname, $email, $phone, $schemeid, $Date);
        if ($stmt->execute()) {
            echo "<script>alert('ORDER CONFORMED ; total cost : $amount');</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>order</title>
    <style>
        body {
            background-image: url('https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvam9iNTQ2LWt1bC0wMi5qcGc.jpg');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }
        input[type="text"], input[type="date"] {
            width: 250px;
            height: 30px;
            font-size: large;
            margin-bottom: 15px;
        }
        input[type="submit"], input[type="button"] {
            background-color: goldenrod;
            height: 50px;
            width: 250px;
            font-size: larger;
            cursor: pointer;
        }
        #result {
            margin-top: 20px;
            font-size: 24px;
        }
        table {
            margin-top: 20px;
            border-collapse: collapse;
            width: 80%;
            max-width: 600px;
            margin: 0 auto;
        }
        th, td {
            border: 1px solid crimson;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: goldenrod;
        }
    </style>
    </head>
<body>
    <h1 align="center" style="color: crimson;">Order Form</h1>
    <form align="center" method="POST">
        <label for="name" style="font-size: large;">Customer Name:</label>
        <input type="text" name="name" id="name" placeholder="Enter your name" required><br>
        <label for="email" style="font-size: large;">Email ID:</label>
        <input type="text" name="email" id="email" placeholder="Enter your mail id" required><br>
        <label for="phone" style="font-size: large;">Phone Number:</label>
        <input type="text" name="phone" id="phone" placeholder="Enter phone number" required><br>
        <label for="model" style="font-size: large;">model ID:</label>
        <input type="text" name="model" id="model" placeholder="Enter model number" required><br>
        <label for="date" style="font-size: large;">weight:</label>
        <input type="text" name="date" id="date" placeholder="Enter weight as you want" required><br>
        <input type="submit" value="Submit">
    </form>
    <h2 align="center" style="color: crimson;">retrive order</h2>
    <div align="center">
        <form method="POST">
            <label for="retrievePhone" style="font-size: large;">Enter Phone Number:</label>
            <input type="text" name="retrievePhone" id="retrievePhone" placeholder="Enter phone number" required>
            <input type="submit" name="retrieve" value="Retrieve">
        </form>
    </div>
    <div id="result" align="center" style="color: black;">
        <?php if (isset($record)): ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>model number</th>
                    <th>weight</th>
                </tr>
                <tr>
                    <td><?= htmlspecialchars($record['cname']) ?></td>
                    <td><?= htmlspecialchars($record['email']) ?></td>
                    <td><?= htmlspecialchars($record['phone']) ?></td>
                    <td><?= htmlspecialchars($record['model']) ?></td>
                    <td><?= htmlspecialchars($record['weight']) ?></td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>