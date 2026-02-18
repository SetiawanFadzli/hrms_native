<?php
		include "../connhr_bgt.php";
		include "../function_file/function_crypt.php";
		  
		$project=$_GET["data"];
		
		$query="select * from `tbbgtlista` where `projectid`='$project' LIMIT 1";
		$mysql=mysql_query($query);	
		while($r=mysql_fetch_array($mysql)){
			$query = "SELECT * FROM `tbbgtprocessa` ";
			$query .= "where `projectid`='$project'";	
			$execute=mysql_query($query);
			while($row=mysql_fetch_array($execute)){
				$value[2]+=floatval(decrypt($row['grandtotal']));
			}
				
			$data[1]="Budget Available";
			$data[2]="Budget Use";
			$value[1]=floatval(decrypt($r['budget_amount'])) - $value[2];
		}
				  
		echo "<graph caption='Project ID => $project' xAxisName='Description' yAxisName='Amount' numberPrefix=''>";
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 
			
		for ($i=1;$i<=2;$i++) {
			echo "<set name='$data[$i]' value='$value[$i]' color='$colors[$i]' />";
		}
				  
		echo "</graph>";
?>