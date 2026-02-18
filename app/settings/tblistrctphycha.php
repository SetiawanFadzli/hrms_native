<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$valuemenu="tblistrctmanpowerprd.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Late Permit";
	$fstatus=$_GET['ntf'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if(strtolower(getMyCookies("keico_username"))=="admin"){
		$arrmenuread[$fndmenu]="c";
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		/*echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit(); */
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
		
		header("location:".$uri."?menu=tbrctphycha.php");
	}else if($_GET["action"]=="edit"){
		header("location:".$uri."?menu=tbrctphycha.php&&id=$_GET[id]");
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if(strtolower(getMyCookies("keico_username"))=="admin"){
			$authorized=1;
		}
		
		if ($authorized==1){
			$yes=0;
			$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["idCode".$i];
				
				if($_POST["chk".$i] == "on"){		
					$mysql=sql_query("select * from `tbrctphychaa` where `idCode`='$id'");
					$r=sql_fetch_array($mysql);
					
					$hasil=sql_query("delete from `tbrctphychaa` where `idCode`='$id'");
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
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
	}else{
		$tfind=getMyCookies("tfindtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Psychology Character List</title>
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
	<!--FORM===========================================================================================================================-->
	<body>
		<p class="title_top_content">Psychology Character List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tblistrctphycha.php&action=change&page=1">
			<?php
				$FROM="`tbrctmanpowerplanninga` ";	
				$query="SELECT `idCode`, `nameCode` FROM `tbrctphychaa`";
				
				if($tfind<>""){
					$query.=" WHERE `idCode` LIKE '%$tfind%' or `nameCode` LIKE '%$tfind%'";
				}
				
				$listview=new listview();
				$listview->query($query);
				$listview->keylist("idCode");
				$listview->keyapproval("status", "Accept, reject");
				$listview->actionlist(true, true, true);
				$listview->sortlist($order . " " . $sort);
				$listview->captionlist("ID Kode, Nama Kode");
				$listview->print_list();
			?>
		</form>
	</body>
	<!--END FORM===========================================================================================================================-->	
</html>