<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	// include "function_file/function_crypt.php";
	// require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	getSystem();
	
	
	// echo decrypt("oJ2WopWf");
	$valuemenu="tbalistovertimea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Overtime Letter";
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	
	
	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
		
	if(strtolower($_GET["action"])=="selected" || $_POST["save"]){		
		$empid=$_POST['empid'];	
		$datepicker=$_POST['datepicker'];
		$typeot=$_POST['typeot'];
		$hour_in=$_POST['hour_in'];
		$hour_out=$_POST['hour_out'];
		$cutbreak=($_POST['cutbreak']=="on")?"c":"u";	
		$descr=$_POST['descr'];
		$usethistime=($_POST['usethistime']=="on")?"c":"u";
		$project=$_POST['project'];
		$nmproject=$_POST['nmproject'];
		$typeot_work=$_POST['typeot_work'];
	}else{
		$query="select * from `tbaovertimea` where `noletter` = '$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$empid=$r['empid'];	
			$datepicker=$r['startdate'];
			$typeot=$r['typeot'];
			$hour_in=$r['hour_in'];
			$hour_out=$r['hour_out'];
			$cutbreak=$r['cutbreak'];
			$descr=$r['descr'];
			$usethistime=$r['usethistime'];	
			$usercreated=$r['username'];
			$nmproject=$r['project'];
			$typeot_work=$r['typeot_work'];
			// echo "86 =>".$nmproject;
		}
	}
	
	if($_POST["save"]){
		if($project==""){
			echo "<script language='javascript'>alert('Please Input Job');</script>";
		}else{
			if(strtolower($project)=="project"){
				if($nmproject=="" || $descr==""){
					echo "<script language='javascript'>alert('Please Input Project Name and Description');</script>";
				}else{
					$datelimit=threedays();
					$now=date("Y-m-d");
					
					// echo "103 =>".$datelimit."<br/>";
					// exit;
					if(strtolower($keico_username)=="admin"){ // Sementara hanya untuk user admin, menunggu konfirmasi dari Pihak Emi diaktifkan atau tidak
						if($datelimit<=$datepicker){
							save();
						}else{
							echo "<script type='text/javascript'>alert('Overtime Request Couldnt be save because more than 5 working days!');</script>";
						}
					}else{
						save();
					}
				}
			}else{
				$datelimit=threedays();
				$now=date("Y-m-d");
				
				if(strtolower($keico_username)=="admin"){// Sementara hanya untuk user admin, menunggu konfirmasi dari Pihak Emi diaktifkan atau tidak
					// echo $datelimit;
					// exit;
					if($datelimit<=$datepicker){
						// echo "120";
						// exit;
						save();
						
					}else{
						// echo "126 ->".$datelimit."<br/>";
						// echo "126 ->".$datepicker."<br/>";
						// echo "121";
						// exit;
						echo "<script type='text/javascript'>alert('Overtime Request Couldnt be save because more than 5 working days!');</script>";
					}
				}else{
					save();
				}
				
				
				
			}
		}
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else if(strtolower($_GET['action']) == "change"){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	function threedays(){
		global $datepicker;
		
		$now=date("Y-m-d");
		// $now
		// $now="2022-06-21";
		$tgl2=$now;
		$countdays=0;
		
		//Cek Sabtu Minggu==================================================================================
		for($d=1;$d<=5;$d++){
			$tgl2 = date('Y-m-d', strtotime('-1 days', strtotime($tgl2)));
			$hari = date("l",strtotime($tgl2));
			$countdays++;
			
			if(strtolower($hari)=="sunday"){
				$countdays++;
			}
			
			if(strtolower($hari)=="saturday"){
				$countdays++;
			}
		}//================================================================================================
		
		
		
		//Cek Holiday======================================================================================
		$tgl2 = date('Y-m-d', strtotime('-'.$countdays.' days', strtotime($now)));
		$S="SELECT * FROM `tbtholidaya` WHERE `holidaydate` BETWEEN '$tgl2' AND '$now'";
		$Q=sql_query($S);
		
		while($Z=sql_fetch_array($Q,1)){
			$loopholiday=$Z['calculation'];
			$tglholiday=$Z['holidaydate'];
			
			for($x=1;$x<=$loopholiday;$x++){
				$hariholiday =  date("l",strtotime($tglholiday));
				
				if((strtolower($hariholiday)<>"sunday") && (strtolower($hariholiday)<>"saturday")){
					$countdays++;
				}
				$tglholiday = date('Y-m-d', strtotime('+1 days', strtotime($tglholiday)));
			}
		}
		//===============================================================================================
		// echo "173 =>".$countdays."<br/>";
		$tgl2 = date('Y-m-d', strtotime('-'.$countdays.' days', strtotime($now)));
		// echo $tgl2;
		// exit;
		// echo "<br/>";
		return $tgl2;
	}
	
	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $nmproject; global $typeot_work;
		
		// Updated by Rahim Pulungan (2015-04-07)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia 
		
		if(getMyCookies("nolettercookies") != ""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
		//if(getMyCoookies("noletter");	
					
			if ($authorized==1){
				$aktif=1;
				$cek=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$aktif=0;
				$cek=1;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	  
	  	if($cek == 1){
			if(getMyCookies("nolettercookies") == ""){
				if($APPROVED == 1){
					$INS1=", `approved`, `acc`, `date_acc`";	
					$INS2=", 'c', '$username', '$now'";	
				}
				
				$query="INSERT INTO `tbaovertimea` (`noletter`, `empid`, `startdate`, `typeot`, `hour_in`, `hour_out`, `descr`, 
						`usethistime`, `updated`, `username`, `tgl_input`{$INS1}, `cutbreak`, `project`, `typeot_work`) VALUES ('$noletter', '$empid', '$datepicker', 
						'$typeot', '$hour_in', '$hour_out', '$descr', '$usethistime', '$now', '$keico_username', '$now'{$INS2}, '$cutbreak', '$nmproject', '$typeot_work')";
			} else {
				if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}
				
				$query="UPDATE `tbaovertimea` SET `empid`='$empid', `startdate`='$datepicker', `typeot`='$typeot', 
						`hour_in`='$hour_in', `hour_out`='$hour_out', `descr`='$descr', `usethistime`='$usethistime', 
						`updated`='$now', `username`='$keico_username', `tgl_input`='$now', `project`='$nmproject' , `typeot_work`='$typeot_work', `cutbreak`='$cutbreak'{$UPD} 
						WHERE `noletter`='$noletter'";
			}
			
			// echo "188 =>".$query."<br/>";
			// exit;
		
			$hasil=sql_query($query);
			
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
						
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Notif - Please Follow Up This Email";
					
						$query="SELECT * FROM `tbnotihosta`";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$emailfrom = $r['emailfrom'];
						$host = $r['host'];
						$port = $r['port'];
						$password=decrypt($r['password']);
						$fromhost = $r['name'];
						
						$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$companyname=strtoupper($r["companyname"]);
						$address=str_replace(",", "\r\n", $r["address1"]);
					
						$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$fullname=trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname']);
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Overtime notification <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Length     	: ".$during." Days<br/>";
						$messages .="Reason     	: ".$descr." <br/><br/>";
						$messages .="Please follow up this email with selected button approved or rejected in this link <a href='45.121.218.210/HRMS'>HRIS</a> <br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> ";  
						sendEmail2();
						// $to=$r["email"];
						
						// $subject="[KEICO HRMS] Overtime Notif";
						
						// $query="SELECT * FROM `tbnotihosta`";
						// $mysql=sql_query($query);
						// $r=sql_fetch_array($mysql);
						// $emailfrom = $r['emailfrom'];
						// $host = $r['host'];
						// $port = $r['port'];
						// $password=decrypt($r['password']);
						// $fromhost = $r['name'];
						
						// $query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
						// $mysql=sql_query($query);
						// $r=sql_fetch_array($mysql);
						// $companyname=strtoupper($r["companyname"]);
						// $address=str_replace(",", "\r\n", $r["address1"]);
						
						// $query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
						// $mysql=sql_query($query);
						// $r=sql_fetch_array($mysql);
						
						// $messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						// $messages .="Notice   : Employee Overtime notification \r\n";
						// $messages .="Emp id   : ".$r['empid']." \r\n";
						// $messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." \r\n";
						// $messages .="Date     : ".$datepicker." \r\n \r\n \r\n \r\n";
						// $messages .="$companyname \r\n";
						// $messages .="$address \r\n \r\n";
						// $messages .="DISCLAIMER \r\n";
						// $messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
						// $messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
						// $messages .="received this email in error please notify the system manager. \r\n ";  
								
						// send_email();
					}else{
						Log_User("Update", $hal, $empid);
					}
					
					save_inbox($empid,$startdate,$hour_in."-".$hour_out,$now,$keico_username,'overtime',0,0,$now,$keico_username,"waiting to approve",$noletter);
					list($year, $month, $day)=explode("-", $datepicker);
					update_history_sum_daily($empid, $year, $datepicker);	
					
					setMyCookies("nolettercookies", "");
								
					echo "<script language='javascript'>
							alert('Save process success..'); 
							window.location='".$uri."?menu=tbalistovertimea.php';
						  </script>";
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
			}
		}else{
			$msg="Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..";
			echo "
			<script language='javascript'>
			alert('Save process fail.. Data overtime with Employee ID and date and hour in and hour out has been used..');
			</script>";
		}
	}	
	
	function send_email() {
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
        $from = $emailfrom;
        $body = $messages;
	
        //$host = "ssl://smtp.gmail.com";
        //$port = "465";
        $username = $emailfrom;  //<> give errors
        $password = $password;

        $headers = array ('From' => $from,
          'To' => $to,
          'Subject' => $subject);
        $smtp = Mail::factory('smtp',
          array ('host' => $host,
            'port' => $port,
            'auth' => true,
            'username' => $username,
            'password' => $password));
		
        $mail = $smtp->send($to, $headers, $body);

        if (PEAR::isError($mail)) {
			echo "<script>alert('Email not sending!');</script>";
        } else {
			//echo "<script>alert('Message successfully sent!');</script>";
        }
	}
	
	function sendEmail2(){
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		$fromhost='emipersero.hrms';
	
		$mail = new PHPMailer();
					
		$mail->IsSMTP();                                // Set mailer to use SMTP
		$mail->Host = $host;//ssl://smtp.gmail.com';                      // Specify main and backup server
		$mail->Port = $port;                              // Set the SMTP port
		$mail->SMTPAuth = true;                         // Enable SMTP authentication
		$mail->Username = $fromhost;                   // SMTP username
		$mail->Password = "xqqhnfzgerukimrz";                   // SMTP password
		$mail->SMTPSecure = 'ssl';                      // Enable encryption, 'ssl' also accepted
		$mail->From = $fromhost;
		$mail->FromName = $emailfrom;
		$mail->AddAddress($to, '');  // Add a recipient
		$mail->IsHTML(true);                             // Set email format to HTML

		$mail->Subject = 'KeicoHRMS Leave';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Leave';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}
		echo 'Message has been sent to :'.$to.'<br>';
	}
	
	
	
	if(empty($usethistime)) $usethistime="c";
  	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
