<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	getSystem();
	
	$valuemenu="tbalistearlyouta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Early Out Permit";	
	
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
		$during=($_POST['during']);
		$hour_out=$_POST['hour_out'];
		$descr=$_POST['descr'];
		$passaway=($_POST['passaway']=="on")?"c":"u";		
	}else{
		$query="select * from `tbaoutpermita` where `noletter` = '$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$empid=$r['empid'];	
			$datepicker=$r['datet'];
			$during=($r['during']);
			$descr=$r['descr'];
			$passaway=$r['passaway'];	
		}
	}
	
	if($_POST["save"]){
		save();
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $noletter;global $empid;global $datepicker;global $passaway;global $updateid;global $username;
		global $during;global $descr;global $typeot;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $now;global $keico_username;global $approved; global $uri; global $BROWS; global $username; global $APPROVED;
		global $messages; global $password; global $host; global $port; global $to; global $emailfrom;
		
		if(getMyCookies("nolettercookies")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){
					$query="SELECT * FROM `tbaoutpermita` where `noletter` = '" . getMyCookies("nolettercookies") . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);	
					$authorized=($r["acc"] == $keico_username)? 1: 0;
				}else{
					$authorized=0;
				}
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
	  
	  	if($cek==1){
			if(getMyCookies("nolettercookies") == ""){
				if($APPROVED == 1){
					$INS1=", `approved`, `acc`, `date_acc`";	
					$INS2=", 'c', '$username', '$now'";	
				}
				
				$query="INSERT INTO `tbaoutpermita` (`noletter`, `empid`, `datet`, `during`, `descr`, `passaway`, `updated`, `username`, 
						`tgl_input`{$INS1}) VALUES ('$noletter', '$empid', '$datepicker', '$during', '$descr', '$passaway', 
						'$now', '$keico_username', '$now'{$INS2})";
			} else {
				if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}
				
				$query="UPDATE `tbaoutpermita` SET `empid`='$empid', `datet`='$datepicker', `during`='$during', 
						`descr`='$descr', `passaway`='$passaway'{$UPD} WHERE `noletter`='$noletter'";
			}
		}
		
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				
					$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
					
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					$to=$r["email"];
					$subject="[KEICO HRMS] Early Out Notif - Please Follow Up This Email";
					// echo "To =>".$to."<br/>";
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
					$messages .="Notice   : Employee Early Out notification \r\n \r\n";
					$messages .="Emp id   : ".$r['empid']." \r\n \r\n";
					$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." \r\n \r\n";
					$messages .="Submit Date     : ".date('Y-m-d H:i:s')." \r\n \r\n";
					$messages .="Early Out Date : ".$datepicker." \r\n \r\n";
					$messages .="Length     	: ".$during." Hours \r\n \r\n";
					$messages .="Reason     	: ".$descr." \r\n \r\n";
					$messages .="Please follow up this email with selected button approved or rejected in this link 45.121.218.210/HRMS \r\n \r\n";
					$messages .="$companyname \r\n \r\n";
					$messages .="$address \r\n \r\n";
					$messages .="DISCLAIMER \r\n \r\n";
					$messages .="This email and any files transmitted with it are confidential and intended solely \r\n \r\n";
					$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n \r\n";
					$messages .="received this email in error please notify the system manager. \r\n \r\n ";  
							
					// send_email();
					
					
					sendEmail2();
				}else{
					Log_User("Update", $hal, $empid);
				}
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'out permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$uri."?menu=tbalistearlyouta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}	
	
	function send_email() {
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
        $from = $emailfrom;
        $body = $messages;
		
        $username = $emailfrom;  //<> give errors
        $password = $password;
		
		// echo "234 =>".$emailfrom."<br/>";
		// echo "235 =>".$password."<br/>";
		// echo "236 =>".$to."<br/>";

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
		
		/*$fromhost="setiawanFadzli";
		$password="13041995";
		$to="setiawanFadzli@gmail.com";*/
	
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
	
	
	/*function sendEmail2(){ 
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		$fromhost='emipersero.hrms';
		$mail = new PHPMailer();
		
		// $to="setiawanFadzli@gmail.com";
		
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
	}*/
	
	if(empty($passaway)) $passaway="c";
	if(empty($during)) $during="00:00";
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
?>
<html>
	<head>
		<title>Attendance -> Early Out Permit</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$('#during').timepicker(); 
				
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				// document.getElementById("srcEMP").style.visibility="hidden";	
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			});
		
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
			}
		
			function gotoLocation(varLink){
				window.location=varLink;	
			}
		
			function changeBG(varID, varEvent){
				var IDBG=document.getElementById(varID);
				
				if (parseInt(varEvent)==1){
					IDBG.style.background="#F5F5F5";
				}else{
					IDBG.style.background="#FFFFFF";
				}
			}
		
			function tanyasave(){
				var id=document.getElementById("empid").value.replace(" ","");
				var during = document.getElementById("during").value.replace(" ","");
				
				if(id!="" && during!=""){
					if(confirm("Are you want to save this data ?!")){
						return cekDate("datepicker");
					}
				}else{
					if(id==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(during==""){
						document.getElementById("during").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("during").setAttribute("style","1px solid #CCC");
					}
					alert('Required is empty..');	
					return false;
				}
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
			
			function cekValue(){
				var re= /^(([0-1]?[0-9])|([2][0-3])):([0-5]?[0-9])/;
				var hour1=document.getElementById("during").value;
				
				HH1="";MM1="";
				
				if(hour1.replace(" ","") == "") hour1="00:00";
				
				var search1=hour1.search(":");
				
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
				
				document.getElementById("during").value=HH1+":"+MM1;
			}
		</script>
	</head>
	<!--FORM===================================================================================================================================-->
	<body id="content" <?php echo $load;?>>
		<p class="title_top_content">Early Out Permit</p>
		<form method="POST" action="<?php echo $uri; ?>?menu=tbaearlyouta.php" name="frmTAS">
			<div id="container">
				<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
					<table width="850" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td height="30" colspan="2" class="title_in_box1">Early Out Information</td>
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
							<td width="136" height="25">
								<strong>Date</strong></td>
							<td>
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
						</tr>
						<tr>
							<td height="25"><strong>Hour</strong></td>
							<td>
								<input name="during" type="text" id="during" value="<?php echo $during; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />
								<!--<input name="during" type="text" id="during" value="<?php echo $during; ?>" size="5" maxlength="5" onKeyPress="return TimeValue(event)" onFocus="cekValue();" onChange="cekValue();" style="text-align:center" />-->
								HH:MM
								<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
							</td>
						</tr>
						<tr>
						  <td height="25" style="padding-top:5px;padding-bottom:5px;vertical-align:top"><strong>Description</strong></td>
						  <td style="padding-top:5px;padding-bottom:5px;vertical-align:top"><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr,30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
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
								$query="SELECT `approved`, `approved2` FROM `tbaoutpermita` WHERE `noletter`='$noletter'";
								$mysql=sql_query($query);
								$r=sql_fetch_array($mysql);
								if($r["approved"] == "c" && $r["approved2"] == "c"){
								} else {
								?>
								<input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
								<?php
									}
								?>
								<input type="submit" name="reload" value="Reload" class="button_other">
								<input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistearlyouta.php'">
								<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
								<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Required</span>
							</td>
						</tr>
						<tr>
							<td height="5"></td>
						</tr>
					</table>
				</div>
			</div>
			<?php printListEmp("frmTAS");//?>
		</form>
	</body>
</html>
