<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	
	$valuemenu="tbrctlistjobsvacancya.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Request For Job Request";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$fstatus=$_GET['ntf'];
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
		
		header("location:".$uri."?menu=tbrctlistjobsvacancya.php");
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
		
	if($_GET["action"]=="edit"){
		setMyCookies("requestidrct", $_GET["id"]);
		setMyCookies("form", "vacancy");
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctrequesta.php'</script>";
	}else if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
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
				$id=$_POST["requestid".$i];
				
				if($_POST["chk".$i] == "on"){
					$query="delete from `tbrctrequesta` where `requestid`='$id'";
					$hasil=sql_query($query);
					
					if ($hasil){ 					
						$yes++;						
						
						$query="delete from `tbrctdutiesa` where `requestid`='$id'";
						sql_query($query);
				
						$query="delete from `tbrctothera` where `requestid`='$id'";
						sql_query($query);
				
						$query="delete from `tbrctqualifya` where `requestid`='$id'";
						sql_query($query);
				
						$query="delete from `tbrctrequirea` where `requestid`='$id'";
						sql_query($query);
				
						$query="delete from `tbrctphysicala` where `requestid`='$id'";
						sql_query($query);
						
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
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else if($_GET["action"]=="approved"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["requestid".$i];
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("update `tbrctrequesta` set `flags`='c', `approved_by`='".getMyCookies("Keico_username")."', `username`='".getMyCookies("Keico_username")."', `updated`='$now' where `requestid`='$id'");
					//======================================================================================
										
					if ($hasil){ 
						$yes++;						
						Log_User("Update", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
		} else {
			$msg="You don't have access to approve data..";	
		}
	}else if($_GET["action"]=="rejected"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["requestid".$i];
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("update `tbrctrequesta` set `flags`='u', `approved_by`='".getMyCookies("Keico_username")."', `username`='".getMyCookies("Keico_username")."', `updated`='$now' where `requestid`='$id'");
					//==============================================================================================
					if ($hasil){ 
						$yes++;						
						Log_User("Update", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
		} else {
			$msg="You don't have access to reject data..";	
		}
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("requestidrct");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Employee Request For Job Request</title>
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
<p class="title_top_content">Job Vacancy Selection</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctlistjobsvacancya.php&action=change&page=1">
Status :
<select name="fstatus" id="fstatus" onChange="myFRM.submit();">
	<?php
		$arrStatus=array(1=>"All","Pending","Approval","Rejected");
		for ($i=1;$i<=count($arrStatus);$i++){				
  			$ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
		}
	?>
</select>
<br/>
<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbrctrequesta`";	
	$WHERE = "`company` = '$companyids'";
	
	if (strtolower($fstatus)== "approval"){
		$WHERE.=" AND (`tbrctrequesta`.`flags`='1') ";
	}else if (strtolower($fstatus)== "pending"){
		$WHERE.=" AND ((`tbrctrequesta`.`flags` is null || `tbrctrequesta`.`flags`=''))";
	}else if (strtolower($fstatus)== "rejected"){
		$WHERE.=" AND (`tbrctrequesta`.`flags`='2') ";
	}
	// akhir pendifinisian
 
  	$query="select `requestid`, CONCAT(`empid`, ' - ', `name_rq`) AS `recruiterby`, `position_rq`, `dept_rq`, `positionrequired`, CASE WHEN `flags`='' OR `flags`='1' THEN 'Pending' WHEN `flags`='2' THEN 'Approved' ELSE 'Reject' END AS `status` from ".$FROM." where ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("requestid");
	$listview->keyapproval("status", "approved, reject");
	$listview->actionlist(true, true, false, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("request id, recruiter by, recruiter position, recruiter department, position required, status");
	$listview->print_list();
?>
</form>
</body>
</html>