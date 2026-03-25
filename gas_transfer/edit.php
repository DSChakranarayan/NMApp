<?php
include('../includes/header.php');
include('../includes/sidebar.php');
include('../config/db.php');

$id = intval($_GET['id']);
$sql = "SELECT * FROM gas_transfer WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<h3>Edit Gas Transfer Applicant</h3>

<div class="card p-4">
    <form action="edit_process.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        
        <!-- All fields same as add.php but prefilled -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Applicant Name</label>
                <input type="text" name="applicant_name" class="form-control" value="<?php echo $row['applicant_name']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Age</label>
                <input type="number" name="age" class="form-control" value="<?php echo $row['age']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Applicant Aadhar Number</label>
                <input type="text" name="applicant_aadhar" class="form-control" value="<?php echo $row['applicant_aadhar']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Applicant Mobile Number</label>
                <input type="text" name="applicant_mobile" class="form-control" value="<?php echo $row['applicant_mobile']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Village</label>
                <input type="text" name="village" class="form-control" value="<?php echo $row['village']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Taluka</label>
                <input type="text" name="taluka" class="form-control" value="<?php echo $row['taluka']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>District</label>
                <input type="text" name="district" class="form-control" value="<?php echo $row['district']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Customer Number</label>
                <input type="text" name="customer_number" class="form-control" value="<?php echo $row['customer_number']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>S.V. Number</label>
                <input type="text" name="sv_number" class="form-control" value="<?php echo $row['sv_number']; ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Deceased Applicant Name</label>
                <input type="text" name="deceased_applicant_name" class="form-control" value="<?php echo $row['deceased_applicant_name']; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Deceased Applicant Aadhar Number</label>
                <input type="text" name="deceased_applicant_aadhar" class="form-control" value="<?php echo $row['deceased_applicant_aadhar']; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Date of Death</label>
                <input type="date" name="date_of_death" class="form-control" value="<?php echo $row['date_of_death']; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Relation</label>
                <input type="text" name="relation" class="form-control" value="<?php echo $row['relation']; ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="list.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>