?>
<html>
<head>
<title>Attendance -> Overtime Letter</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		// $('#hour_in').timepicker();
		// $('#hour_out').timepicker();
		var a;
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$('#usethistime').click(function(){
			if($('#usethistime').prop("checked")){
				useThisTime(1);
			}else{
				useThisTime(0);
			}
		});
		var txtproject= document.getElementById("txtproject").value;
		// alert(txtproject);
		if(txtproject==""){
			document.getElementById("nmproject").style.visibility="hidden";
		}else{
			document.getElementById("nmproject").style.visibility="visible";
		}
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		// document.getElementById("srcEMP").style.visibility="visible";	
		document.getElementById("srcEMP").setAttribute("style","display:block");
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function tanyasave(){
		var id=document.getElementById("empid").value.replace(" ","");
		var hour_out=document.getElementById("hour_out").value;
		
		if(hour_out=="00:00"){
			alert('Overtime cannot input 00:00');
			return false;
		}
		// alert(document.getElementById("hour_out").value());
		// return false;
		// exit;
		if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}
		}else{
			alert('Required is empty..');	
			return false;
		}
	}
	
	function visiproject(){
		var project = document.getElementById("project").value;
		// alert(project);
		
		if(project=="corporate"){
			document.getElementById("nmproject").style.visibility="hidden";
			document.getElementById("txtproject").value="";
		}else{
			document.getElementById("nmproject").style.visibility="visible";
		}
		// document.getElementById("container").style.visibility="hidden";	
		// document.getElementById("srcEMP").style.visibility="visible";	
	}
	
