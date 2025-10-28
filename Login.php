<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();
$txtPassword=$txtEmail="";


	$hid="none";
if(isset($_POST['btnSave']))
{
	$txtEmail = $_POST['txtEmail'];
	$txtPassword = $_POST['txtPassword'];
	$uid= 0;

		$query="Select * from user_master Where email='$txtEmail' and password='$txtPassword'";
		//echo "Select * from user_master Where email='$txtEmail' and password='$txtPassword'";
		$data = $db->mysql_funX_GetRowsCount($query);
		if($data == 1)
		{
			$data = $db->mysql_funX_GetDataSet("Select * from user_master Where email='$txtEmail' and password='$txtPassword'");
			foreach($data as $row)
			{
				$uid = $row["user_id"];
				$ur = $row["user_role_id"];
			}
			$_SESSION['user'] = $uid;
			$_SESSION['role'] = $ur;
			$_SESSION['email'] = $txtEmail;
	echo "<script>window.location.href='index.php';</script>";
		}
		else
		{
			
		echo "<script>alert('This Email Id or Password Dose Not Match. Please Fill Onther Email or Password.')</script>";
		
			
			
		}
	
	
	

}

?>
<!DOCTYPE html>
<html>
    <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Page Title</title>
    <style>
.pb-5 {
	padding: 230px 0;
}
</style>
    </head>
    <body>
<!-- REGISTER MY INFORMATION -->
<section class="">
      <div class="booking-bg-s tic-book-bg lp pb-5">
    <div class="booking-bg-1">
          <div class="bg-book">
        <div class="spe-title-1 spe-title-wid">
              <h2>Login <span>Click Now!</span> </h2>
              <div class="hom-tit">
            <div class="hom-tit-1"></div>
            <div class="hom-tit-2"></div>
            <div class="hom-tit-3"></div>
          </div>
            </div>
        <div class="book-succ">Thank you for booking with us.</div>
        <div class="book-form">
              <div id="b_form"  class="form-horizontal">
            <div class="form-group">
                  <label class="control-label col-sm-2">E-mail</label>
                  <div class="col-sm-10">
                <input type="email" id="txtEmail" value="<?php echo $txtEmail; ?>" name="txtEmail" class="form-control" placeholder="Type your email" required>
              </div>
                </div>
            <div class="form-group">
                  <label class="control-label col-sm-2">Password</label>
                  <div class="col-sm-10">
                <input type="password"  value="<?php echo $txtPassword; ?>" id="txtPassword" name="txtPassword" class="form-control" placeholder="Type your Passsword" required>
              </div>
                </div>
            <div class="form-group">
                  <div class="col-sm-offset-2 col-sm-10">
                <input type="submit" value="Login" name="btnSave" id="btnSave">
              </div>
                </div>
          </div>
            </div>
      </div>
        </div>
  </div>
    </section>
<!--SECTION: BLOG POSTS-->
</body>
</html>