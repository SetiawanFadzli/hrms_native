<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistdepta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Department";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:{$uri}?menu=tbtlistdepta.php");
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
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtdepta.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("deptidatts", $_GET["id"]);
		setMyCookies("companyid", $_GET["companyid"]);
		setMyCookies("cabang", $_GET["dt"]);
		setMyCookies("deptname", $_GET["deptname"]);
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtdepta.php'</script>";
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
				//$id=$_POST["deptid".$i];
				$cabang=$_POST["branchfrid".$i];
				$companyid=$_POST["companyid".$i];
				
				if($_POST["chk".$i] == "on"){
					$id=$_POST["deptid".$i];
					$nameid = $_POST["deptname".$i];
					$qry1 = "select * from `tbempinfa` where deptid = '".$id.",".$nameid."'";
					$msql = sql_query($qry1);
					$dat = sql_fetch_array($msql);
					
					if (empty($dat)){ //kalo ada datanya
						$query="select * from `tbtdepta` where `deptid`='$id' and `companyid`='$companyid' and `branchfrid`='$cabang'";						
						$sql=sql_query($query);
						while($r=sql_fetch_array($sql)){							
							$branch=$r['deptid'].",".$r['deptname'];
							sql_query("delete from `tbttitlea` where `branchfrid`='$branch' and `companyid`='$companyid'");				
						}
						
						$hasil=sql_query("delete from `tbtdepta` where `deptid`='$id' and `companyid`='$companyid' and `branchfrid`='$cabang' ");
					
						if ($hasil){ 
							$yes++;						
							Log_User("Delete", $hal, $id);	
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
		clearMyCookies("deptidatts");
		clearMyCookies("cabang");
		clearMyCookies("deptname");
		clearMyCookies("companyid");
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
<p class="title_top_content">Department List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtlistdepta.php&page=1">
<?php
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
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
				$company=$company." (`tbtdepta`.`companyid` LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				if ($idivision > 1) {$division=$division." OR ";}
				$division=$division." (`tbtdepta`.`branchfrid` LIKE '%".$data['sectionname']."%')";
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				if ($idept > 1) {$dept=$dept." OR ";}
				$dept=$dept." (`tbtdepta`.`deptname` LIKE '%".$data['sectionname']."%')";
			} 
		}
	}
	
	$company=Cek_Access_ListComp("`tbtdepta`.`companyid`",$keico_username);
	// Pendifinisian variable pencarian	
	$FROM="`tbtdepta`";
	if($tfind<>""){	
	$WHERE="(`tbtdepta`.`deptid` like '%$tfind%' or `tbtdepta`.`deptname` like '%$tfind%' or `tbtdepta`.`branchfrid` ";
	$WHERE.="like '%$tfind%' or `tbtdepta`.`companyid` like '%$tfind%') and (`companyid` like '%$companyids%')";
	// akhir pendifinisian
	}else{
		$WHERE ="`companyid` like '%$companyids%'";
	}
	
  	$query="SELECT `deptid`, `deptname`, `branchfrid`, `companyid` FROM ".$FROM." WHERE ".$WHERE;
	
	//convert_query($query);
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "deptid", "companyid" => "companyid", "dt" => "branchfrid", "deptname" => "deptname"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("department id, department name, branch, company");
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