function cekValue(){
	var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
	var hour1=document.getElementById("hour_in").value;
	var hour2= document.getElementById("hour_out").value;
	HH1="";MM1="";HH2="";MM2="";
	
	if(hour1.replace(" ","") == "") hour1="00:00";
	if(hour2.replace(" ","") == "") hour2="00:00";
	
	var search1=hour1.search(":");
	var search2=hour2.search(":");
	
	if(search1 != -1){
		var times1=hour1.split(":");
		HH1=times1[0];
		MM1=times1[1];
		
		if(HH1.length==0) HH1="00";
		if(HH1.length==1) HH1="0"+HH1;
		if(MM1.length==0) MM1="00";
		if(MM1.length==1) MM1="0"+MM1;
		
		if(parseFloat(HH1) > 23) HH1="23";
		if(parseFloat(HH1) < 1) HH1="00";
		if(parseFloat(MM1) > 59) MM1="59";
		if(parseFloat(MM1) < 1) MM1="00";
	}else{
		HH1="00";
		if(parseFloat(hour1) > 59){MM1="59";}
		else if(parseFloat(hour1) < 1) {MM1="00";}
		else{MM1=parseFloat(hour1);}
		
		var minute1=parseFloat(MM1)+'';
		if(minute1.length == 1) MM1="0"+parseInt(MM1);
	}
	
	if(search2 != -1){
		var times2=hour2.split(":");
		HH2=times2[0];
		MM2=times2[1];
		
		if(HH2.length==0) HH2="00";
		if(HH2.length==1) HH2="0"+HH2;
		if(MM2.length==0) MM2="00";
		if(MM2.length==1) MM2="0"+MM2;
		
		if(parseInt(HH2) > 23) HH2="23";
		//if(parseInt(HH2) < 1) HH2="00";		
		if(parseInt(MM2) > 59) MM2="59";
		if(parseInt(MM2) < 1) MM2="00";
	}else{
		HH2="00";
		if(parseFloat(hour2) > 59){MM2="59";}
		else if(parseFloat(hour2) < 1) {MM2="00";}
		else{MM2=parseFloat(hour2);}
		
		var minute2=parseFloat(MM2) + '';
		if(minute2.length == 1) MM2="0" + parseInt(MM2);
	}
	
	document.getElementById("hour_in").value=HH1+":"+MM1;
	document.getElementById("hour_out").value=HH2+":"+MM2;
}

