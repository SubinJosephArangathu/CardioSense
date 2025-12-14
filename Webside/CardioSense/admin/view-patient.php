<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else{

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit'])) {
    
    $patient_id = $_GET['viewid'];  // Make sure it's a valid patient ID
    $hypertension = $_POST['hypertension'];
    $diabetes = $_POST['diabetes'];
    $obesity = $_POST['obesity'];
    $smoking = $_POST['smoking'];
    $family_history = $_POST['family_history'];
    $prescription = $_POST['prescription'];
 
    $sql = "INSERT INTO patient_history 
            (patient_id, has_hypertension, has_diabetes, has_stroke, smoker, respiratory_issues, prescription, record_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";


    $stmt = $con->prepare($sql);
    $stmt->bind_param("iiiiiss", $patient_id, $hypertension, $diabetes, $obesity, $smoking, $family_history, $prescription);

    if ($stmt->execute()) {
      
        echo '<script>alert("Medical history has been added.")</script>';
        echo "<script>window.location.href='manage-patient.php'</script>";
    } else {
        echo '<script>alert("Something went wrong. Please try again.")</script>';
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Doctor | Manage Patients</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
	</head>
	<body>
		<div id="app">		
<?php include('include/sidebar.php');?>
<div class="app-content">
<?php include('include/header.php');?>
<div class="main-content" >
<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
<section id="page-title">
<div class="row">
<div class="col-sm-8">
<h1 class="mainTitle">Doctor | Manage Patients</h1>
</div>
<ol class="breadcrumb">
<li>
<span>Doctor</span>
</li>
<li class="active">
<span>Manage Patients</span>
</li>
</ol>
</div>
</section>
<div class="container-fluid container-fullw bg-white">
<div class="row">
<div class="col-md-12">
<h5 class="over-title margin-bottom-15">Manage <span class="text-bold">Patients</span></h5>
<?php
                               $vid=$_GET['viewid'];
                               $ret=mysqli_query($con,"select * from tblpatient where ID='$vid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {
                               ?>
<table border="1" class="table table-bordered">
 <tr align="center">
<td colspan="4" style="font-size:20px;color:blue">
 Patient Details</td></tr>

    <tr>
    <th scope>Patient Name</th>
    <td><?php  echo $row['PatientName'];?></td>
    <th scope>Patient Email</th>
    <td><?php  echo $row['PatientEmail'];?></td>
  </tr>
  <tr>
    <th scope>Patient Mobile Number</th>
    <td><?php  echo $row['PatientContno'];?></td>
    <th>Patient Address</th>
    <td><?php  echo $row['PatientAdd'];?></td>
  </tr>
    <tr>
    <th>Patient Gender</th>
    <td><?php  echo $row['PatientGender'];?></td>
    <th>Patient Age</th>
    <td><?php  echo $row['PatientAge'];?></td>
  </tr>
  <tr>
    
    <th>Patient Medical History(if any)</th>
    <td><?php  echo $row['PatientMedhis'];?></td>
     <th>Patient Reg Date</th>
    <td><?php  echo $row['CreationDate'];?></td>
  </tr>
 
<?php }?>
</table>
<?php
$cnt = 1;
$ret = mysqli_query($con, "SELECT * FROM patient_history WHERE patient_id = '$vid' ORDER BY record_date DESC");
?>

<table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
  <tr align="center">
    <th colspan="8">Medical History</th>
  </tr>
  <tr>
    <th>#</th>
    <th>Hypertension</th>
    <th>Diabetes</th>
    <th>Obesity</th>
    <th>Smoking</th>
    <th>Family History</th>
    <th>Prescription</th>
    <th>Visit Date</th>
  </tr>

  <?php  
  while ($row = mysqli_fetch_array($ret)) { ?>
  <tr>
  <td><?= $cnt++; ?></td>
  <td><?= $row['has_hypertension'] == 1 ? 'Yes' : 'No'; ?></td>
  <td><?= $row['has_diabetes'] == 1 ? 'Yes' : 'No'; ?></td>
  <td><?= $row['has_stroke'] == 1 ? 'Yes' : 'No'; ?></td>
  <td><?= $row['smoker'] == 1 ? 'Yes' : 'No'; ?></td>
  <td><?= $row['respiratory_issues'] == 1 ? 'Yes' : 'No'; ?></td>
  <td><?= htmlspecialchars($row['prescription']); ?></td>
  <td><?= date('d-m-Y h:i A', strtotime($row['record_date'])); ?></td>
</tr>

  <?php } ?>
</table>


<p align="center">                            
 <button class="btn btn-primary waves-effect waves-light w-lg" data-toggle="modal" data-target="#myModal">Add Medical History</button></p>  
 <a href="predict.php?patient_id=<?= $vid ?>" class="btn btn-primary btn-sm">Predict</a>
<?php  ?>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
     <div class="modal-content">
      <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Add Medical History</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                <table class="table table-bordered table-hover data-tables">

                                 <form method="post" name="submit">
  <table class="table table-bordered">

    <tr>
      <th>Hypertension:</th>
      <td>
        <select name="hypertension" class="form-control wd-450" required>
          <option value="0">No</option>
          <option value="1">Yes</option>
        </select>
      </td>
    </tr>

    <tr>
      <th>Diabetes:</th>
      <td>
        <select name="diabetes" class="form-control wd-450" required>
          <option value="0">No</option>
          <option value="1">Yes</option>
        </select>
      </td>
    </tr>

    <tr>
      <th>Obesity:</th>
      <td>
        <select name="obesity" class="form-control wd-450" required>
          <option value="0">No</option>
          <option value="1">Yes</option>
        </select>
      </td>
    </tr>

    <tr>
      <th>Smoking:</th>
      <td>
        <select name="smoking" class="form-control wd-450" required>
          <option value="0">No</option>
          <option value="1">Yes</option>
        </select>
      </td>
    </tr>

    <tr>
      <th>Family History of Heart Disease:</th>
      <td>
        <select name="family_history" class="form-control wd-450" required>
          <option value="0">No</option>
          <option value="1">Yes</option>
        </select>
      </td>
    </tr>

    <tr>
      <th>Additional Notes / Prescription:</th>
      <td>
        <textarea name="prescription" rows="5" class="form-control wd-450" placeholder="Doctor's Notes or Prescription (optional)"></textarea>
      </td>
    </tr>

  </table>

  <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </div>
</form>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
			<!-- start: FOOTER -->
	<?php include('include/footer.php');?>
			<!-- end: FOOTER -->
		
			<!-- start: SETTINGS -->
	<?php include('include/setting.php');?>
			
			<!-- end: SETTINGS -->
		</div>
		<!-- start: MAIN JAVASCRIPTS -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<!-- start: CLIP-TWO JAVASCRIPTS -->
		<script src="assets/js/main.js"></script>
		<!-- start: JavaScript Event Handlers for this page -->
		<script src="assets/js/form-elements.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>
</html>
<?php }  ?>
