<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();
$dropState=$dropCity=$txtFees=$txtPassword=$dropSecQ=$txtSecAns=$txtEmail="";
$txtName=$txtMobile=$msg="";


	$hid="none";
if(isset($_POST['btnSave']))
{
	$txtName = $_POST['txtName'];
	$txtEmail = $_POST['txtEmail'];
	$txtMobile = $_POST['txtMobile'];
	$dropState = $_POST['dropState'];
	$dropCity = $_POST['dropCity'];
	$txtPassword = $_POST['txtPassword'];
	$dropSecQ = $_POST['dropSecQ'];
	$txtSecAns = $_POST['txtSecAns'];
	$uid= 0;

		$query="Select * from user_master Where email='$txtEmail' or mobile='$txtMobile'";
		$data = $db->mysql_funX_GetRowsCount($query);
		if($data == 1)
		{
			echo "<script>alert('This Email Id or Mobile No is Alleready Exist. Please Fill Onther Email or Mobile No.')</script>";
		}
		else
		{
			
			$data = $db->mysql_funX_ExecuteNonQuery("Insert into user_master values(NULL,4,'$txtName','$txtEmail','$txtMobile','$txtPassword',$dropState,$dropCity,'$dropSecQ','$txtSecAns',curdate(),'Active')");
			$dropGroundBookingType=$dropBatch=$dropBatchTime=$dropState=$dropCity=$txtFees=$txtToDate=$txtFromDate="";
$txtName=$txtAddress=$txtPincode=$txtEmail=$txtMobile=$txtDays="";


	echo "<script>alert('Successfully Registration With Us. Please Login Now.');window.location.href='index.php?page=Login.php';</script>";
		
			
			
		}
	
	
	

}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Page Title</title>
</head>
<body>
    <section class="">
  <div class="booking-bg-s tic-book-bg lp pb-5">
    <div class="booking-bg-1">
      <div class="bg-book">
        <div class="spe-title-1 spe-title-wid">
          <h2>Registration <span>Join Now!</span> </h2>
          <div class="hom-tit">
            <div class="hom-tit-1"></div>
            <div class="hom-tit-2"></div>
            <div class="hom-tit-3"></div>
          </div>
        </div>
       
        <div class="book-form">
          <div id="b_form"  class="">
            <div class="form-group">
              <label >Name</label>
              <input name="txtName" type="text" value="<?php echo $txtName; ?>" pattern="[a-zA-Z\s]{1,20}" required id="txtName" class="form-control" />
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label >Email</label>
                  <input name="txtEmail" type="email" value="<?php echo $txtEmail; ?>" required id="txtEmail" class="form-control" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label >Mobile</label>
                  <input name="txtMobile" type="number" min="1000000000" max="9999999999" value="<?php echo $txtMobile; ?>" required id="txtMobile" class="form-control" />
                </div>
              </div>
            </div>
            <div class="form-group">
                  <label >Password</label>
                  <input id="txtPassword" required type="password" name="txtPassword" class="control-panel" value="<?php echo $txtPassword; ?>" />
                </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label >State</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropState","state_master Where state_id=12","state","state_id",$dropState,"State","form-control");
			  ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label >City</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropCity","city_master Where state_id=12","city","city_id",$dropCity,"City","form-control");
			  ?>
                </div>
              </div>
            </div>
           <div class="form-group">
                  <label >Security Question</label>
                  <select id="dropSecQ" required name="dropSecQ">
                  	<option value="">---Select Question---</option>
                  	<option value="What is Your Pet Name?">What is Your Pet Name?</option>
                  	<option value="What is Your Mother Tongue?">What is Your Mother Tongue?</option>
                  	<option value="What is Your Father Ocupation?">What is Your Father Ocupation?</option>
                  </select>
                </div>
            <div class="form-group">
                  <label >Security Answer</label>
                  <input id="txtSecAns" required type="text"  value="<?php echo $txtSecAns; ?>" name="txtSecAns" class="control-panel" />
                </div>
           
            
           
            <div class="form-group">
              <div class="">
                <input type="submit" value="Register For GroundBooking Now" name="btnSave">
              </div>
            </div>
          
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>