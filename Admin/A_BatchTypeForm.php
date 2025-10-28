<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$txtBatchType=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$txtBatchType = trim(strtoupper($_POST['txtBatchType']));
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update batch_type_master Set batch_type='$txtBatchType',status='$dropStatus' Where batch_type_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate Batch Type.'); window.location.href='Admin.php?page=A_BatchTypeList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select batch_type_id From batch_type_master Where batch_type='$txtBatchType'");
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into batch_type_master values(NULL,'$txtBatchType','$dropStatus')");
			
		echo "<script>alert('Successfully Store Batch Type.');</script>";
		}
		else
		{
			echo "<script>alert('".$txtBatchType." Batch Type is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from batch_type_master Where batch_type_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$txtBatchType = $row['batch_type'];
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
  <h1 class="h3 mb-0 text-gray-800">BatchType Add</h1>
  <a href="Admin.php?page=A_BatchTypeList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">BatchType Add</div>
  <div class="card-body">
    <div class="form-group">
      <label>Batch Type</label>
      <input name="txtBatchType"  required="required" pattern="[a-zA-Z\s]{1,20}" title="Batch Type should only contain Chatecter in 1 to 20. e.g. local" maxlength="20" class="form-control" value="<?php echo $txtBatchType; ?>" />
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
    <a href="Admin.php?page=A_BatchTypeList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>

</div>

<body>
</body>
</html>
