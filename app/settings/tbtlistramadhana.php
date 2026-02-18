<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistramadhana.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Ramadhan";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistramadhana.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtramadhana.php';</script>";
	}else if($_GET["action"]=="edit"){
		$enddate=$_GET["name"];
		setMyCookies("ramadhanidatts", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtramadhana.php&enddate=$enddate';</script>";
	}else if($_GET["action"]=="delete"){
		$year=$_POST["year"];
		
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["fromdate".$i];
				$enddate=$_POST["enddate".$i];
				
				if($_POST["chk".$i] == "on"){					
					$mysql=sql_query("select * from `tbtramadhana` where `fromdate`='$id' AND `enddate`='$enddate'");
					$row=sql_fetch_array($mysql);
					$hasil=sql_query("delete from `tbtramadhana` where `fromdate`='$id' AND `enddate`='$enddate'");
					//$hasil=sql_query("delete from `tbtramadhana` where `fromdate`='$id' and `enddate`='$enddate'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id ." - ".$enddate);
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
		$year=$_POST["year"];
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
		clearMyCookies("ramadhanidatts");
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
<title>Settings -> Ramadhan</title>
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
<p class="title_top_content">Ramadhan List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistramadhana.php&page=1">
<strong>Year &nbsp; &nbsp; :</strong> &nbsp; 
<select name="year" onChange="this.form.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistramadhana.php&page=1&action=change'; this.form.submit();">
<?php
	for($i=date("Y") - 10; $i <= date("Y") + 1; $i++):
		$ya=($year == $i)? " selected": "";
		
		echo "<option value=\"$i\"{$ya}>$i</option>";
	endfor;
?>
</select>
  <?php
  	
	// Pendifinisian variable pencarian	
	$FROM="`tbtramadhana`";	
	$WHERE="(`tbtramadhana`.`fromdate` like '%$tfind%' or `tbtramadhana`.`enddate` like '%$tfind%' or 
			`tbtramadhana`.`calculation` like '%$tfind%') and LEFT(`tbtramadhana`.`fromdate`, 4)='$year'";
	
	$FROM2="[dbo].[tbtramadhana]";	
	$WHERE2="([fromdate] like '%$tfind%' or [enddate] like '%$tfind%' or [calculation] like '%$tfind%') 
			and LEFT(CONVERT(CHAR(4), [fromdate]), 4)='$year'";
	// akhir pendifinisian
	
  	$query="select `fromdate`, `enddate`, CONCAT(`calculation`, ' day') AS `calculation` from ".$FROM." where ".$WHERE;
  	$query2="select [fromdate], [enddate], CONVERT(CHAR(3), [calculation]) + ' day' AS [calculation]  from ".$FROM2." where ".$WHERE2;
	
	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist(array("id" => "fromdate", "name" => "enddate"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("From, To, Calculation");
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