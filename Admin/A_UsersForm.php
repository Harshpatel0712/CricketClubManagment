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
  <h1 class="h3 mb-0 text-gray-800"><?php echo $_REQUEST['User']; ?> Form</h1>
  <?php 
  
  if($_REQUEST['type'] == "3")
  {
  ?>
  <a href="Admin.php?page=A_UsersList.php&User=<?php echo $_REQUEST['User']; ?>&type=<?php echo $_REQUEST['type']; ?>" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a>
  <?php 
  }
  ?>
  
  </div>
<div class="card">
  <div class="card-header">Batch Time Add</div>
  <div class="card-body">
    <div class="form-group">
      <label>Batch Time</label>
      <select name="txtBatchTime" class="form-control">
      </select>
    </div>
    <div class="form-group">
      <label>STATUS</label>
      <select name="dropStatus" class="form-control">
        <option>ACTIVE</option>
        <option>DEACTIVE</option>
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
<?php 
  }
else
{
	header("Loaction:Admin.php");
}
?>

