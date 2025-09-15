<?php

session_start();
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/Offer.php";
require_once __DIR__ . "/../models/Proposal.php";
require_once __DIR__ . "/../models/Client.php";

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'freelancer') {
    header("Location: login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];
$offers = Offer::getByFreelancer($conn, $freelancer_id);

?>
<!DOCTYPE html>
<html>
<head><title>Received Offers</title></head>
<body>
    <?php include __DIR__ . "/../views/header.php"; ?>

    <h2>Offers Received for My Proposals</h2>
    <ul>
        <?php foreach($offers as $o): ?>
            <li>
              Proposal ID: <?php echo $o->proposal_id; ?> <br>
              From Client ID: <?php echo $o->client_id; ?> <br>
              Offer: <?php echo htmlspecialchars($o->offer_text); ?> <br>
              At: <?php echo $o->created_at; ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="logout.php">Logout</a>
    <?php include __DIR__ . "/../views/footer.php"; ?>
</body>
</html>
