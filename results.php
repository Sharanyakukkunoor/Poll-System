<?php
include 'db.php';

if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$poll_id = $_GET['id'];
$poll = $conn->query("SELECT * FROM polls WHERE id='$poll_id'")->fetch_assoc();

$options_query = $conn->query("
    SELECT poll_options.option_text, 
           COUNT(votes.option_id) as total_votes
    FROM poll_options
    LEFT JOIN votes ON poll_options.id = votes.option_id
    WHERE poll_options.poll_id = '$poll_id'
    GROUP BY poll_options.id
");

$labels = [];
$data = [];
$total_votes = 0;

while($row = $options_query->fetch_assoc()){
    $labels[] = $row['option_text'];
    $data[] = $row['total_votes'];
    $total_votes += $row['total_votes'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Poll Results</title>
    <meta http-equiv="refresh" content="5">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="text-center"><?php echo $poll['question']; ?></h2>
        <p class="text-center">Total Votes: <?php echo $total_votes; ?></p>

        <canvas id="pollChart"></canvas>

        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-primary">Back</a>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('pollChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Votes',
            data: <?php echo json_encode($data); ?>,
            backgroundColor: [
                '#007bff',
                '#28a745',
                '#ffc107',
                '#dc3545'
            ]
        }]
    }
});
</script>

</body>
</html>