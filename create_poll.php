<?php
include 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['create'])){

    $question = $_POST['question'];

    $conn->query("INSERT INTO polls (question,status) VALUES ('$question','active')");
    $poll_id = $conn->insert_id;

    foreach($_POST['options'] as $opt){
        if(!empty($opt)){
            $conn->query("INSERT INTO poll_options (poll_id,option_text) 
                          VALUES ($poll_id,'$opt')");
        }
    }

    echo "Poll Created Successfully!";
}
?>

<h2>Create Poll</h2>

<form method="POST">
    Question:<br>
    <input type="text" name="question" required><br><br>

    Option 1:<br>
    <input type="text" name="options[]" required><br><br>

    Option 2:<br>
    <input type="text" name="options[]" required><br><br>

    Option 3:<br>
    <input type="text" name="options[]"><br><br>

    <button name="create">Create Poll</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>