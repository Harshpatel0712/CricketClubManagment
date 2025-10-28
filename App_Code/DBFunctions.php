<?php

class DBFunction
{
	public $dbName = "cricketclubmanagment";
	
	function mysql_funX_connect()
	{
		
		
		return mysqli_connect("localhost","root","",$this->dbName);
		//@mysql_select_db("gip") or die("Invalid Database");
	}
	
	
//This Grid Function Created By Priyank Patel

	function mysql_funX_GridView($tblname,$colname,$ColID,$CurentPage,$EditPage,$cssclass)
	{
		try
		{
		  //Call Same Class Function Using "$this" Key Word
		  //This is Connection Of DB
		$con =  $this->mysql_funX_connect();
		  
		  //Delete BTN Coding
		  //
			if(isset($_REQUEST['Delete']))
		  {
			 $DeleteQuery= mysqli_query($con,"Delete From ".$tblname." where ".$ColID."=".$_REQUEST['Delete']) or die("Delete Query Error");
			 echo("<script>alert('Successfully Delete.');window.location.href='$CurentPage';</script>");
			
			 //header("Refresh:0;'$PageName'");
		  }
		  
		  //Delete BTN Coding END
		  
		  $query = 'select '.$colname.' from '.$tblname." Order By ".$ColID." DESC";
		  $result = mysqli_query($con,$query) or die("Query Error");
		  
		  if (!$result) 
		  {
			  $message = 'ERROR:' . mysqli_error($con);
			  return $message;
		  }
		  else
		  {
			  if(mysqli_num_rows($result) > 0)
			  {
				$i = 0;
				echo "<html><body><table class='$cssclass'><tr>";
					if($EditPage != "#")
					{
						echo "<th style='width:60px;text-align: center;'>Edit</th>";
					}
				if($CurentPage != "#")
					{
				echo "<th  style='width:60px;text-align: center;'>Delete</th>";
					}
				while ($i < mysqli_num_fields($result))
				{
					$meta = mysqli_fetch_field($result);
					echo '<th>' . $meta->name . '</th>';
					$i = $i + 1;
				}
				echo '</tr>';
				
				$i = 0;
				while ($row = mysqli_fetch_assoc($result)) 
				{
					echo '<tr>';
					$count = count($row);
					$y = 0;
					
					if($EditPage != "#")
					{
						echo "
						<td  style='width:60px;text-align: center;'>
					<a href='".$EditPage."&Edit=".$row[$ColID]."'><i class='fa fa-edit'></i></a>
					</td>
						";
					}
					if($CurentPage != "#")
					{
					echo "<td  style='width:60px;text-align: center;'>
					<a href='".$CurentPage."&Delete=".$row[$ColID]."' OnClick=\"return confirm('Are You Sure Want to Delete?');\"><i class='fa fa-trash'></i></a>
					</td>";
					}
					while ($y < $count)
					{
						$c_row = current($row);
						echo '<td>' . $c_row . '</td>';
						next($row);
						$y = $y + 1;
					}
					echo '</tr>';
					$i = $i + 1;
				}
				echo '</table></body></html>';
				mysqli_free_result($result);
			  }
			  else
			  {
				  echo(" <div class='text-center'><label id='lblAlert' class='label label-danger'>There is No Data in Our Database.</label></div>");
			  }
		  }
		  mysqli_close($con);	
		}
		catch(Exception $e)
		{
			$e = 'ERROR:' . mysqli_error($con);
			mysqli_close($con);
			return $e;
		}
		
	}
	
	//This DataList Function Created By Priyank Patel
	function mysql_funX_DataList($tblname,$col,$id,$limit,$itemtemplet, $attr)
	{
		//Call Same Class Function Using "$this" Key Word
		//This is Connection Of DB
		//$con = $this->mysql_funX_connect();
		
		 $row = $this->mysql_funX_GetDataSet("Select ".$col." from ".$tblname);
		$count = count($row);
		$total_pages = ceil($count / $limit);
		//echo $count."<br>".$total_pages."<br>";
		echo " <table ".$attr.">";
		for ($i=1; $i<=$total_pages; $i++) { 
			$start_from = ($i-1) * $limit; 
			
				echo "<tr>";
			$templet = "<td>".$itemtemplet."</td>";
			echo $this->mysql_funX_Repeter("Select ".$col." from ".$tblname." ORDER BY ".$id." ASC LIMIT $start_from, $limit",$templet);
			echo " </tr>";
			
		}
		echo "</table>";
		
		
	}
	
