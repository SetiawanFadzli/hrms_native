<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbrctlistassa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Assessment Applicant";
	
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
	
	$empid=""; //cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
	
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
		
		header("location:".$uri."?menu=tbrctlistassa.php");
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
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctassfacanswa.php'</script>";
	
	}elseif($_GET['action']=="view"){
		setMyCookies("requestidrect", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='recruitment_report.php?menu=rptrctassearpt.php&view=$ID'</script>";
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
		<title>Recruitment -> Assessment</title>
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
		<p class="title_top_content">Assessment Applicant</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctlistassa.php&page=1">
			<?php
				$s="select * from `tbsecusernamea` where username='$username'";
				$q=sql_query($s);
				$d=sql_fetch_array($q);
				$user_id=$d['empid'];
				$user_id=getMyCookies("keico_empid"); // Pendifinisian variable pencarian	
				
				$FROM="`tbrctpersinfa` inner join `tbrctjobsvacancya` ON `tbrctpersinfa`.`requestid`=
					  `tbrctjobsvacancya`.`requestid`";
				
				$FROM2="[dbo].[tbrctpersinfa] A inner join [dbo].[tbrctjobsvacancya] B ON A.[requestid]=
						B.[requestid]";	
				
				$WHERE="(`tbrctpersinfa`.`empid` like '%$tfind%' or CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) 
						like '%$tfind%' or `tbrctpersinfa`.`positionid` like '%$tfind%' or `tbrctpersinfa`.`requestid` 
						like '%$tfind%' or `tbrctpersinfa`.`titleid` like '%$tfind%') and (`flags`='' or `flags`='0')";
				
				$WHERE2="([tbrctpersinfa].[empid] like '%$tfind%' or ([firstname] + ' ' + [midname] + ' ' + [lastname]) 
						like '%$tfind%' or [tbrctpersinfa].[positionid] like '%$tfind%' or [tbrctpersinfa].[requestid] 
						like '%$tfind%' or [tbrctpersinfa].[titleid] like '%$tfind%') and ([flags]='' or [flags]='0')";
				
				$s="select * from `tbrctinterviewa` where `empid`='$empid'";
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c>0){
					$WHERE.="and (";
					$WHERE2.="and (";
				}
				
				while($d=sql_fetch_array($q)){
					$rct=$d['recruitid'];
					$b++;
					
					if($b > 1){
						$WHERE.="or";
						$WHERE2.="or";
					}
					
					if($rct<>""){
						$e_rct=explode(",",$rct);
						
						for($a=0;$a<count($e_rct);$a++){
							$rctid=$e_rct[$a];
							
							if($a>=1){
								$WHERE.="or";
								$WHERE2.="or";
							}
							$WHERE.="(`tbrctpersinfa`.`empid`='$rctid')";
							$WHERE2.="([tbrctpersinfa].[empid]='$rctid')";
						}
						
					}
				}
				
				if($c>0){
					$WHERE.=")";
					$WHERE2.=")";
				}// akhir pendifinisian
				
				$query="select `tbrctpersinfa`.`empid`, CONCAT(`tbrctpersinfa`.`firstname`, ' ', `tbrctpersinfa`.`midname`, 
						' ', `tbrctpersinfa`.`lastname`) As `fullname`, `tbrctpersinfa`.`positionid`,
						`tbrctjobsvacancya`.`request_name`,(CASE WHEN (select count(*) from `tbrctassfacanswa` where `empid`=
						`tbrctpersinfa`.`empid`)  > 0 THEN 'Assessmented' ELSE 'Not yet' end) as 
						`status` from ".$FROM." where ".$WHERE;
				
				$FNM="(A.[firstname] + ' ' + A.[midname] + ' ' + A.[lastname])";
				$query2="select A.[empid], {$FNM} As [fullname], A.[positionid], A.[titleid], B.[request_name], (CASE WHEN 
						(select count(*) from [dbo].[tbrctassfacanswa] where [empid]=A.[empid] and [appraiserid]='$user_id') 
						> 0 THEN 'Assessmented' ELSE 'Not yet' end) as [status] from ".$FROM2." where ".$WHERE2;
					
				$listview=new listview();
				$listview->query($query, $query2);
				$listview->modeview("1");
				$listview->keylist("empid");
				$listview->actionlist(false, true, false);
				$listview->sortlist($order . " " . $sort);
				$listview->captionlist("Recruit id, fullname, position, Request_Name, Status");
				$listview->print_list();
			?>
		</form>
	</body>
</html>