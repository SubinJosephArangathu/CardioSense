<?php
include('include/config.php');
if(strlen($_SESSION['id'])==0) {
    header('location:logout.php');
}
$query = "SELECT heart_result, COUNT(*) as total FROM prediction_logs GROUP BY heart_result";
$result = $con->query($query);

$labels = [];
$counts = [];
while ($row = $result->fetch_assoc()) {
    $labels[] = $row['heart_result'];
    $counts[] = $row['total'];
}
?>

<canvas id="riskChart"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('riskChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{
      data: <?= json_encode($counts) ?>,
      backgroundColor: ['#e74c3c', '#f1c40f', '#2ecc71']
    }]
  }
});
</script>
