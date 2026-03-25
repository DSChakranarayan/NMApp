<?php
include('../includes/header.php');
include('../includes/sidebar.php');
include('../config/db.php');

// --- Search Handling ---
$search = '';
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// --- Pagination Handling ---
$limit = 10; // records per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// --- Count total records ---
$count_sql = "SELECT COUNT(*) as total FROM gas_transfer 
              WHERE applicant_name LIKE '%$search%' 
                 OR customer_number LIKE '%$search%' 
                 OR sv_number LIKE '%$search%'";
$count_result = mysqli_query($conn, $count_sql);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $limit);

// --- Fetch records with limit & search ---
$sql = "SELECT * FROM gas_transfer 
        WHERE applicant_name LIKE '%$search%' 
           OR customer_number LIKE '%$search%' 
           OR sv_number LIKE '%$search%' 
        ORDER BY id DESC LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql);
?>

<h3>Gas Transfer - Applicants</h3>

<!-- Alert Messages -->
<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] == 'added'): ?>
        <div class="alert alert-success">Applicant added successfully!</div>
    <?php elseif ($_GET['msg'] == 'updated'): ?>
        <div class="alert alert-info">Applicant updated successfully!</div>
    <?php elseif ($_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-danger">Applicant deleted successfully!</div>
    <?php endif; ?>
<?php endif; ?>

<!-- Add + Search -->
<div class="d-flex mb-3 justify-content-between">
    <a href="add.php" class="btn btn-success" tabindex="1" >Add New Applicant</a>
    <form class="d-flex" method="GET" action="">
        <input type="text" name="search" value="<?php echo $search; ?>" class="form-control me-2" placeholder="Search by name, customer #, SV #">
        <button class="btn btn-primary">Search</button>
    </form>
</div>

<!-- Table -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Applicant Name</th>
            <th>Customer Number</th>
            <th>SV Number</th>
            <th>Age</th>
            <th>Mobile</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['applicant_name']; ?></td>
                    <td><?php echo $row['customer_number']; ?></td>
                    <td><?php echo $row['sv_number']; ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo $row['applicant_mobile']; ?></td>
                    <!-- <td>
                        <a href='edit.php?id=<?php echo $row['id']; ?>' class='btn btn-primary btn-sm'>Edit</a>
                        <a href='delete.php?id=<?php echo $row['id']; ?>' class='btn btn-danger btn-sm' onclick="return confirm('Are you sure?')">Delete</a>
                    </td> -->
                    <td>
                        <a href='view.php?id=<?php echo $row['id']; ?>' class='btn btn-info btn-sm'>View</a>
                        <a href='edit.php?id=<?php echo $row['id']; ?>' class='btn btn-primary btn-sm'>Edit</a>
                        <a href='delete.php?id=<?php echo $row['id']; ?>' class='btn btn-danger btn-sm' onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No records found!</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav>
    <ul class="pagination">
        <?php if ($page > 1): ?>
            <li class="page-item">
                <a class="page-link" href="?search=<?php echo $search; ?>&page=<?php echo $page-1; ?>">Previous</a>
            </li>
        <?php endif; ?>

        <?php for($i=1; $i<=$total_pages; $i++): ?>
            <li class="page-item <?php if($i==$page) echo 'active'; ?>">
                <a class="page-link" href="?search=<?php echo $search; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <li class="page-item">
                <a class="page-link" href="?search=<?php echo $search; ?>&page=<?php echo $page+1; ?>">Next</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<?php include('../includes/footer.php'); ?>