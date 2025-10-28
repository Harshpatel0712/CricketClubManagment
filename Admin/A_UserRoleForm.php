<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">UserRole Add</h1>
  <a href="Admin.php?page=A_UserRoleList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">UserRole</div>
  <div class="card-body">
    <div class="form-group">
      <label>User Role</label>
      <select name="txtUserRole"  class="form-control">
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
    <a href="Admin.php?page=A_UserRoleList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>
</div>

<body>
</body>
</html>
