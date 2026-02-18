<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$valuemenu="tbrctschedulea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Interview Applicant";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbrctschedulea.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbrctinterviewa.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("idschedulerct", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbrctinterviewa.php&action=edit';</script>";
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
				$id=$_POST["id_interview".$i];
				
				if($_POST["chk".$i] == "on"){
				
					
					$s="select * from `tbrctinterviewa` where `id_interview`='".$id."'";
					$q=sql_query($s);
					$d=sql_fetch_array($q);
					$rctid=$d['recruitid'];
					$e_rctid=explode(",",$rctid);
					for($a=0;$a<=count($e_rctid);$a++){
						$rct=$e_rctid[$a];
						$s="UPDATE `tbrctpersinfa` SET `Status`='',`interview_step`='' where empid='$rct'";
						sql_query($s);
					}
				
					$hasil=sql_query("delete from `tbrctinterviewa` where `id_interview`='".$id."'");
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
		clearMyCookies("idschedulerct");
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
<title>Recruitment -> Interview Schedule List</title>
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

/*function deleteID(IDInterview){
	if (confirm('Are you sure you want delete this schedule ?!')){
		window.location="<?php echo $uri; ?>tbrctschedulea.php&action=delete&idinterview=" + IDInterview;
	}
}*/

function clickIMG(linkdirect){
	window.location=linkdirect;
}
</script>
</head>

<body>
<p class="title_top_content"> Interview Schedule List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbrctschedulea.php&action=change" enctype="multipart/form-data">
<?php
  	
	$find=$_POST["tfind"];
	$FROM="`tbrctinterviewa` inner join `tbempinfa` on `tbrctinterviewa`.`empid`=`tbempinfa`.`empid`";
	$FROM2="[hr_rct].[dbo].[tbrctinterviewa] inner join [hr_emp].[dbo].[tbempinfa] on [tbrctinterviewa].[empid]=[tbempinfa].[empid]";
	$WHERE="`company_dest`='$companyids'";
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		if($WHERE<>""){
			$WHERE.=" AND ";
		}
		$aprid=getMyCookies("keico_empid");
		$WHERE .=" `tbrctinterviewa`.`empid` = '$aprid'";
	}
	$WHERE2="[company_dest]='$companyids'";
	$query="select `tbrctinterviewa`.`id_interview`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ',`tbempinfa`.`lastname`), `tbrctinterviewa`.`date_interview`, `tbrctinterviewa`.`timefr`, `tbrctinterviewa`.`timetl`, `tbrctinterviewa`.`location`, CONCAT('Step By : ',`tbrctinterviewa`.`interview_step`) AS `interview_step`, ROUND (   
        (
            (LENGTH(`recruitid`)
            - LENGTH(REPLACE(`recruitid`, \",\", \"\") ) 
        ) / LENGTH(\",\"))  + 1       
    ) AS `countApp`,(CASE WHEN `tbrctinterviewa`.`status`=1 THEN 'Closed' ELSE CONCAT('Processing ',(select count(`tbrctassfacanswa`.`appraiserid`) from `tbrctassfacanswa` where `tbrctassfacanswa`.`appraiserid`=`tbrctinterviewa`.`empid`)) END ) as `status` from ".$FROM." where ".$WHERE;
	
	$query2="select [tbrctinterviewa].[id_interview], ([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname] + ' ' + [tbempinfa].[lastname]), [tbrctinterviewa].[date_interview], [tbrctinterviewa].[timefr], [tbrctinterviewa].[timetl], [tbrctinterviewa].[location],('Step By : ' + [tbrctinterviewa].[interview_step]) AS [interview_step] , (((LEN([tbrctinterviewa].[recruitid]) - LEN(REPLACE([recruitid], \",\", \"\") )) / LEN(\",\")) + 1) as status  from ".$FROM2." where ".$WHERE2;
	
	
	// echo $query;
	
	$listview=new listview();
	$listview->query($query,$query2);
	$listview->keylist("id_interview");
	$listview->actionlist(true, true, true);
	$listview->hiddenlist("0,0,0,0,0,0,0,0");
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("id, interviewer, date, Starting Time, Ending time, location, Interview Step, Person, Status");
	$listview->print_list();
?>
</form>
</body>
</html>