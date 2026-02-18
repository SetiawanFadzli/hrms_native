<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$valuemenu="tbapr_quislista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Performance Assessment";
	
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
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbapr_quislista.php");
		exit;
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
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		echo "<script language='javascript'>window.location='".$uri."?menu=tbapr_quisa.php'</script>";

	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee Questionnaire</title>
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
			</script>
	</head>
	<!--FORM================================================================================================================================================-->
	<body>
		<p class="title_top_content">Employee Questionnaire List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="frmEMP" method="post" action="<?php echo $uri; ?>?menu=tbapr_quislista.php&page=1">
			<?php
				$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
				$Rquery=sql_query($sqlquery);
				
				while($data=sql_fetch_array($Rquery)){
					$grpmenuaccessa=$data['grpmenuaccessa'];
					$grpcompaccessa=$data['grpcompaccessa'];
					$viewnotcomplete= $data['viewnotcomplete'];
					$viewallemployee= $data['viewallemployee'];
				}
				
				$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
				
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$grpcompaccessa="everyone";
				}
				
				$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
				$Rquery=sql_query($sqlquery);
				
				while($data=sql_fetch_array($Rquery)){
					if ($data['sectionstatus']=="company") {
						if($data['active']=="c"){
							$icompany++; 
							if ($icompany > 1) {$company=$company." OR ";}
							$company=$company." `tbempinfa`.`companyid` LIKE '%".$data['sectionname']."%'";
						}
					} else if ($data['sectionstatus']=="division") {
						if($data['active']=="c"){
							$idivision++; 
							if ($idivision > 1) {$division=$division." OR ";}
							$division=$division." `tbempinfa`.`divisionid` LIKE '%".$data['sectionname']."%'";
						}
					} else if ($data['sectionstatus']=="dept") {
						if($data['active']=="c"){
							$idept++; 
							if ($idept > 1) {$dept=$dept." OR ";}
							$dept=$dept." `tbempinfa`.`deptid` LIKE '%".$data['sectionname']."%'";
						}
					} else if ($data['sectionstatus']=="title") {
						if($data['active']=="c"){
							$ititle++; 
							if ($ititle > 1) {$title=$title." OR ";}
							$title=$title." `tbempinfa`.`titleid` LIKE '%".$data['sectionname']."%'";
						}
					} 
				}
				
			//***************************************************************************************
				$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
				$Rquery=sql_query($sqlquery);
				$n=0;
				
				while($data=sql_fetch_array($Rquery)){
					$n++;
					$arrPos[$n]=$data['positionid'].",".$data['descr'];
				}
			//***************************************************************************************

				for($i=1;$i<=count($arrPos);$i++){ 
					if ($i > 1) {$pos=$pos." OR ";}
					$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
				}
				
				// Pendifinisian variable pencarian	
				$FROM="`tbempinfa`";// INNER JOIN `tbapr_quisa` ON `tbempinfa`.`empid`=`tbapr_quisa`.`empid`";	
				
				$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
				
				if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
					$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
					$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
					$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
					$WHERE.="AND `tbempinfa`.`companyid`='$companyids'";
					$WHERE.=" AND `empstsid` <> '3,Not Active'"; // akhir pendifinisian
				} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
					$WHERE="(`tbempinfa`.`companyid`='$companyids' and `tbempinfa`.`divisionid`='' and `tbempinfa`.`deptid`='' ";
					$WHERE.="and `tbempinfa`.`positionid`<>'' and `tbempinfa`.`titleid`='' and ((".$company.") AND (";
					$WHERE.=$division.") AND (".$dept.") AND (".$title.") )) AND (";
					$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
					$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
					$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
					$WHERE.="AND `tbempinfa`.`companyid`='$companyids'";
					$WHERE.=" AND `empstsid` <> '3,Not Active'"; // akhir pendifinisian
				} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
					$WHERE="(`tbempinfa`.`companyid`='$companyids' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
					$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
					$WHERE.=$division.") AND (".$dept.") AND (".$title.") )) AND (";
					$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
					$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
					$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
					$WHERE.="AND `tbempinfa`.`companyid`='$companyids'";
					$WHERE.=" AND `empstsid` <> '3,Not Active'"; // akhir pendifinisian
				}else{		
					// $WHERE="((".$company.") AND (".$division.") AND (".$dept.")) ";
					$WHERE.="`empstsid` <> '3,Not Active'"; // akhir pendifinisian
				}
				
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
					$W_evaid=getMyCookies("keico_empid");
					$WHERE.="AND (`tbaprevaplanninga`.`eva_id` ='$W_evaid')";
				}
				
				$query="SELECT DISTINCT(`tbempinfa`.`empid`), CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) ";
				$query.="As `fullname`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`positionid`, CASE WHEN `tbempinfa`.`statapr` ='0000-00-00' THEN '' ELSE CONCAT('Last Appraisal ', `tbempinfa`.`statapr`) END FROM ".$FROM." INNER JOIN `tbaprevaplanninga` ON `tbempinfa`.`empid`=`tbaprevaplanninga`.`apr_id`  WHERE ".$WHERE;
				
				$listview=new listview();
				$listview->query($query);
				$listview->keylist("empid");
				$listview->actionlist(false, true, false);
				$listview->sortlist($order . " " . $sort);
				$listview->captionlist("employee id, full name, division, department, position,Last Appraisal");
				$listview->print_list();
			?>
		</form>
</body>
</html>
<?php
//LAST EDITED 2015 MAY 27
//BY SHIROI QILIQ
//CUSTOM EMI
?>