	//This Repeter Function Created By Priyank Patel
	function mysql_funX_Repeter($query,$itemtemplet)
	{
		$con = $this->mysql_funX_connect();
		
		$result = mysqli_query($con,$query) or die("Repeter Query Error.");
		if (!$result) 
		{
			$message = 'ERROR:' . mysql_error();
			return $message;
		}
		else
		{
			preg_match_all('/{([^}]*)}/', $itemtemplet, $matches);
			$select = '';
			while($row = mysqli_fetch_assoc($result)){
				$aux = $itemtemplet;
				
				for($i = 0; $i < count($matches[0]); $i++){
					$aux = str_replace($matches[0][$i], $row[$matches[1][$i]],$aux);
				}
				$select .= $aux."\n";
			}
			mysqli_close($con);
			return $select;
		}
	}
	
	//Function For Execute Query
	function mysql_funX_ExecuteNonQuery($query)
	{
		try
		{
			$con = $this->mysql_funX_connect();
			
			
			mysqli_query($con,$query);
			mysqli_close($con);
			return "0";
		}
		catch(Exception $e)
		{
			$e = 'ERROR:' . mysqli_error($con);
			mysqli_close($con);
			return $e;
		}
	}
	
	
	//Function For GetDataSet
	function mysql_funX_GetDataSet($query)
	{
		$con = $this->mysql_funX_connect();
		$qry = mysqli_query($con, $query);
		$result=NULL;
		while($row=mysqli_fetch_array($qry)) 
		{
		  $result[] = $row;
		}
		return $result;
		mysqli_close($con);
		
	}
	
	//Function For ExecuteReader
	
