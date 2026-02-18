<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//buat dapetin company
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$valuemenu="tbrctlistvacancy.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Request For Job Request";
	
	$now=date('Y-m-d');
	sql_query("UPDATE `tbrctrequesta` SET  `flags` = 'u' where datetl = '$now'");
		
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
		
		header("location:".$uri."?menu=tbrctlistvacancy.php");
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
		header("location:".$uri."?menu=tbrctdetjobsvaca.php");
	}elseif($_GET["action"]=="edit"){
		setMyCookies("idvacancy", $_GET["id"]);
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctdetjobsvaca.php'</script>";	
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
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
		<p class="title_top_content">Job Vacancy List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctlistvacancy.php&page=1">
			<?php
				$FROM="`tbrctjobsvacancya` a";	// Pendifinisian variable pencarian	
				
				$WHERE = "(a.`company_rq`='$companyids') AND (a.`end_date`>='$now')";
				
				if(strtolower($keico_username)=="guest"){// akhir pendifinisian
					$query="SELECT a.`request_name`, a.`requestid`, a.`company`, a.`division`, a.`department`, a.`positionrequired`, 
							a.`title`, a.`end_date`, a.`numperson`, (SELECT COUNT(b.`empid`) FROM `tbrctpersinfa` b WHERE b.`requestid` = a.`requestid`) AS `person_apply` FROM ".$FROM." WHERE ".$WHERE;
				}else{
					$query="SELECT a.`request_name`, a.`requestid`, a.`company_rq`, a.`division_rq`, a.`dept_rq`, a.`position_rq`, 
							a.`start_date`, a.`end_date`, a.`numperson`, (SELECT 
							COUNT(`tbrctpersinfa`.`empid`) FROM `tbrctpersinfa` WHERE `tbrctpersinfa`.`requestid`=a.`requestid`) 
							AS `person_apply` FROM ".$FROM." WHERE ".$WHERE;
				}
				
				$listview=new listview();
				$listview->query($query);
				$listview->keylist("requestid");
				$listview->keyapproval("status", "Accept, reject");
				$listview->actionlist(false, true, false);
				$listview->sortlist($order . " " . $sort);
				
				if(strtolower($keico_username)=="guest"){
					$listview->hiddenlist("0, 0, 1, 1, 1, 1, 1, 0, 0, 0, 0");
					$listview->captionlist("Vacancy Name,request id, company, division, department, Position, title , End Date, Person Required, Person Apply Now");
				}else{
					$listview->hiddenlist("0, 0, 1, 1, 1, 1, 0, 0, 0, 0, 0");
					$listview->captionlist("Vacancy Name,request id, company, division, department, position, Start Date, End Date, Person, Person Apply");
				}
				$listview->print_list();
			?>
		</form>
	</body>
</html>