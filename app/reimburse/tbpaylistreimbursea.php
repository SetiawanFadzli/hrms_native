<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbpaylistreimbursea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Reimburse Request Claim";
	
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
		
		header("location:{$uri}?menu=tbpaylistreimbursea.php");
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
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbpayreimbursea.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("noletterpay", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbpayreimbursea.php';</script>";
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
				$id=$_POST["no".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbpayreimbursea` where `no`='$id'");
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
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else if($_GET["action"]=="approved"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["no".$i];	
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * from `tbpayreimbursea` where `no` = '$id' and `username` <> '".$keico_username."'";
					$cek = sql_query($select);
					$row = sql_num_rows($cek);
					if($row > 0){	
						$hasil=sql_query("update `tbpayreimbursea` set `approved`='c', `acc`='".getMyCookies("keico_username")."', `processed`='c', `updated`='$now' 						
						where `no`='$id'");						
						$fail=0;
					}else{
						$fail=1;
						$msg="You don't have access to approve data..";		
					}					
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
				$id=$_POST["no".$i];	
				if($_POST["chk".$i] == "on"){
					
					//==============================================================================================
					$select = "SELECT * from `tbpayreimbursea` where `no` = '$id' and `username` <> '".$keico_username."'";
					$cek = sql_query($select);
					$row = sql_num_rows($cek);
					if($row > 0){
						$query="update `tbpayreimbursea` set `approved`='u',`acc`='".getMyCookies("keico_username")."', 
								`processed`='u', `updated`='$now' where `no`='$id'";
						$hasil=sql_query($query);
						
						$fail=0;
					}else{
						$fail=1;
						$msg="You don't have access to approve data..";		
					}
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
		clearMyCookies("noletterpay");
		setMyCookies("pagecookies", 1, time()+60*60*24*100, "/");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reimburse -&gt; Request Claim</title>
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
<p class="title_top_content">Reimbursement Request List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />"; ?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistreimbursea.php&page=1">
<?php
	$APPROVE=0;
	
  	// Pendifinisian variable pencarian	
	$FROM="`tbpayreimbursea` INNER JOIN `tbempinfa` ON `tbpayreimbursea`.`empid` = `tbempinfa`.`empid`";
	
	$WHERE="(`tbpayreimbursea`.`no` like '%$tfind%' or `tbpayreimbursea`.`stmnt` like '%$tfind%' or ";
	$WHERE.="`tbpayreimbursea`.`approved` like '%$tfind%' or `tbpayreimbursea`.`date_treat` like '%$tfind%' or ";
	$WHERE.="`tbpayreimbursea`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
	$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%')";	
	
	if(strtolower($keico_username) !='everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");

		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (".$company." AND ".$division." AND ".$dept." AND ".$title." AND ".$pos.") ";
	//echo $WHERE;
	} else {
		$userid=getMyCookies("keico_empid");
		
		$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbpayreimbursea`.`empid` LIKE '$userid'))";
		
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = '$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r) $APPROVE = 1;
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbpayreimbursea`.`no`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', 
			`tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbpayreimbursea`.`date_treat`, 
			`tbpayreimbursea`.`stmnt`, CASE WHEN `tbpayreimbursea`.`approved` = 'c' AND (`tbpayreimbursea`.`approved2`='' 
			OR `tbpayreimbursea`.`approved` is null) THEN 'Accept' WHEN `tbpayreimbursea`.`approved` = 'u' THEN 'Reject' ELSE 
			'Pending' END AS `status`, CASE WHEN `tbpayreimbursea`.`approved` = 'c' AND `tbpayreimbursea`.`approved2` = '' 
			THEN CONCAT('Approve By ', `tbpayreimbursea`.`acc`) WHEN `tbpayreimbursea`.`approved` = '' AND 
			`tbpayreimbursea`.`approved2` = 'c' THEN CONCAT('Approve By ', `tbpayreimbursea`.`acc2`) WHEN 
			`tbpayreimbursea`.`approved` = 'c' AND `tbpayreimbursea`.`approved2` = 'c' THEN 'Approve Complete' WHEN 
			`tbpayreimbursea`.`approved` = 'u' THEN CONCAT('Reject By ', `tbpayreimbursea`.`acc`) WHEN 
			`tbpayreimbursea`.`approved2` = 'u' THEN CONCAT('Reject By ', `tbpayreimbursea`.`acc2`) ELSE '' END AS `status2` 
			FROM ".$FROM." WHERE ".$WHERE;

	$listview=new listview();
	$listview->query($query);
	$listview->keylist("no");
	$listview->keyapproval("status", "accept, reject");
	
	if($APPROVE == 1)
		$listview->actionlist(true, true, true, true, true);
	else
		$listview->actionlist(true, true, true);
	
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, claim date, component, status, descr. status");
	$listview->print_list();
	
	if($msg != "") $top="128px"; else $top="78px";
?>
<input type="button" name="export" value="Export Template" class="button_import" style="position: absolute; top: <?php echo $top; ?>; left: 40px;" />
<div id="markme" style="display: none; position: absolute; top: 0; left: 0; background: #FFF; width: 100%; height: 100%;"></div>
<div style="display: none; position: absolute; top: 75px; left: 35%; border: 1px #555555 solid; background: #FFFFFF;" id="modalme">
	<div style="margin: 10px 10px 15px 10px;">
    	<div style="width: 100%; text-align: center; font-size: 13px; color: #900"><strong>EXPORT TEMPLATE</strong></div>
    	<div style="position: absolute; top: 11px; left: 92%; font-size: 12px; color: #666"><a href="javascript: closeMe();" class="modalme"><strong>X</strong></a></div>
        <hr />
        <div style="margin: 10px;">
            <div style="float: left; width: 100px; line-height: 25px; padding-top: 3px;"><strong>Periode</strong></div>
            <div style="float: left; width: 10px; text-align: center; line-height: 25px; padding-top: 3px;"><strong>:</strong></div>
            <div style="float: left; width: 210px;">
                <select name="monthfr" style="width: 125px;">
                <?php
					$arr=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", 
									"September", "Oktober", "November", "Desember");
					$monthfr=date("m");
                    for($i= 1; $i <= 12; $i++){
                        $ya=$monthfr == $i? " selected": "";
                        echo "<option value=\"$i\"{$ya}>" . $arr[$i] . "</option>";	
                    }
                ?>
                </select>
                &nbsp;
                <select name="yearfr" style="width: 75px;">
                <?php
					$yearfr=date("Y");
                    for($i= 2010; $i <= date("Y") + 1; $i++){
                        $ya=$yearfr == $i? " selected": "";
                        echo "<option value=\"$i\"{$ya}>$i</option>";	
                    }
                ?>
                </select>
            </div>
            <div style="clear: both"></div>
            <div style="float: left; width: 110px; margin-top: 10px;">&nbsp;</div>
            <div style="float: left; width: 150px; margin-top: 10px;">
                <input type="button" name="process" value="Process" class="button_add" />
            </div>
            <div style="clear: both"></div>
        </div>
    </div>
</div>
</form>
<script>
	$(document).ready(function(e) {
        $("input[name='export']").click(function(){
			$("#markme").fadeIn("slow");
			$("#modalme").fadeIn("slow");
		});
		
        $("input[name='process']").click(function(){
			var periode=$("select[name='yearfr']").val() + '-' + $("select[name='monthfr']").val();
			window.open('benefit.php?menu=tbpayreimburseexporta.php&action=download&files=excell&periode=' + periode, '_blank');
			closeMe();
		});
    });
	
	function closeMe(){
		$("#markme").fadeOut("slow");
		$("#modalme").fadeOut("slow");
	}
</script>
</body>
</html>