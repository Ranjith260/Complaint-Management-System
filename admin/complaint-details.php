<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0)
{	
    header('location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Complaint Details</title>

<link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
<link type="text/css" href="css/theme.css" rel="stylesheet">
<link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">

<script type="text/javascript">
var popUpWin = 0;
function popUpWindow(URLStr, left = 100, top = 100, width = 600, height = 600)
{
    if(popUpWin && !popUpWin.closed) {
        popUpWin.close();
    }
    popUpWin = window.open(
        URLStr,
        'popUpWin',
        'toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=no,width='+width+',height='+height+',left='+left+',top='+top
    );
}
</script>
</head>

<body>
<?php include('include/header.php'); ?>

<div class="wrapper">
<div class="container">
<div class="row">

<?php include('include/sidebar.php'); ?>

<div class="span9">
<div class="content">

<div class="module">
<div class="module-head">
<h3>Complaint Details</h3>
</div>

<div class="module-body table">
<table class="table table-bordered table-striped" width="100%">

<tbody>

<?php
$cid = $_GET['cid'];

$query = mysqli_query($bd, "
SELECT 
tblcomplaints.*, 
users.fullName AS name, 
category.categoryName AS catname 
FROM tblcomplaints 
JOIN users ON users.id = tblcomplaints.userId 
JOIN category ON category.id = tblcomplaints.category 
WHERE tblcomplaints.complaintNumber = '$cid'
");

while($row = mysqli_fetch_array($query)) {
?>

<tr>
<td><b>Complaint Number</b></td>
<td><?php echo $row['complaintNumber']; ?></td>
<td><b>Complainant Name</b></td>
<td><?php echo $row['name']; ?></td>
<td><b>Reg Date</b></td>
<td><?php echo $row['regDate']; ?></td>
</tr>

<tr>
<td><b>Category</b></td>
<td><?php echo $row['catname']; ?></td>
<td><b>SubCategory</b></td>
<td><?php echo $row['subcategory']; ?></td>
<td><b>Complaint Type</b></td>
<td><?php echo $row['complaintType']; ?></td>
</tr>

<tr>
<td><b>State</b></td>
<td><?php echo $row['state']; ?></td>
<td><b>Nature of Complaint</b></td>
<td colspan="3"><?php echo $row['noc']; ?></td>
</tr>

<tr>
<td><b>Complaint Details</b></td>
<td colspan="5"><?php echo $row['complaintDetails']; ?></td>
</tr>

<tr>
<td><b>File (if any)</b></td>
<td colspan="5">
<?php
if(empty($row['complaintFile'])) {
    echo "File NA";
} else {
?>
<a href="../users/complaintdocs/<?php echo $row['complaintFile']; ?>" target="_blank">View File</a>
<?php } ?>
</td>
</tr>

<?php
$ret = mysqli_query($bd, "
SELECT remark, status, remarkDate 
FROM complaintremark 
WHERE complaintNumber = '$cid'
");

while($rw = mysqli_fetch_array($ret)) {
?>

<tr>
<td><b>Remark</b></td>
<td colspan="5">
<?php echo $rw['remark']; ?>
<br><b>Remark Date:</b> <?php echo $rw['remarkDate']; ?>
</td>
</tr>

<tr>
<td><b>Status</b></td>
<td colspan="5"><?php echo $rw['status']; ?></td>
</tr>

<?php } ?>

<tr>
<td><b>Final Status</b></td>
<td colspan="5">
<?php
if($row['status']=="") {
    echo "Not Processed Yet";
} else {
    echo $row['status'];
}
?>
</td>
</tr>

<tr>
<td><b>Action</b></td>
<td>
<?php if($row['status'] != "closed") { ?>
<a href="javascript:void(0);" 
onclick="popUpWindow('updatecomplaint.php?cid=<?php echo $row['complaintNumber']; ?>');">
<button class="btn btn-primary">Take Action</button>
</a>
<?php } ?>
</td>

<td colspan="4">
<a href="javascript:void(0);" 
onclick="popUpWindow('userprofile.php?uid=<?php echo $row['userId']; ?>');">
<button class="btn btn-primary">View User Details</button>
</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>
</div>
</div>

<?php include('include/footer.php'); ?>

<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

</body>
</html>
