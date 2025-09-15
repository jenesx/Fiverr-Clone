<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (isset($_POST['client_name']) && !empty($_POST['client_name'])) {
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);

    $query = "INSERT INTO clients (client_name) VALUES ('$client_name')";
    if (mysqli_query($conn, $query)) {
        $client_id = mysqli_insert_id($conn);
    } else {
        die("Error creating client: " . mysqli_error($conn));
    }

    $_SESSION['user_type'] = 'client';
    $_SESSION['user_id'] = $client_id;
    header("Location: proposals.php");
    exit;
}

if (isset($_POST['client_id']) && !empty($_POST['client_id'])) {
    $client_id = intval($_POST['client_id']);

    $check = mysqli_query($conn, "SELECT * FROM clients WHERE client_id = $client_id");
    if (mysqli_num_rows($check) === 0) {
        die("❌ No client found with ID $client_id. Please create a new client instead.");
    }

    $_SESSION['user_type'] = 'client';
    $_SESSION['user_id'] = $client_id;
    header("Location: proposals.php");
    exit;
}

if (isset($_POST['freelancer_id']) && !empty($_POST['freelancer_id'])) {
    $freelancer_id = intval($_POST['freelancer_id']);
    $check = mysqli_query($conn, "SELECT * FROM freelancers WHERE freelancer_id = $freelancer_id");
    if (mysqli_num_rows($check) === 0) {
        die("❌ No freelancer found with ID $freelancer_id.");
    }

    $_SESSION['user_type'] = 'freelancer';
    $_SESSION['user_id'] = $freelancer_id;
    header("Location: received_offers.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <h2>Simulated Login</h2>

    <form method="POST" action="">
        <div>
            <label>Login as Existing Client (enter client_id):</label>
            <input type="number" name="client_id">
        </div>
        <div>
            <label>Or Create New Client (enter name):</label>
            <input type="text" name="client_name">
        </div>
        <div>
            <label>Login as Freelancer (enter freelancer_id):</label>
            <input type="number" name="freelancer_id">
        </div>
        <button type="submit">Login</button>
    </form>
</body>
</html>
