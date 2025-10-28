<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();
if(isset($_SESSION['user']))
{

$txtSubject=$txtMessage="";


	$hid="none";
if(isset($_POST['btnSave']))
{
	$txtSubject = $_POST['txtSubject'];
	$txtMessage = $_POST['txtMessage'];

			
			$data = $db->mysql_funX_ExecuteNonQuery("Insert into feedback_master values(NULL,".$_SESSION['user'].",'$txtSubject','$txtMessage',curdate())");
			$txtSubject=$txtMessage="";


	echo "<script>alert('Successfully Send Feedback To Admin.')</script>";
		
			
			
		
	
	
	

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>

<section class="mt-5">
  <div class="booking-bg-s tic-book-bg lp pb-5">
  <br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />

    <div class="booking-bg-1">
      <div class="bg-book">
        <div class="spe-title-1 spe-title-wid">
          <h2>Feedback <span>Send Now!</span> </h2>
          <div class="hom-tit">
            <div class="hom-tit-1"></div>
            <div class="hom-tit-2"></div>
            <div class="hom-tit-3"></div>
          </div>
        </div>
       
        <div class="book-form">
          <div id="b_form"  class="">
            <div class="form-group">
              <label >Subject</label>
              <input name="txtSubject" type="text" value="<?php echo $txtSubject; ?>" pattern="[a-zA-Z\s]{1,250}" required id="txtSubject" class="form-control" />
            </div>
          
            <div class="form-group">
                  <label >Message</label>
                  <textarea name="txtMessage" id="txtMessage" required="required"><?php echo $txtMessage; ?></textarea>
                </div>
            
            
           
            <div class="form-group">
              <div class="">
                <input type="submit" value="Send Feedback Now" name="btnSave">
              </div>
            </div>
          
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



</body>
</html>
<?php 
}
else
{
	echo "<script>window.location.href='index.php';/script>";
}

?>