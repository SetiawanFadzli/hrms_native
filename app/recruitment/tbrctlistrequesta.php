<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php"; //buat dapetin company
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	getSystem(); //============================
	
	$valuemenu="tbrctlistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Request For Job Request";
	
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
		
		//header("location:".$uri."?menu=tbrctlistrequesta.php");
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
		setMyCookies("form", "request");
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctrequesta.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("requestidrct", $_GET["id"]);
		setMyCookies("form", "request");
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctrequesta.php'</script>";
	}else if($_GET["action"]=="view"){
		setMyCookies("requestidrect", $_GET["id"]);
		setMyCookies("form", "request");
		$ID = $_GET["id"];
		
		echo "<script language='javascript'>window.location='recruitment_report.php?menu=rptrctrequestarpt.php&view=$ID'</script>";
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
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];	
	
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if($keico_username != "admin"){
			$authorized = 0;
			
			if((strtolower($acesemp)=="admin") && (strtolower($acesmen)=="admin")){//for admin user
				$authorized = 1;

				$username=$keico_username;
			}else{
				$userid=getMyCookies("keico_empid");
				$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
						a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '7' OR (a.`positionid`='SS,Senior Staff' 
						AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
						'$userid'";
				
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				if($r) $authorized = 1;
				
				$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
				
				if($authorized == 0){
					$ACCESS=getAccess();
					
					if(strtolower($ACCESS["useraccess"]) == "admin"){ 
						$authorized = 1;
						$username = $ACCESS["fullname"];
					}
				}
			}
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized==1){
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["requestid".$i];
				
				$select = "SELECT * FROM `tbrctrequesta` WHERE `requestid` = '$id'";
				
				
				
				$cek = sql_query($select);
				$num = sql_num_rows($cek);
				
				if($_POST["chk".$i] == "on"){//cek request
					// if($num == 0){	
						$select = "SELECT * FROM `tbrctrequesta` WHERE `requestid` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek);
						
						$hasil=sql_query("update `tbrctrequesta` set `flags`='c', `approved_by`='".$username."', `username`='".getMyCookies(
							"keico_username")."', `updated`='$now' where `requestid`='$id'");
							
						
						
						/*if($r["approved_by"] == ""){
							echo "update `tbrctrequesta` set `flags`='c', `approved_by`='".$username."', `username`='".getMyCookies(
							"keico_username")."', `updated`='$now' where `requestid`='$id'";
							exit;
							$hasil=sql_query("update `tbrctrequesta` set `flags`='c', `approved_by`='".$username."', `username`='".getMyCookies(
							"keico_username")."', `updated`='$now' where `requestid`='$id'");
						}else{
							$hasil=sql_query("update `tbrctrequesta` set `approved2`='c', `acc2`='".$username."', `username`='".getMyCookies(
							"keico_username")."', `updated`='$now' where `requestid`='$id'");
						}*/
					// }//======================================================================================
					
					$query_req="select * from `tbrctrequesta` where `requestid` = '$id' AND `flags`='c'";
					$cek_req = sql_query($query_req);
					$ada = sql_fetch_array($cek_req);
					
					if($ada){
						$empid = $ada['empid'];				
						$name_rq = $ada['name_rq'];
						$company_rq = $ada['company_rq'];
						$division_rq = $ada['division_rq'];
						$dept_rq = $ada['dept_rq'];
						$title_rq = $ada['title_rq'];
						$company = $ada['company'];
						$division = $ada['division'];
						$dept = $ada['department'];
						$title = $ada['title'];
						$updated = $ada['updated'];
						$empstatus = $ada['empstatus'];
						$numperson = $ada['numperson'];
						$rangesal1 = $ada['rangesal1'];
						$rangesal2 = $ada['rangesal2'];
						$datepicker = $ada['datefr'];				
						$datepicker2 = $ada['datetl'];
						$positionrequired = $ada['positionrequired'];
						$descr_job = $ada['descr_job'];
						$position_rq=$ada['position_rq'];
						$requestname=$ada['request_name'];
						
						$query="INSERT INTO `tbrctjobsvacancya` (`requestid`, `empid`, `name_rq`, `company_rq`, 
								`position_rq`, `division_rq`, `dept_rq`, `title_rq`, `company`, `division`, `department`, `title`, 
								`updated`,`username`, `empstatus`, `numperson`, `rangesal1`, `rangesal2`,`start_date`,`end_date`,`positionrequired`,`descr_job`, `request_name`) VALUES ";
								$query.="('$id', '$empid', '$name_rq', '$company_rq', '$position_rq', '$division_rq', '$dept_rq', 
								'$title_rq', '$company', '$division', '$dept', '$title', '$now', '$keico_username', '$empstatus',
								'$numperson', '$rangesal1', '$rangesal2','$datepicker','$datepicker2','$positionrequired','$descr_job','$requestname')";
								$hasil=sql_query($query);
					}

					
					if ($hasil){ 
						$yes++;						
						Log_User("Update", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
		}else{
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
					$hasil=sql_query("update `tbrctrequesta` set `flags`='u', `approved_by`='".getMyCookies("keico_username")."', `username`='".getMyCookies(
					"keico_username")."', `updated`='$now' where `requestid`='$id'");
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
	}else if($_GET["action"]=="publish"){
		if ($fndmenu>0){
			if($arrmenupub[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["requestid".$i];
				$query_req="select * from `tbrctrequesta` where `requestid` = '$id' AND `flags`='c'"; //cek request
				$cek_req = sql_query($query_req);
				$ada = sql_fetch_array($cek_req);
				
				if($ada){
					$empid = $ada['empid'];				
					$name_rq = $ada['name_rq'];
					$company_rq = $ada['company_rq'];
					$division_rq = $ada['division_rq'];
					$dept_rq = $ada['dept_rq'];
					$title_rq = $ada['title_rq'];
					$company = $ada['company'];
					$division = $ada['division'];
					$dept = $ada['department'];
					$title = $ada['title'];
					$updated = $ada['updated'];
					$empstatus = $ada['empstatus'];
					$numperson = $ada['numperson'];
					$rangesal1 = $ada['rangesal1'];
					$rangesal2 = $ada['rangesal2'];
					$datepicker = $ada['datefr'];				
					$datepicker2 = $ada['datetl'];
					$positionrequired = $ada['positionrequired'];
					$descr_job = $ada['descr_job'];
					$position_rq=$ada['position_rq'];
					$requestname=$ada['request_name'];
					
					if($_POST["chk".$i] == "on"){
						$query="select * from `tbrctjobsvacancya` where `requestid` = '$id'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						
						if ($r){
							$query="UPDATE `tbrctjobsvacancya` SET `requestid` = '$id',`empid` = '$empid',
							`name_rq` = '$name_rq',`company_rq` = '$company_rq',`position_rq` = '$position_rq',
							`division_rq` = '$division_rq',`dept_rq` = '$dept_rq',`title_rq` = '$title_rq',
							`company` = '$company',`division` = '$division',`department` = '$dept',`title` = '$title',
							`updated` = '$now',`username` = '$keico_username',`empstatus` = '$empstatus',
							`numperson` = '$numperson',`rangesal1` = '$rangesal1',`rangesal2` = '$rangesal2',
							`start_date`='$datepicker',`end_date`='$datepicker2',`positionrequired`='$positionrequired',`descr_job`='$descr_job',`request_name`='$requestname' WHERE 
							`tbrctjobsvacancya`.`requestid` = '$requestid'";
							sql_query($query);
						}else{
							
							$query="INSERT INTO `tbrctjobsvacancya` (`requestid`, `empid`, `name_rq`, `company_rq`, 
							`position_rq`, `division_rq`, `dept_rq`, `title_rq`, `company`, `division`, `department`, `title`, 
							`updated`,`username`, `empstatus`, `numperson`, `rangesal1`, `rangesal2`,`start_date`,`end_date`,`positionrequired`,`descr_job`, `request_name`) VALUES ";
							$query.="('$id', '$empid', '$name_rq', '$company_rq', '$position_rq', '$division_rq', '$dept_rq', 
							'$title_rq', '$company', '$division', '$dept', '$title', '$now', '$keico_username', '$empstatus',
							'$numperson', '$rangesal1', '$rangesal2','$datepicker','$datepicker2','$positionrequired','$descr_job','$requestname')";
							
							$hasil=sql_query($query);
						}
	
						$hasil=sql_query("update `tbrctrequesta` set `publish`='1', `username`='".getMyCookies(
						"keico_username")."', `updated`='$now' where `requestid`='$id'");
						
						if ($hasil){ 
							$yes++;						
							Log_User("Update", $hal, $id);	
						}else{
							$no++;
						}
					}
				} else {
					$no++;	
				}
			}
		} else {
			$msg="You don't have access to publish data..";	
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
		clearMyCookies("form");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Employee Request</title>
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
		<p class="title_top_content">Employee Request List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<!--F0RM=========================================================================================================-->
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctlistrequesta.php&page=1">
			<?php
			$FROM="`tbrctrequesta` INNER JOIN `tbempinfa` ON `tbrctrequesta`.`empid` = `tbempinfa`.`empid`";	// Pendifinisian variable pencarian	
			$FROM2="[hr_rct].[dbo].[tbrctrequesta]";
		
			$WHERE="(`tbrctrequesta`.`company`='$companyids') AND (`tbrctrequesta`.`name_rq` LIKE '%$_POST[tfind]%' or `tbrctrequesta`.`empid` LIKE '%$_POST[tfind]%' or `tbrctrequesta`.`requestid` LIKE '%$_POST[tfind]%' or `tbrctrequesta`.`position_rq` LIKE '%$_POST[tfind]%' or `tbrctrequesta`.`empid` LIKE '%$_POST[tfind]%' or `tbrctrequesta`.`positionrequired` LIKE '%$_POST[tfind]%')";// and (`flags`='' or `flags`='0')";
			$WHERE2="([company]='$companyids') AND ([name_rq] LIKE '%$_POST[tfind]%' or [empid] LIKE '%$_POST[tfind]%' or [requestid] LIKE '%$_POST[tfind]%' or [position_rq] LIKE '%$_POST[tfind]%' or [empid] LIKE '%$_POST[tfind]%' or [positionrequired] LIKE '%$_POST[tfind]%') and ([flags]='' or [flags]='c')"; // akhir pendifinisian
			
			if(strtolower($keico_username) != 'everyone'){
				$APPROVE=1;
			}else {
				$userid=getMyCookies("keico_empid");
				
				$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbrctrequesta`.`empid` LIKE '%$userid%'))";
				
				$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
						a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = 
						'$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				
				if($r) $APPROVE = 1;
			
				/*$query="SELECT `empid` FROM `tbempinfa` WHERE `positionid`='SS,Senior Staff' AND `deptid`='SP,Staf Personalia' AND 
						`divisionid`='DPU,Divisi Personalia dan Umum'";
				$mysql=sql_query($query);
				
				while($r=sql_fetch_array($mysql)){
					if(strtolower($r["empid"]) == strtolower($userid)){
						$APPROVE=1;
						$WH="";
						
						break;	
					}
				}	
				
				$WHERE.=$WH;*/
			}
			
			if(isset($_GET['ntf'])){
				if($_GET['ntf']=="pending"){
					$WHERE.=" AND (`tbrctrequesta`.`flags`='' or `tbrctrequesta`.`flags` is null)";
				}
			}
			
			$query="select `tbrctrequesta`.`request_name`, `tbrctrequesta`.`requestid`, `tbrctrequesta`.`empid`, `tbrctrequesta`.`name_rq`, `tbrctrequesta`.`company_rq`, `tbrctrequesta`.`division_rq`, `tbrctrequesta`.`position_rq`, `tbrctrequesta`.`positionrequired`,`tbrctrequesta`.`dept_rq`, CASE WHEN `tbrctrequesta`.`flags` = 'c' THEN 'Accept' WHEN `tbrctrequesta`.`flags` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, `tbrctrequesta`.`title_rq`, `tbrctrequesta`.`company`, `tbrctrequesta`.`division`, `tbrctrequesta`.`department`, `tbrctrequesta`.`title`, `tbrctrequesta`.`updated`, `tbrctrequesta`.`username`, `tbrctrequesta`.`empstatus`, `tbrctrequesta`.`numperson`, `tbrctrequesta`.`rangesal1`, `tbrctrequesta`.`rangesal2`, `tbrctrequesta`.`datefr`, `tbrctrequesta`.`datetl`, `tbrctrequesta`.`descr_job`,(case when `tbrctrequesta`.`publish`=1 then 'Published' else 'Not Published' end) as `publish` from ".$FROM." where ".$WHERE;
			// $query2="select [request_name],[requestid], [empid], [name_rq], [company_rq], [division_rq], [position_rq], [positionrequired], CASE WHEN [flags]='c' THEN 'Approved' WHEN [flags]='u' THEN 'Reject' ELSE 'Pending' END AS [status], [dept_rq], [title_rq], [company], [division], [department], [title], [updated], [username], [empstatus], [numperson], [rangesal1], [rangesal2], [datefr], [datetl], [descr_job],(case when [publish]=1 then 'Published' else 'Not Published' end) as [publish], [media],((case when [publish]=1 then CAST([datefr] AS varchar(100)) else '-' end)+ ' s/d ' +(case when [publish]=1 then CAST([datetl] AS varchar(100)) else '-' end)) as [published_on] from ".$FROM2." where ".$WHERE2;
			  // echo $query;
			$listview=new listview();
			$listview->query($query,$query2);
			$listview->keylist("requestid");
			$listview->keyapproval("status", "Accept, reject");
			
			if($APPROVE == 1)
				$listview->actionlist(true, true, true, true, true);
				//$listview->actionlist(true, true, true, true, true);
			else
				$listview->actionlist(true, true, true);
				
			$listview->modeview("1");
			$listview->sortlist($order . " " . $sort);
			$listview->hiddenlist("0, 0, 0, 0, 0, 1, 1, 1, 1, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1,1,1,1,1");
			$listview->captionlist("Vacancy Name,request id, employee ID, recruiter by, recruiter company, recruiter division, recruiter position, recruiter department, status, descr status,'','','','','','','','','','','','','','','',Publish,Media, Publish On, Date");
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
		<!--END FORM===========================================================================================================-->
	</body>
</html>