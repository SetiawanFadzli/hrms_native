<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();
	
	$valuemenu="tbrctlistphya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Assessment Factors";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$empid="";	//cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
	
	if (strtolower($username)!="admin"){
		$str="select * from `tbsecusernamea` where username='$username'";
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys);
		$empid=$dtsec['empid'];		
	}
	
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");	
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:".$uri."?menu=tbrctlistphya.php");
	}
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setcookie("pagecookies", $page, time()+60*60*24*100, "/");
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
		setMyCookies("empidrct", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctphyfacanswa.php'</script>";
	}else if($_GET['action']=="view"){
		setMyCookies("empidrct", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='recruitment_report.php?menu=rptrctphyfacanswarpt.php&view=$ID'</script>";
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
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Psychology Factors List</title>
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
		<p class="title_top_content">PSYCHOLOGY FACTORS</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctlistphya.php&page=1">
		<?php
			$s="select * from `tbsecusernamea` where username='$username'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$user_id=$d['empid'];
			
			$s="select * from `tbrctinterviewa` where `empid`='$empid'";
			
			$q=sql_query($s);
			$rct="";
			
			while($d=sql_fetch_array($q)){
				if($rct<>""){
					$rct.=",";
				}
				$rct.=$d['recruitid'];
			}
			
			$FROM="`tbrctpersinfa`";	// Pendifinisian variable pencarian	
			$WHERE="((`tbrctpersinfa`.`empid` like '%$tfind%' or CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) like '%$tfind%' ";
			$WHERE.=" or `tbrctpersinfa`.`positionid` like '%$tfind%' or `tbrctpersinfa`.`requestid` like '%$tfind%' or ";
			$WHERE.="`tbrctpersinfa`.`titleid` like '%$tfind%') and (`flags`='' or `flags`='0'))";
			
			if($rct<>""){
				$WHERE.="and (";
				$e_rct=explode(",",$rct);
				
				for($a=0;$a<count($e_rct);$a++){
					$rctid=$e_rct[$a];
					
					if($a>=1){
						$WHERE.="or";
					}
					$WHERE.="(`tbrctpersinfa`.`empid`='$rctid')";
				}
				$WHERE.=")";
			}
			
			$query="select `empid`, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) As `fullname`, `positionid`, `requestid` FROM ".$FROM." WHERE ".$WHERE;

			$listview=new listview();
			$listview->query($query);
			$listview->keylist("empid");
			$listview->modeview("1");
			$listview->actionlist(false, true, false);
			$listview->sortlist($order . " " . $sort);
			$listview->captionlist("recruit id, full name, position, request id");
			$listview->print_list();
		?>
		</form>
	</body>
</html>