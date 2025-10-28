<?php 
if(isset($_REQUEST['User']) && isset($_REQUEST['type']))
  {
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800"><?php echo $_REQUEST['User']; ?> List</h1>
  <?php 
  
  if($_REQUEST['type'] == "3")
  {
  ?>
  <a href="Admin.php?page=A_UsersForm.php&User=<?php echo $_REQUEST['User']; ?>&type=<?php echo $_REQUEST['type']; ?>" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i>&nbsp;Add New</a>
  <?php 
  }
  ?>
  
  </div>
<div class="card">
  <div class="card-header"><?php echo $_REQUEST['User']; ?> List</div>
  <div class="card-body">
        <?php 
	 
	include("../App_Code/DBFunctions.php");
$db=new DBFunction();

	$db->mysql_funX_GridView("user_master Where user_role_id = ".$_REQUEST['type']."","user_id, name as Name, email as Email, mobile as Mobile, reg_date as RegDate, status as Status","user_id","Admin.php?page=A_UsersList.php","#","table");
	 
	 ?>
  
  </div>
</div>
<body>
</body>
</html>
<?php 
  }
else
{
	header("Loaction:Admin.php");
}
?>
