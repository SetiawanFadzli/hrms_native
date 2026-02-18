<?php
	include "function_file/function_cookies.php";
	
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$koneksi=@mysql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=@mysql_select_db("hr_hrms", $koneksi);
	
	$opt1=getMyCookies("opt1");//baca flags status karyawan
	$opt2=getMyCookies("opt2");	//filter
	$id_job=getMyCookies("id_job");	//filter
	
	list($kodejob,$nama)=explode(",",$id_job);
	switch (strtolower($opt2)){
		case "1"://position
			$strfield="positionid";
			break;
		case "2"://experience
			$strfield="experience";
			break;
		case "3"://education
			$strfield="education";
			break;
		case "4"://gender
			$strfield="genderid";
			break;
		case "5"://age
			$strfield="age";
			break;
	}

	$n=0;	
	if ($opt2=="1" || $opt2=="4"){	
		$query="select distinct(".$strfield.") from `hr_rct`.`tbrctpersinfa` where `requestid`='$kodejob'";
		$execute=@mysql_query($query);			
		while ($rd=@mysql_fetch_array($execute)){	
			$n++;	
			$nama=explode(",",$rd[$strfield]);
			$kode[$n]=$nama[1];
												
			$query = "SELECT count(".$strfield.")  as total FROM `hr_rct`.`tbrctpersinfa` ";
			$query .= "where `".$strfield."`='".$rd[$strfield]."' and `requestid`='$kodejob'";				
	
	
			$execute1=@mysql_query($query);
			$row1=@mysql_fetch_array($execute1);
			$totalfield[$n]=$row1['total'];
			//total perrequest
			$query = "SELECT count(requestid) as total FROM `hr_rct`.`tbrctpersinfa` where `requestid`='$kodejob'";
			$execute1=@mysql_query($query);
			$row1=@mysql_fetch_array($execute1);
			$totalreq[$n]=$row1['total'];
			//dalam persen
			$value[$n]=(intval($totalfield[$n]) * 100) / $totalreq[$n];
	
		}
	}elseif ($opt2=="2"){//pengalaman
		
	}elseif ($opt2=="3"){//pendidikan
		
	}elseif ($opt2=="5"){//umur	
		$n++;
		$thn=date('Y');//dapatkan tahun skr
		
		$kode[$n]="1-20";
		$query="select count(*) as total from `hr_rct`.`tbrctpersinfa` where 
		`requestid`='$kodejob' and  ('$thn' - substring(`birthday`,1,4)) between '1' and '20'";
		$execute1=@mysql_query($query);
		$row1=@mysql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		$kode[$n]="21-30";
		$query="select count(*) as `total` from `hr_rct`.`tbrctpersinfa` where 
		`requestid`='$kodejob' and  ('$thn' - substring(`birthday`,1,4)) between '21' and '30'";
		$execute1=@mysql_query($query);
		$row1=@mysql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		$kode[$n]="31-40";
		$query="select count(*) as `total` from `hr_rct`.`tbrctpersinfa` where 
		`requestid`='$kodejob' and  ('$thn' - substring(`birthday`,1,4)) between '31' and '40'";
		$execute1=@mysql_query($query);
		$row1=@mysql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		
		$kode[$n]="41-50";
		$query="select count(*) as `total` from `hr_rct`.`tbrctpersinfa` where 
		`requestid`='$kodejob' and  ('$thn' - substring(`birthday`,1,4)) between '41' and '50'";
		$execute1=@mysql_query($query);
		$row1=@mysql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		$n++;
		
		$kode[$n]="51-60";
		$query="select count(*) as `total` from `hr_rct`.`tbrctpersinfa` where 
		`requestid`='$kodejob' and  ('$thn' - substring(`birthday`,1,4)) between '51' and '60'";
		$execute1=@mysql_query($query);
		$row1=@mysql_fetch_array($execute1);
		$totalfield[$n]=$row1['total'];
		
		for ($i=1;$i<=$n;$i++){
			//total perrequest
			$query = "SELECT count(requestid) as total FROM `hr_rct`.`tbrctpersinfa` where `requestid`='$kodejob'";
			$execute1=@mysql_query($query);
			$row1=@mysql_fetch_array($execute1);
			$totalreq[$i]=$row1['total'];
			//dalam persen
			$value[$i]=(intval($totalfield[$i]) * 100) / $totalreq[$i];	
		}		
	}//endif opt2
		

		//total semuanya
	$total_app=0;
	for ($i=1;$i<=$n;$i++){	
		$total_app+=$totalfield[$i];		
	}
	
	
	$cek=0;
	for ($i=1;$i<=$n;$i++){
		if ($value[$i]+0>0)$cek=1;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>
<link href="../style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script type="text/javascript" language="Javascript" src="JS/jquery-1.4.2.js"></script>
<script type="text/javascript" language="Javascript" src="JS/jquery.fusioncharts.js"></script>
<script language="Javascript" src="JS/FusionCharts.js"></script>
</head>

<body>
<p><span class='organization'>Statistic Applicant</span></p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null </b></p>";
	}else{
?>
<center>
	
  

	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "400",		
		type: "Column3D",
		data: "viewrctstaaplica.php",
		dataFormat: "URIData"
	});
	</script>
	
    
    <table width="500" height="100" border="1">
    	<tr bgcolor="#F3F3F3">
        	<td style="color:#000; font-weight:bold; width:20px">No</td>
            <td style="color:#000; font-weight:bold ">Code</td>           
            <td style="color:#000;font-weight:bold">Count</td>
        </tr>
        <?php
			for ($i=1;$i<=$n;$i++){				
				echo "";
					if (($i==$n)){
						echo "<tr bgcolor=\"#FFF9FA\">
								<td height=\"25\">$i</td>
								<td>$kode[$i]</td>
								<td><a href=\"javascript:Popup('viewgraphlistmanpower.php?data=$kode[$i]')\">$totalfield[$i]</a></td>
								</tr>";					
					}else{
						echo "<tr>
								<td height=\"25\">$i</td>
								<td>$kode[$i]</td>
								<td><a href=\"javascript:Popup('viewgraphlistmanpower.php?data=$kode[$i]')\">$totalfield[$i]</a></td>
								</tr>";				
					}
				if ($i==$n){
				echo "<tr bgcolor=\"#F3F3F3\">
					<td colspan=2 height=\"25\">Total $criteria</td>
					<td >$total_app</td>	
				</tr>";					
				}
			}
		?>
    </table>
    </center>
<?php
	}
?>

<script type="text/javascript">
 <!--
  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     }
 //-->
</script>
</body>
</html>