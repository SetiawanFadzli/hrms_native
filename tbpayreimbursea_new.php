<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require ("function_file/function_crypt.php");	
	getSystem();

	$valuemenu="tbpaylistreimbursea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Reimburse";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$page=1;
	}

	if($_POST["save"]){
		$empid=$_POST['empid'];
	  	$datepicker = $_POST['datepicker'];
		$stmnt=$_POST['stmnt'];
		$ttl_amount = $_POST['ttl_amount'];
	  	$strdesc = $_POST['strdesc'];
	  	$acc=($_POST['approved']=="on")?"c":"u";
	  	$accname=$_POST['acc'];	
  		$cover=$_POST['cover'];
		$no=$_POST['no'];
		$no2=$_POST['no2'];
		
		for($i=1;$i<=10;$i++){
			$desc[$i]=$_POST['desc'.$i];
			$count_day[$i]=$_POST['count_day'.$i];
			$amount[$i]=$_POST['amount'.$i];
  		}
		
		
		 save();
	}else{
  		$no2 = getMyCookies("noletterpay");
		$query="select * from `hr_pay`.`tbpayreimbursea` where `no`='$no2'";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$no=$r['no'];
			$empid=$r['empid'];
			$datepicker=$r['date_treat'];
			$stmnt=$r['stmnt'];
			$strdesc=$r['strdesc'];
			$acc=$r['approved'];
			$ttl_amount=$r['ttl_amount'];
			$cover=$r['cover'];
			
			for($i=1;$i<=10;$i++){
				if(!empty($r['desc'.$i])){
					$desc[$i]=$r['desc'.$i];
					$count_day[$i]=$r['count_day'.$i];
					$amount[$i]=$r['amount'.$i];
				}
			}
		}
		
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	if(!empty($empid)){
		$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		}
	}
	
	// save process
	function save() {
  		global $msg;global $empid;global $datepicker;global $stmnt;global $strdesc;global $ttl_amount;global $process;
  		global $acc;global $desc;global $amount;global $count_day;global $keico_username;global $now;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $cek;global $grpglasses;global $cover;global $no2;global $no;
		
				$awal_date=date("Y-m-d",mktime(0,0,0,1,1,substr($datepicker,0,4)));
				$cek_tgl=cal_days_in_month(CAL_GREGORIAN,12,substr($datepicker,0,4));
				$akhir_date=date("Y-m-d",mktime(0,0,0,12,$cek_tgl,substr($datepicker,0,4)));
				
				$query_infa="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
				$exec=@mysql_query($query_infa);
				while($data=@mysql_fetch_array($exec)){
					$Glass_Grp=$data['glassesid'];
					$Empstsid=$data['empstsid'];
					$Hiredate=$data['hiredate'];
					
				}
				
				//cek anak
				$query_Chl="select * from `hr_emp`.`tbempfamilya` where `empid`='$empid' and `status_family`='Children'";
				$Pro_Chl=@mysql_query($query_Chl);
				$Num_Child=@mysql_num_rows($Pro_Chl);
				//medical
				$Med_Nom=0;
				$QRY_Med="select * from `hr_pay`.`tbpaymedbudget` where `empid`='$empid' and `year`='".substr($datepicker,0,4)."'";
				
				$Exec=@mysql_query($QRY_Med);
				while($DT_Med=@mysql_fetch_array($Exec)){
					$Med_Nom=decrypt($DT_Med['value']);
				}
				
				if(!empty($Glass_Grp)){
					$query_glass="select * from `hr_pay`.`tbpayglassesa` where `glassesgrp`='$Glass_Grp' and 
					('$datepicker' between `datefr` and `datetl`) order by datefr asc limit 1 ";
					$exec_glass=@mysql_query($query_glass);
					while($dpt_glass=@mysql_fetch_array($exec_glass)){
						$Glass_Nom=$dpt_glass['glasses'];
						$Glass_Year=$dpt_glass['glassesyr'];
						$Frame_Nom=$dpt_glass['frame'];
						$Frame_Year=$dpt_glass['frameyr'];
					}
					
				}
				
				
				if(strtolower($stmnt)=='medical'){
					$new_date=date("Y-m-d",mktime(0,0,0,substr($awal_date,5,2),substr($awal_date,8,2),substr($awal_date,0,4)+1 - $Med_Year));
					$limit=$Med_Nom;
					$batas=1;
				}else if(strtolower($stmnt)=='glasses'){
					$new_date=date("Y-m-d",mktime(0,0,0,substr($awal_date,5,2),substr($awal_date,8,2),substr($awal_date,0,4)+ 1 - $Glass_Year));
					$limit=$Glass_Nom;
					$batas=$Glass_Year;
				}else if(strtolower($stmnt)=='frame'){
					$new_date=date("Y-m-d",mktime(0,0,0,substr($awal_date,5,2),substr($awal_date,8,2),substr($awal_date,0,4)+ 1 - $Frame_Year));
					$limit=$Frame_Nom;
					$batas=$Frame_Year;
				}
				$jum=0;
				$total_claim=0;
				$query_cek="Select * from `hr_pay`.`tbpayreimbursea` where empid='$empid' and approved='c' and `stmnt`='$stmnt' and (`date_treat` between '$new_date' and '$akhir_date')";
				$proses_cek=@mysql_query($query_cek);
				while($data_cek=@mysql_fetch_array($proses_cek)){
					$jum++;
					$total_claim+=$data_cek['ttl_amount'];
				}
				$jum_claim=$jum;
				$ttl_claim=$total_claim;
				
				$query_look="select * from `hr_pay`.`tbpayreimbursea` where `empid`='$empid' and `no`='$no'";
				//echo $query_look;exit;
				$get_look=@mysql_query($query_look);
				$dpt_look=@mysql_fetch_array($get_look);
				if($dpt_look){
					$BYR=$dpt_look['ttl_amount'];
					if(strtolower($arrmenuupd[$fndmenu])=='c'){
						$akses=1;
					}else {
						$akses=0;
					}
					if($akses==1){
						if(strtolower($stmnt)=='glasses'){
							$Leftover=$ttl_claim  - $BYR;
							if(($jum_claim - 1) < 1){
								if($Leftover <$limit){
									$beda=$limit-$Leftover;
									$Nilai=round(($cover * $ttl_amount)/100);
									if($beda <$Nilai)$Nilai=$beda;
									$OK=1;
								}else{
									$OK=0;
								}
							}else{
								$OK=0;
							}
						}else if(strtolower($stmnt)=='frame'){
							$Leftover=$ttl_claim  - $BYR;
							if(($jum_claim - 1) < 1){
								if($Leftover <$limit){
									$beda=$limit-$Leftover;
									$Nilai=round(($cover * $ttl_amount)/100);
									if($beda <$Nilai)$Nilai=$beda;
									$OK=1;
								}else {
									$OK=0;
								}
							}else {
								$OK=0;
							}
						}else if(strtolower($stmnt)=='medical'){
							$Leftover=$ttl_claim  - $BYR;
							if($Leftover <$limit){
								$beda=$limit-$Leftover;
								$Nilai=round(($cover * $ttl_amount)/100);
								if($beda <$Nilai)$Nilai=$beda;
								$OK=1;
							}else {
								$OK=0;
							}
							
						}else if(strtolower($stmnt)=='maternity'){
							if(strtolower($Empstsid)=='2,permanent'){
								$BD_Hari=(strtotime($datepicker) - strtotime($Hiredate)) / (60 * 60 * 24);
								if($BD_Hari > 365){
									if($Num_Child < 3){
										$OK=1;
									}else {
										$OK=2;
									}
								}else {
									$OK=2;
								}
							}else {
								$OK=2;
							}
						}
						if($OK==1){
							@mysql_query("delete from `hr_pay`.`tbpayreimbursea` where `empid`='$empid' and `no`='$no'");
							$quer_upd="Insert Into `hr_pay`.`tbpayreimbursea` (`no`,`empid`,`date_treat`,`ttl_amount`,
							`approved`,`stmnt` ";
							for($x=1;$x<=count($desc);$x++){
								if(!empty($desc[$x])){
									$quer_upd.=",`desc".$x."`,`count_day".$x."`,`amount".$x."`";
								}
							}
							$quer_upd.=",`updated`,`username`,`cover`) values ('$no','$empid','$datepicker','$Nilai',
							'$acc','$stmnt'";
							for($y=1;$y<=count($desc);$y++){
								if(!empty($desc[$y])){
									$quer_upd.=",'$desc[$y]','$count_day[$y]','$amount[$y]'";
								}
							}
							$quer_upd.=",'$now','$keico_username','$cover')";
							$aktif=1;
							
						}else {
							if($OK==2){
								echo"<script language=\"javascript\">alert('You Dont Have Right To Claim Maternity Reimburse..........');</script>";
							}else {
								echo"<script language=\"javascript\">alert('Your Limit Reimburse Is Over..........');</script>";
							}
							
							
						}
						
					}else {
						echo"<script language=\"javascript\">alert('You dont Have Right To Update Data..............');</script>";
						
					}
					
				}else {
					if($arrmenuwrt[$fndmenu]=='c'){
						$akses=1;
					}else {
						$akses=0;
					}
					if($akses==1){
						if(strtolower($stmnt)=='glasses'){
							$Leftover=$ttl_claim;
							if($jum_claim < 1){
								if($Leftover < $limit){
									$beda=$limit-$Leftover;
									$Nilai=round(($cover * $ttl_amount)/100);
									if($beda <$Nilai)$Nilai=$beda;
									$OK=1;
								}else{
									$OK=0;
								}
							}else{
								$OK=0;
							}
						}else if(strtolower($stmnt)=='frame'){
							$Leftover=$ttl_claim;
							if($jum_claim < 1){
								if($Leftover <$limit){
									$beda=$limit-$Leftover;
									$Nilai=round(($cover * $ttl_amount)/100);
									if($beda <$Nilai)$Nilai=$beda;
									$OK=1;
								}else {
									$OK=0;
								}
							}else {
								$OK=0;
							}
						}else if(strtolower($stmnt)=='medical'){
							$Leftover=$ttl_claim;
							if($Leftover < $limit){
								$beda=$limit-$Leftover;
								$Nilai=round(($cover * $ttl_amount)/100);
								if($beda <$Nilai)$Nilai=$beda;
								$OK=1;
							}else {
								$OK=0;
							}
							
						}else if(strtolower($stmnt)=='maternity'){
							if(strtolower($Empstsid)=='2,permanent'){
								$BD_Hari=(strtotime($datepicker) - strtotime($Hiredate)) / (60 * 60 * 24);
								if($BD_Hari > 365){
									if($Num_Child < 3){
										$OK=1;
									}else {
										$OK=2;
									}
								}else {
									$OK=2;
								}
							}else {
								$OK=2;
							}
						}
						if($OK==1){
							$quer_upd="Insert Into `hr_pay`.`tbpayreimbursea` (`no`,`empid`,`date_treat`,`ttl_amount`,
							`approved`,`stmnt` ";
							for($x=1;$x<=count($desc);$x++){
								if(!empty($desc[$x])){
									$quer_upd.=",`desc".$x."`,`count_day".$x."`,`amount".$x."`";
								}
							}
							$quer_upd.=",`updated`,`username`,`cover`) values ('$no','$empid','$datepicker','$Nilai',
							'$acc','$stmnt'";
							for($y=1;$y<=count($desc);$y++){
								if(!empty($desc[$y])){
									$quer_upd.=",'$desc[$y]','$count_day[$y]','$amount[$y]'";
								}
							}
							$quer_upd.=",'$now','$keico_username','$cover')";
							$aktif=0;
							
						}else {
							if($OK==2){
								echo"<script language=\"javascript\">alert('You Dont Have Right To Claim Maternity Reimburse..........');</script>";
							}else {
								echo"<script language=\"javascript\">alert('Your Limit Reimburse Is Over..........');</script>";
							}
							
						}
						
					}else {
						echo"<script language=\"javascript\">alert('You dont Have Right To Insert Data..............');</script>";
						
					}
				}
				
				$hasil=@mysql_query($quer_upd);
				if ($hasil)  { 
					if(empty($msg)){
						if($aktif==0){
							Log_User("Add", $hal, $no);
						}else{
							Log_User("Update", $hal, $no);
						}
						
						echo "<script languuage='javascript'>alert('Save process success..');window.location='tbpaylistreimbursea.php';</script>";
					}
				}else{
					if(empty($msg)){$msg="Save process fail..";}
					echo "<script language='javascript'>alert('Save process fail..');</script>";
				}
			
			
	} 
	
	//cek apakah bisa approved atau ngga
	$SQL="select * from `hr_sec`.`tbsecusernamea` inner join `hr_sec`.`tbseccompaccessa` on `hr_sec`.`tbsecusernamea`.`grpcompaccessa` ";
	$SQL.="= `hr_sec`.`tbseccompaccessa`.`grpcompaccessa` where `hr_sec`.`tbsecusernamea`.`username` = '$keico_username'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$useraccess=$r['grpcompaccessa'];
	
	//cek apakah bisa approved atau ngga
	$SQL="select * from `hr_sec`.`tbsecusernamea` inner join `hr_sec`.`tbseccompaccessa` on `hr_sec`.`tbsecusernamea`.`grpcompaccessa` ";
	$SQL.="= `hr_sec`.`tbseccompaccessa`.`grpcompaccessa` where `hr_sec`.`tbsecusernamea`.`username` = '$keico_username'";
	
	$company=array();
	$n=0;
	$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='company'";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$n++;
		$company[$n]=$r['sectionname'];
	}
		
	$division=array();
	$n=0;
	$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='division'";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$n++;
		$division[$n]=$r['sectionname'];
	}
			
	$dept=array();
	$n=0;
	$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='dept'";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$n++;
		$dept[$n]=$r['sectionname'];
	}
		
	$title=array();
	$n=0;
	$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='title'";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$n++;
		$title[$n]=$r['sectionname'];
	}

  	$query="select * from `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.`empid`='$empid'";
  	$mysql=@mysql_query($query);
  	$r=@mysql_fetch_array($mysql);
  	if ($r){
		$mycomp=explode (",",$r['companyid']);
		$mydiv=explode (",",$r['divisionid']);
		$mydept=explode (",",$r['deptid']);
		$mytitle=explode (",",$r['titleid']);
		$mypos=explode (",",$r['positionid']);
  	}  
  
  	$fndcompany=intval(array_search($mycomp[1],$company));
	if($fndcompany==0 || empty($fndcompany)){
		$approved='0';
	}else{
		if(strtolower($mypos[1])=="director"){
			$approved='1';
		}else{
			$fnddivision=array_search($mydiv[1],$division);
			if($fnddivision==0 || empty($fnddivision)){
				$approved='0';
			}else{
				if(strtolower($mypos[1])=="head division"){
					$approved='1';
				}else{
					$fnddept=array_search($mydept[1],$dept);
					if($fnddept==0 || empty($fnddept)){
						$approved='0';
					}else{
						if(strtolower($mypos[1])=="head department"){
							$approved='1';
						}else{
							$fndtitle=array_search($mytitle[1],$title);
							if($fndtitle==0 || empty($fndtitle)){ $approved='0'; }else{ $approved='1';} // Find Title
						} // End MyPos = Head Department
					} // Find Department
				} // End MyPos = Head Division
			} // Find Division
		} // End MyPos = Director
	} // Find Company
	
	if($approved==1 || strtolower($keico_username)=="admin" || strtolower($useraccess)=="admin") $disabled=""; else $disabled='disabled="disabled"';
		
  	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($cover))$cover=100;
	if(empty($no))$no=date("YmdHis");
