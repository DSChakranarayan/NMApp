<?php
include('../includes/header.php');
include('../includes/sidebar.php');
include('../config/db.php');

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM gas_transfer WHERE id=$id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-warning'>Record not found!</div>";
    include('../includes/footer.php');
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<h3>Gas Transfer - Full Details</h3>

<div class="card p-4">
    <div class="form">
        <center>
            Govt. Rule : 1614/345/D. No. 71/18 A<br />
        (Annexure I)<br />
        LOSS OF SV - FOR OBTAINING TV <br />
        INDEMNTY BOND <br />
        DECLARATION / AFFIDAVIT

        </center>
        <p>I Mr./Mrs. Shamsunnisa Islambeg Mirza Son/Daughter/Wife Islam Nijam Mirza Age 40 Years, At. Post. Shelubazar Tq. Mangrulpir Dist. Washim This Bond is executed on the 08th day of October 2024 Mobile No. 7350625224 No hereby solemnly affirm as under by [ here in after, called the customer / indemnited ] in favour of* India n Oil corporation limited, western Region, 254--C Dr. Annie Beasant Road, Prabhadevi Mumbai-25 here in after called the corporation] under the terms condition here in mentioned.</p>
    </div>



    <table class="table table-bordered">
        <tr><th>ID</th><td><?php echo $row['id']; ?></td></tr>
        <tr><th>Applicant Name</th><td><?php echo $row['applicant_name']; ?></td></tr>
        <tr><th>Age</th><td><?php echo $row['age']; ?></td></tr>
        <tr><th>Applicant Aadhar Number</th><td><?php echo $row['applicant_aadhar']; ?></td></tr>
        <tr><th>Applicant Mobile Number</th><td><?php echo $row['applicant_mobile']; ?></td></tr>
        <tr><th>Village</th><td><?php echo $row['village']; ?></td></tr>
        <tr><th>Taluka</th><td><?php echo $row['taluka']; ?></td></tr>
        <tr><th>District</th><td><?php echo $row['district']; ?></td></tr>
        <tr><th>Customer Number</th><td><?php echo $row['customer_number']; ?></td></tr>
        <tr><th>S.V. Number</th><td><?php echo $row['sv_number']; ?></td></tr>
        <tr><th>Deceased Applicant Name</th><td><?php echo $row['deceased_applicant_name']; ?></td></tr>
        <tr><th>Deceased Applicant Aadhar Number</th><td><?php echo $row['deceased_applicant_aadhar']; ?></td></tr>
        <tr><th>Date of Death</th><td><?php echo $row['date_of_death']; ?></td></tr>
        <tr><th>Relation</th><td><?php echo $row['relation']; ?></td></tr>
        <tr><th>Created At</th><td><?php echo $row['created_at']; ?></td></tr>
    </table>

    <div class="mt-3">
        <button class="btn btn-primary" onclick="window.print()">Print Details</button>
        <a href="form.php?id=<?php echo $row['id']; ?>" class="btn btn-info">Print Form</a>
        <a href="list.php" class="btn btn-secondary">Back to List</a>
    </div>
</div>

<?php include('../includes/footer.php'); ?>