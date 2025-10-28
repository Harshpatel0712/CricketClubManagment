<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$txtFAQQue=$txtFAQAns=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$txtFAQQue = trim($_POST['txtFAQQue']);
	$txtFAQAns = trim($_POST['txtFAQAns']);
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update faqs_master Set faqs_ques='$txtFAQQue', faqs_ans='$txtFAQAns',status='$dropStatus' Where faqs_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate FAQs List.'); window.location.href='Admin.php?page=A_FAQsList.php';</script>";
		}
	}
	else
	{
		$data = $db->mysql_funX_GetRowsCount("Select faqs_id From faqs_master Where faqs_ques='$txtFAQQue'");
		if($data  == 0)
		{
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into faqs_master values(NULL,'$txtFAQQue', '$txtFAQAns','$dropStatus')");
			
		echo "<script>alert('Successfully FAQs List.');</script>";
		}
		else
		{
			echo "<script>alert('".$txtFAQQue." FAQs List is AllReady Exist.');</script>";
		}
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from faqs_master Where faqs_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$txtFAQQue = $row['faqs_ques'];
		$txtFAQAns = $row['faqs_ans'];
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
  <h1 class="h3 mb-0 text-gray-800">FAQs Form</h1>
  <a href="Admin.php?page=A_FAQsList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">SPORT SUBB TYPE</div>
  <div class="card-body">
    <div class="form-group">
      <label>Faq's Questions</label>
      <textarea class="form-control" id="txtFAQQue" required="required" name="txtFAQQue"><?php echo $txtFAQQue;?></textarea>
    </div>
    <div class="form-group">
      <label>FAQ's Ans</label>
       <textarea class="form-control" id="txtFAQAns" required="required" name="txtFAQAns"><?php echo $txtFAQAns; ?></textarea>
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
    <a href="Admin.php?page=A_FAQsList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>
</div>

<body>
</body>
</html>
