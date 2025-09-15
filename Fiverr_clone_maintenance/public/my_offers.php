<?php

session_start();
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/Offer.php";
require_once __DIR__ . "/../models/Proposal.php";
require_once __DIR__ . "/../models/Freelancer.php";

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'client') {
    header("Location: login.php");
    exit;
}

$client_id = $_SESSION['user_id'];
$offers = Offer::getByClient($conn, $client_id);

?>
<!DOCTYPE html>
<html>
<head><title>My Offers</title></head>
<body>
    <?php include __DIR__ . "/../views/header.php"; ?>

    <h2>My Submitted Offers</h2>
    <ul>
        <?php foreach($offers as $o): ?>
            <?php 
            ?>
            <li>
                Proposal ID: <?php echo $o->proposal_id; ?> <br>
                Your offer: <?php echo htmlspecialchars($o->offer_text); ?> <br>
                Submitted at: <?php echo $o->created_at; ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="proposals.php">Back to Proposals</a> | <a href="logout.php">Logout</a>

    <?php include __DIR__ . "/../views/footer.php"; ?>
</body>
</html>
