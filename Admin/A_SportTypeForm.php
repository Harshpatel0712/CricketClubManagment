<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$txtSportType=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$txtSportType = trim(strtoupper($_POST['txtSportType']));
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update sport_type_master Set sport_type='$txtSportType',status='$dropStatus' Where sport_type_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate Sport Type.'); window.location.href='Admin.php?page=A_SportTypeList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select sport_type_id From sport_type_master Where sport_type='$txtSportType'");
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into sport_type_master values(NULL,'$txtSportType','$dropStatus')");
			
		echo "<script>alert('Successfully Store Sport Type.');</script>";
		}
		else
		{
			echo "<script>alert('".$txtSportType." Sport Type is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from sport_type_master Where sport_type_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$txtSportType = $row['sport_type'];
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
  <h1 class="h3 mb-0 text-gray-800">SPORT TYPE LIST</h1>
  <a href="Admin.php?page=A_SportTypeList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">SPORT TYPE LIST</div>
  <div class="card-body">
    <div class="form-group">
      <label>SPORT TYPE</label>
      <input name="txtSportType" required="required" pattern="[a-zA-Z\s]{1,20}" title="Sport Type should only contain Chatecter in 1 to 20. e.g. local" class="form-control" value="<?php echo $txtSportType; ?>" />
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
    <a href="Admin.php?page=A_SportTypeList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>


</div>

<body>
</body>
</html>
