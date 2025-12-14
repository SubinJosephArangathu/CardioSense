<?php
$data = file_get_contents("../../ML/heart_disease_data_with_history.csv");
$rows = array_map("str_getcsv", explode("\n", $data));
echo "<table class='table table-striped table-bordered'>";
foreach ($rows as $index => $row) {
    if (!$row) continue;
    echo "<tr>";
    foreach ($row as $cell) {
        echo $index === 0 ? "<th>$cell</th>" : "<td>$cell</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
