<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$dropBookingType=$txtPricingPerDay=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$dropBookingType = $_POST['dropBookingType'];
	$txtPricingPerDay = $_POST['txtPricingPerDay'];
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update ground_booking_pricing_master Set gound_booking_for_id=$dropBookingType,price_per_day=$txtPricingPerDay,status='$dropStatus' Where ground_booking_pricing_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate Ground Pricing.'); window.location.href='Admin.php?page=A_GroundBookingPricingList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select ground_booking_pricing_id From ground_booking_pricing_master Where gound_booking_for_id=$dropBookingType");
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into ground_booking_pricing_master values(NULL,$dropBookingType,$txtPricingPerDay,'$dropStatus')");
			
		echo "<script>alert('Successfully Store Ground Pricing.');</script>";
		}
		else
		{
			echo "<script>alert('Ground Pricing is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from ground_booking_pricing_master Where ground_booking_pricing_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$dropBookingType = $row['gound_booking_for_id'];

		$txtPricingPerDay = $row['price_per_day'];
		$dropStatus = $row['status'];
	}
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Ground Booking Pricing Add</h1>
  <a href="Admin.php?page=A_GroundBookingPricingList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">Ground Booking Pricing Add</div>
  <div class="card-body">
     <div class="form-group">
      <label>Booking Type</label>
       <?php
       		  $db->mysql_funX_FillDropDownList("dropBookingType","gound_booking_for_master","groung_booking_for","gound_booking_for_id",$dropBookingType,"Booking Type","form-control");
			  ?>
     
    </div>
    <div class="form-group">
      <label>Ground Price / Day</label>
      <input name="txtPricingPerDay" type="number" required="required" class="form-control"  value="<?php echo $txtPricingPerDay; ?>"/>
    </div>
    <div class="form-group">
      <label>STATUS</label>
       <select name="dropStatus" class="form-control">
        <option <?php if($dropStatus == "ACTIVE"){echo "selected";} ?>  value="ACTIVE">ACTIVE</option>
        <option <?php if($dropStatus == "DEACTIVE"){echo "selected";} ?> value="DEACTIVE">DEACTIVE</option>
      </select>
    </div>
  </div>
  <div class="card-footer text-center">
    <button type="submit" class="btn btn-primary btn-lg" name="btnSave"><i class="fa fa-save"></i>&nbsp;Save</button>
    <a href="Admin.php?page=A_GroundBookingPricingList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>
</div>

<body>
</body>
</html>
