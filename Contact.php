<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();
if(isset($_POST['btnSave']))
{
	$txtName = $_POST['txtName'];
	$txtMobileNo = $_POST['txtMobileNo'];
	$txtEmail = $_POST['txtEmail'];
	$txtSubject = $_POST['txtSubject'];
	$txtMessage = $_POST['txtMessage'];
	$data = $db->mysql_funX_ExecuteNonQuery("Insert into contact_master Values(NULL,'$txtName','$txtEmail','$txtSubject','$txtMobileNo','$txtMessage',CURDATE())");
	echo "<script>alert('Successfully Send Your Inquiry. We Will Contact as Soon As Possible.')</script>";
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Page Title</title>
</head>
<body>
<section>
  <div class="training img-pag-contact">
    <div class="tr-pro">
      <div class="inn-title">
        <h2>Gandhinagar : Real Cricket <span> Club</span></h2>
        <p>28800 Orchard Lake Road, Suite 180 Farmington Hills, Gandhinagar. Landmark : Next To Airport</p>
        <span class="con-ph"><i class="fa fa-phone"></i> Phone: +01 3214 6581</span> <span class="con-ph"><i class="fa fa-envelope-o"></i> Email: contact@realsportsclub.com</span> </div>
      <div class="inn-title">
        <h2>Ahemdabad: Real Sports <span> Club</span></h2>
        <p>28800 Orchard Lake Road, Suite 180 Farmington Hills, Ahemedabad. Landmark : Next To Airport</p>
        <span class="con-ph"><i class="fa fa-phone"></i> Phone: +01 3214 6581</span> <span class="con-ph"><i class="fa fa-envelope-o"></i> Email: contact@realsportsclub.com</span> 
        <!-- SOCIAL SHARE --> 
        
      </div>
      <!-- TRAINING BENEFITS -->
      <div class="inn-all-com con-map">
        <h4>Contact Now</h4>
        <p>Fill Free To Contact Now</p>
        <br>
        <div id="b_form"  class="">
          <div class="panel panel-success">
            <div class="panel-heading"> Contact Now </div>
            <div class="panel-body">
              <div class="form-group">
                <label class="">Name</label>
                <input type="text" id="txtName" name="txtName" class="form-control" placeholder="Name" required>
              </div>
              <div class="form-group">
                <label>Mobile No</label>
                <input type="number" id="txtMobileNo" name="txtMobileNo" class="form-control" placeholder="Mobile" required>
              </div>
                 <div class="form-group">
                <label>Email</label>
                <input type="email" id="txtEmail" name="txtEmail" class="form-control" placeholder="Email" required>
              </div>
               <div class="form-group">
                <label>Subject</label>
                <input type="text" id="txtSubject" name="txtSubject" class="form-control" placeholder="Subject" required>
              </div>
              <div class="form-group">
                <label>Message</label>
                <textarea id="txtMessage" name="txtMessage" class="form-control" placeholder="Message" required></textarea>
              </div>
            </div>
            <div class="panel-footer">
             <input type="submit" class="btn btn-success btn-block" value="Send Mail" id="btnSave" name="btnSave">
            </div>
          </div>
         
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>