<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$valuemenu="tbrctlista.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Job Vacancy";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$pecah_applicant_id=explode(" ",getMyCookies("keico_name"));
	$applicant_id=$pecah_applicant_id[1];
	
	if (getMyCookies('keico_empid')<>''){$empid=getMyCookies('keico_empid');} //dapatkan nomor id rekrutmen
	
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
		
		header("location:".$uri."?menu=tbrctlista.php");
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
		
		echo "<script language='javascript'>window.location=".$uri."?menu='tbrctpersinfa.php'</script>";
	}else if($_GET["action"]=="edit"){
		$id=$_GET['id'];
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbrctpersinfa.php&id_emp=$id'</script>";
	}else if($_GET["action"]=="view"){
		setMyCookies("requestId", $_GET["id"]);
		setMyCookies("form", "request");
		$ID = $_GET["id"];
		
		echo "<script language='javascript'>window.location='recruitment_report.php?menu=rptrctappliarpt.php&view=$ID'</script>";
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
				$id=$_POST["empid".$i];
				
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbrctpersinfa` where `empid`='$id'");
					
					if ($hasil){ 
						$yes++;						
						$hasil=sql_query("delete from `tbrctpersinfa` where `empid`='$id'");
						
						if (!$hasil){ 
							Log_User("Delete", $hal, $id);	
						}else{
							Log_User("Delete", "Job Vacancy", $id);	
						}
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp; &nbsp; -&nbsp; Delete $yes records success..<br />&nbsp; &nbsp; -&nbsp; Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind1=$_POST["tfind1"];
		$tfind2=$_POST["tfind2"];
		$tfind3=$_POST["tfind3"];
		$tfind=$_POST["tfind"];
		$td=$_POST["tanda"];
		$td1=$_POST["tanda1"];
		$order="";
		$sort="";
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	if(isset($_GET['id_emp'])){
		$tfind=$_GET['id_emp'];
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidrct");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Applicant -> Master Applicant</title>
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
		<p class="title_top_content">Applicant Form List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctlista.php&page=1">
		<?php
			$FROM="`tbrctpersinfa` "; // data where untuk query	 
			$sqlquery="";
			$innerjoin1=0;
			$innerjoin2=0;
	
			if($td !=""){
				$banding=$td;	
			}else if ($td==""){
				$banding=" like ";
			}
			
			if($td1 !=""){
				$banding1=$td1;	
			}else if ($td1==""){
				$banding1=" like ";
			}
	
			if(!empty($tfind)){
				if(!empty($sqlquery)) $sqlquery.=" and ";
				$sqlquery.="`tbrctpersinfa`.`positionid` like '%$tfind%'";
			}
			
			if(!empty($tfind1)){
				if(!empty($sqlquery)) $sqlquery.=" and ";
				$sqlquery.="`tbrcteducationa`.`eduid` like '%$tfind1%'";
				$innerjoin1=1;
			}
			
			if(!empty($tfind3)){
				if(!empty($sqlquery)) $sqlquery.=" and ";
				
				$sqlquery.="timestampdiff(`year`, `tbrctexprhista`.`datefr`,`tbrctexprhista`.`datetl`) 
							{$banding1} '$tfind3'";
				$innerjoin2=1;
			}
			
			if(!empty($tfind2)){
				if(!empty($sqlquery)) $sqlquery.=" and ";
				$sqlquery.="timestampdiff(year,`tbrctpersinfa`.`birthday`,'$date') {$banding} '$tfind2'";
			}
		
			if($innerjoin1 > 0){
				$FROM.=" inner join `tbrcteducationa` on `tbrcteducationa`.`empid`=`tbrctpersinfa`.`empid` ";
			}
	
			if($innerjoin2 > 0){
				$FROM.=" inner join `tbrctexprhista` on `tbrctexprhista`.`empid`=`tbrctpersinfa`.`empid` ";
			}

			if(!empty($companyids)){ // Pendifinisian variable pencarian	
				if(!empty($sqlquery))$sqlquery.=" and ";
				$sqlquery.=" `tbrctpersinfa`.`company_dest`='$companyids'";// and (`flags`='0' or `flags`='')";
			}
	
			if($applicant_id<>""){
				$id=getMyCookies("keico_empid");
				$WHERE="`tbrctpersinfa`.`company_dest`='$companyids' and (`tbrctpersinfa`.`positionid` like 
						'%$tfind%' or `tbrctpersinfa`.`firstname` like '%$tfind%' or `tbrctpersinfa`.`midname` 
						like '%$tfind%' or `tbrctpersinfa`.`lastname` like '%$tfind%' or `tbrctpersinfa`.`requestid` 
						like '%$tfind%' or `tbrctpersinfa`.`titleid` like '%$tfind%')";
				
				$keico_username=getMyCookies("keico_username");
				
				if($keico_username=="guest"){
					$WHERE.=" and (`tbrctpersinfa`.`empid` = '$id')";
				}
				
				$user_id=getMyCookies('keico_name');
				
				$s="select * from `tbrctjobsvacancya` where name_rq like '%$user_id%' ";
				
				$q=sql_query($s);
				$c=sql_num_rows($q);
				
				if($c>0){
					$WHERE.="And";
				}
				
				$n=0;
				
				while($d=sql_fetch_array($q)){
					$reqid=$d['requestid'];
					
					if($n>0){
						$WHERE.="OR";
					}
					$WHERE.="(`tbrctpersinfa`.`requestid`='$reqid')";
					$n++;
				}
			}else{
				$WHERE="`company_dest`='$companyids' and (`tbrctpersinfa`.`positionid` like '%$tfind%' or 
						`tbrctpersinfa`.`empid` like '%$tfind%' or `tbrctpersinfa`.`firstname` like '%$tfind%' 
						or `tbrctpersinfa`.`midname` like '%$tfind%' or `tbrctpersinfa`.`lastname` like 
						'%$tfind%' or `tbrctpersinfa`.`requestid` like '%$tfind%' or `titleid` like '%$tfind%')";	
			}
			
			if($order=="id") $ORDER="`empid`";
			if($order=="name") $ORDER="`fullname`";
			if($order=="position") $ORDER="`positionid`";
			if($order=="title") $ORDER="`titleid`";
			if($order=="request") $ORDER="`requestid`";
			if(!empty($ORDER)){ 
				$ORDER=" ORDER BY ".$ORDER." ".$sort;
			}
	
			$FNM="CONCAT(`tbrctpersinfa`.`firstname`, ' ', `tbrctpersinfa`.`midname`, ' ', `tbrctpersinfa`.`lastname`)";
		
			/*$query="select DISTINCT(`tbrctpersinfa`.`empid`), {$FNM} AS `fullname`,  
					`tbrctpersinfa`.`positionid`, `tbrctjobsvacancya`.`request_name`, (case when `Status`='' 
					THEN 'Pending' ELSE CONCAT('Interview Step-', `tbrctpersinfa`.`interview_step`)  end ) as 
					`status` from ".$FROM." inner join `tbrctjobsvacancya` on `tbrctpersinfa`.`requestid`=
					`tbrctjobsvacancya`.`requestid` where ".$WHERE;*/ // Default Query
			
			$query="select DISTINCT(`tbrctpersinfa`.`empid`), {$FNM} AS `fullname`,  
					`tbrctpersinfa`.`positionid`, `tbrctjobsvacancya`.`request_name` as 
					`status` from ".$FROM." inner join `tbrctjobsvacancya` on `tbrctpersinfa`.`requestid`=
					`tbrctjobsvacancya`.`requestid` where ".$WHERE;	// Custom Query EMI
	
			$listview=new listview();
			$listview->query($query);
			$listview->keylist("empid");
			$listview->actionlist(false, true, false, false, false);
			$listview->modeview("1");
			$listview->sortlist($order . " " . $sort);
			$listview->keyupload("FILE_TYPE", "hr_hrms", "tbrctupload_data", "USER_CODE");
			$listview->hiddenlist("0, 0, 0, 0");
			$listview->captionlist("Recruit ID, full name, position, Request Name, Doc");
			$listview->print_list();
		?>
</form>
</body>
</html>