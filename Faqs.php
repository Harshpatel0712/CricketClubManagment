<?php 
//include("App_Code/DBFunctions.php");
//$db=new DBFunction();

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Page Title</title>
</head>
<body>
<!-- SECTION: TRAINING -->
<section>
  <div class="lp">
    <div> 
      
      <!-- TRAINING BENEFITS -->
      <div class="events ev-po-1 ev-po-com">
        <div class="ev-po-title">
          <h3>FAQ's List</h3>
          <p>Faqs Lists</p>
        </div>
        <table class="myTable">
          <tbody>
            <tr>
              <th>FAQs</th>
            </tr>
            <?php 
			$data = $db->mysql_funX_GetDataSet("Select * from faqs_master");
			foreach($data as $row)
			{
			
			?>
            <tr>
              <td style="padding:1.25pc !important;"><h4><?php echo $row["faqs_ques"]; ?></h4>
                <p><?php echo $row["faqs_ans"]; ?></p></td>
            </tr>
            <?php 
			}
			?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<!--SECTION: BLOG POSTS-->
</body>
</html>