?>
<html>
<head>
<title>Reimburse - Request Claim</title>
<link href="style/style.css" type="text/css" media="screen" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else if(parseInt(varEvent)==2){
			IDBG.style.background="#C4FFC4";
		}else if (parseInt(varEvent)==3){
			IDBG.style.background="#FFFFE1";
		}else if (parseInt(varEvent)==4){
			IDBG.style.background="#F0FBFF";
		}else if (parseInt(varEvent)==5){
			IDBG.style.background="#F7F0FF";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location=varLink	
	}
	
	function tanyadel(){
	  	var empid=document.getElementById("empid").value.replace(" ","");
	  
	  	if (empid!=""){
			if(confirm("Do yo want delete data ?")){
		  		return true;
			}else{
		  		return false;
			}
	  	}else{
			return false;
	  	}
	}
		
	function tanyasave(){
	  	var empid=document.getElementById("empid").value.replace(" ","");
	  
	  	if (empid!=""){
			if(confirm("Do yo want to save data ?")){
		  		return cekDate("datepicker");
			}else{
		  		return false;
			}
	  	}else{			
			return false;
	  	}
	}
	
	
	function autoSUM(){
		var desc=new Array();
		amount=new Array();
		ttl_amount=0;
	  
	  	for (i=1;i<=10;i++){
			desc[i]=document.getElementById("desc"+i).value;
			amount[i]=parseInt(document.getElementById("amount"+i).value);
			if (isNaN(amount[i])){amount[i]=0;}
			desc[i]=trimString(desc[i]);
	 	 }
	  
	  	for (i=1;i<=10;i++){	
			if (desc[i]!=""){
				ttl_amount=ttl_amount + amount[i];
			}
	  	}
	  
	  	document.getElementById("ttl_amount").value=ttl_amount;
		
	}

	function GL(){
		var g=0
		var glasses= document.getElementById("glasses").value;
		hasil=glasses;
		
		document.getElementById("ttl_amount").value=hasil;
		
		
			
	}
	
	function FR(){
		R=0
		frame= document.getElementById("frame").value;
		glasses= document.getElementById("glasses").value;
		R=frame+glasses;
		document.getElementById("ttl_amount").value=R;
			
	}
	function keynumbers(e){
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ if (unicode<48||unicode>57) return false }
	}
	
	function trimString(Char){
		return Char.replace(/^([\s]+)|([\s]+)$/gm, "");
	}
	
	function validProcess(){
		document.getElementById("cek").value="1";
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>
<body onLoad="<?php echo $load;?>" id="content">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Request Claim</span></p>
<form method="post" action="tbpayreimbursea_new.php" name="frmPayroll">
<div id="container">
  <div style="border:1px solid #CCC; width:100%; overflow:auto">
    <table width=100% border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="3" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Request Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td><input type="hidden" name="no" id="no" value="<?php echo $no;?>">
        <input type="hidden" name="no2" id="no2" value="<?php echo $no2;?>">
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="245">
        <?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text"  value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly">
        <?php
			}
		?></td>
        <td width="728" rowspan="8"> 
        	<?php 	
			// DATA History Reimburse
			if(!empty($empid)){
				$awal_date=date("Y-m-d",mktime(0,0,0,1,1,substr($datepicker,0,4)));
				$cek_tgl=cal_days_in_month(CAL_GREGORIAN,12,substr($datepicker,0,4));
				$akhir_date=date("Y-m-d",mktime(0,0,0,12,$cek_tgl,substr($datepicker,0,4)));
				
				$query_infa="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
				$exec=@mysql_query($query_infa);
				while($data=@mysql_fetch_array($exec)){
					$Glass_Grp=$data['glassesid'];
					
				}
				
				//medical
				$Med_Nom=0;
				$QRY_Med="select * from `hr_pay`.`tbpaymedbudget` where `empid`='$empid' and `year`='".substr($datepicker,0,4)."'";
				
				$Exec=@mysql_query($QRY_Med);
				while($DT_Med=@mysql_fetch_array($Exec)){
					$Med_Nom=decrypt($DT_Med['value']);
					$Med_Year=1;
				}
				
				if(!empty($Glass_Grp)){
					$query_glass="select * from `hr_pay`.`tbpayglassesa` where `glassesgrp`='$Glass_Grp' and 
					('$datepicker' between `datefr` and `datetl`) order by datefr asc limit 1 ";
					$exec_glass=@mysql_query($query_glass);
					while($dpt_glass=@mysql_fetch_array($exec_glass)){
						$Glass_Nom=$dpt_glass['glasses'];
						$Glass_Year=$dpt_glass['glassesyr'];
						$Frame_Nom=$dpt_glass['frame'];
						$Frame_Year=$dpt_glass['frameyr'];
					}
					
				}
				
				
			?>
            <div style='overflow:auto; height:280px; width:100%; border:1px solid #CCC;'>
            <p style="font:Georgia, 'Times New Roman', Times, serif"><strong> &nbsp;&nbsp; List Reimburse   &nbsp;&nbsp;&nbsp;&nbsp; Until <?php echo date("d F Y",strtotime($akhir_date));?></strong></p>
            <table border="0" width="100%">
            	<tr style="background-color:#CCC">
                	<td width="5%" align="center" valign="middle"><strong>No</strong></td>
                    <td width="40%" align="center" valign="middle"><strong>Description</strong></td>
                	<td width="10%" align="center" valign="middle"><strong>Year Limit</strong></td>
                    <td width="15%" align="center" valign="middle"><strong>Reimburse Limit</strong></td>
                    <td width="15%" align="center" valign="middle"><strong>Reimburse In Use</strong></td>
					<td width="15%" align="center" valign="middle"><strong>Reimburse Credit</strong></td>
                </tr>
                <?php 
				$limit=0;	
				$ARR_DESC=array(1=>"medical","glasses","frame","maternity");
				for($k=1;$k<=count($ARR_DESC);$k++){
					if(strtolower($ARR_DESC[$k])=='medical'){
						$new_date=date("Y-m-d",mktime(0,0,0,substr($awal_date,5,2),substr($awal_date,8,2),substr($awal_date,0,4)+1 - $Med_Year));
						$limit=$Med_Nom;
						$batas=1;
					}else if(strtolower($ARR_DESC[$k])=='glasses'){
						$new_date=date("Y-m-d",mktime(0,0,0,substr($awal_date,5,2),substr($awal_date,8,2),substr($awal_date,0,4)+ 1 - $Glass_Year));
						$limit=$Glass_Nom;
						$batas=$Glass_Year;
					}else if(strtolower($ARR_DESC[$k])=='frame'){
						$new_date=date("Y-m-d",mktime(0,0,0,substr($awal_date,5,2),substr($awal_date,8,2),substr($awal_date,0,4)+ 1 - $Frame_Year));
						$limit=$Frame_Nom;
						$batas=$Frame_Year;
					}else if(strtolower($ARR_DESC[$k])=='maternity'){
						$new_date=$awal_date;
						$limit="Unlimited";
						$batas="-";
					}
					
					$total_use=0;
					$query_cek="Select * from `hr_pay`.`tbpayreimbursea` where empid='$empid' and approved='c' and `stmnt`='$ARR_DESC[$k]' and (`date_treat` between '$new_date' and '$akhir_date')";
					$proses_cek=@mysql_query($query_cek);
					while($data_cek=@mysql_fetch_array($proses_cek)){
						$total_use+=$data_cek['ttl_amount'];
					}
					
					$Credit=$limit - $total_use;
					if(strtolower($ARR_DESC[$k])=='maternity')$Credit="-";
					echo"<tr>
                	<td align=\"center\">$k</td>
                    <td align=\"center\">" .ucwords($ARR_DESC[$k])."</td>
                	<td align=\"center\">$batas</td>
                    <td align=\"center\">" .$limit."</td>
                    <td align=\"center\">" .$total_use."</td>
					<td align=\"center\">" .$Credit."</td>
                </tr>";
					
				}
					?>
                <tr>
                </tr>
                
            </table>
            
			</div>
            <?php } ?>
        </td>
      </tr>
      
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td><input type="text" name="name" value="<?php echo $name; ?>" readonly="readonly" size="34" /></td>
        </tr>
      <tr>
        <td height="27"><strong>Date Claim</strong></td>
        <td>
          <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
        </tr>
 
     <!-- <tr>
        <td height="27"><strong>Has Been Process</strong></td>
        <td>
          <?php
			$ya=(strtolower($process)=="c")?"checked":"";
		?>
          <input type="checkbox" name="processed2" id="processed2" <?php echo $ya;?> disabled>
          <input type="hidden" name="processed" id="processed" value="<?php echo strtolower($process);?>">
        </td>
        </tr>!-->
      <tr>
        <td height="27"><strong>Component</strong></td>
        <td>
        <?php  if(empty($no2)){?>
          <select name="stmnt" id="stmnt">
            <option value=""></option>
            <?php
			$stmnts=array(1 => "Medical","Glasses","Frame","Maternity");
			//$stmnts=array(1 => "Hospital", "Medical", "Transport","Glasses","Frame", "Other");
			for ($i=1;$i<=count($stmnts);$i++){
				if(strtolower($stmnt)==strtolower($stmnts[$i])){$ya="selected";}else{$ya="";}
		?>
            <option value="<?php echo strtolower($stmnts[$i]);?>" <?php echo $ya;?>> <?php echo $stmnts[$i];?></option>
            <?php
		 	}
		 ?>
            </select>
            <?php }else {
			echo"<input type=\"text\" name=\"stmnt\" id=\"stmnt\" value=\"$stmnt\" readonly>";
			
			}?>
        </td>
        </tr>
      <tr>
        <td height="27"><strong>Approved</strong></td>
        <td>
          <?php
			$ya=(strtolower($acc)=="c")?"checked":"";
		?>
          <input type="checkbox" name="approved" id="approved" <?php echo $disabled." ".$ya;?> onClick="validProcess()" ></td>
        </tr>
      <tr>
      
        <td height="27" valign="top" style="padding-top:5px"><strong>Cover</strong></td>
        <td style="padding-top:5px"><input name="cover" id="cover" type="text" value="<?php echo $cover;?>" size="8" maxlength="30">
          %</td>
        </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:5px">
          <textarea name="strdesc" cols="25" rows="3" id="strdesc"><?php echo $strdesc;?></textarea>
        </td>
        </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:990px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Claim Details </strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td height="27"><table width="427" border="1">
          <tr>
            <td width="400" align="left" valign="top" style="padding:0"><table width="419" border="1" cellpadding="2" cellspacing="0">
              <tr bgcolor='#DBDBFD'>
                <td width="153" height="25" align="center"><strong>Component Detail</strong></td>
                <td width="84" align="center"><strong>Count Days</strong></td>
                <td width="133" align="center"><strong>Amount</strong></td>
              </tr>
              <?php
          $sqlquery="SELECT * FROM `hr_pay`.`tbpayleveltrka` WHERE leveltrk ='$grpleveltrka' LIMIT 1";
          $Rquery=@mysql_query($sqlquery);
		  $data=@mysql_fetch_array($Rquery);
		  if ($Rquery){
			  for($i=1;$i<=$lastnumber;$i++){ if (!empty($data["desc".$i])){$desc2[]=$data["desc".$i];}}  
		  }
		  for ($i=1;$i<=10;$i++){
			
        ?>
              <tr>
                <td height="20">
                  <input name="desc<?php echo $i;?>" id="desc<?php echo $i;?>" type="text" value="<?php  echo $desc[$i];?>" size="18" maxlength="30" onKeyDown="autoSUM();" onKeyUp="autoSUM();" onKeyPress="return NotCharSpecial(event)" style="background:none"></td>
                <td>
                  <input name="count_day<?php echo $i;?>" id="count_day<?php echo $i;?>" type="text" value="<?php echo $count_day[$i];?>" size="7" maxlength="2" onKeyPress="return NumberOnly(event)"></td>
                <td>
                  <input name="amount<?php echo $i;?>" id="amount<?php echo $i;?>" type="text" value="<?php echo $amount[$i];?>" size="15" maxlength="11"  onKeyPress="return NumberOnly(event)" onKeyDown="autoSUM();" onKeyUp="autoSUM();"></td>
              </tr>
              <?php
		  }
		?>
              <tr>
                <td height="25" colspan="2" bgcolor="#EFEFEF">&nbsp;&nbsp;<strong>Grand Total</strong></td>
                <td width="133">
                  <input name="ttl_amount" style="font-size:12px; color:#00F; font-weight:200" id="ttl_amount" type="text" value="<?php echo $ttl_amount;?>" size="15" maxlength="11"  onKeyPress="return NumberOnly(event)"></td>
              </tr>
            </table></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information FormS</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
        <input type="submit" name="reload" value="  reload  ">
        <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbpaylistreimbursea.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br /><br />
        &nbsp;&nbsp;&nbsp;* = Require
        </span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
