<?php
include('../config/db.php');

$id = intval($_GET['id']);

$sql = "DELETE FROM gas_transfer WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: list.php?msg=deleted");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>