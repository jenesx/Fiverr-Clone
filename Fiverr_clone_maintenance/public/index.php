<?php
session_start();

if (!isset($_SESSION['client_id'])) {
    $_SESSION['client_id'] = 1; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fiverr Clone Homepage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #898AC4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #FFF2E0;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 { color: #000000ff; }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
        a {
            display: inline-block;
            padding: 10px 15px;
            background: #A2AADB;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover { background: #C0C9EE; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Fiverr Clone</h1>
        <p>Select a page:</p>
        <ul>
            <li><a href="proposals.php">View Proposals</a></li>
            <li><a href="my_offers.php">My Submitted Offers</a></li>
            <li><a href="received_offers.php">Freelancer Offers</a></li>
        </ul>
    </div>
</body>
</html>
