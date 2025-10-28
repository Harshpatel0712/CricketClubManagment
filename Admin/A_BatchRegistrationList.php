<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Batch Registration List</h1>
  </div>
<div class="card">
  <div class="card-header">Batch Registration List</div>
  <div class="card-body">
   <?php 
	 
	include("../App_Code/DBFunctions.php");
$db=new DBFunction();

	$db->mysql_funX_GridView("batch_registration_master","batch_registration_id, contact_person_name as Name, from_date as FromDate, to_date as ToDate, amount as Fees, barch_registration_date as RegDate, status as Status","batch_registration_id","Admin.php?page=A_BatchRegistrationList.php","#","table");
	 
	 ?>
  
  
  </div>
</div>
<body>
</body>
</html>
