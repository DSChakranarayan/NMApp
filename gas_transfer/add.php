<?php
include('../includes/header.php');
include('../includes/sidebar.php');
?>

<h3>Gas Transfer - Add Applicant</h3>

<div class="card p-4">
    <form action="add_process.php" method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Applicant Name</label>
                <input type="text" name="applicant_name" class="form-control" tabindex="1" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Age</label>
                <input type="number" name="age" class="form-control" tabindex="2" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Applicant Aadhar Number</label>
                <input type="text" name="applicant_aadhar" class="form-control" tabindex="3" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Applicant Mobile Number</label>
                <input type="text" name="applicant_mobile" class="form-control" tabindex="4" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Village</label>
                <input type="text" name="village" class="form-control" tabindex="5" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Taluka</label>
                <input type="text" name="taluka" class="form-control" tabindex="6" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>District</label>
                <input type="text" name="district" class="form-control" tabindex="7" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Customer Number</label>
                <input type="text" name="customer_number" class="form-control" tabindex="8" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>S.V. Number</label>
                <input type="text" name="sv_number" class="form-control" tabindex="9" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Deceased Applicant Name</label>
                <input type="text" name="deceased_applicant_name" class="form-control" tabindex="10" >
            </div>
            <div class="col-md-6 mb-3">
                <label>Deceased Applicant Aadhar Number</label>
                <input type="text" name="deceased_applicant_aadhar" class="form-control" tabindex="11" >
            </div>
            <div class="col-md-6 mb-3">
                <label>Date of Death</label>
                <input type="date" name="date_of_death" class="form-control" tabindex="12" >
            </div>
            <div class="col-md-6 mb-3">
                <label>Relation</label>
                <input type="text" name="relation" class="form-control" tabindex="13" >
            </div>
        </div>
        <button type="submit" class="btn btn-success" tabindex="14" >Submit</button>
        <a href="list.php" class="btn btn-secondary">Back to List</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>