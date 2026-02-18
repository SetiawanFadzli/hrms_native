<?php
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
  	include "function_file/function_paging.php";
	require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	
	getSystem();
	
	$valuemenu="tbalistleavepermita.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Leave Permit";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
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
	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `tbsecusernamea` inner join `tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `tbsecusernamea`.`grpcompaccessa` = `tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("nolettercookies") != "")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
	 
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($_GET["action"])=="selected" ){
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$reduceleave=$_POST['reduceleave'];
	}elseif($_POST["save"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$during=$_POST['during'];
		$workday=($_POST['workday'] == "on")? "c": "u";
		$leaveid=$_POST['select'];
		$letter=($_POST['letter'] == "on")? "c": "u";
		$descr=$_POST['descr'];
		$leavecredit=$_POST['leavecredit'];
		$reduceleave=$_POST['reduceleave'];
		calculate_leave($empid,$datepicker,$during,$leaveid,$leavecredit);
		// exit;
		// $id,$startdate,$interval,$leaveid,$leavecredit
		if($calculateleave==1){
			save();
		}else{
			echo "<script type='text/javascript'>alert('You Cannot Request because year over limit');</script>";
		}
	}else{
		$noletter=getMyCookies("nolettercookies");
		$query="SELECT * FROM `tbaleavea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$empid=$r['empid'];
			$datepicker=$r['datet'];
			$during=$r['during'];
			$workday=$r['workday'];
			$leaveid=$r['leaveid'];
			$letter=$r['letter'];
			$descr=$r['descr'];
		}
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$leavecredit=0;
	$strsql="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$Rquery=sql_query($strsql);	
	while($data=sql_fetch_array($Rquery)){
		$leavecredit=$data['leavecredits'];
		$bigleavecredit=$data['big_leave'];
	}		

	function save() {
		global $msg;global $empid;global $datepicker;global $during;global $workday;global $leaveid;
		global $letter;global $descr;global $updateid;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
		// echo "masuk";
		// exit;
		
		if(getMyCookies("nolettercookies") != ""){ 
			if ($fndmenu > 0){
				if($arrmenuupd[$fndmenu] == "c"){			
					$query="SELECT * FROM `tbaleavea` WHERE `noletter`='" . getMyCookies("nolettercookies") . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);	
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized == 1){	
				if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}
				
				$sqlquery="UPDATE `tbaleavea` SET `datet`='$datepicker', `during`='$during', `workday`='$workday', 
						  `leaveid`='$leaveid', `letter`='$letter', `descr`='$descr', `updateid`='$now', `username`=
						  '$keico_username', `empid`='$empid'{$UPD}"; 	
				
				$sqlquery.="WHERE `noletter` ='$noletter'"; 
				
				$aktif=1;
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
				$query="SELECT * FROM `tbaleavea` WHERE `empid`='$empid' AND `datet`='$datepicker'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				if(empty($num)){		
					if($APPROVED == 1){
						$INS1=", `approved`, `acc`, `date_acc`";	
						$INS2=", 'c', '$username', '$now'";	
					}
					
					$sqlquery="INSERT INTO `tbaleavea`(`noletter`, `empid`, `datet`, `during`, `workday`, `leaveid`, `letter`, 
							  `descr`, `updateid`, `username`{$INS1}, `tgl_input`) VALUES ('$noletter', '$empid', '$datepicker', 
							  '$during', '$workday', '$leaveid', '$letter', '$descr', '$now', '$keico_username'{$INS2}, '$now')";
				}else{
					$msg="Save process fail.. Data leave with Employee ID and date selected has been used..";	
					
					echo "<script language='javascript'>
							alert('Save process fail.. Data leave with Employee ID and date selected has been used..');
						  </script>";
				}
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($sqlquery);   		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
					
					$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					$to=$r["email"];
					$subject="[KEICO HRMS] Leave Notif - Please Follow Up This Email";
					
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
					$messages .="Notice   : Employee Leave notification \r\n \r\n";
					$messages .="Emp id   : ".$r['empid']." \r\n \r\n";
					$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." \r\n \r\n";
					$messages .="Submit Date     : ".date('Y-m-d H:i:s')." \r\n \r\n";
					$messages .="Leave Date     	: ".$datepicker." \r\n \r\n";
					$messages .="Length     	: ".$during." Days \r\n \r\n";
					$messages .="Reason     	: ".$descr." \r\n \r\n";
					$messages .="Please follow up this email with selected button approved or rejected in this link 45.121.218.210/HRMS \r\n \r\n";
					$messages .="$companyname \r\n \r\n";
					$messages .="$address \r\n \r\n";
					$messages .="DISCLAIMER \r\n \r\n";
					$messages .="This email and any files transmitted with it are confidential and intended solely \r\n \r\n";
					$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n \r\n";
					$messages .="received this email in error please notify the system manager. \r\n \r\n";  
							
					// send_email();
					sendEmail2();
					
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'leave permit',0,0,$now,$keico_username,"waiting to approve",$noletter);
				
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistleavepermita.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}   
	}
	
	function calculate_leave($id,$startdate,$interval,$leaveid,$leavecredit){
		global $calculateleave;
		$calculateleave=0;
		list($a, $b, $c)=explode("-", $startdate);
		$dateExp1=date("Y-m-d", mktime(0, 0, 0, $b, $c + 60, $a));
		list($d,$e,$f)=explode("-",$dateExp1);
		
		// $a = $from_date; $b = $from_month; $c = $from_years;// Set variable tanggal yang di pilih oleh user
		// $d = $to_date; $e = $to_month; $f = $to_years;
		
		
		$datefrom = mktime(0, 0, 0, $b, $c, $a); //Gets Unix timestamp START DATE
		$dateend = mktime(0, 0, 0, $e, $f, $d);//Gets Unix timestamp END DATE	
		$difference = $dateend-$datefrom;//Calcuates Difference		
		$daysago = floor($difference / 86400);//Calculates Days Old
		// echo "280 =>".$daysago."<br/>";
		$g=0;
		$masuk=0;
		for ($p=0;$p <=$daysago;$p++){
			if ($p != 0) $datefrom += 86400; 
			
			$datenow=date('Y-m-d', $datefrom);
			$nameofday=date("D",strtotime($datenow));
			// echo $nameofday."<br/>";
			if(strtolower($nameofday)<>"sun" && strtolower($nameofday)<>"sat"){
				$g++;
				
				if($g>$interval){
					// $masuk=0;
					
					break;
				}else{
					$dateExp1= $datenow;
					$masuk=1;
				}
				// echo "297 masuk =>".$datenow."--".$masuk."<br/>";
			}
			
			// echo "288 =>".$datenow."<br/>";
		}
		// exit;
		
		
		
		
		//Cek sabtu 
		
		// echo "274 startdate =>".$startdate."<br/>";
		// echo "275 int =>".$interval."<br/>";
		list($lvid,$lvname)=explode(",",$leaveid);
		$S="SELECT * FROM `tbtleavea` WHERE `leaveid`='$lvid'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		// echo "321 =>".$dateExp1."<br/>";
		if($D['reduceleave']==1){
			if(substr($id,0,2)<=15){
				
				$new_year=date("Y")+1;
				if($dateExp1>=$new_year."-01-01"){
					echo "<script type='text/javascript'>alert('You Cannot Request because year over limit');return false;</script>";
				}else{
					$calculateleave=1;
				}
			}else{
				$S_EMP="select `empid`,`hiredate` from `tbempinfa` WHERE `empid`='$id'";
				$Q_EMP=sql_query($S_EMP);
				$D_EMP=sql_fetch_array($Q_EMP);
				list($dyear,$dmonth,$dday)=explode("-",$D_EMP['hiredate']);
				$new_hire=date("Y") +1 ."-".$dmonth."-".$dday;
				// echo "338 hire =>".$new_hire."<br/>";
				// echo "dateexp=>".$dateExp1."<br/>";
				
				if($dateExp1>=$new_hire){
					echo "<script type='text/javascript'>alert('You Cannot Request because year over limit');return false;</script>";
				}else{
					$calculateleave=1;
				}
			}
		}else{
			$calculateleave=1;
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
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>
<html>
<head>
    <title>Attendance -> Leave Permit</title>
    <?php echo $grabber; ?>
    <script language="javascript">
        $(function() {
			// $('#during').timepicker(); 
            $( "#datepicker" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
        });
        
        function cekDate(varID){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            if(!M){alert('Date not valid..'); return false;} else { return cekMaxLeave(); }
        }
		
		function cekLeave(){
			
			var leave=$("input[name='reduceleave']").val();
			var leavecode=$("#select").val();
			
			if(leave == 1){
				available=parseInt($("input[name='leavecredit']").val());
				
				getleave=parseInt($("input[name='during']").val());
				
				if(isNaN(available)) available=0;
				
				if(isNaN(getleave)) getleave=0;
				
				if(available - getleave < 0){
					alert('Not enough leave credits.');
					
					return false;	
				}
			}else{
				if(leavecode == "CB,Cuti Besar"){
					
					bigavailable=parseInt($("input[name='bigleavecredit']").val());
					getleave=parseInt($("input[name='during']").val());
					
					
					if(isNaN(bigavailable)) bigavailable=0;
					if(isNaN(getleave)) getleave=0;
					
					
					
					if(bigavailable - getleave < 0){
						alert('Not enough leave credits.');
						
						return false;	
					}
				}
			}
		}
			
		function cekMaxLeave(){
			var max=parseInt($("#maxleave").val());
			var during=parseInt($("#during").val());
				
			if(isNaN(during)) during=0;
			if(isNaN(max)) max=0;
			
			if(during > max){
				alert("Length days is greater than max days!");
				
				return false;
			}
			
			return cekLeave();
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
            var id=document.getElementById("empid").value.replace(" ", "");
            
            if (id!=""){
                if(confirm("are you sure want save this data ?!")){
                    return cekDate("datepicker");
                }else{
                    alert('Required is empty..');
                    return false;
                }
            }else{
                alert('Required is empty..');
                return false;
            }
        }
        
        function showDefault(){//
            document.getElementById("container").style.visibility="visible";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
        }
        
        function showFind(){//
            document.getElementById("container").style.visibility="hidden";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
        }
        
        function myOpenWindow() {
            myWindowHandle = window.open('<?php echo $uri; ?>?menu=tbaleavepermitmucha.php','myWindowName','resizable,status,scrollbars=yes,width=1200,height=900,top=80,left=80');
        }
    </script>
</head>
    
<body <?php echo $load;?>>
<p class="title_top_content">Leave Permit</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaleavepermita.php" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Leave Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" ><span style="color:#F00000">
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
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
  </tr>
  <tr>
    <td height="25"><strong>Length</strong></td>
    <td>
        <input name="during" type="text" id="during" value="<?php echo $during; ?>" size="3" maxlength="3" style="text-align:right;" onKeyPress="return NumberOnly(event)"> 
      days
    </td>
  </tr>
<tr>
    <td height="25"><strong>Leave Code</strong></td>
    <td>
        <select name="select" id="select">
        	<option value=""></option>
            <?php
              $sqlquery="SELECT * FROM `tbtleavea` order by leaveid";
              $Rquery=sql_query($sqlquery);
             
			  while($data=sql_fetch_array($Rquery)){ 
				  $leave=$data['leaveid'].",".$data['leavename'];
				  
				  $ya=strtolower($leaveid) == strtolower($leave)? " selected": "";
				  
				  echo "<option value='$leave'{$ya}>$leave</option>";
			  }
            ?>
        </select> &nbsp; max days : &nbsp; <span class="vmaxleave"></span>
		<input type="hidden" name="maxleave" id="maxleave" />
        <input type="hidden" name="reduceleave" value="<?php echo $reduceleave; ?>" />
    </td>
  </tr>
  <tr id="letter_row" >
	<td height="25">
		<strong>Letter</strong>
	</td>
	
	<td>
		<input  name="letter" type="checkbox" id="letter" />
		
	</td>
  </tr>
<tr>
  <td height="25"><strong>Leave Information</strong></td>
  <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	  <table>
		<tr>
			<td><font size="+2"> <strong>Leave Credits : </strong></font></td>
			<td><font size="+2"> <strong><?php echo $leavecredit;?></strong></font><input type="hidden" name="leavecredit" value="<?php echo $leavecredit;?>" /></td>
		</tr>
		<tr>
			<td><font size="+2"> <strong>Big Leave Credits : </strong></font></td>
			<td><font size="+2"> <strong><?php echo $bigleavecredit;?></strong></font><input type="hidden" name="bigleavecredit" value="<?php echo $bigleavecredit;?>" /></td>
		</tr>
	  </table>
	    
</td>
</tr>
<tr>
  <td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
  <td><textarea name="descr" style="width: 300px; height: 100px;" id="descr" onKeyUp="update(descr, 30);" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea> </td>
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
		$query="SELECT `approved`, `approved2` FROM `tbaleavea` WHERE `noletter`='$noletter'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r["approved"] == "c" && $r["approved2"] == "c"){
		} else {
	?>
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		}
	?>
<input type="reset" name="reload" value="Reload" class="button_other">
<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistleavepermita.php'" class="button_delete">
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
	$(document).ready(function(e) {
        $("select[name='select']").change(function(){
			getReduceLeave();
			getMaxLeave();
		});
		
		getReduceLeave();
		getMaxLeave();
    });
	
	function getReduceLeave(){
		$.ajax({
			url: 'ajax.php?menu=leavepermit&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				$("input[name='reduceleave']").val(data);
			}
		});
	}
	
	function getMaxLeave(){
		$.ajax({
			url: 'ajax.php?menu=maxleavepermit&ajax=1&id=' + $("select[name='select']").val(),
			type: 'GET',
			cache: false,
			success: function(data){
				$(".vmaxleave").html(data);
				$("#maxleave").val(parseInt(data));//
				if($("select[name='select']").val()=="S,Sakit"){
					$("#letter_row").css("display","");
				}else{
					$("#letter_row").css("display","none");
				}
			}
		});
	}
</script>
</body>
</html>
