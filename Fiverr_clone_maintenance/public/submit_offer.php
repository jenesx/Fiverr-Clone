<?php
include "../config/db.php";
session_start();

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'client') {
    die("You must log in as a client to submit an offer.");
}

$client_id = $_SESSION['user_id']; 
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['offer_text']) && !empty($_POST['proposal_id'])) {
    $proposal_id = (int) $_POST['proposal_id']; 
    $offer_text  = mysqli_real_escape_string($conn, $_POST['offer_text']);

    $check_sql = "SELECT 1 FROM offers WHERE proposal_id = ? AND client_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $proposal_id, $client_id);
    $stmt->execute();
    $check_result = $stmt->get_result();

    if ($check_result->num_rows > 0) {
        $message = "<p style='color:red;'>❌ You already submitted an offer for this proposal.</p>";
    } else {
        $query = "INSERT INTO offers (proposal_id, client_id, offer_text) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iis", $proposal_id, $client_id, $offer_text);

        if ($stmt->execute()) {
            $message = "<p style='color:green;'>✅ Offer submitted successfully!</p>";
        } else {
            $message = "<p style='color:red;'>❌ Database Error: " . $stmt->error . "</p>";
        }
    }
}

$proposals = [];
$sql = "SELECT p.proposal_id, p.proposal_title, f.freelancer_name
        FROM proposals p
        JOIN freelancers f ON p.freelancer_id = f.freelancer_id";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $proposals[] = $row;
    }
}

$selected_proposal = isset($_GET['proposal_id']) ? (int) $_GET['proposal_id'] : "";
?>

<h2>Submit Offer</h2>
<?php echo $message; ?>

<form method="POST">
    <label for="proposal_id">Choose a proposal:</label><br>
    <select name="proposal_id" required>
        <option value="">-- Select a Proposal --</option>
        <?php foreach ($proposals as $p): ?>
            <option value="<?php echo $p['proposal_id']; ?>"
                <?php echo ($selected_proposal == $p['proposal_id']) ? "selected" : ""; ?>>
                <?php echo htmlspecialchars($p['proposal_title']) . " (by " . htmlspecialchars($p['freelancer_name']) . ")"; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Offer Text:</label><br>
    <textarea name="offer_text" required></textarea><br><br>
    <button type="submit">Submit Offer</button>
</form>
