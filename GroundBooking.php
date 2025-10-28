<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<section>
        <div class="lp">
            <div>

                <!-- TRAINING BENEFITS -->
                <div class="events ev-po-1 ev-po-com">
                    <div class="ev-po-title">
                        <h3>Ground Registration</h3>
                        <p>Ground Registration Data</p>
                    </div>
                    <table class="myTable">
                        <tbody>
                            <tr>
                                <th>#</th>
                                <th>Booking No</th>
                                <th>Booking For</th>
                                <th class="e_h1">Contact Person</th>
                                <th>Address</th>
                                <th>Registration</th>
                                <th>Amount</th>
                                <th>Apply Date</th>
                                <th>Status</th>
                            </tr>
                            <?php 
							$data = $db->mysql_funX_GetDataSet("SELECT gbm.*, gbfm.groung_booking_for,gbpm.price_per_day, sm.state,cm.city FROM `ground_booking_master` as gbm INNER Join gound_booking_for_master as gbfm On gbm.gound_booking_for_id = gbm.gound_booking_for_id Inner Join ground_booking_pricing_master as gbpm On gbm.ground_booking_pricing_id = gbpm.ground_booking_pricing_id Inner Join state_master as sm On gbm.state_id = sm.state_id Inner Join city_master as cm On gbm.city_id = cm.city_id Where gbm.user_id=".$_SESSION['user']."");
			$count=1;
				foreach($data as $row)
				{
							
							
							?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo $row['booking_no']; ?></td>
                                <td><?php echo $row['groung_booking_for']; ?></td>
                                <td class="e_h1">
                                <?php echo $row['contact_person_name']; ?>
                                </td>
                                <td>
                                <p>
                                <?php echo $row['address']; ?>
                                <br />
                                <?php echo $row['city']."/".$row['state']."-".$row['pincode']; ?>
                                </p>
                                </td>
                                <td>
                                 <?php echo $row['booking_start_date']."/".$row['booking_end_date']; ?>
                                 <br />
                                 <small>Days : <?php echo $row['booking_days']; ?> / Price/Day :- <i class="fa fa-ruppe"></i><?php echo $row['price_per_day']; ?></small>
                                </td>
                                <td>
                                <?php echo $row['total_amount']; ?>
                                </td>
                                <td>
                                <?php echo $row['booking_date']; ?>
                                </td>
                                <td>
                                <?php echo $row['payment_status']; ?>
                                </td>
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
</body>
</html>