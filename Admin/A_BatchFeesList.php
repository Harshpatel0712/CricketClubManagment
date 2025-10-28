<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">BatchFees Management</h1>
  <a href="Admin.php?page=A_BatchFeesForm.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i>&nbsp;Add New</a></div>
<div class="card">
  <div class="card-header">BatchFees Management</div>
  <div class="card-body">
   <?php 
	 
	include("../App_Code/DBFunctions.php");
$db=new DBFunction();

	$db->mysql_funX_GridView("batch_fees_master","*","batch_fees_id","Admin.php?page=A_BatchFeesList.php","Admin.php?page=A_BatchFeesForm.php","table");
	 
	 ?>
  </div>
</div>
<body>
</body>
</html>
