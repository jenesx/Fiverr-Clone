<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/Proposal.php";
require_once __DIR__ . "/../models/Freelancer.php";

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'client') {
    header("Location: login.php");
    exit;
}

$client_id = $_SESSION['user_id'];
$proposals = Proposal::getAll($conn);
?>
<!DOCTYPE html>
<html>
<head><title>Proposals</title></head>
<body>
    <?php include __DIR__ . "/../views/header.php"; ?>

    <h2>All Proposals</h2>
    <ul>
    <?php foreach ($proposals as $p): ?>
        <?php $freelancer = Freelancer::getById($conn, $p->freelancer_id); ?>

        <li>
          <strong><?php echo htmlspecialchars($p->title); ?></strong> 
          by <?php echo htmlspecialchars($freelancer->name); ?>

          <?php
          $check_sql = "SELECT * FROM offers WHERE proposal_id = ? AND client_id = ?";
          $stmt = $conn->prepare($check_sql);
          $stmt->bind_param("ii", $p->id, $client_id);
          $stmt->execute();
          $result = $stmt->get_result();
          ?>

          <?php if ($result->num_rows > 0): ?>
              <p style="color:red; display:inline;">❌ You already submitted an offer.</p>
          <?php else: ?>
              <form method="POST" action="submit_offer.php" style="display:inline;">
                <input type="hidden" name="proposal_id" value="<?php echo $p->id; ?>">
                <input type="text" name="offer_text" placeholder="Your offer..." required>
                <button type="submit">Submit Offer</button>
              </form>
          <?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>

    <a href="my_offers.php">My Offers</a> | <a href="logout.php">Logout</a>

    <?php include __DIR__ . "/../views/footer.php"; ?>
</body>
</html>
