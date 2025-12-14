<?php
// error_reporting(0);
include('include/config.php');
// if(strlen($_SESSION['id'])==0) {
//     header('location:logout.php');
// }
$query = "SELECT DATE(created_at) as date, COUNT(*) as total FROM prediction_logs GROUP BY DATE(created_at)";
$result = $con->query($query);

$dates = [];
$totals = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row['date'];
    $totals[] = $row['total'];
}
?>
<canvas id="dailyChart"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('dailyChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($dates) ?>,
    datasets: [{
      label: 'Predictions Per Day',
      data: <?= json_encode($totals) ?>,
      backgroundColor: '#3498db'
    }]
  }
});
</script>
