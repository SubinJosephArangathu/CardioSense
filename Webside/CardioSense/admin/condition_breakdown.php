<?php
// error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id'])==0) {
    header('location:logout.php');
}
$query = "SELECT COUNT(*) as total, sex FROM prediction_logs GROUP BY sex";
$result = $con->query($query);

$labels = ['Female', 'Male'];
$counts = [0, 0];
while ($row = $result->fetch_assoc()) {
    $counts[intval($row['sex'])] = $row['total'];
}
?>

<canvas id="genderChart" label="Predictions based on gender"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('genderChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      data: <?= json_encode($counts) ?>,
      backgroundColor: ['#9b59b6', '#2980b9']
    }]
  }
});
</script>
