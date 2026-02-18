<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbpaylistloanorda.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan List";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbpaylistloanorda.php");
	}	
	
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
		
		setMyCookies("order", $orde);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		//echo "masuk";exit;
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayloanorda.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("letternumpay", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayloanorda.php';</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["letternum".$i];				
				if($_POST["chk".$i] == "on"){					
					$select_ada = "select * from `tbpayloanorda` where `letternum`='$id' and `flags` = 'c'";
					$cek_ada = sql_query($select_ada);
					$ada = sql_num_rows($cek_ada);
					if($ada){
						$no++;
						$msg1="records fail, because data has been process in Loan Transaction...";	
					}else{
					$hasil=sql_query("delete from `tbpayloanorda` where `letternum`='$id'");
						if ($hasil){ 
							$yes++;						
							Log_User("Delete", $hal, $id);	
						}else{
							$no++;
						}
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no $msg1";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else if($_GET["action"] == "approved"){
		// Updated by Rahim Pulungan (2015-04-07)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia/admin
							
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r) $authorized = 1;
			
			$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
			
			if($authorized == 0){
				$ACCESS=getAccess();
				if(strtolower($ACCESS["useraccess"]) == "admin"){ 
					$authorized = 1;
					$username = $ACCESS["fullname"];
				}
			}
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized == 1){
			$yes=0;
			$no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];	
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * FROM `tbpayloanorda` WHERE `noletter` = '$id' AND (`acc` = '$username' OR `acc2` = '$username')";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					$r = sql_fetch_array($cek);
					
					if($num == 0){		
						$success=true;
						
						$select = "SELECT * FROM `tbpayloanorda` WHERE `noletter` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbpayloanorda` SET `approved`='c', `notapproved`='u', `acc`='".$username."', 
									`date_acc`='$now' WHERE `letternum`='$id'";
						} else {
							$query = "SELECT `supervisor` FROM `tbempinfa` WHERE `empid` = '{$r["empid"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql);
							$query = "SELECT RTRIM(CONCAT(RTRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) AS `fullname` 
									  FROM `tbempinfa` WHERE `empid` = '{$row["supervisor"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql);
							if($r["acc"] != $row["fullname"] && $row["fullname"] != $username){
								$success=false;
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Should this employee's supervisor who approve.";
							} else {
								$query="UPDATE `tbpayloanorda` SET `approved2`='c', `acc2`='".$username."', `date_acc2`='$now' 
										WHERE `letternum`='$id'";
							}
						}
						
						$hasil=sql_query($query);
						if ($hasil && $success){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						} else {
							$no++;	
							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Query fail, contact your administrator.";
							}
						}
					} else {
						$no++;	
						if($msgErr != "") $msgErr.="<br />";
						$msgErr.="Approve id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. This employee's has your approve before.";
					}
				}
				
				$msg="Approve Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to approve data..";	
		}
	}else if($_GET["action"]=="reject"){
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7') AND a.`empid` = '$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r) $authorized = 1;
			
			$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
			
			if($authorized == 0){
				$ACCESS=getAccess();
				if(strtolower($ACCESS["useraccess"]) == "admin"){ 
					$authorized = 1;
					$username = $ACCESS["fullname"];
				}
			}
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized==1){
			$yes=0;
			$no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["noletter".$i];	
				
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id' AND (`acc` = '$username' OR `acc2` = '$username')";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					$r = sql_fetch_array($cek);
					
					if($num == 0){			
						$success=true;
						
						$select = "SELECT * FROM `tbpayloanorda` WHERE `letternum` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbaovertimea` SET `approved`='u', `notapproved`='c', `acc`='".$username."', 
									`date_acc`='$now' WHERE `letternum`='$id'";
						} else {
							$query = "SELECT `supervisor` FROM `tbempinfa` WHERE `empid` = '{$r["empid"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql);
							$query = "SELECT RTRIM(CONCAT(RTRIM(CONCAT(`firstname`, ' ', `midname`)), ' ', `lastname`)) AS `fullname` 
									  FROM `tbempinfa` WHERE `empid` = '{$row["supervisor"]}'";
							$mysql = sql_query($query);
							$row = sql_fetch_array($mysql);
							if($r["acc"] != $row["fullname"] && $row["fullname"] != $username){
								$success=false;
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Should this employee's supervisor who reject.";
							} else {
								$query="UPDATE `tbpayloanorda` SET `approved2`='u', `acc2`='".$username."', `date_acc2`='$now' 
										WHERE `noletter`='$id'";
							}
						}
						
						$hasil=sql_query($query);
					
						if ($hasil && $success){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						} else {
							$no++;	
							if($success){
								if($msgErr != "") $msgErr.="<br />";
								$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. Query fail, contact your administrator.";
							}
						}
					} else {
						$no++;	
						if($msgErr != "") $msgErr.="<br />";
						$msgErr.="Reject id \"<strong><span style=\"color: red;\">" . $r["empid"] . "</span></strong>\" fail. This employee's has your reject before.";
					}
				}
				
				$msg="Reject Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to reject data..";	
		}
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("letternumpay");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Loan Order</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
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
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Loan Request List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistloanorda.php&page=1">
<?php	
	$APPROVE=0;
	
	$FROM="`tbpayloanorda` INNER JOIN `tbempinfa` on `tbpayloanorda`.`empid`=`tbempinfa`.`empid`";// Pendifinisian variable pencarian	
	$WHERE="(`tbpayloanorda`.`letternum` like '%$tfind%' or `tbpayloanorda`.`loantype` like '%$tfind%' or ";
	$WHERE.="`tbpayloanorda`.`approved` like '%$tfind%' or `tbpayloanorda`.`dtstartpay` like '%$tfind%' or ";
	$WHERE.="`tbpayloanorda`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
	$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%')";
	
	if(strtolower($keico_username) != 'everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE)) $WHERE.=" AND ";
		$WHERE.=" ((".$company.") AND (".$division.") AND (".$dept.") AND (".$pos.")) ";
	} else {
		$userid=getMyCookies("keico_empid");
		
		$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbpayloanorda`.`empid` LIKE '$userid'))";
		
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r) $APPROVE = 1;
	}
	
	if($order=="letternum") $ORDER="``tbpayloanorda`.`letternum`";
	if($order=="empid") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid`";
	if($order=="fullname") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbempinfa`.`name`";
	if($order=="loantype") $ORDER="`tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`loantype`";
	if($order=="dtstartpay") $ORDER="`tbpayloanorda`.`dtstartpay`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbpayloanorda`.`dtstartpay` DESC, `tbpayloanorda`.`empid` ASC";
	}
	
  	$query="SELECT `tbpayloanorda`.`letternum`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbpayloanorda`.`loantype`, `tbpayloanorda`.`dtstartpay`, CASE WHEN `tbpayloanorda`.`approved` = 'c' THEN 'Accept' WHEN `tbpayloanorda`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, CASE WHEN `tbpayloanorda`.`approved` = 'c' AND `tbpayloanorda`.`approved2` = '' THEN CONCAT('Approve By ', `tbpayloanorda`.`acc`) WHEN `tbpayloanorda`.`approved` = '' AND `tbpayloanorda`.`approved2` = 'c' THEN CONCAT('Approve By ', `tbpayloanorda`.`acc2`) WHEN `tbpayloanorda`.`approved` = 'c' AND `tbpayloanorda`.`approved2` = 'c' THEN 'Approve Complete' WHEN `tbpayloanorda`.`approved` = 'u' THEN CONCAT('Reject By ', `tbpayloanorda`.`acc`) WHEN `tbpayloanorda`.`approved2` = 'u' THEN CONCAT('Reject By ', `tbpayloanorda`.`acc2`) ELSE '' END AS `status2` FROM ".$FROM." WHERE ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("letternum");
	$listview->keyapproval("status", "Accept, reject");
	
	if($APPROVE == 1)
		$listview->actionlist(true, true, true, true, true);
	else
		$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, type, Starting Payment, status, descr. status");
	$listview->print_list();
?>
</form>
</body>
</html>