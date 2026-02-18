<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";

	getSystem();
	
	$valuemenu="tbtlistcutoffa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Cutt OFF";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistcutoffa.php");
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
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtcutoffa.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("groupidatts", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtcutoffa.php&action=edit'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["groupid".$i];
			
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbtcutoffa` where `groupid`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}	
			}
			
			$page=1;
			if (empty($dat)){
				$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
			}else{ $msg = $msg1;}
			
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("groupidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Cuttof</title>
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
<p class="title_top_content">Cut Off List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistcutoffa.php&page=1">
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
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";

	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				if ($icompany > 1) {$company=$company." OR ";}
				$company=$company." (`tbtcutoffa`.`companyname` like '%".$data['sectionname']."%')";
			} 
		}
	}
	
	$company=Cek_Access_ListComp("`tbtcutoffa`.`companyid`",$keico_username);
	$company2=Cek_Access_ListComp("[tbtcutoffa].[companyid]",$keico_username);
	// Pendifinisian variable pencarian	
	$FROM="`tbtcutoffa`";	
	$FROM2="[hr_atts].[dbo].[tbtcutoffa]";
		
	$WHERE="(`tbtcutoffa`.`companyid` like '%$tfind%' or `tbtcutoffa`.`start_monthly` like '%$tfind%' or `tbtcutoffa`.`end_monthly` like '%$tfind%' or `tbtcutoffa`.`start1_daily` like '%$tfind%' or `groupid` like '%$tfind%')";
	$WHERE2="( [tbtcutoffa].[companyid] like '%$tfind%' or [tbtcutoffa].[start_monthly] like '%$tfind%' or [tbtcutoffa].[end_monthly] like '%$tfind%' or [tbtcutoffa].[start1_daily] like '%$tfind%' or [groupid] like '%$tfind%')";
	if(!empty($WHERE)): $WHERE.=" AND "; $WHERE2.=" AND "; endif;
	$WHERE.=" ( ".$company." )";
	$WHERE2.=" ( ".$company2." )";
	// akhir pendifinisian
	
  	$query="select `groupid`, `companyid`, CONCAT(IFNULL(`start_monthly`, '00'), ' to ', IFNULL(`end_monthly`, '00')) AS `monthly`, CONCAT(IFNULL(`start1_daily`, '00'), ' - ', IFNULL(`end1_daily`, '00'), '  And  ', IFNULL(`start2_daily`, '00'), ' - ', IFNULL(`end2_daily`, '00')) as `daily` from ".$FROM." where ".$WHERE;	
	
  	$query2="select [groupid], [companyid], (CONVERT(CHAR(2), ISNULL([start_monthly], '00')) + ' to ' + CONVERT(CHAR(2), ISNULL([end_monthly], '00'))) AS [monthly], (CONVERT(CHAR(2), ISNULL([start1_daily], '00')) + ' - ' + CONVERT(CHAR(2), ISNULL([end1_daily], '00')) + ' And ' + CONVERT(CHAR(2), ISNULL([start2_daily], '00')) + ' - ' + CONVERT(CHAR(2), ISNULL([end2_daily], '00'))) as [daily] from ".$FROM2." where ".$WHERE2;	
	
	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist("groupid");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("group id, company, monthly, daily");
	$listview->print_list();

if($msg != ""){
?>
<style>
.close{
	position: absolute; 
	top: 18px; 
	left: 95%; 
	border-radius: 50%; 
	-moz-border-radius: 50%; 
	-webkit-border-radius: 50%; 
	-khtml-border-radius: 50%; 
	border: 1px solid #e3e3e3;
	padding: 2px 7px 3px; 
	font-size: 16px; 
	font-family: arial; 
	background: #e5e5e5; 
	color: #fff;	
}

.close:hover{
	background: #c3c3c3; 
	color: #fff;	
	cursor: pointer;
}

.boxErr{
	resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
}

.boxMark{
	display: block; 
	opacity: 0.75; 
	height: 100%; 
	width: 100%; 
	position: absolute; 
	top: 0; 
	left: 0; 
	background: #fff;
}

.boxDialog{
	display: block; 
	height: 350px; 
	width: 700px; 
	position: absolute; 
	top: 50px; 
	left: 20%; 
	background: #fff; 
	border: 2px double #e3e3e3; 
	box-shadow: 7px 7px 4px #888888;
	-moz-box-shadow: 7px 7px 4px #888888;
	-webkit-box-shadow: 7px 7px 4px #888888;
	-khtml-box-shadow: 7px 7px 4px #888888;
	border-radius: 10px; 
	-moz-border-radius: 10px; 
	-webkit-border-radius: 10px; 
	-khtml-border-radius: 10px; 
	padding: 5px 20px;
}
</style>
<div class="boxMark"></div>
<div class="boxDialog">
	<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
    <div class="boxErr"><?php echo $msgErr; ?></div>
    <div class="close" style="">x</div>
</div>
<script>
$(document).ready(function(e) {
    $(".close, .boxMark").click(function(){
		closeMeDialog();
	});
});

function closeMeDialog(){
	$(".boxMark").fadeOut("slow");
	$(".boxDialog").fadeOut("slow");
}
</script>
<?php } ?>
</form>
</body>
</html>