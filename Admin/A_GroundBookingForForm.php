<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$txtGroundBookingFor=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$txtGroundBookingFor = trim(strtoupper($_POST['txtGroundBookingFor']));
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update gound_booking_for_master Set groung_booking_for='$txtGroundBookingFor',status='$dropStatus' Where gound_booking_for_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate GroundBooking Type.'); window.location.href='Admin.php?page=A_GroundBookingForList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select gound_booking_for_id From gound_booking_for_master Where groung_booking_for='$txtGroundBookingFor'");
	
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into gound_booking_for_master values(NULL,'$txtGroundBookingFor','$dropStatus')");
			
		echo "<script>alert('Successfully Store GroundBooking Type.');</script>";
		}
		else
		{
			echo "<script>alert('".$txtGroundBookingFor." GroundBooking Type is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from gound_booking_for_master Where gound_booking_for_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$txtGroundBookingFor = $row['groung_booking_for'];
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
  <h1 class="h3 mb-0 text-gray-800">Ground Booking For Add</h1>
  <a href="Admin.php?page=A_GroundBookingForList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">Ground Booking For Add</div>
  <div class="card-body">
        <div class="form-group">
      <label>Ground Booking For</label>
      <input name="txtGroundBookingFor" required="required" class="form-control" value="<?php echo $txtGroundBookingFor; ?>" />
     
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
    <a href="Admin.php?page=A_GroundBookingForList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>
</div>

<body>
</body>
</html>
