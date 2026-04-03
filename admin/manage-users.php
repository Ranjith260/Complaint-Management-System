<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin'])==0)
{	
    header('location:index.php');
    exit();
}

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('d-m-Y h:i:s A', time());
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Manage Users</title>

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
<h3>Manage Users</h3>
</div>

<div class="module-body table">

<?php if(isset($_GET['del'])) { ?>
<div class="alert alert-error">
<button type="button" class="close" data-dismiss="alert">×</button>
<strong>Oh snap!</strong>
<?php 
echo $_SESSION['delmsg']; 
$_SESSION['delmsg'] = "";
?>
</div>
<?php } ?>

<table class="datatable-1 table table-bordered table-striped display" width="100%">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Contact No</th>
<th>Reg. Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$query = mysqli_query($bd, "SELECT * FROM users");
$cnt = 1;

while($row = mysqli_fetch_array($query)) {
?>
<tr>
<td><?php echo $cnt; ?></td>
<td><?php echo $row['fullName']; ?></td>
<td><?php echo $row['userEmail']; ?></td>
<td><?php echo $row['contactNo']; ?></td>
<td><?php echo $row['regDate']; ?></td>
<td>
<a href="javascript:void(0);"
   onclick="popUpWindow('userprofile.php?uid=<?php echo $row['id']; ?>');">
<button class="btn btn-primary">View Details</button>
</a>
</td>
</tr>
<?php 
$cnt++; 
} 
?>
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
<script src="scripts/jquery-ui-1.10.1.custom.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="scripts/datatables/jquery.dataTables.js"></script>

<script>
$(document).ready(function() {
    $('.datatable-1').dataTable();
});
</script>

</body>
</html>
