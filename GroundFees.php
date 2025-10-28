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
                        <h3>Ground Booking FEES</h3>
                        <p>Fees Mangment of Ground</p>
                    </div>
                    <table class="myTable">
                        <tbody>
                            <tr>
                                <th>#</th>
                                <th>BOOKING FOR</th>
                                <th>PRICE PER DAY</th>
                            </tr>
                            <?php 
							$data = $db->mysql_funX_GetDataSet("SELECT gbpm.*, gbfm.groung_booking_for FROM `ground_booking_pricing_master` as gbpm Left Outer JOIN gound_booking_for_master as gbfm on gbpm.gound_booking_for_id = gbfm.gound_booking_for_id");
							$count=1;
				foreach($data as $row)
				{
							
							
							?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo $row['groung_booking_for']; ?></td>
                                <td><?php echo $row['price_per_day']; ?></td>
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