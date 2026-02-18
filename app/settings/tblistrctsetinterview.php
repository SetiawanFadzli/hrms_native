<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tblistrctsetinterview.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Holiday";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tblistrctsetinterview.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbrctsetinterview.php';</script>";
	}else if($_GET["action"]=="edit"){
		$name=$_GET["name"];
		$id=$_GET["id"];
		//setMyCookies("idinterview", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbrctsetinterview.php&name=$name&id=$id';</script>";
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
				$id=$_POST["idinterview".$i];
				$name=$_POST["name".$i];
				
				if($_POST["chk".$i] == "on"){					
					$mysql=sql_query("select * from `tbrctsetinterview` where `idinterview`='$id' AND `name`='$name'");
					$row=sql_fetch_array($mysql);
					$hasil=sql_query("delete from `tbrctsetinterview` where `idinterview`='$id' AND `name`='$name'");
					//$hasil=sql_query("delete from `tbtholidaya` where `holidaydate`='$id' and `descr`='$name'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id." => ".$name);	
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
	}else if(strtolower($_GET["action"]) == "change"){
		$year=$_POST["year"];
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("holidayidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}


	
	if(empty($year)) $year=date("Y");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings ->  Holiday</title>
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
<p class="title_top_content">Interview Setting List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tblistrctsetinterview.php&page=1">

  <?php
  	
	// Pendifinisian variable pencarian	
	$FROM="`tbrctsetinterview`";	
	$WHERE="(`tbrctsetinterview`.`idinterview` like '%$tfind%' or `tbrctsetinterview`.`name` like '%$tfind%' or `tbrctsetinterview`.`step` like 
	'%$tfind%')";
	
	$FROM2="[hr_atts].[dbo].[tbrctsetinterview]";	
	$WHERE2="([tbrctsetinterview].[idinterview] like '%$tfind%' or [tbrctsetinterview].[name] like '%$tfind%' or [tbrctsetinterview].[step] like 
	'%$tfind%')";
	// akhir pendifinisian
	
  	$query="select `idinterview`,`step`, `name`, `descr` from ".$FROM." where ".$WHERE;
  	$query2="select [idinterview],[step], [name], [descr]  from ".$FROM2." where ".$WHERE2;
	
	
	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist(array("id" => "idinterview", "name" => "name"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Interview Id, Step, Name, Description");
	$listview->print_list(); 
?>
</form>
</body>
</html>