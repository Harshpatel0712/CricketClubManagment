<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$dropSportType=$txtBatchFees=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$dropSportType = $_POST['dropSportType'];
	$txtBatchFees = $_POST['txtBatchFees'];
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update batch_fees_master Set sport_type_id=$dropSportType,batch_fees=$txtBatchFees,status='$dropStatus' Where batch_fees_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate Batch Fees.'); window.location.href='Admin.php?page=A_BatchFeesList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select batch_fees_id From batch_fees_master Where batch_fees='txtBatchFees' and sport_type_id=$dropSportType");
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into batch_fees_master values(NULL,$dropSportType,$txtBatchFees,'$dropStatus')");
			
		echo "<script>alert('Successfully Store Batch Fees.');</script>";
		}
		else
		{
			echo "<script>alert('".$txtBatchFees." Batch Fees is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from batch_fees_master Where batch_fees_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$dropSportType = $row['sport_type_id'];

		$txtBatchFees = $row['batch_fees'];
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
  <h1 class="h3 mb-0 text-gray-800">Batch Fees Form</h1>
  <a href="Admin.php?page=A_BatchFeesList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">Batch Fees Form</div>
  <div class="card-body">
    <div class="form-group">
      <label>SPORT TYPE</label>
       <?php
       		  $db->mysql_funX_FillDropDownList("dropSportType","sport_type_master","sport_type","sport_type_id",$dropSportType,"Sport Type","form-control");
			  ?>
     
    </div>
    <div class="form-group">
      <label>Batch Fees</label>
      <input name="txtBatchFees" type="number" required="required" class="form-control"  value="<?php echo $txtBatchFees; ?>"/>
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
    <a href="Admin.php?page=A_BatchFeesList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>
</div>

<body>
</body>
</html>
