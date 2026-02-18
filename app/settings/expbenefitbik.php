<?php
	
	// require ("function_file/function_crypt.php");	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	// echo "9=>".$server."<br/>";
	// echo "10=>".$user."<br/>";
	// echo "11=>".$pass."<br/>";
	
	$koneksi=@mysql_connect($server, $user, $pass)
	or die ("Gagal Koneksi ke server.Error".mysql_error());
	$pilih_db=mysql_select_db("hr_hrms_emi",$koneksi)
	or die ("Gagal pilih database.Error".mysql_error());
	
	// include "../../function_file/function_getsys.php";
	// echo "masuk";
	// exit;
	$S="select * from `tbempinfa";
	$Q=mysql_query($S);
	while($D=mysql_fetch_array($Q)){
		// echo "S->".$D['firstname']."<br/>";
	}
	
	// getSystem();			
	
	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$brtb="border: 1px solid #666;";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #CCC;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$groupname=$_GET['groupName'];
	$grouptType=$_GET['grouptType'];
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=employeenegara.xls');
	
	/*$S="SELECT `credit` FROM `tbempinfa`";
	$Q=mysql_query($S);
	while($D=mysql_fetch_array($Q,1)){
		echo "46 =>".$Q['credit'];
		echo "<br/>";
	}*/
	
	
	// echo $groupname;
	// exit;
	$output="<table>
				<tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $fw\">Employee ID</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb width: 185px; $fw\">Name</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Kode Negara</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Kode Provinsi</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">Kode Kota/Kabupaten</td>";
	
	
	$output.="</tr>";
	$N=0;
	
	$dateexp=date('Y-m')."-01";
	$FROM="`tbpayothertranska` INNER JOIN `tbempinfa` on `tbpayothertranska`.`empid`=`tbempinfa`.`empid`";	
	//$QUERY="SELECT * FROM ".$FROM."";
	
	// echo "66=>".$grouptType."<br/>";
	//$QUERY="SELECT * FROM ".$FROM."";
	// exit;
	
	
	$QUERY="SELECT * FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active' ORDER BY `firstname`";
	//$query="SELECT * FROM `tbempinfa` where `empststsid`='3,not active'";
	
	$MYSQL=mysql_query($QUERY);
	//$MYSQL
	while($R=mysql_fetch_array($MYSQL)){
		
		$fullname = $R['firstname']." ".$R['midname']." ".$R['lastname'];
		//$fullname = $R['firstname']." ".$R['midname']." ".$R['lastname'];
		$output.="<tr>
					<td align=\"center\" style=\"$brb $fs\">". $R["empid"] ."</td>
					<td align=\"left\" style=\"$brb\">". $fullname ."</td>
					<td align=\"center\" style=\"$brb $fs\"></td>
					<td align=\"center\" style=\"$brb $fs\"></td>
					<td align=\"center\" style=\"$brb $fs\"></td>";
		
		// $output.="<td align=\"center\" style=\"$brb $fs\">".$groupname."</td>";
		// $output.="<td align=\"center\" style=\"$brb $fs\">".$grouptType."</td>";
		$output.="</tr>";
	}

	echo "</table>";
	echo $output;
	
	/*Last Update 2016-03-16 By Azzli*/