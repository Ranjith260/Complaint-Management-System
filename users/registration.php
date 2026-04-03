<?php
include('includes/config.php');
error_reporting(0);
if(isset($_POST['submit']))
{
	$fullname=$_POST['fullname'];
	$email=$_POST['email'];
	$password=md5($_POST['password']);
	$contactno=$_POST['contactno'];
	$status=1;
	$query=mysqli_query($bd, "insert into users(fullName,userEmail,password,contactNo,status) values('$fullname','$email','$password','$contactno','$status')");
	$msg="Registration successfull. Now You can login !";
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">

    <title>VOX COLLEGE | User Registration</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
	<link rel="icon" href="assets/img/icon.png" type="image/png">
    	<script>
function userAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'email='+$("#email").val(),
type: "POST",
success:function(data){
$("#user-availability-status1").html(data);
$("#loaderIcon").hide();
},
error:function (){}
});
}
</script>
  </head>

  <body>
	  <div id="login-page">
	  	<div class="container">
	  	
		      <form class="form-login" method="post">
		        <h2 class="form-login-heading">User Registration</h2>
		        <p style="padding-left: 1%; color: green">
		        	<?php if($msg){
echo htmlentities($msg);
		        		}?>


		        </p>
		       <div class="login-wrap">

    <form method="POST" action="register.php">

        <!-- Full Name -->
        <label for="fullname">Full Name</label>
        <input type="text" 
               class="form-control" 
               id="fullname"
               name="fullname" 
               placeholder="Enter your full name" 
               required>
        <br>

        <!-- Email -->
        <label for="email">Email</label>
        <input type="email" 
               class="form-control" 
               id="email" 
               name="email" 
               placeholder="Enter your email"
               onblur="userAvailability()" 
               required>
        <span id="user-availability-status1" style="font-size:12px;"></span>
        <br>

        <!-- Password -->
        <label for="password">Password</label>
        <input type="password" 
               class="form-control" 
               id="password"
               name="password" 
               placeholder="Enter your password" 
               required>
        <br>

        <!-- Contact Number -->
        <label for="contactno">Contact Number</label>
        <input type="tel" 
               class="form-control" 
               id="contactno"
               name="contactno" 
               maxlength="10" 
               placeholder="Enter your contact number" 
               required>
        <br>

        <button class="btn btn-theme btn-block" 
                type="submit" 
                name="submit" 
                id="submit">
            <i class="fa fa-user"></i> Register
        </button>

        <hr>

    </form>

    <div class="registration">
        Already Registered?<br/>
        <a href="index.php">
           Sign in
        </a>
    </div>

</div>
		
		      
		
		      </form>	  	
	  	
	  	</div>
	  </div>

    <!-- js placed at the end of the document so the pages load faster -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!--BACKSTRETCH-->
    <!-- You can use an image of whatever size. This script will stretch to fit in any screen size.-->
    <script type="text/javascript" src="assets/js/jquery.backstretch.min.js"></script>
    <script>
        $.backstretch("assets/img/login-bg.jpg", {speed: 500});
    </script>


  </body>
</html>