<?php
	function desc(){
		global $desc1; global $desc2; global $desc3; global $desc4; global $desc5; global $desc6; global $desc7; global $desc8; global $desc9; global $desc10; global $han; global $myres; 
			if($desc1 and $myres['amount1']){
						$han=1;
						}
						if($desc2 and $myres['amount2']){
						$han=2;
						}
						if($desc3 and $myres['amount3']){
						$han=3;
						}
						if($desc4 and $myres['amount4']){
						$han=4;
						}
						if($desc5 and $myres['amount5']){
						$han=5;
						}
						if($desc6 and $myres['amount6']){
						$han=6;
						}
						if($desc7 and $myres['amount7']){
						$han=7;
						}
						if($desc8 and $myres['amount8']){
						$han=8;
						}
						if($desc9 and $myres['amount9']){
						$han=9;
						}
						if($desc10 and $myres['amount10']){
						$han=10;
						}
		}
	/*function carinilaigroup(){
			global $empid; global $glas; global $glase;global $framee;global $frameyr;global $glaseyr;global $grpglasses;global $glasee;global $framee2;
			//cari hospitalid per karywan
			$select1=@mysql_query("select * from `hr_pay`.`tbpayglassesa` where glassesgrp='$grpglasses'");
				$res1=@mysql_fetch_array($select1);
				$glas=number_format($res1['glasses'],"0",".",",");
				$framee=number_format($res1['frame'],"0",".",",");	
				$glasee=$res1['glasses'];
				$framee2=$res1['frame'];
				$glaseyr=$res1['glassesyr'];
				$frameyr=$res1['frameyr'];
			
		}*/
?>