<?php
	session_start();
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	// require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	getSystem();
	
	$valuemenu="tbalistovertimea_assign.php";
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
		$nextspvnmkpi=$_POST['nextspvnmkpi'];
		$spldate=$_POST['spldate'];
	}else if(strtolower($_GET["action"])=="edit"){
		$query="select * from `tbaovertimea_assign` where `noletter` = '$noletter'";
		// echo "69 =>".$query."<br/>";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			// $empid=$r['empid'];	
			$datepicker=$r['startdate'];
			$typeot=$r['typeot'];
			$hour_in=$r['hour_in'];
			$hour_out=$r['hour_out'];
			$cutbreak=$r['cutbreak'];
			$descr=$r['descr'];
			$usethistime=$r['usethistime'];	
			$usercreated=$r['username'];	
			$spldate=$r['spldate'];
			$nextspvnmkpi=$r['taskby'];
			$S="SELECT * FROM `tbempinfa` WHERE `empid`='$nextspvnmkpi'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q);
			$nextspvnmkpi_name=$D['firstname']." ".$D['midname']." ".$D['lastname'];
			$lists=@explode(",", $r['empid']);
			$_SESSION["emplisttra_".$keico_username]=$r['attendee'];
			
		}
		// echo "87 =>".count($lists)."<br/>";
	}else{
		$_SESSION['emplistassign_'.$username]="";
		/*$query="select * from `tbaovertimea_assign` where `noletter` = '$noletter'";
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
			
			$lists=@explode(",", $r['empid']);
			$_SESSION["emplisttra_".$keico_username]=$r['attendee'];
		}*/
	}
	
	if($_POST["save"]){save();}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $usethistime;global $updateid;global $username;
		global $hour_in;global $hour_out;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $hal;global $now;global $keico_username;global $cutbreak; global $approved; global $uri; global $BROWS;
		global $username; global $APPROVED; global $companyid;global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port; global $nextspvnmkpi; global $spldate;
		
		// Updated by Rahim Pulungan (2015-04-07)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia 
		
		$empid=$_SESSION["emplistassign_".$keico_username];
		// echo "111 =>".$attendee."<br/>";
		// exit;
		
		
		if(getMyCookies("nolettercookies") != ""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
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
				
				$query="INSERT INTO `tbaovertimea_assign` (`noletter`, `empid`, `startdate`, `hour_in`, `hour_out`, `descr`, 
						`updated`, `username`, `tgl_input`, `spldate`, `taskby`) VALUES ('$noletter', '$empid', '$datepicker', 
						'$hour_in', '$hour_out', '$descr', '$now', '$keico_username', '$now', '$spldate', '$nextspvnmkpi')";
			} else {
				if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}
				
				$query="UPDATE `tbaovertimea_assign` SET `empid`='$empid', `startdate`='$datepicker', 
						`hour_in`='$hour_in', `hour_out`='$hour_out', `descr`='$descr',  
						`updated`='$now', `username`='$keico_username', `tgl_input`='$now', `spldate`='$spldate', `taskby`='$nextspvnmkpi' 
						WHERE `noletter`='$noletter'";
			}
			
			
			
			$hasil=sql_query($query);
			if ($hasil)  { 
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $empid);
						
						$pecah_emp=explode(",",$empid);
						
						for($C_X=0;$C_X<=count($pecah_emp);$C_X++){
							$empid=$pecah_emp[$C_X];
							
							$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							$to=$r["email"];
							$subject="[KEICO HRMS] Overtime Assignment Notif - Please Follow Up This Email";
						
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
							$messages .="Notice   : Employee Overtime Assignment notification <br/>";
							$messages .="Emp id   : ".$r['empid']." <br/>";
							$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
							
							$messages .="Overtime Date     	: ".$datepicker." <br/>";
							$messages .="Time Interval     	: ".$hour_in." - ".$hour_out."<br/>";
							$messages .="Reason     	: ".$descr." <br/><br/>";
							$messages .="<br/><br/><br/>";
							$messages .="$companyname <br/>";
							$messages .="$address <br/>";
							$messages .="DISCLAIMER <br/>";
							$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
							$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
							$messages .="received this email in error please notify the system manager. <br/> ";  
							sendEmail2();
						}
					}else{
						Log_User("Update", $hal, $empid);
					}
					
					save_inbox($empid,$startdate,$hour_in."-".$hour_out,$now,$keico_username,'overtime',0,0,$now,$keico_username,"waiting to approve",$noletter);
					list($year, $month, $day)=explode("-", $datepicker);
					update_history_sum_daily($empid, $year, $datepicker);	
					
					setMyCookies("nolettercookies", "");
								
					echo "<script language='javascript'>
							alert('Save process success..'); 
							window.location='".$uri."?menu=tbalistovertimea_assign.php';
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
		global $emailfrom; global $password; global $host; global $port;global $fullname; global $noletter;
	
		$fromhost='emipersero.hrms';
	
		$mail = new PHPMailer();
					
		$mail->IsSMTP();                                // Set mailer to use SMTP
		$mail->Host = $host;//ssl://smtp.gmail.com';                      // Specify main and backup server
		$mail->Port = $port;                              // Set the SMTP port
		$mail->SMTPAuth = true;                         // Enable SMTP authentication
		$mail->Username = $fromhost;                   // SMTP username
		$mail->Password = $password;                   // SMTP password
		$mail->SMTPSecure = 'ssl';                      // Enable encryption, 'ssl' also accepted
		$mail->From = $fromhost;
		$mail->FromName = $emailfrom;
		$mail->AddAddress($to, '');  // Add a recipient
		$mail->IsHTML(true);                             // Set email format to HTML

		$mail->Subject = 'KeicoHRMS Overtime Assignment';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Overtime Assignment';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}
		
		echo 'Message has been sent to :'.$to.'<br>';
		sql_query("UPDATE `tbaovertimea_assign` SET `flag_email`='1' WHERE `noletter`='$noletter'");
	}
	
	if(empty($usethistime)) $usethistime="c";
  	if(empty($datepicker)) $datepicker=date("Y-m-d"); 
