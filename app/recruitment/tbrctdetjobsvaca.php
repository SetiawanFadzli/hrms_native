<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$id_jobs=getMyCookies("idvacancy"); 
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Employee Request For Job Request</title>
		<?php echo $grabber; ?>
		<script language="javascript">
			function changeBG(varID, eventMouse){
				if (eventMouse == 1){
					window.document.getElementById(varID).style.background="#F5F5F5";
				}else{
					window.document.getElementById(varID).style.background="#FFFFFF";	
				}
			}

			function clickIMG(linkdirect){
				window.location=linkdirect;
			}


			$(function()
			{
				$('#link_content').colorbox({opacity:0.3});
			});
		</script>
	</head>
	<!--FORM===================================================================================================================-->
	<body>
		<p class="title_top_content">Detail Vacancy</p>
		<?php 
			$query="SELECT * FROM `tbrctjobsvacancya` where `requestid`='$id_jobs'";
			$mys=sql_query($query);
		
			while ($r=sql_fetch_array($mys)){
				list($kode,$nama)=explode(",",$r['title']);
				list($idpost,$namapost)=explode(",",$r['positionrequired']);
				echo "Advertised : ".$r['start_date']." | Closing Date : ".$r['end_date']."<br><br><br>";
		?>
				<center>
					<font color="#990000 " size="+2"> <?php echo strtoupper($r['request_name'])?></font>
				</center>
			<?php
				if ($namapost<>""){
			?>
					<center><font color="#000000" size="+2"> <?php echo strtoupper($nama)." ( $namapost )";?></font></center>
			<?php
				}else{
			?>
					<center><font color="#000000" size="+2"> <?php echo strtoupper($nama);?></font></center>
			<?php
				}
			
				if($r['rangesal1']!='' and $r['rangesal2']!=''){
			?>
					<font color="#000000" size="+2"> <?php echo "Salary : ".number_format($r['rangesal1'], 0, '.', ',')." - ".number_format($r['rangesal2'], 0, '.', ',');?></font>
					<br/>
			<?php	
				}
			?>
					<font color="#000000" size="+2"> <?php echo "Required : ".$r['numperson']." person ";?></font>
					<br/>
			<?php
				if($r['empstatus']!=''){
					list($statusEmpID,$statusEmpNAME)=explode(",",$r['empstatus']);
			?>			
					<font color="#000000" size="+2"> <?php echo "Status : ".$statusEmpNAME;?></font> 
			<?php
				}
			?>
			<?php	
				$qq="SELECT * FROM `tbttitlea` where `titleid`='$kode' and `branchfrid`='$r[department]' and `companyid`='$r[company]'";//ambil detail title
				$mysql=sql_query($qq);
				$dt=sql_fetch_array($mysql);
				$sqlquery="SELECT * FROM `tbttitlea_duties` WHERE `titleid`='$dt[titleid]' ";//duties	
				$Rquery=sql_query($sqlquery);
			?>
		<?php 
			}
			
			$empid=getMyCookies("keico_empid");
			$s="SELECT * FROM `tbrctpersinfa` where empid='$empid'";
			$q=sql_query($s);
			$num=sql_num_rows($q);
			
			if(($num=="") || ($num==0)){ 
		
		?>
			<center><a href='<?php echo $uri; ?>?menu=tbrctpersinfa.php&id=<?php echo $id_jobs;?>' id="link_jobs" ><font style="font-size:25px">Apply Jobs</font></a></center>
		<?php
			}
		?>
	</body>
</html>