<?php
include("include/config.php");

// Get count of patients per month with hypertension and diabetes
$query = "
    SELECT 
        DATE_FORMAT(record_date, '%Y-%m') AS month, 
        SUM(has_hypertension) AS hypertension_count,
        SUM(has_diabetes) AS diabetes_count
    FROM patient_history
    GROUP BY month
    ORDER BY month
";

$result = $con->query($query);
$months = $hypertension = $diabetes = [];

while ($row = $result->fetch_assoc()) {
    $months[] = $row['month'];
    $hypertension[] = $row['hypertension_count'];
    $diabetes[] = $row['diabetes_count'];
}
?>
<!DOCTYPE html>
<html>
<body>
    <canvas id="trendChart" width="800" height="400"></canvas>

    <script>
        const ctx = document.getElementById('trendChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($months) ?>,
                datasets: [
                    {
                        label: 'Hypertension Cases',
                        data: <?= json_encode($hypertension) ?>,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        fill: false
                    },
                    {
                        label: 'Diabetes Cases',
                        data: <?= json_encode($diabetes) ?>,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Number of Cases' }
                    },
                    x: {
                        title: { display: true, text: 'Month' }
                    }
                }
            }
        });
    </script>
</body>
</html>
