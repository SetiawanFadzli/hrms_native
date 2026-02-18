<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	//require "function_file/function_CekAccess.php";
	getSystem();
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbalistmanualinputsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Manual Input";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$dateend=date('Y-m-d',mktime(0,0,0,date('m'),date('d')-30,date('Y')));
	
	$fstatus=$_GET['ntf'];
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	/*if ((getMyCookies("pagetitle") != $valuemenu) and ($fstatus=='') ){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbalistmanualinputsa.php");
		exit;
	}*/
	
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	if($_GET["action"] == "add"){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbamanualinputsa.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("empid", $_GET["id"]);
		setMyCookies("datet", $_GET["datet"]);
		setMyCookies("time", $_GET["time"]);
		setMyCookies("fk", $_GET["fk"]);
		
		header("location:".$uri."?menu=tbamanualinputsa.php");
	}else if($_GET["action"]=="delete"){//
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0; $no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){			
				$id=$_POST["empid".$i];	
				$date=date("Y-m-d", strtotime($_POST["datet".$i]));
				$time=$_POST["time".$i];
				
				if($_POST["chk".$i] == "on"){		
					$mysql=sql_query("select * from `tbarawdata` where `empid`='$id' and `datet` = '$date' and `time` = '$time'");
					$r=sql_fetch_array($mysql);	
					$query="delete from `tbarawdata` where `empid`='$id' and `datet` = '$date' and `time` = '$time'";
					$hasil=sql_query($query);
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["datet"]);
						update_history_sum_daily($r["empid"], $year, $r["datet"]);
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			
			$msg="Delete Process Details.<br />Success : " . $yes . "<br />No : " . $no . "<br />";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fstatus'];
		$datefr=$_POST["datefr"];
		$datetl=$_POST["datetl"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("tfindtas", $tfind);
		setMyCookies("tdatefr", $datefr);
		setMyCookies("tdatetl", $datetl);
	}else if ($_GET["action"] == "change"){
		$tfind=$_POST["tfind"];
		$fstatus=$_POST['fstatus'];
		$datefr=$_POST["datefr"];
		$datetl=$_POST["datetl"];
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("fstatus", $fstatus);
		setMyCookies("tfindtas", $tfind);
		setMyCookies("tdatefr", $datefr);
		setMyCookies("tdatetl", $datetl);
	}else if($_GET["action"]=="approved"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0; $no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["empid".$i];	
				$date=date("Y-m-d", strtotime($_POST["datet".$i]));
				$time=$_POST["time".$i];
				$status=$_POST["status".$i];				
				
				if($_POST["chk".$i] == "on"){
					$query="update `tbarawdata` set `approved`='c',`notapproved`='u', `acc`='".getMyCookies("keico_username")."', `updateid`=NOW(), 
							`date_acc`=NOW() where `empid`='$id' and `datet`='$date' and `time`='$time'";
					$hasil=sql_query($query);
				
					$noreff="--";
					$empid=$_POST["empid".$i];
					$datet=$_POST["datet".$i];
					$during=$_POST["during".$i];
					$status=$_POST["status".$i];
					$name=$_POST["name".$i];
					$time=$_POST["time".$i];
					
					$cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
					$r=sql_fetch_array($cekinbox);
						
					if ($hasil && empty($fail)){ 
						$yes++;					
						
						$empid=$r["empid"];
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$to=$r["email"];
						$subject="[KEICO HRMS] Manual Input Notif ";
		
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
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Manual Input notification \r\n \r\n";
						$messages .="Emp id   : ".$r['empid']." \r\n \r\n";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." \r\n \r\n";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." \r\n \r\n";
						$messages .="Manual Input Date     	: ".$date." \r\n \r\n";
						$messages .="Time     	: ".$time." Days \r\n \r\n";
						$messages .="Status     	: ".$action."\r\n \r\n";
						$messages .=$action." By     :  ".$fullname."\r\n \r\n";
						$messages .="$companyname \r\n \r\n";
						$messages .="$address \r\n \r\n";
						$messages .="DISCLAIMER \r\n \r\n";
						$messages .="This email and any files transmitted with it are confidential and intended solely \r\n \r\n";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n \r\n";
						$messages .="received this email in error please notify the system manager. \r\n \r\n "; 
						
						// sendEmail2();
						sendEmail2();
						
						Log_User("Update", $hal, $id);	
					
						if (!empty($r)){
							$updateinbox=sql_query("update `tbnotiinboxa` set status = 'accept' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
						}else{
							save_inbox($empid,$datet,$time,$now,$keico_username,"manual input","--","0",$now,$keico_username,"accept",$noreff,$name);
						}
					}else{
						$no++;
					}
				}
			}
			
			$msg="Approve Process Details.<br />Success : " . $yes . "<br />No : " . $no . "<br />";
		} else {
			$msg="You don't have access to approve data..";	
		}
	}else if($_GET["action"]=="rejected"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0; $no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["empid".$i];	
				$date=date("Y-m-d", strtotime($_POST["datet".$i]));
				$time=$_POST["time".$i];
				$status=$_POST["status".$i];				
				
				if($_POST["chk".$i] == "on"){
					$query="update `tbarawdata` set `approved`='u',`notapproved`='c', `acc`='".getMyCookies("keico_username")."', `updateid`=NOW(), 
							`date_acc`=NOW() where `empid`='$id' and `datet`='$date' and `time`='$time'";
					$hasil=sql_query($query);
				
					$noreff="--";
					$empid=$_POST["empid".$i];
					$datet=$_POST["datet".$i];
					$during=$_POST["during".$i];
					$status=$_POST["status".$i];
					$name=$_POST["name".$i];
					
					$cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
					$r=sql_fetch_array($cekinbox);
						
					if ($hasil && empty($fail)){ 
						$yes++;					
						
						Log_User("Update", $hal, $id);	
					
						if (!empty($r)){
							$updateinbox=sql_query("update `tbnotiinboxa` set status = 'reject' where empid='$empid' and tglpengajuan='$datet' and lama='$time'");
						}else{
							save_inbox($empid,$datet,$time,$now,$keico_username,"manual input","--","0",$now,$keico_username,"reject",$noreff,$name);
						}
					}else{
						$no++;
					}
				}
			}
			
			$msg="Reject Process Details.<br />Success : " . $yes . "<br />No : " . $no . "<br />";
		} else {
			$msg="You don't have access to reject data..";	
		}
	}else{
		$tfind=getMyCookies("tfindtas");
		$fstatus=getMyCookies("fstatus");
		$datefr=getMyCookies("datefr");
		$datetl=getMyCookies("datetl");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empid");
		clearMyCookies("datet");
		clearMyCookies("time");
		clearMyCookies("fk");
		clearMyCookies("status");
		setMyCookies("pagecookies", "1");
		setMyCookies("dataFor", "");
		setMyCookies("dataSet", "");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
		clearMyCookies("fstatus");
		clearMyCookies("datefr");
		clearMyCookies("datetl");
	}
	
	if(empty($datetl)):
		$dt1=date("Y-m");
		$datetl=$dt1 . "-" . date("t", strtotime($dt1));
	endif;
	
	if(empty($datefr)):		
		$datefr=date("Y-m-d", mktime(0, 0, 0, date("m") - 1, 1, date("Y")));
	endif;
	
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

					/*if(!$mail->Send()) {
					   echo 'Message could not be sent :'.$to.'<br>';
					   echo 'Mailer Error: ' . $mail->ErrorInfo;
					   exit;
					}*/
					echo 'Message has been sent to :'.$to.'<br>';
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Manual Input</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
	$(function() {
		$( "#datefr" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datefr" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datetl" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datetl" ).datepicker( "option", "showAnim", "slideDown" );
	});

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
</script>
</head>

<body>
<p class="title_top_content">Manual Input List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistmanualinputsa.php&action=change&page=1">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
Status &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
    
        <?php
		if($_GET['ntf'] != ""){
			$fstatus = $_GET['ntf'];	
		}else{
			$fstatus=$fstatus;
		}
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
<br /><br />
Periode &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : <input type="text" name="datefr" id="datefr" value="<?php echo $datefr;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datefr').focus();" align="top"> &nbsp; &nbsp; To &nbsp; &nbsp; <input type="text" name="datetl" id="datetl" value="<?php echo $datetl;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datetl').focus();" align="top">
</div>
<?php
	}
	
	// Pendifinisian variable pencarian	
	$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
	
	$FROM="`tbarawdata` INNER JOIN `tbempinfa` ON `tbarawdata`.`empid` = `tbempinfa`.`empid`";	
	
	$WHERE="(`tbarawdata`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
	$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
	$WHERE.="`tbarawdata`.`datet` like '%$tfind%' or `tbarawdata`.`time` like '%$tfind%')";
	
	if (strtolower($fstatus) == "approval"){
		$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}') AND `tbarawdata`.`approved`='c'";
	}else if (strtolower($fstatus)== "pending"){
		if(isset($_GET["ntf"]))
			$WHERE="(`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` IS NULL)";
		else
			$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}') AND (`tbarawdata`.`approved`='' OR `tbarawdata`.`approved` IS NULL)";
	}else if (strtolower($fstatus)== "rejected"){
		$WHERE="(`tbarawdata`.`datet` BETWEEN '{$datefr}' AND '{$datetl}') AND `tbarawdata`.`approved`='u'";
	}
	
	if(strtolower($keico_username) == "everyone"){
		$WHERE.=" AND (`tbarawdata`.`empid` like '%$tfind%' OR $SQLNAME like '%$tfind%') AND (`tbarawdata`.`empid`='".getMyCookies("keico_empid")."')";
	}

	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title."))";	
	}
	
	if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.="`nodeid` = '0000000'";
	
	if($order == "") $order=" `datet` DESC";
	// akhir pendifinisian
	
  	$query="SELECT `tbempinfa`.`empid`, `tbarawdata`.`fk`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbarawdata`.`datet`, `tbarawdata`.`time`, CASE WHEN `tbarawdata`.`approved` = 'c' THEN 'Accept' WHEN `tbarawdata`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status` FROM ";
	$query.=$FROM." WHERE ".$WHERE;
	
	// echo $query;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "empid", "datet" => "datet", "time" => "time", "fk" => "fk"));
	
	if(strtolower($keico_username)<>"admin"){
		$listview->keyapproval("status", "Accept, reject");
	}
	if(strtolower($keico_username)=="everyone"){
		$listview->actionlist(true, true, true);
	}else{
		$listview->actionlist(true, true, true, true, true);
	}
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 1, 0, 0, 0, 0, 0");
	$listview->captionlist("employee id, fk, full name, date, time, status, company");
	$listview->print_list();
?>
</form>
</body>
</html>