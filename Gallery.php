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
        <div class="lp spe-bot-red-3">
            <div class="inn-title">
                <h2><i class="fa fa-check" aria-hidden="true"></i> Gallery <span>Ground Photos</span></h2>
                <p>Becoming a gym certified personal fitness trainer is your foundation for success. gym is the only personal trainer certification program that integrates</p>
            </div>
            <div class="hom-top-trends row">
                <!--TOP TRENDINGS-->
                <?php 
				$data = $db->mysql_funX_GetDataSet("Select * from gallery_master");
				foreach($data as $row)
				{
					
				?>
                <div class="col-md-3">
                    <div class="hom-trend" style="height:410px; overflow:auto">
                        <div class="hom-trend-img">
                            <img class="img-responsive" src="<?php echo $row['gallery_img']; ?>" alt="">
                        </div>
                        <div class="hom-trend-con">
                            <span><i class="fa fa-futbol-o" aria-hidden="true"></i><?php echo $row['g_date']; ?></span>
                            <a href="football.html">
                                <h4><?php echo $row['gallery_title']; ?></h4>
                            </a>
                            <p><?php echo $row['gallery_dis']; ?></p>
                        </div>
                    </div>
                </div>
                <?php 
				}
				?>
                <!--TOP TRENDINGS-->
                
            </div>
        </div>
    </section>
    <!--SECTION: BLOG POSTS-->
</body>
</html>