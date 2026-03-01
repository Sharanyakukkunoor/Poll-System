<?php
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$poll_id = $_GET['id'];
$user_ip = $_SERVER['REMOTE_ADDR'];

$check_vote = $conn->query("SELECT * FROM votes 
                            WHERE poll_id='$poll_id' 
                            AND ip_address='$user_ip'");

if($check_vote->num_rows > 0){
    echo "<h3>You have already voted from this IP!</h3>";
    echo "<a href='dashboard.php'>Back</a>";
    exit();
}

if(isset($_POST['vote'])){
    $option_id = $_POST['option'];

    $conn->query("INSERT INTO votes (poll_id, option_id, ip_address) 
                  VALUES ('$poll_id','$option_id','$user_ip')");
    header("Location: results.php?id=$poll_id");
    exit();
}

$poll = $conn->query("SELECT * FROM polls WHERE id='$poll_id'")->fetch_assoc();
$options = $conn->query("SELECT * FROM poll_options WHERE poll_id='$poll_id'");
?>

<h2><?php echo $poll['question']; ?></h2>

<form method="POST">
<?php while($opt = $options->fetch_assoc()) { ?>
    <input type="radio" name="option" value="<?php echo $opt['id']; ?>" required>
    <?php echo $opt['option_text']; ?><br>
<?php } ?>
<br>
<button name="vote">Submit Vote</button>
</form>

<br>
<a href="dashboard.php">Back</a>