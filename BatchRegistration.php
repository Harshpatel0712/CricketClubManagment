<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();
$dropSportType=$dropBatch=$dropBatchTime=$dropState=$dropCity=$txtFees=$txtToDate=$txtFromDate=$txtEmail="";
$txtName=$txtAddress=$txtPincode=$txtMobile="";
if(isset($_POST['btnCalculate']))
{
	$txtName = $_POST['txtName'];
	$dropSportType = $_POST['dropSportType'];
	$dropBatch = $_POST['dropBatch'];
	$dropBatchTime = $_POST['dropBatchTime'];
	$dropState = $_POST['dropState'];
	$dropCity = $_POST['dropCity'];
	$txtAddress = $_POST['txtAddress'];
	$txtPincode = $_POST['txtPincode'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtToDate = $_POST['txtToDate'];
	$txtFees = $_POST['txtFees'];
	$dropSportType = $_POST['dropSportType'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtEmail = $_POST['txtEmail'];
	$txtMobile = $_POST['txtMobile'];
	
	$txtToDate = date('Y-m-d', strtotime("+12 months $txtFromDate"));
	$data = $db->mysql_funX_GetDataSet("Select * from batch_fees_master Where sport_type_id=$dropSportType");
	foreach($data as $row)
	{
		$txtFees = $row['batch_fees'];
	}
}
if(isset($_POST['btnSave']))
{
	$txtName = $_POST['txtName'];
	$dropSportType = $_POST['dropSportType'];
	$dropBatch = $_POST['dropBatch'];
	$dropBatchTime = $_POST['dropBatchTime'];
	$dropState = $_POST['dropState'];
	$dropCity = $_POST['dropCity'];
	$txtAddress = $_POST['txtAddress'];
	$txtPincode = $_POST['txtPincode'];
	$txtFromDate = $_POST['txtFromDate'];
	$txtToDate = $_POST['txtToDate'];
	$txtFees = $_POST['txtFees'];
	$txtEmail = $_POST['txtEmail'];
	$txtMobile = $_POST['txtMobile'];

	$uid= 0;
	if(isset($_SESSION['user']))
	{
		$uid = $_SESSION['user'];
	}
	else
	{
		$query="Select * from user_master Where email='$txtEmail' or mobile='$txtMobile'";
		$data = $db->mysql_funX_GetRowsCount($query);
		if($data == 1)
		{
			$data = $db->mysql_funX_GetDataSet($query);
			foreach($data as $row)
			{
				$uid = $row["user_id"];
			}
		}
		else
		{
			$pass = rand(100000,999999);
			$data = $db->mysql_funX_ExecuteNonQuery("Insert into user_master values(NULL,2,'$txtName','$txtEmail','$txtMobile','$pass',$dropState,$dropCity,'','',curdate(),'Active')");
			$data = $db->mysql_funX_GetDataSet("Select user_id from user_master Where email='$txtEmail' or mobile='$txtMobile'");
			foreach($data as $row)
			{
				$uid = $row["user_id"];
			}
		
			
			
		}
	}
	
	
	
	$data = $db->mysql_funX_ExecuteNonQuery("Insert into batch_registration_master Values(NULL,$dropBatch,$dropBatchTime,$dropSportType,'$txtName',$uid,$dropState,$dropCity,'$txtAddress', '$txtPincode','$txtFromDate','$txtToDate',$txtFees,CURDATE(),'Active')");
	
	if($data == 0)
	{
		
	$dropSportType=$dropBatch=$dropBatchTime=$dropState=$dropCity=$txtFees=$txtToDate=$txtFromDate="";
$txtName=$txtAddress=$txtPincode=$txtEmail=$txtMobile="";
	echo "<script>alert('Successfully Send Your Batch Registration. We Will Contact as Soon As Possible.')</script>";
	}
	else
	{
		echo "<script>alert('Something Wrong.')</script>";
		//echo "Insert into batch_registration_master Values(NULL,$dropBatch,$dropBatchTime,$dropSportType,'$txtName',0,$dropState,$dropCity,'$txtAddress', '$txtPincode','$txtFromDate','$txtToDate',$txtFees,CURDATE(),'Active')";
	}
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
<section class="">
  <div class="booking-bg-s tic-book-bg lp pb-5">
    <div class="booking-bg-1">
      <div class="bg-book">
        <div class="spe-title-1 spe-title-wid">
          <h2>Batch Registration <span>Join Now!</span> </h2>
          <div class="hom-tit">
            <div class="hom-tit-1"></div>
            <div class="hom-tit-2"></div>
            <div class="hom-tit-3"></div>
          </div>
        </div>
        <div class="book-succ">Thank you for booking with us.</div>
        <div class="book-form">
          <div id="b_form"  class="">
            <div class="form-group">
              <label >Name</label>
              <input name="txtName" type="text" value="<?php echo $txtName; ?>" pattern="[a-zA-Z\s]{1,20}" required id="txtName" class="form-control" />
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label >Email</label>
                  <input name="txtEmail" type="email" value="<?php echo $txtEmail; ?>" required id="txtEmail" class="form-control" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label >Mobile</label>
                  <input name="txtMobile" type="number" min="1000000000" max="9999999999" value="<?php echo $txtMobile; ?>" required id="txtMobile" class="form-control" />
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label >Sport Type</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropSportType","sport_type_master","sport_type","sport_type_id",$dropSportType,"Sport Type","form-control");
			  ?>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label >Batch Type</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropBatch","batch_type_master","batch_type","batch_type_id",$dropBatch,"Batch Type","form-control");
			  ?>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label >Batch Time</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropBatchTime","batch_timing_master","batch_timing","batch_timing_id",$dropBatchTime,"Batch Time","form-control");
			  ?>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label >State</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropState","state_master Where state_id=12","state","state_id",$dropState,"State","form-control");
			  ?>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label >City</label>
                  <?php
       		  $db->mysql_funX_FillDropDownList("dropCity","city_master Where state_id=12","city","city_id",$dropCity,"City","form-control");
			  ?>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label >Address</label>
              <textarea id="txtAddress" required name="txtAddress" class="control-panel"><?php echo $txtAddress; ?></textarea>
            </div>
            <div class="form-group">
              <label >Pincode</label>
              <input id="txtPincode" required type="number" name="txtPincode" class="control-panel" value="<?php echo $txtPincode; ?>" />
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label >From Date</label>
                  <input id="txtFromDate" required type="date"  name="txtFromDate" class="control-panel" value="<?php echo $txtFromDate;?>" />
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="">
                <input type="submit" value="Calculate Now" name="btnCalculate">
              </div>
            </div>
            <div class="form-group">
              <label >To Date</label>
              <input id="txtToDate" required readonly type="date"  value="<?php echo $txtToDate; ?>" name="txtToDate" class="control-panel" />
            </div>
            <div class="form-group">
              <label >Fees</label>
              <input id="txtFees" required readonly type="number"  name="txtFees" value="<?php echo $txtFees; ?>" class="control-panel" />
            </div>
            <div class="form-group">
              <div class="">
                <input type="submit" value="Register For Batch Now" name="btnSave">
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