<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();
$dropGroundBookingType=$dropBatch=$dropBatchTime=$dropState=$dropCity=$txtFees=$txtToDate=$txtFromDate=$hidGroundBookingId=$txtEmail=$txtDays="";
$txtName=$txtAddress=$txtPincode=$txtMobile=$msg="";
$msgBlock="none";
$amount=$days=0;
function dateDiff($date1, $date2) 
	{
	  $date1_ts = strtotime($date1);
	  $date2_ts = strtotime($date2);
	  $diff = $date2_ts - $date1_ts;
	  return round($diff / 86400);
	}
	$hid="none";
	
if(isset($_POST['btnCalculate']))
{
	$txtName = $_POST['txtName'];
	$dropGroundBookingType = $_POST['dropGroundBookingType'];
	$dropState = $_POST['dropState'];
	$dropCity = $_POST['dropCity'];
	$txtAddress = $_POST['txtAddress'];
	$txtPincode = $_POST['txtPincode'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtToDate = $_POST['txtToDate'];
	$txtFees = $_POST['txtFees'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtToDate = $_POST['txtToDate'];
	$txtEmail = $_POST['txtEmail'];
	$txtMobile = $_POST['txtMobile'];
	$txtDays = dateDiff($txtFromDate, $txtToDate);
	
	$data = $db->mysql_funX_GetDataSet("Select * from ground_booking_pricing_master Where gound_booking_for_id=$dropGroundBookingType");
	foreach($data as $row)
	{
		$txtFees = $row['price_per_day'] * $txtDays;
		$hidGroundBookingId= $row['ground_booking_pricing_id'];
	}
	$hid="block";
}
if(isset($_POST['btnSave']))
{
	$txtName = $_POST['txtName'];
	$dropGroundBookingType = $_POST['dropGroundBookingType'];
	$dropState = $_POST['dropState'];
	$dropCity = $_POST['dropCity'];
	$txtAddress = $_POST['txtAddress'];
	$txtPincode = $_POST['txtPincode'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtToDate = $_POST['txtToDate'];
	$txtFees = $_POST['txtFees'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtToDate = $_POST['txtToDate'];
	$txtEmail = $_POST['txtEmail'];
	$txtMobile = $_POST['txtMobile'];
	$txtDays = $_POST['txtDays'];
	$hidGroundBookingId = $_POST['hidGroundBookingId'];

	$uid= 0;
	if(isset($_SESSION['user']))
	{
		$uid = $_SESSION['user'];
	}
	else
	{
		$query="Select * from user_master Where email='$txtEmail' or mobile='$txtMobile'";
		$data = $db->mysql_funX_GetRowsCount($query);
		if($data == 1)
		{
			$data = $db->mysql_funX_GetDataSet($query);
			foreach($data as $row)
			{
				$uid = $row["user_id"];
			}
		}
		else
		{
			$pass = rand(100000,999999);
			$data = $db->mysql_funX_ExecuteNonQuery("Insert into user_master values(NULL,4,'$txtName','$txtEmail','$txtMobile','$pass',$dropState,$dropCity,'','',curdate(),'Active')");
			$data = $db->mysql_funX_GetDataSet("Select user_id from user_master Where email='$txtEmail' or mobile='$txtMobile'");
			foreach($data as $row)
			{
				$uid = $row["user_id"];
			}
		
			
			
		}
	}
	
	
	$bookingNo = rand(100000,999999);
	$data = $db->mysql_funX_ExecuteNonQuery("Insert into ground_booking_master Values(NULL,'$bookingNo',$dropGroundBookingType,$hidGroundBookingId,$uid,'$txtName',$dropState,$dropCity,'$txtAddress', '$txtPincode','$txtFromDate','$txtToDate',$txtDays,$txtFees,'Booking','UnPaid',CURDATE())");
	
	if($data == 0)
	{
		$msgBlock="block";
		$amount = $txtFees / 70;
$_SESSION['user'] = $uid;
$_SESSION['groundBookNo'] = $bookingNo;
$day = $txtDays;
	$dropGroundBookingType=$dropBatch=$dropBatchTime=$dropState=$dropCity=$txtFees=$txtToDate=$txtFromDate="";
$txtName=$txtAddress=$txtPincode=$txtEmail=$txtMobile=$txtDays="";

$msg="<p class='text-center'>Successfully Send Your Ground Booking Registration. Please Note Down Your Booking No For Any Inquiry. We Will Contact as Soon As Possible.</p> <br><h1 class='text-center'>Your Booking No Is ".$bookingNo."</h1>";
	echo "<script>alert('Successfully Send Your Ground Booking Registration. Please Note Down Your Booking No For Any Inquiry. We Will Contact as Soon As Possible.')</script>";
	}
	else
	{
		echo "<script>alert('Something Wrong.')</script>";
		//echo "Insert into batch_registration_master Values(NULL,$dropBatch,$dropBatchTime,$dropGroundBookingType,'$txtName',0,$dropState,$dropCity,'$txtAddress', '$txtPincode','$txtFromDate','$txtToDate',$txtFees,CURDATE(),'Active')";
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
          <h2>Ground Registration <span>Join Now!</span> </h2>
          <div class="hom-tit">
            <div class="hom-tit-1"></div>
            <div class="hom-tit-2"></div>
            <div class="hom-tit-3"></div>
          </div>
        </div>
       <?php 
	   if($msgBlock == "block")
	   {
	   
	   ?>
        <div class="alert alert-success"><?php echo $msg; ?>
        <br>
        <br>
        <h2 class="text-center">Pay Now From Paypal :- <a target="_blank" class="btn btn-warning" href="https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=realcricketclub@paypal.com&item_name=<?php echo "Booking For Ground Booking and Booking No Is ".$bookingNo;?>&amount=<?php echo $amount; ?>&quantity=<?php echo $days; ?>&currency_code=USD"><i class="fa fa-paypal"></i> PAY NOW</a></h2>
        </div>
        <?php 
	   }
		?>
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
              <label >Ground Booking For</label>
              <?php
       		  $db->mysql_funX_FillDropDownList("dropGroundBookingType","gound_booking_for_master","groung_booking_for","gound_booking_for_id",$dropGroundBookingType,"Ground Booking For","form-control");
			  ?>
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label >State</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropState","state_master Where state_id=12","state","state_id",$dropState,"State","form-control");
			  ?>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label >City</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropCity","city_master Where state_id=12","city","city_id",$dropCity,"City","form-control");
			  ?>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label >Pincode</label>
                  <input id="txtPincode" required type="number" name="txtPincode" class="control-panel" value="<?php echo $txtPincode; ?>" />
                </div>
              </div>
            </div>
            <div class="form-group">
              <label >Address</label>
              <textarea id="txtAddress" required name="txtAddress" class="control-panel"><?php echo $txtAddress; ?></textarea>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label >From Date</label>
                  <input id="txtFromDate" required type="date"  name="txtFromDate" class="control-panel" value="<?php echo $txtFromDate;?>" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label >To Date</label>
                  <input id="txtToDate" required type="date"  value="<?php echo $txtToDate; ?>" name="txtToDate" class="control-panel" />
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="">
                <input type="submit" value="Calculate Now" name="btnCalculate">
              </div>
            </div>
              <div class="form-group">
              <label >Days</label>
              <input id="txtDays" required readonly type="number"  name="txtDays" value="<?php echo $txtDays; ?>" class="control-panel" />
              <input id="hidGroundBookingId" type="hidden"  name="hidGroundBookingId" value="<?php echo $hidGroundBookingId; ?>" class="control-panel" />
            </div>
            <div class="form-group">
              <label >Fees</label>
              <input id="txtFees" required readonly type="number"  name="txtFees" value="<?php echo $txtFees; ?>" class="control-panel" />
              <input id="hidGroundBookingId" type="hidden"  name="hidGroundBookingId" value="<?php echo $hidGroundBookingId; ?>" class="control-panel" />
            </div>
            <?php 
			if($hid == "block")
			{
			?>
            <div class="form-group">
              <div class="">
                <input type="submit" value="Register For GroundBooking Now" name="btnSave">
              </div>
            </div>
            <?php 
			}
			?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>