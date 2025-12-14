<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('include/config.php');
if(strlen($_SESSION['id'])==0) {
    header('location:logout.php');
    exit();
}

// Get patient info if ID is passed
$patient = null;
if (isset($_GET['patient_id'])) {
    $patient_id = intval($_GET['patient_id']);
    $sql = "SELECT * FROM tblpatient WHERE ID = $patient_id AND Docid= {$_SESSION['id']}";
    $result = $con->query($sql);
    $patient = $result->fetch_assoc();
    if (!$patient) {
        die("<div class='alert alert-danger'>Patient not found or unauthorized access!</div>");
    }
} else {
    die("<div class='alert alert-danger'>No patient selected.</div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Heart Disease Prediction</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div id="app">
    <?php include('include/sidebar.php'); ?>
    <div class="app-content">
        <?php include('include/header.php'); ?>

        <div class="main-content">
            <div class="wrap-content container" id="container">
                <section id="page-title">
                    <div class="row">
                        <div class="col-sm-12">
                            <h1 class="mainTitle">Heart Disease Risk Analysis</h1>
                        </div>
                    </div>
                </section>

                <div class="container-fluid container-fullw bg-white">
                    <div id="predictionResult" class="mt-4"></div>
                    <h4>Patient: <?= htmlspecialchars($patient['PatientName']) ?> (<?= $patient['PatientAge'] ?> years old)</h4>

                    <form id="predictForm">
                        
                        <input type="hidden" name="patient_id" value="<?= $patient['id'] ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Chest Pain Type:</label>
                                <select name="cp" class="form-control" required>
                                    <option value="0">Typical Angina</option>
                                    <option value="1">Atypical Angina</option>
                                    <option value="2">Non-anginal Pain</option>
                                    <option value="3">Asymptomatic</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Resting Blood Pressure:</label>
                                <input type="number" name="trestbps" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Cholesterol:</label>
                                <input type="number" name="chol" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Fasting Blood Sugar:</label>
                                <select name="fbs" class="form-control" required>
                                    <option value="0">No</option>
                                    <option value="1">Yes (>120)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Resting ECG:</label>
                                <select name="restecg" class="form-control" required>
                                    <option value="0">Normal</option>
                                    <option value="1">ST-T Abnormality</option>
                                    <option value="2">Left Ventricular Hypertrophy</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Max Heart Rate Achieved:</label>
                                <input type="number" name="thalach" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Exercise Induced Angina:</label>
                                <select name="exang" class="form-control" required>
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Oldpeak (ST Depression):</label>
                                <input type="number" step="0.1" name="oldpeak" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Slope:</label>
                                <select name="slope" class="form-control" required>
                                    <option value="0">Upsloping</option>
                                    <option value="1">Flat</option>
                                    <option value="2">Downsloping</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Number of Major Vessels (ca):</label>
                                <select name="ca" class="form-control" required>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Thalassemia:</label>
                                <select name="thal" class="form-control" required>
                                    <option value="1">Normal</option>
                                    <option value="2">Fixed Defect</option>
                                    <option value="3">Reversible Defect</option>
                                </select>
                            </div>
                        </div><br>

                        <button type="submit" class="btn btn-primary">GO</button>
                    </form>

                    
                </div>

            </div>
        </div>
    </div>
    <?php include('include/footer.php'); ?>
</div>

<script>
$("#predictForm").submit(function(e) {
    e.preventDefault();
    var formData = $(this).serializeArray();
    var jsonData = {};

    formData.forEach(function(item) {
        jsonData[item.name] = item.value;
    });

    // Include patient_id explicitly here
    jsonData['patient_id'] = "<?= $patient_id ?>";
    jsonData['age'] = <?= $patient['PatientAge'] ?>;
    jsonData['sex'] = <?= json_encode($patient['PatientGender']) ?>;

    $.ajax({
        url: "http://127.0.0.1:5000/predict",
        type: "POST",
        contentType: "application/json",
        data: JSON.stringify(jsonData),
        success: function(response) {
            var html = "<div class='alert alert-info'><strong>Prediction: </strong>" + response.prediction + "<br>";
            html += "<strong>Risk Probability: </strong>" + response.probability + "<br>";
            html += "<strong>Diet Advice: </strong>" + response.diet + "</div>";
            $("#predictionResult").html(html);
        },
        error: function(xhr) {
            $("#predictionResult").html("<div class='alert alert-danger'>Error occurred. Please try again.</div>");
        }
    });
});
</script>
</body>
</html>
