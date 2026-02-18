<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistcomppolicya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Organization Company Policy";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistcomppolicya.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtcomppolicya.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("policynoatts", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtcomppolicya.php&action=edit';</script>";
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
				$id=$_POST["policyname".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbtcomppolicya` where `policyname`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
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
		clearMyCookies("policynoatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Company Policy</title>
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
<p class="title_top_content">Company Policy List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistcomppolicya.php&page=1">
<?php
  	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery);
	
	$grpmenuaccessa=$data['grpmenuaccessa'];
	$grpcompaccessa=$data['grpcompaccessa'];
	$viewnotcomplete=$data['viewnotcomplete'];
	$viewallemployee=$data['viewallemployee'];	
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0;  $division=''; $dept=''; $title='';
	
	// Pendifinisian variable pencarian	
	$FROM="`tbtcomppolicya` INNER JOIN `tbtcutoffa` ON `tbtcomppolicya`.`company`=`tbtcutoffa`.`companyid`";	
	$WHERE="(`tbtcomppolicya`.`policyno` like '%$tfind%' or `tbtcomppolicya`.`policyname` like '%$tfind%' or ";
	$WHERE.="`tbtcomppolicya`.`company` like '%$tfind%' or `tbtcomppolicya`.`datefr` like '%$tfind%' or ";
	$WHERE.="`tbtcomppolicya`.`datetl` like '%$tfind%')";
	if(!empty($WHERE))$WHERE.=" AND ";
	$WHERE.=" (`tbtcomppolicya`.`company`='".$company."') ";
	// akhir pendifinisian
	
  	$query="SELECT `policyno`, `policyname`, `company`, `datefr`, `datetl` FROM ".$FROM." WHERE ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("policyno");
	$listview->actionlist(true, true, true);
	$listview->hiddenlist("1, 0, 0, 0, 0");
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("policy no, policy name, company, Starting Date, Ending Date");
	$listview->print_list();
?>
</form>
</body>
</html>