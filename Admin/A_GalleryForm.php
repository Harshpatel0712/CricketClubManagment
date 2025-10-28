<?php 
include("../App_Code/DBFunctions.php");
$db=new DBFunction();
$dropSportType=$txtGalleryTitle=$imgFile=$txtGalleryDiscription=$dropStatus="";

if(isset($_POST['btnSave']))
{
	$dropSportType = $_POST['dropSportType'];
	$txtGalleryTitle = $_POST['txtGalleryTitle'];
	$txtGalleryDiscription = $_POST['txtGalleryDiscription'];
	
	$imgFile = $db->mysql_funX_FileUpload("imgFile","img");
	$dropStatus = $_POST['dropStatus'];
	if(isset($_REQUEST['Edit']))
	{
		if($_FILES['imgFile']['error'] > 0)
		{
			$imgFile = $_POST['hidImg'];
		}
		$id = $_REQUEST['Edit'];
		$val = $db->mysql_funX_ExecuteNonQuery("Update gallery_master Set sport_type_id=$dropSportType,gallery_title='$txtGalleryTitle',gallery_img='$imgFile', gallery_dis='$txtGalleryDiscription',status='$dropStatus' Where gallery_id=$id");
		if($val == "0")
		{
			echo "<script>alert('Successfully Upate Gallary Upload.'); window.location.href='Admin.php?page=A_GalleryList.php';</script>";
		}
	}
	else
	{
		
			$val = $db->mysql_funX_ExecuteNonQuery("Insert Into gallery_master values(NULL,$dropSportType,'$txtGalleryTitle', '$imgFile', '$txtGalleryDiscription', curdate(),'$dropStatus')");
			
		echo "<script>alert('Successfully Store Gallary.');</script>";
		
		
		
	}
	
	
}

if(isset($_REQUEST['Edit']))
{
	$data = $db->mysql_funX_GetDataSet("Select * from gallery_master Where gallery_id = ".$_REQUEST['Edit']."");
	foreach($data as $row)
	{
		$dropSportType = $row['sport_type_id'];
		$txtGalleryTitle = $row['gallery_title'];
		$imgFile = $row['gallery_img'];
		$txtGalleryDiscription = $row['gallery_dis'];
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
  <h1 class="h3 mb-0 text-gray-800">Gallery Add</h1>
  <a href="Admin.php?page=A_GalleryList.php" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-angle-left fa-sm text-white-50"></i>&nbsp;Back</a></div>
<div class="card">
  <div class="card-header">Gallery Add</div>
  <div class="card-body">
     <div class="form-group">
      <label>Sport Type</label>
         <?php
       		  $db->mysql_funX_FillDropDownList("dropSportType","sport_type_master","sport_type","sport_type_id",$dropSportType,"Sport Type","form-control");
			  ?>
     
    </div>
    <div class="form-group">
      <label>Gallery Title</label>
      <input name="txtGalleryTitle" required="required" class="form-control" value="<?php echo $txtGalleryTitle; ?>" />
     
    </div>
    <div class="form-group">
      <label>Image</label>
      <div class="row">
      	<div class="col-md-10">
        	<input name="imgFile" type="file" <?php if(!isset($_REQUEST['Edit'])){echo "required";} ?> class="form-control"/>
            
        	<input name="hidImg" type="hidden" value="<?php echo $imgFile; ?>" class="form-control"/>
        </div>
        <div class="col-md-2">
        	<img src="<?php echo "../".$imgFile; ?>" style="height:100px; width:100%; object-fit:contain" />
        </div>
      </div>
    </div>
    <div class="form-group">
      <label>Gallery Discription</label>
      <textarea name="txtGalleryDiscription" required="required" class="form-control"><?php echo $txtGalleryDiscription; ?></textarea>
     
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
    <a href="Admin.php?page=A_GalleryList.php" class="btn btn-danger btn-lg">&times;&nbsp;Cancle</a></div>
</div>

<body>
</body>
</html>
