<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();
	
	$valuemenu="tbpaylistothertranska.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Payroll Other Transaction List";
	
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
		
		header("location:".$uri."?menu=tbpaylistothertranska.php");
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
		
		setMyCookies("order", $orde);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayothertranska.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("letternumpay", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=tbpayothertranska.php';</script>";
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
				$id=$_POST["letternum".$i];

				if($_POST["chk".$i] == "on"){		
					$hasil=sql_query("delete from `tbpayothertranska` where `letternum`='$id'");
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
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("letternumpay");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Benefit -> Loan Order</title>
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Other Transaction List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />"; ?>
<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbpaylistothertranska.php&page=1">
<?php
  	// Pendifinisian variable pencarian	
	$FROM="`tbpayothertranska` INNER JOIN `tbempinfa` on `tbpayothertranska`.`empid`=`tbempinfa`.`empid`";	
	
	$WHERE="(`tbpayothertranska`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` like '%$tfind%' or ";
	$WHERE.="`tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%') ";
		
  	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	if(!empty($WHERE))$WHERE.=" AND ";
	$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND `company`='$companyids' ";
	//$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%'`)";
	
	//if($order=="id") $ORDER="`tbpayothertranska`.`letternum`";
	if($order=="empid") $ORDER="`tbpayothertranska`.`empid`";
	if($order=="name") $ORDER="`tbempinfa`.`firstname`";	
	if($order=="dt") $ORDER="`tbpayothertranska`.`letternum` ASC, `tbpayothertranska`.`dtstartpay`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbpayothertranska`.`dateprocess` DESC, `tbpayothertranska`.`name` ASC";
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbpayothertranska`.`letternum`, `tbempinfa`.`empid`, 
	CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, 
	`tbpayothertranska`.`dateprocess`, `tbempinfa`.`companyid` FROM ".$FROM." WHERE ".$WHERE;
	
	//convert_query($query);
	
	$listview=new listview();
	$listview->query($query);	
	$listview->keylist("letternum");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, Process date, company");
	$listview->print_list();
	
	if($msg != "") $top="107px"; else $top="67px";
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
                        $ya=$monthfr == sprintf("%02d", $i)? " selected": "";
                        echo "<option value=\"" . sprintf("%02d", $i) . "\"{$ya}>" . $arr[$i] . "</option>";	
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
			window.open('benefit.php?menu=tbpayothertranskexporta.php&action=download&files=excell&periode=' + periode, '_blank');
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