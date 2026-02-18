<?php
	include "../function_file/function_cookies.php";
	
		$myFile = "../syshrms.dat";
		$fh = @fopen($myFile, 'r');
		$data = @explode("^=^", fread($fh, filesize($myFile)));
		@fclose($fh);
			
		$server=$data[0];
		$user=$data[1];
		$pass=$data[2];
		
		$koneksi=@mysql_connect($server, $user, $pass);
		$pilih_db=@mysql_select_db("hr_bgt", $koneksi);
		
		include "../function_file/function_crypt.php";
		  
		$username=getMyCookies("keico_username");
		$datefr=getMyCookies("startdate_graphics");
		$datetl=getMyCookies("enddate_graphics");
		$n=0;
		
		$query="select * from `tbtprocntrcta`";
		$mysql=@mysql_query($query);	
		while($r=@mysql_fetch_array($mysql)){
			$projectid[$n]=$r['projectid'];
			$value[$n]=0;
			$query = "SELECT * FROM `tbbgtprocessa` ";
			$query .= "where `projectid`='".$projectid[$n]."' and `datet` between '$datefr' and '$datetl'";	
			$execute=@mysql_query($query);
			while($row=@mysql_fetch_array($execute)){
				$value[$n]+=floatval(decrypt($row['grandtotal']));
			}
				
			$n++;
		}
				  
		echo "<graph caption='Budgeting Use For Project' xAxisName='Project ID' yAxisName='Amount' numberPrefix=''>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=0;$i<$n;$i++) {
			echo "<set name='$projectid[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>