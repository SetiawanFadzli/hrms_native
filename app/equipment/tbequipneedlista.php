<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbequipneedlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Needed By Employees";
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
		 
	setMyCookies("pageactive_".getMyCookies("keico_username"),$valuemenu);//mengaktifkan menu yang sedang aktif
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
			<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
				You don't have access this page..<br />Please contact your administrator, if you want to access this page..
			</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		// echo "keico username => ".$keico_username;
		// exit;
		// setMyCookies("empidcookies", getMyCookies("keico_empid"));
		// header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipneeda.php");
		// setMyCookies("empidcookies",getMyCookies("keico_empid"));
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipneedlista.php");
		 exit;
	}

	/*if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipneedlista.php");
		exit;
	}*/	
	// setMyCookies("tes","sss");
	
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
		//echo "get id=>".$_GET['id'];
		$id=$_GET['id'];
		setMyCookies("empidcookies", "fdsfs");
		
		/*echo "getMyCookies=>".getMyCookies("tes");
		exit;*/
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipneeda.php&id=$id'</script>";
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
		//clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Performance Assessment</title>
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

function checkall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = true;
	}
}

function uncheckall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = false;
	}
}

function cekSelected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for delete..");
	}else{
		if(confirm("Are your sure for delete selected records..?!")){
			document.forms["frmEMP"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneedlista.php&action=delete'; 
			document.forms["frmEMP"].submit();
		}
	}
}
</script>
</head>

<body>
	<p class="title_top_content">Equipment Needed by Employees List</p>
	<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
	<form name="frmEMP" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipneedlista.php&page=1">
	<div class="quest">
		<br />
		<?php  
			$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
			$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
			// Pendifinisian variable pencarian	
			$FROM="`tbempinfa`";	
	
			//	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
			$SQLNAME=" CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";

			if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
				$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
			} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
				$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
				$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
				$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
				$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
			} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
				$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
				$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
				$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
				$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
			}else{		
				$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
				$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
				$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
		//		echo $WHERE;
			}

			// akhir pendifinisian 
			$WHERE.="and (`empstsid`<>'3,Not Active')";
			$query="select `empid`, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) ";
			$query.="As `fullname`, `positionid`, `divisionid`, `deptid`, `companyid` from ".$FROM." where ".$WHERE;
	
			$listview=new listview();
			$listview->query($query);
			$listview->keylist("empid");
			$listview->actionlist(false, true, false);
			$listview->sortlist($order . " " . $sort);
			$listview->captionlist("employee id, full name, position, division, department, company");
			$listview->print_list();
		?>
	</form>
</body>
</html>