<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$txtBatchTime=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$txtBatchTime = trim(strtoupper($_POST['txtBatchTime']));
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update batch_timing_master Set batch_timing='$txtBatchTime',status='$dropStatus' Where batch_timing_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate Sport Type.'); window.location.href='Admin.php?page=A_BatchTimeList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select batch_timing_id From batch_timing_master Where batch_timing='$txtBatchTime'");
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into batch_timing_master values(NULL,'$txtBatchTime','$dropStatus')");
			
		echo "<script>alert('Successfully Store Batch Time.');</script>";
		}
		else
		{
			echo "<script>alert('".$txtBatchTime." Batch Time is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from batch_timing_master Where batch_timing_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$txtBatchTime = $row['batch_timing'];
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
  <h1 class="h3 mb-0 text-gray-800">Batch Time Add</h1>
  <a href="Admin.php?page=A_BatchTimeList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">Batch Time Add</div>
  <div class="card-body">
    <div class="form-group">
      <label>Batch Time</label>
      <input name="txtBatchTime" required="required" class="form-control" value="<?php echo $txtBatchTime; ?>" />
     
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
    <a href="Admin.php?page=A_BatchTimeList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>

</div>

<body>
</body>
</html>