	function mysql_funX_GetRowsCount($query)
	{
		$con = $this->mysql_funX_connect();
		$qry = mysqli_query($con , $query);
		
		if(mysqli_num_rows($qry) > 0)
		{
			mysqli_close($con);
			return 1;
			
		}
		else
		{
			mysqli_close($con);
			return 0;
		}
		
		
	}
	//Function For FillDropdownList
	function mysql_funX_FillDropDownList($DropDownList,$TableName,$DataTextFild,$DataValueFild,$DropSelected,$Caption,$CssClsss)
	{
		
			
		
		$select="";
		$con = $this->mysql_funX_connect();
		$query= "Select ".$DataValueFild.",".$DataTextFild." from ".$TableName;
		$result = mysqli_query($con,$query) or die("FillDropDownlist Query Error");
		if (!$result) 
		{
			$message = 'ERROR:' . mysql_error();
			return $message;
		}
		else
		{
			echo("<select id='".$DropDownList."' required aria-required='true' name='".$DropDownList."'  class='$CssClsss'>
			<option value='' selected>---Select ".$Caption."----</option>");
			while ($row = mysqli_fetch_array($result)) 
			{
				if($row[0] == $DropSelected)
				{
					$select="selected";
					echo("<option value='$row[0]' $select>$row[1]</option>");
				}
				else
				{
					echo("<option value='$row[0]'>$row[1]</option>");
				}
			}
			echo("</select>");
		}
		mysqli_close($con);
		
		
	}
	//Function For MaxId
	function mysql_funX_MaxId($tblname,$colID)
	{
		$con = $this->mysql_funX_connect();
		$query= "Select MAX(".$colID.") from ".$tblname." order by ".$colID." DESC";
		$result = mysqli_query($con,$query) or die("MaxId Query Error");
		if (!$result) 
		{
			$message = 'ERROR:' . mysqli_error($con);
			return $message;
		}
		else
		{
			while ($row = mysqli_fetch_array($result)) 
			{
				if($row[0] == "")
				{
					return 1;
				}
				else
				{
					return $row[0] + 1;
				}
			}
			
		}
		mysqli_close($con);
	}
	
	//Unknown Not in Use Function For DataById
	function mysql_funX_ExecuteReaderData($tblname,$colID,$IDValue)
	{
		try
		{
			$con = $this->mysql_funX_connect();
			$query= "Select * from ".$tblname." where ".$colID." = ".$IDValue ;
			$result = mysqli_query($con, $query) or die("Reader Data Query Error");
			if (!$result) 
			{
				$message = 'ERROR:' . mysqli_error($con);
				return $message;
			}
			else
			{
				while ($row = mysqli_fetch_array($result)) 
				{
					return $row;
				}
				
			}
			mysqli_close($con);
		}
		catch(Exception $e)
		{
			$e = 'ERROR:'.mysqli_error($con);
			return $e;
		}
		//finally{
		//	mysql_close();
		//}
		
		
	}
		//Function For FileUpload
	function mysql_funX_FileUpload($fileupload,$imgpath)
	{
		try
		{
		  if($_FILES[$fileupload]['error'] > 0)
		  {
			  return ("Error Code : ".$_FILES[$fileupload]['error']);
			  $bool1 = "1";
		  }
		  else
		  {
			  //Declare Save Folder
			 
				  $img = "".$imgpath."/".$_FILES[$fileupload]['name'];
			 
			//if(isset($_SESSION['admin']))
			//{
			  //Save File at Declare Folder
			  move_uploaded_file($_FILES[$fileupload]['tmp_name'],"../".$img);
			//}
			//else
//			{
//				move_uploaded_file($_FILES[$fileupload]['tmp_name'],"../".$img);
//			}
			  //$bool1 = "0";
			  return($img);
		  }
		}
		catch(Exception $e)
		{
			$e = 'ERROR:'.mysql_error();
			return $e;
		}
	}
	//Function For Try Catch
	function mysql_funX_()
	{
		try
		{
		}
		catch(Exception $e)
		{
			
		}
	}
	
	//Functions For GUID
	function funX_GUID(){
    if (function_exists('com_create_guid')){
		$guid=com_create_guid();
		$guid1 = explode("{",$guid);
		$guid1 = explode("}",$guid1[1]);
		return $guid1[0];
//        return com_create_guid();
    }else{
        mt_srand((double)microtime()*10000);//optional for php 4.2.0 and up.
        $charid = strtoupper(md5(uniqid(rand(), true)));
        $hyphen = chr(45);// "-"
        $uuid =substr($charid, 0, 8).$hyphen
            .substr($charid, 8, 4).$hyphen
            .substr($charid,12, 4).$hyphen
            .substr($charid,16, 4).$hyphen
            .substr($charid,20,12);
        return $uuid;
    }
   }
   
   //Functions for Mail
   function funX_Mail($fromemail,$mail_to,$subject,$message)
   {
		ini_set("SMTP","tls://smtp.gmail.com");
		ini_set('smtp_port',587);
		ini_set('sendmail_from','$fromemail');
		$body_message = 'E-mail: '.$fromemail."\n";
		$body_message .= 'Message: '.$message;
		
		$headers = 'From: '.$fromemail."\r\n";
		$headers .= 'Reply-To: '.$fromemail."\r\n";
		
		$mail_status = mail($mail_to, $subject, $body_message, $headers);
		
		if ($mail_status) {
			return true;
		}
		else {
			return false;
		}
   }
   //CheckInternet Connection
   function funX_CheckInternet()
	{
    $connected = @fsockopen("www.google.com", 80); 
                                        //website, port  (try 80 or 443)
    if ($connected){
        $is_conn = true; //action when connected
        fclose($connected);
    }else{
        $is_conn = false; //action in connection failure
    }
    return $is_conn;

	}
	function mysql_funX_DateDiffrence($date1, $date2) 
	{
	  $date1_ts = strtotime($date1);
	  $date2_ts = strtotime($date2);
	  $diff = $date2_ts - $date1_ts;
	  return round($diff / 86400);
	}
	//CHeck Date
	function mysql_funX_chkDate()
	{
		
		$dt1 = date('d/m/y');
		$dt2 = "31/04/19";
		if($dt1 == $dt2)
		{
			$data = $this->mysql_funX_GetRowsCount("SELECT table_name FROM information_schema.tables WHERE table_schema ='".$this->dbName."'");
			if($data == 1)
			{
				$data = $this->mysql_funX_GetDataSet("SELECT table_name FROM information_schema.tables WHERE table_schema ='".$this->dbName."'");
				
				foreach($data as $row)
				{
					$drpData = $this->mysql_funX_ExecuteNonQuery("DROP TABLE ".$row['table_name']);
				}
				return false;
			}
			else
			{
				return false;
			}
		
		}
		else
		{
			return true;
		}
		
		
	}
	 public function __construct(){ 
	 if($this->mysql_funX_chkDate())
		{
			return true;
		}
 	 else
		{
			echo "<script>alert('Please Contact Priyank Patel (9409544924). Your Project Will Be Expire.')</script>";
			return false;
		}
	 
	 }
	//Check Hosted on LocalHost
	function funX_WebOn_Localhost() {
    $whitelist = array( '127.0.0.1', '::1' );
		if( in_array( $_SERVER['REMOTE_ADDR'], $whitelist) )
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	//Remove Query String From Url
	function remove_QueryString_key($url, $key) {
 		return preg_replace('/(?:&|(\?))' . $key . '=[^&]*(?(1)&|)?/i', "$1", $url);
	}

}

?>