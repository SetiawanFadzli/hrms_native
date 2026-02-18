<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();

	$valuemenu="tbtlisttitlea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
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
		
		header("location:{$uri}?menu=tbtlisttitlea.php");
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
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbttitlea.php'</script>";
	}else if($_GET["action"]=="edit"){			
		setMyCookies("titleidatts", $_GET["id"]);
		setMyCookies("companyid", $_GET["companyid"]);
		setMyCookies("divisi", $_GET["divisi"]);
		setMyCookies("deptid", $_GET["deptid"]);
		setMyCookies("name", $_GET["name"]);
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbttitlea.php'</script>";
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
				$id=$_POST["titleid".$i];
				$companyid=$_POST['companyid'.$i];
				$divisi=$_POST['division'.$i];
				$branchfrid=$_POST['branchfrid'.$i];
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbttitlea` where `titleid`='$id' and `companyid`='$companyid' and `division`='$divisi' and `branchfrid`='$branchfrid'");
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
		clearMyCookies("titleidatts");
		clearMyCookies("companyid");
		clearMyCookies("name");
		clearMyCookies("divisi");
		clearMyCookies("deptid");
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
<p class="title_top_content">Title List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtlisttitlea.php&page=1">
<?php
  	$company=Cek_Access_ListComp("`tbttitlea`.`companyid`",$keico_username);
	//$division=Cek_Access_ListDiv("`tbttitlea`.`division`",$keico_username);
	//$dept=Cek_Access_ListDept("`tbttitlea`.`branchfrid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbttitlea`.`titlename`",$keico_username);
	
	$company=Cek_Access_ListComp("`tbttitlea`.`companyid`",$keico_username);
	// Pendifinisian variable pencarian	
	$FROM="`tbttitlea`";	
	$WHERE="(`tbttitlea`.`titleid` like '%$tfind%' or `tbttitlea`.`titlename` like '%$tfind%' or `tbttitlea`.`branchfrid` ";
	$WHERE.="like '%$tfind%' or `tbttitlea`.`companyid` like '%$tfind%' or `tbttitlea`.`division` like '%$tfind%')";
	if(!empty($WHERE))$WHERE.=" AND ";
	$WHERE.=" (".$company." ) AND (".$division.") AND (".$dept.") AND (".$title.") ";
	
	// akhir pendifinisian
	
  	$query="SELECT `titleid`, `titlename`, `division`, `branchfrid`, `companyid` FROM ".$FROM." WHERE ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "titleid", "companyid" => "companyid", "divisi" => "division", "deptid" => "branchfrid", "name" => "titlename"));
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("title id, title name, division, department, company");
	$listview->print_list();
?>
</form>
</body>
</html>