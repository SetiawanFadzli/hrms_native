<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$valuemenu="tblistrctmanpowerprd.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Late Permit";
	$fstatus=$_GET['ntf'];
	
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
		
		header("location:".$uri."?menu=tbamanpowerprd.php");
	}else if($_GET["action"]=="edit"){
		header("location:".$uri."?menu=tbamanpowerprd.php&&id=$_GET[id]");
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["mpp_id".$i];
				
				if($_POST["chk".$i] == "on"){		
					$mysql=sql_query("select * from `hr_rct`.`tbrctmanpowerplanninga` where `mpp_id`='$id'");
					$r=sql_fetch_array($mysql);
					
					$hasil=sql_query("delete from `hr_rct`.`tbrctmanpowerplanninga` where `mpp_id`='$id'");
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
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){
		$fstatus=$_POST['fstatus'];
	}else if($_GET["action"]=="approved"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["mpp_id".$i];	
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * from `hr_rct`.`tbrctmanpowerplanninga` where `mpp_id` = '$id' ";
					$cek = sql_query($select);
					$row = sql_num_rows($cek);
					
					if($row > 0){
						$hasil=sql_query("update `hr_rct`.`tbrctmanpowerplanninga` set `status`='c' where `mpp_id`='$id'"); //==buat simpan kedalam tabel inbox by yanuar		 				
						$fail=0;
					}else {
						$fail=1;
						$msg="You don't have access to Approve data..";	
					}
			
					if ($hasil && empty($fail)){ 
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
				$id=$_POST["noletter".$i];	
				
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * from `tbalatepermita` where `noletter` = '$id' and `acc` <> '".$keico_username."'";
					$cek = sql_query($select);
					$row = sql_num_rows($cek);
					
					if($row > 0){
					
						$hasil=sql_query("update `tbalatepermita` set `approved`='u',`notapproved`='c',`username`='".getMyCookies("Keico_username")."',`updated`='$now'
						,`approved2`='c', `acc2`='".$keico_username."', `date_acc2`='$now' where `noletter`='$id'");
						
						$noreff=$_POST["noletter".$i]; //==buat simpan kedalam tabel inbox by yanuar
						$empid=$_POST["empid".$i];
						$datet=$_POST["datet".$i];
						$during=$_POST["during".$i];
						$status=$_POST["status".$i];
						$name=$_POST["name".$i];
						
						$cekinbox=sql_query("select * from `tbnotiinboxa` where empid='$empid' and noreff='$noreff'");
						$r=mysql_fetch_array($cekinbox);
						
						if (!empty($r)){
							$updateinbox=sql_query("update `tbnotiinboxa` set status = 'rejected' where empid='$empid' and noreff='$noreff'");
						}else{
							save_inbox($empid,$datet,$during,$now,$keico_username,"late permit","--","0",$now,$keico_username,"rejected",$noreff,$name);
						}
						$fail=0;
					}else{
						$fail=1;
						$msg="You don't have access to reject data..";		
					}
										
					if ($hasil && empty($fail)){ 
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
		$tfind=getMyCookies("tfindtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Man Power Periode</title>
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
	<!--FORM===========================================================================================================================-->
	<body>
		<p class="title_top_content">Man Power Periode List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tblistrctmanpowerprd.php&action=change&page=1">
			<?php
				if (strtolower(getMyCookies("keico_username"))<>"everyone"){
					$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
					$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
					$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
					$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
					$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
				}
		
				$FROM="`tbrctmanpowerplanninga` ";	
				$query="SELECT `tbrctmanpowerplanninga`.`mpp_id`, `tbrctmanpowerplanninga`.`mpp_name`, CONCAT(`tbrctmanpowerplanninga`.`mpp_month_fr`, ' ', `tbrctmanpowerplanninga`.`mpp_year_fr`) as `From`, CONCAT(`tbrctmanpowerplanninga`.`mpp_month_tl`, ' ', `tbrctmanpowerplanninga`.`mpp_year_tl`) as `To`, `tbrctmanpowerplanninga`.`mpp_companyid`, `tbrctmanpowerplanninga`.`mpp_divisionid`, `tbrctmanpowerplanninga`.`mpp_deptid`, `tbrctmanpowerplanninga`.`mpp_titleid`, `tbrctmanpowerplanninga`.`status` FROM ".$FROM;

				$listview=new listview();
				$listview->query($query);
				$listview->keylist("mpp_id");
				$listview->keyapproval("status", "Accept, reject");
				$listview->actionlist(true, true, true, true, true);
				$listview->sortlist($order . " " . $sort);
				$listview->hiddenlist("0, 0, 0, 0, 0, 0");
				$listview->captionlist("ID, Man Power Planning Name, From, To, Company, Division, Department, Title, Status");
				$listview->print_list();
			?>
		</form>
	</body>
	<!--END FORM===========================================================================================================================-->	
</html>