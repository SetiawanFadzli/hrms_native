<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	$valuemenu="tbnotihostlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Email Host";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbnotihostlista.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbnotihosta.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("emailfrom", $_GET["id"]);
		setMyCookies("host", $_GET["host"]);
		setMyCookies("port", $_GET["port"]);
		setMyCookies("name", $_GET["name"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbnotihosta.php'</script>";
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
				$port=$_POST["port".$i];
				$name=$_POST["name".$i];
				
				if($_POST["chk".$i] == "on"){
					$emailfrom=$_POST["emailfrom".$i];
					$host = $_POST["host".$i];
					$qry1 = "select * from `tbnotihosta` where emailfrom = '".$emailfrom."'";
					$msql = sql_query($qry1);
					$dat = sql_fetch_array($msql);
					
					if (!empty($dat)){ //kalo ada datanya
						$query="select * from `tbnotihosta` where `emailfrom`='$emailfrom'";
						$query.=" and `name`='$name' and `port`='$port'";
						$mysql=sql_query($query);
						while($r=sql_fetch_array($mysql)){
							$emailfrom=$r['emailfrom'];
							sql_query("delete from `tbnotihosta` where `emailfrom`='$emailfrom' and `host`='$host'");				
						}
						$hasil=sql_query("delete from `tbnotihosta` where `emailfrom`='$emailfrom' and `host`='$host' and `port`='$port' ");
					
						if ($hasil){ 
							$yes++;						
							Log_User("Delete", $hal, $emailfrom);	
						}else{
							$no++;
						}
					}else{$page=1;$msg1 = "&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Cannot Delete Data";}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete abort if there are users who are still using these data..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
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
		clearMyCookies("emailfrom");
		clearMyCookies("port");
		clearMyCookies("host");
		clearMyCookies("name");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Department</title>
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
<p class="title_top_content">E-MAIL HOST</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbnotihostlista.php&page=1">
<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbnotihosta`";	
	$WHERE="`tbnotihosta`.`emailfrom` like '%$tfind%' or `tbnotihosta`.`host` like '%$tfind%' or `tbnotihosta`.`port` ";
	$WHERE.="like '%$tfind%' or `tbnotihosta`.`name` like '%$tfind%'";
	if($order=="emailfrom") $ORDER="`emailfrom`";
	if($order=="host") $ORDER="`host`";
	if($order=="port") $ORDER="`port`";
	if($order=="name") $ORDER="`name`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `port`, `emailfrom` ASC";
	}
	// akhir pendifinisian
	
  	$query="select `emailfrom`, `name`, `host`, `port` from ".$FROM." where ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("emailfrom");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("email, name, host, port");
	$listview->print_list(); 
?>
</form>
</body>
</html>