?>
<html>
<head>
<title>Attendance -> Overtime Assignment</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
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
		
		$( "#spldate" ).datepicker({ 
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
		
		
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		$( "#spldate" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	$(document).ready( function () {
		$('#myTable').DataTable({
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);
	 
							column
								.search( val ? '^'+val+'$' : '', true, false )
								.draw();
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
		
		
		$('#myTable2').DataTable({
			initComplete: function () {
				this.api().columns().every( function () {
					var column = this;
					var select = $('<select><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);
	 
							column
								.search( val ? '^'+val+'$' : '', true, false )
								.draw();
						});
					
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' )
					} );
				} );
			}
		});
	} );
	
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
		
		if(id!=""){
			if(confirm("Are you want to save this data ?!")){
				return cekDate("datepicker");
			}
		}else{
			alert('Required is empty..');	
			return false;
		}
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
	
function viewList(){
	document.getElementById("controlFrm").style.visibility="visible";
	$("#controlFrm").show("slow");	
}

function tes(){
var count = document.getElementById('count').value;

// count =15;
// alert('Tes');
// alert($("#chk1").prop("checked"));
for(A=1;A<=count;A++){	//
	// var check = document.getElementById("chk" + A).checked;
	var check = $("#chk" + A).prop("checked");
	// alert(check);
	
	
	if(check==true){
		var varIDS = "listtraining";
		var varValue = document.getElementById("chk" + A).value;
		var dataSource="function_file/function_assignment.php?empid="+varValue+"&action=add";
		var XMLHttpRequestObject = false;
		
		if (window.XMLHttpRequest) {//
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					// varIDS.innerHTML=XMLHttpRequestObject.responseText;
					document.getElementById('listtraining').innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			XMLHttpRequestObject.send(null);
		}
	}
}
}
				
function checkAll(varObj, varCount){
	// alert(varCount);
	for (i=1;i<=varCount;i++){
		var box=document.getElementById(varObj+i);
		// alert(box);
		if (box != null){
			document.getElementById(varObj+i).checked = true;
			// if(varObj != "active") checkAuto(i); else parentClick(i);
		}
	}
}

function uncheckAll(varObj, varCount){
	for (i=1;i<=varCount;i++){
		var box=document.getElementById(varObj+i);
		if (box != null){		
			document.getElementById(varObj+i).checked = false;	
			// if(varObj != "active") checkAuto(i); else parentClick(i);
		}
	}
}

function hideList(){
	$("#controlFrm").hide("slow");	
}

function EmpListTRA(varID, varValue, varAction){
	var varIDS = document.getElementById(varID);
	var dataSource="function_file/function_assignment.php?empid="+varValue+"&action="+varAction;
	
	var XMLHttpRequestObject = false;
		
	if (window.XMLHttpRequest) {
		XMLHttpRequestObject = new XMLHttpRequest();
	} else if (window.ActiveXObject) {
		XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
	}
		
	if(XMLHttpRequestObject) {
		XMLHttpRequestObject.open("GET", dataSource);
		XMLHttpRequestObject.onreadystatechange = function()
		{
			if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
				varIDS.innerHTML=XMLHttpRequestObject.responseText;
			}
		}
		
		XMLHttpRequestObject.send(null);
	}
}

