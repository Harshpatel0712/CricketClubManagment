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
                        <h3>Batch Registration</h3>
                        <p>Batch Registration Data</p>
                    </div>
                    <table class="myTable">
                        <tbody>
                            <tr>
                                <th>#</th>
                                <th>BatchType</th>
                                <th>Timing</th>
                                <th>SportType</th>
                                <th class="e_h1">Contact Person</th>
                                <th>Address</th>
                                <th>Registration</th>
                                <th>Apply Date</th>
                                <th>Status</th>
                            </tr>
                            <?php 
							$data = $db->mysql_funX_GetDataSet("SELECT brm.*, btm.batch_type,bt.batch_timing,stm.sport_type,sm.state,cm.city FROM `batch_registration_master` as brm INNER Join batch_type_master as btm On brm.batch_type_id = btm.batch_type_id Inner JOIN batch_timing_master as bt On brm.batch_timing_id = bt.batch_timing_id Inner Join sport_type_master as stm On brm.sport_type_id = stm.sport_type_id Inner Join state_master as sm On brm.state_id = sm.state_id Inner Join city_master as cm On brm.city_id = cm.city_id Where brm.user_id=".$_SESSION['user']."");
							$count=1;
				foreach($data as $row)
				{
							
							
							?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo $row['batch_type']; ?></td>
                                <td><?php echo $row['batch_timing']; ?></td>
                                <td><?php echo $row['sport_type']; ?></td>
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
                                <i class="fa fa-ruppe"></i><?php echo $row['amount']; ?>
                                <br />
                                 <?php echo $row['from_date']."/".$row['to_date']; ?>
                                </td>
                                <td>
                                <?php echo $row['barch_registration_date']; ?>
                                </td>
                                <td>
                                <?php echo $row['status']; ?>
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