<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbequipmentlist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbequipmentlist.php");
	}
	
	$tfind=$_POST['tfind'];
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipment.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("toolid", $_GET["id"]);
		setMyCookies("toolname", $_GET["toolname"]);
		setMyCookies("condition", $_GET["condition"]);
		setMyCookies("category", $_GET["category"]);
		setMyCookies("company", $_GET["company"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbequipment.php'</script>";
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
				$id=$_POST["toolid".$i];
				$toolname=$_POST['toolname'.$i];
				$condition=$_POST['condition'.$i];
				$category=$_POST['category'.$i];
				$company=$_POST['companyid'.$i];
				
				
				if($_POST["chk".$i] == "on"){
					 // echo "delete from `tbequipment` where `toolid`='$id' and `toolname`='$toolname' and `condition`='$condition' and `company`='$company'";
					$hasil=sql_query("delete from `tbequipment` where `toolid`='$id' and `toolname`='$toolname' and `condition`='$condition' and `companyid`='$company'");
					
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
		//$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("toolid");
		clearMyCookies("toolname");
		clearMyCookies("company");
		clearMyCookies("condition");
		clearMyCookies("category");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Title</title>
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
<p class="title_top_content">List of Equipment</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbequipmentlist.php&page=1">
<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbequipment`";	
	$WHERE="`tbequipment`.`toolid` like '%$tfind%' or `tbequipment`.`toolname` like '%$tfind%' or `tbequipment`.`condition` ";
	$WHERE.="like '%$tfind%' or `tbequipment`.`category` like '%$tfind%' or `tbequipment`.`companyid` like '%$tfind%'";
	// akhir pendifinisian
	
  	$query="select `toolid`, `toolname`, `condition`, `category`, `companyid` from ".$FROM." where ".$WHERE;
		
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("toolid");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("toolid, equipment name, condition, category, company");
	$listview->print_list(); 
?>
</form>
</body>
</html>