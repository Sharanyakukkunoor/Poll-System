<?php
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
$result = $conn->query("SELECT * FROM polls WHERE status='active'");
?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<h3>Active Polls</h3>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<a href='poll_view.php?id=".$row['id']."'>".$row['question']."</a><br><br>";
    }
} else {
    echo "No active polls available.";
}
?>

<br>
<a href="create_poll.php">Create Poll</a> |
<a href="logout.php">Logout</a>