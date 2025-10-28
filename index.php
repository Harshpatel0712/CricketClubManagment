<?php 
session_start();
include("App_Code/DBFunctions.php");
$db=new DBFunction();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Cricket Club Managment</title>
    <!-- META TAGS -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- FAV ICON(BROWSER TAB ICON) -->
    <link rel="apple-touch-icon" sizes="57x57" href="icon/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="icon/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="icon/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="icon/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="icon/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="icon/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="icon/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="icon/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="icon/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="icon/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="icon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="icon/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="icon/favicon-16x16.png">
<link rel="manifest" href="icon/manifest.json">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="icon/ms-icon-144x144.png">
<meta name="theme-color" content="#ffffff">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700%7CMontserrat:300,500%7COswald:400,500" rel="stylesheet">

    <!-- FONTAWESOME ICONS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <!-- ALL CSS FILES -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap.css">

    <!-- MOB.CSS ONLY FOR MOBILE AND TABLET VIEWS -->
    <link rel="stylesheet" href="css/mob.css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->



</head>

<body>
<form method="post">
    <!-- Preloader -->
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>

    <!--SECTION: LEFT MENU-->
    <section>
        <!-- LEFT SIDE NAVIGATION MENU -->
        <div class="menu">
            <ul>
                <!-- MAIN MENU -->
                <li>
                    <a href="index.php" class="menu-lef-act"><img src="images/icon/s1.png" alt=""> Home</a>
                </li>
                <li>
                    <a href="index.php?page=About.php"><img src="images/icon/about.png" alt=""> About</a>
                </li>
                <li>
                    <a href="index.php?page=Faqs.php"><img src="images/icon/f1.png" alt=""> FAQ's</a>
                </li>
                <li>
                    <a href="index.php?page=Gallery.php"><img src="images/icon/c7.png" alt=""> Gallery</a>
                </li>
               		
                <li>
                    <a href="index.php?page=Registration.php"><img src="images/icon/r2.png" alt=""> Join Club</a>
                </li>				
                <li>
                    <a href="index.php?page=Login.php"><img src="images/icon/r1.png" alt=""> Login</a>
                </li>
                <li>
                    <a href="Admin/Login.php"><img src="images/icon/r1.png" alt=""> Admin Login</a>
                </li>
                <li>
                    <a href="index.php?page=Contact.php"><img src="images/icon/cy5.png" alt=""> Contact Us</a>
                </li>
            </ul>
        </div>

        <!-- RIGHT SIDE NAVIGATION MENU -->
        <!-- MOBILE MENU(This mobile menu show on 0px to 767px windows only) -->
        <div class="mob-menu">
            <span><i class="fa fa-bars" aria-hidden="true"></i></span>
        </div>
        <div class="mob-close">
            <span><i class="fa fa-times" aria-hidden="true"></i></span>
        </div>
    </section>
	
	<!-- TOP BAR -PHONE EMAIL AND TOP MENU -->
    <section class="i-head-top">
        <div class="i-head row">
			<!-- TOP CONTACT INFO -->
            <div class="i-head-left i-head-com col-md-6">
                <ul>
                    <li><a href="#">phone: +91 9876543210</a>
                    </li>
                    <li><a href="#">Email: info@royalcricketclub.in</a>
                    </li>
                </ul>
            </div>
			<!-- TOP FIXED MENU -->
            <div class="i-head-right i-head-com col-md-6 col-sm-12 col-xs-12">
                <ul>
                    <li class="top-scal"><a href="index.php?page=BatchRegistration.php"><i class="fa fa-ticket" aria-hidden="true"></i> Batch Registration</a>
                    </li>
                    <li class="top-scal-1"><a href="index.php?page=GroundRegistration.php"><i class="fa fa-registered" aria-hidden="true"></i> Groud Booking</a>
                    </li>
                     </li>
                    <li class="top-scal-1"><a href="index.php?page=GroundFees.php"><i class="fa fa-registered" aria-hidden="true"></i> Groud Booking Pricing</a>
                    </li>
                    <?php 
                    if(isset($_SESSION['user']))
                    {

                    
                    ?>
                    <li><a href="#" class="tr-menu"><i class="fa fa-chevron-down" aria-hidden="true"></i>
                    Welcome 
                                        <?php 
                                        $data = $db->mysql_funX_GetDataSet("Select * from user_master Where user_id='".$_SESSION['user']."'");
                                        foreach($data as $row)
                                        {
                                            echo $row["name"];
                                        }
                                        ?>
                                        
                                        
                     </a>
                        <div class="cat-menu">

                            <div class="cbb2-home-nav-bot mob-hid">
                                <ul>
                                    <li>One of the  Best Sports Club forever <span>Call us on: +91 3214 6581</span>
                                    </li>
                                    <?php 
                                    if($_SESSION['role'] == "2")
                                    {

                                    
                                    ?>
                                    <li><a href="index.php?page=BatchBooking.php" class="cbb2-ani-btn"><i class="fa fa-clock" aria-hidden="true"></i> BatchBooking</a>
                                    </li>
                                    <?php 
                                    }
                                    else if($_SESSION['role'] == "4")
                                    {

                                    
                                    ?>
<li><a href="index.php?page=GroundBooking.php" class="cbb2-ani-btn"><i class="fa fa-trophy" aria-hidden="true"></i> Ground Booking</a>
                                    </li>
                                    <?php 
                                    }
                                    ?>
                                    <li><a href="index.php?page=FeedBack.php" class="cbb2-ani-btn"><i class="fa fa-lock" aria-hidden="true"></i> Send Feedback</a>
                                    </li>
                                    <li><a href="Logout.php" class="cbb2-ani-btn"><i class="fa fa-lock" aria-hidden="true"></i> Logout</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </li>
                   <?php 
                    }
                   ?>
                </ul>
            </div>
        </div>
    </section>
    <?php 
					if(isset($_REQUEST['page']))
					{
						include($_REQUEST['page']);
					}
					else
					{
						include("Home.php");
					}
					
					?>
    <!--SECTION: HEADER AND BANNER-->
 

	<!-- SEARCH BOX -->

    <!--SECTION: UPCOMING SPORTS EVENTS-->
    
 
    <!--SECTION: FOOTER-->
    
    <!--Footer-->
    <section>
        <!-- FOOTER: COPY RIGHTS -->
        <div class="fcopy">
            <div class="lp copy-ri row">
                <div class="col-md-6 col-sm-12 col-xs-12">Copyright © 2019 Royal Cricket Club. All Rights Reserved.</div>
                <div class="col-md-6 foot-privacy text-right">
                    Design & Develop By Growmore Developers
                </div>
            </div>
        </div>
    </section>
    <!--== Bootstrap & Latest JS ==-->
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.js"></script>
    <script src="js/custom.js"></script>
	


    </form>

</body>
</html>