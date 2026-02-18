<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbalisttimeschedulea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Time Schedule";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbalisttimeschedulea2.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbalisttimeschedulea.php");
		exit;
	}
	
	setMyCookies("pagetitle", $valuemenu);
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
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
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] . "?menu=tbalisttimeschedulea2.php'</script>";
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
		$page=(intval($page) == 0)?1:$page;
	}
	
	clearMyCookies("groupidtas");
	clearMyCookies("from_monthtas");
	clearMyCookies("from_yearstas");
	clearMyCookies("filtertas");
	clearMyCookies("showboxtas");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Time Schedule</title>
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

<body>
<p class="title_top_content">Time Schedule List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbalisttimeschedulea.php&page=1">
<?php	
	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	}
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa`";	
		
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
	
	if ($viewallemployee=="c" && (strtolower($keico_username) == "admin" or strtolower($keico_username) == "samuel" or strtolower($keico_username) == "endang")){
	  	$WHERE="($SQLNAME like '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND )";
		$WHERE.="$SQLNAME like '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}else{
	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")))";
		$WHERE.="AND ($SQLNAME LIKE '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`currid` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}
	
  	$query="select `empid`, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) As `fullname`, `divisionid`, `deptid`, `companyid` from ".$FROM." where ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("empid");
	$listview->actionlist(false, true, false);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("employee id, full name, division, department, company");
	$listview->print_list();
?><br />
</form>
</body>
</html>