function viewList2(){
	document.getElementById("controlFrm2").style.visibility="visible";
	$("#controlFrm2").show("slow");	
}



function tes2(A){
	var count = document.getElementById('count').value;
	var superemp= document.getElementById('superemp'+A).value;
	var superemail= document.getElementById('superemail'+A).value;
	var superposition = document.getElementById('superposition' + A).value;
	// alert(superemp);
	// alert(superemp);
	// alert('Tes2');
	// alert(count);
	
	document.getElementById('nextspvnmkpi').value=superemp;
	document.getElementById('nextspvnmkpi_name').value=superemail;
	// document.getElementById('nextspvposkpi').value=superposition;
	hideList2();
}	

function hideList2(){
	// alert('Tes');
	$("#controlFrm2").hide("slow");	
}
</script>
</head>

<body onLoad="cekValue(); <?php echo $load;?>">
<p class="title_top_content">Overtime Assignment</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaovertimea_assign.php" name="frmTAS">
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
		<td height="27" valign="top" style="padding:0; padding-left:20px;" colspan="2">
			<a onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><strong>Manage Attendee</strong></a>
			<br /><br />
			<div style="max-height:500px; overflow:auto" id="listtraining">
				<table width="700" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
					<tr bgcolor="#F3F3F3">
						<th width="111" height="25" style="padding: 5px; font-size: 10px;">Employee  ID</th>
						<th width="195" style="padding: 5px; font-size: 10px;">Name</th>
						<th width="173" style="padding: 5px; font-size: 10px;">Department</th>
						<th width="241" style="padding: 5px; font-size: 10px;">Position</th>
						<th width="36" style="padding: 5px; font-size: 10px;">&nbsp;</th>
					</tr>
					<?php
						// echo "723 =>".count($lists)."<br/>";
						for($i=0;$i<count($lists);$i++){
							$s1[$i]=$lists[$i];
							$s2[$i]=$lists2[$i];
							$s3[$i]=$lists3[$i];
							$s4[$i]=$lists4[$i];
							
							$query="select * from `tbempinfa` where `empid` = '".$s1[$i]."'";
							
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							
							// if(empty($s2)){	
								$s2[$i]=$r['firstname'];
								$s2[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
								$s2[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
								// $atten_fullname=
							// }						
								
							if(empty($s3[$i])){ $dep=@explode(",", $r['deptid']); $s3[$i]=$dep[1];}
							if(empty($s4[$i])){ $ttl=@explode(",", $r['titleid']); $s4[$i]=$ttl[1];}
						}
				
						// if(!empty($_SESSION["emplistassign_".$keico_username])){			
							for($i=0;$i<count($lists);$i++){
							?>
								<tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
									<td height="25"style="padding:0"><input name="s1<?php echo $i;?>" type="text" id="s1<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s1[$i];?>"></td>
									<td style="padding:0"><input name="s2<?php echo $i;?>" type="text" id="s2<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s2[$i];?>"></td>
									<td style="padding:0"><input name="s3<?php echo $i;?>" type="text" id="s3<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s3[$i];?>"></td>
									<td style="padding:0"><input name="s4<?php echo $i;?>" type="text" id="s4<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s4[$i];?>"></td>
									<td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></td>
								</tr>
							<?php		
							}
						// }
					?>
				</table>
				<input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
			</div>
		</td>
    </tr>
  
  <!--<tr>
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
  </tr>-->
  <tr>
    <td width="136" height="25"><strong>SPL Date</strong></td>
    <td>
    <input type="text" name="spldate" id="spldate" value="<?php echo $spldate;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('spldate').focus();" align="top">
    </td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>Date</strong></td>
    <td>
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    </td>
  </tr>
  
  <tr>
    <td width="136" height="25"><strong>Ditugaskan oleh</strong></td>
    <td>
		<input type="hidden" name="nextspvnmkpi" id="nextspvnmkpi" value="<?php echo $nextspvnmkpi; ?>" readonly size="30" style="background:#FFF"/>
		<input type="text" name="nextspvnmkpi_name" id="nextspvnmkpi_name" value="<?php echo $nextspvnmkpi_name; ?>" readonly size="30" style="background:#FFF"/>
		<input type="button"  value="Search" name="btn_add" onClick="viewList2();"/>
	</td>
  </tr>
  
  
   <tr>
    <td width="136" height="25"><strong> Hour overtime From</strong></td>
    <td><input  name="hour_in" type="text" id="hour_in" value="<?php echo $hour_in; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
    &nbsp;&nbsp;&nbsp;
    TO 
    &nbsp;&nbsp;&nbsp;
    <input name="hour_out" type="text" id="hour_out" value="<?php echo $hour_out; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
    &nbsp;&nbsp;&nbsp;
    Format "HH:MM"</td>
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
    
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    
    <input type="submit" name="reload" value="Reload" class="button_other">
    <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea_assign.php'" class="button_delete">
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




<div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:130px; left:180px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
    </div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="800" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						
					
						
						<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID </strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
					
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									/*if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}*/				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') and (`empid`<>'06009' &&`empid`<>'07001' &&`empid`<>'15008' &&`empid`<>'11008' &&`empid`<>'10004' &&`empid`<>'950020' &&`empid`<>'05013' &&`empid`<>'18001') ORDER BY `deptid` DESC, `firstname` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `deptid` DESC, `firstname` ASC";
								}
								
								$mysql=sql_query($query);
				
								while($r=sql_fetch_array($mysql)){
									$n++;
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php echo $r['empid'];?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $deptidx;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
									</tr>
							<?php
								}
							?>
							</tbody>
							<tfoot>
								<tr>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID</strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</tfoot>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						<table>
							<tr>
								<td><input type="button" class="button_add" value="Add" name="btn_add" onClick="tes();"/></td>
								<td width="50px">
									<div onClick="checkAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="Check All" style="float:left; width:50%; text-align:right;">
										<img src='image/check.jpg' width='15' align='top' />
									</div>	
									Check All
								</td>
								<td width="80px">
									<div onClick="uncheckAll('chk', '<?php echo $n;?>')" onMouseOver="this.style.cursor='pointer'" title="unCheck All" style="float:left; width:50%;">
										<img src='image/uncheck.gif' width='14' align='top' />
									</div>
									Uncheck All
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</div>
    </div>
</div>





<div id="controlFrm2" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:100px; left:180px; visibility:hidden;">
	<div style="clear:both; height:1px;"></div>
	<div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
	</div>
	<div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList2();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
		<strong>X</strong>
	</div>
	<div style="clear:both; height:5px;"></div>
	<div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
		<div style="overflow:auto; height:350px;">
			<br />
			<table width="800" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td height="30" colspan="3">
						
					
						<input type="text" style="display:none;" id="status_list_emp"/>
						<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable2" >
							<thead>
								<tr bgcolor="#F3F3F3">
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Action</strong>
									</th>
									<th width="44" height="30" align="center" style="<?php echo $border1;?>">
										<strong>Emp ID   dddd</strong>
									</th>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</thead>
							<tbody>
								<?php
								$n=0;
								$myArray = explode('=>', $listarrdept);
								$datadept='';
								$where="";
								if ($depttra=="*"){	
									foreach($myArray as $my_Array){ 
										if ($datadept!=''){
											$datadept.=" or ";					
										}
										$datadept.="`deptid`='".$my_Array."'";
									}
								}else{
									if ($depttra<>''){
										$datadept="`deptid`='".$depttra."'";
									}else{
										$datadept='';
									}
								}
				
								$deptid=$datadept;
								$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
				
								if (empty($rtra['empid'])){
									$ex_comp=explode(",",$comp);
									$comp=$ex_comp[1];
									
									if (!empty($comp)){
										$where.= "`companyid` like '%$comp%'";		
									}
									
									if (!empty($deptid)){
										if (!empty($comp)){$where.=" and ";}
										// $where.= "(`deptid`='$deptid')";
										$where.= "($deptid)";
									}				
								}else{
									$where=" where `empid`='$empid'";
								}
				
								if (!empty($where)){				
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}else{
									$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
								}
				
								$mysql=sql_query($query);
								
								// echo $query;
				
								while($r=sql_fetch_array($mysql)){
									
									
									$name=$r['firstname'];
									$name.=(!empty($r['midname']))?" ".$r['midname']:"";
									$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
									
									$positions=@explode(",", $r['positionid']);
									$positionid=$positions[1];
									$deptid=@explode(",", $r['deptid']);
									$deptidx=$deptid[1];
							?>
									<input name="t1" type="hidden" id="t1_<?php echo $n;?>" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>">
									<input name="t2" type="hidden" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>">
									<input name="t3" type="hidden" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $deptidx;?>">
									<input name="t4" type="hidden" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $positionid;?>">
									<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<!--<input type="checkbox" id="chk<?php echo $n;?>" value="<?php echo $r['empid'];?>">-->
											<!--<input type="button"  class="btn_select_1" class="button_add" value="Select" name="btn_add" onClick="tes('<?php echo $n;?>');"/>-->
											<input type="button" class="btn_select_2" class="button_add" value="Select" name="btn_add" onClick="tes2('<?php echo $n;?>');"/>
								
										</td>
										<td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>">
											<?php //echo $r['empid'];?>
											<input type="text" readonly="readonly" style="border:solid #fff;" name="superemp<?php echo $n;?>" id="superemp<?php echo $n;?>" value="<?php echo $r['empid'];?>"/>
											<input type="text" style="display:none" id="superemail<?php echo $n;?>" value="<?php echo $r['firstname']." ".$r['midname']." ".$r['lastname'];?>"/>
											<?php
												list($sposid,$sposname)=explode(",",$r['positionid']);
											?>
											<input type="text" style="display:none" id="superposition<?php echo $n;?>" value="<?php echo $sposname;?>"/>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $name;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $deptidx;?>
										</td>
										<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<?php echo $positionid;?>
										</td>
										<!--<td valign="top" style="<?php echo $padding.';'.$border3;?>">
											<img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')">
										</td>-->
									</tr>
							<?php
								$n++;
								}
							?>
							</tbody>
							<tfoot>
								<tr>
									<td width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</td>
									<td width="44" height="30" align="center" style="<?php echo $border1;?>">
										
									</td>
									<th width="174" align="center" style="<?php echo $border1;?>">
										<strong>Name</strong>
									</th>
									<th width="181" align="center" style="<?php echo $border1;?>">
										<strong>Department</strong>
									</th>
									<th width="204" align="center" style="<?php echo $border1;?>">
										<strong>Position</strong>
									</th>
									<!--<th width="185" align="center" style="<?php echo $border1;?>">
										<strong>ADD</strong>
									</th>-->
								</tr>
							</tfoot>
							<input type="hidden" name="count" id="count" value="<?php echo $n;?>"/>
						</table>
						
					</td>
				</tr>
			</table>
		</div>
	</div>
</div>



<?php printListEmp("frmTAS");?>
</form>
<script>
	
	
	
	
	<?php if(strtolower($usethistime) != "c") echo "useThisTime(0)";?>
</script>
</body>
</html>