function useThisTime(a){
		if(a==1){
			$('#rowHour').show();
			
		}else{
			$('#rowHour').hide();
		}	
	}
</script>
</head>

<body onLoad="cekValue(); <?php echo $load;?>">
<p class="title_top_content">Overtime Letter</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaovertimea.php&action=change" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Overtime Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" >
	<?php
    	if($BROWS == 1){
    ?>
    	<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
		<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
    <?php
        }else{
    ?>
    	<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
    <?php
        }
    ?>
    <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
    </td>
  </tr>
  <tr>
    <td height="25"><strong>Full Name</strong></td>
    <td>
    <input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
    </td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Date</strong></td>
    <td>
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onChange="frmTAS.submit();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    </td>
  </tr>
  <tr>
	<td width="136" height="25"><strong>Job</strong></td>
	<td>
		<select name="project" id="project" onChange="visiproject();">
			<option></option>
			<option value="corporate" >Corporate</option>
			<option value="project" <?php if($nmproject<>""){echo "selected='selected'";}?>>Project</option>
		</select>
		<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
	</td>
  </tr>
  <tr id="nmproject">
	<td width="136" height="25"><strong>Project Name</strong></td>
	<td>
		<select name="nmproject" id="txtproject">
			<option value=""></option>
			<?php
			$S_project="SELECT * FROM `tbtprojecta`";
			$Q_project=sql_query($S_project);
			while($D_project=sql_fetch_array($Q_project)){
				if($D_project['projectid']." - ".$D_project['projectname']==$nmproject){
					$ya="selected='selected'";
				}else{
					$ya="";
				}
				?>
				<option <?php echo $ya;?> value="<?php echo $D_project['projectid'];?> - <?php echo $D_project['projectname'];?>"><?php echo $D_project['projectid'];?> - <?php echo $D_project['projectname'];?></option>
				<?php
			}
			?>
		</select>
		<!--<input type="text" name="nmproject" maxlength="7" value="<?php echo $nmproject;?>" id="txtproject"/>--><span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
	</td>
  </tr>
  
  <tr>
    <td height="25"><strong>Type Work</strong></td>
    <td>
    <select name="typeot_work" id="typeot_work">
		<option <?php if($typeot_work == '1') print 'selected '; ?> value="1"> WFH</option>
		<option <?php if(($typeot_work == '0') || ($typeot_work=="")) print 'selected '; ?> value="0"> WFO</option>
    </select>
    </td>
  </tr>
  
  <tr>
    <td height="25"><strong>Type</strong></td>
    <td>
    <select name="typeot" id="typeot">
    <option <?php if($typeot == 'S') print 'selected '; ?> value="S"> Single</option>
    </select>
    </td>
  </tr>
  <tr>
    <td height="25">&nbsp;</td>
    <td>
		Use time
    <input type="checkbox" name="usethistime" id="usethistime" <?php if(strtolower($usethistime) == "c") echo "checked";?>></td>
  </tr>
  <tr id="rowHour" >
    <td height="25">&nbsp;</td>
    <td>
    Hour overtime From
    &nbsp;&nbsp;&nbsp;
	<?php 
	if($hour_in==""){
		// $hour_in="18:00";
	}
	
	$S_holiday="select * from `tbtholidaya` WHERE `holidaydate`='$datepicker'";
	$Q_holiday=sql_query($S_holiday);
	$D_holiday=sql_fetch_array($Q_holiday);
	
	if((strtolower(date("l",strtotime($datepicker)))=="saturday") || (strtolower(date("l",strtotime($datepicker)))=="sunday") || ($D_holiday['descr']<>"")){
		// $readonly="";
		// $checked="";
	}else{
		// $readonly="readonly='readonly'";
		// $checked=" onclick='return false;' checked='checked'";
	}
	
	?>
    <!--<input <?php echo $readonly;?>  name="hour_in" type="text" id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />-->
    <input <?php echo $readonly;?>  name="hour_in" type="text" id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5"  onChange="cekValue();" style="text-align:center" />
    &nbsp;&nbsp;&nbsp;
    TO 
    &nbsp;&nbsp;&nbsp;
    <!--<input <?php echo $readonly;?> name="hour_out" type="text" id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />-->
    <input  name="hour_out" type="text" id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5"  onChange="cekValue();" style="text-align:center" />
    &nbsp;&nbsp;&nbsp;
    Format "HH:MM"
    </td>
  </tr>
  <tr>
    <td height="25">&nbsp;</td>
    <td>
    Cut Break 
	<?php
	if($cutbreak==""){
		$cutbreak="c";
	}
	?>
    <input <?php echo $checked;?> type="checkbox" name="cutbreak" id="cutbreak"></td>
  </tr>
  <tr>
    <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
    <td>
    <textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
    </td>
  </tr>
  <tr>
    <td height="5"></td>
    <td></td>
  </tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
	<td height="30" class="title_in_box2"></td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
  <tr>
    <td> 
    <?php
		$query="SELECT `approved`, `approved2` FROM `tbaovertimea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r["approved"] == "c" && $r["approved2"] == "c"){
		} else {
	?>
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		}
	?>
    <input type="submit" name="reload" value="Reload" class="button_other">
    <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_delete">
    <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
    <span style="color:#F00000;font-weight:bold"><br /><br />
    &nbsp;&nbsp;&nbsp;* = Required
    </span>
    </td>
  </tr>
  <tr>
	<td height="5"></td>
  </tr>
</table>
</div>
</div>
<?php printListEmp("frmTAS");?>
</form>
<script>
	
	
	
	
	<?php if(strtolower($usethistime) != "c") echo "useThisTime(0)";?>
</script>
</body>
</html>