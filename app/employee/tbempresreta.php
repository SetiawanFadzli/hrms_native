<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbemplisttransfera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Transfer";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbempresret.php");
		exit;
	}
	
	
	
	$status=$_GET['ntf']; //buat dapet status pending,approval, atau rejected
	$kategori=$_GET['ktg']; //buat dapet status pending,approval, atau rejected
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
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
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempresret.php'</script>";
	}
	if($_GET["action"]=="edit"){
		$noletter=$_GET["noletter"];
		$empidget=$_GET["empid"];
		$immadiateget = $_GET["immadiate"];
		$jenisget = $_GET["type"];
		$dateget = $_GET["date"];
		$keteranganget = $_GET["keterangan"];
		
		setMyCookies("noletterget", $noletter);
		setMyCookies("empidget", $empidget);
		setMyCookies("immadiateget", $immadiateget);
		setMyCookies("jenisget", $jenisget);
		setMyCookies("dateget", $dateget);
		setMyCookies("keteranganget", $keteranganget);

		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbempresret.php&action=edit&empid=$empidget&noletter=$noletter'</script>";
	}else if($_GET["action"]=="delete"){		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["noletter".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbempresret` where `noletter`='$id'");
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
	}else if($_GET["action"]=="approved"){ //kalo di approve
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			for($i=1;$i<=20;$i++){
				$id=$_POST["noletter".$i];
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("update `tbempresret` set `approved`='c' where `noletter`='$id'");					
					if ($hasil){ 														
						$yes++;						
						Log_User("Approve", $hal, $id);	
					}else{$no++;}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Approve $no records fail..";
		}else{
			$msg="You don't have access to Approve data..";	
		}
	}else if($_GET["action"]=="rejected"){
		if ($fndmenu>0){
			if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{$authorized=0;}
		
		if ($authorized==1){
			$yes=0;$no=0;
			for($i=1;$i<=20;$i++){
				$id=$_POST["noletter".$i];
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("update `tbempresret` set `approved`='u' where `noletter`='$id'");

					if ($hasil){ 
						$yes++;						
						Log_User("Rejected", $hal, $id);	
					}else{$no++;}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Rejected $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Rejected $no records fail..";
		}else{
			$msg="You don't have access to Rejected data..";	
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
		$page=(intval($page) == 0)?1:$page;
	}
	//notifikasi yg pending
	if($_GET['ntf']=="pending"){
		$tfind = "pending";
	}
	
	if ($_GET["action"] == "change"){
		$kategori=$_POST['kategori'];
		setMyCookies("selectfor",$kategori);
		
		$status=$_POST['fostatus'];
		setMyCookies("selectfor",$status);
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		clearMyCookies("notransfercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		clearMyCookies("empidawal");
		clearMyCookies("empid2");
		clearMyCookies("empidget");
		clearMyCookies("noaw");
		clearMyCookies("award");
		clearMyCookies("datet");
		clearMyCookies("descr1");
		clearMyCookies("namapemget");		
		clearMyCookies("immadiateget");
		clearMyCookies("jenisget");
		clearMyCookies("dateget");
		clearMyCookies("keteranganget");
		clearMyCookies("noletterget");		
	}
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Award Employee</title>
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
<link href="style/table.css" rel="stylesheet" type="text/css">
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Resign / Retired</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempresreta.php&action=change"><?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<?php
	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
		$company2="[tbempinfa].[companyid] LIKE '%$comp[$i]%'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$company2=Cek_Access_ListComp("[tbempinfa].[companyid]", $keico_username);
	}
	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	$division2=Cek_Access_ListDiv("[tbempinfa].[divisionid]",$keico_username);
	$dept2=Cek_Access_ListDept("[tbempinfa].[deptid]",$keico_username);
	$title2=Cek_Access_ListTitle("[tbempinfa].[titleid]",$keico_username);
	$pos2=Cek_Access_ListPos("[tbempinfa].[positionid]");
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempresret` INNER JOIN `tbempinfa` on `tbempresret`.`empid`=`tbempinfa`.`empid`";	
	$FROM2="[tbempresret] INNER JOIN [tbempinfa] on [tbempresret].[empid]=[tbempinfa].[empid]";		
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
	$SQLNAME2="RTRIM(RTRIM([tbempinfa].[firstname] +  ' ' + [tbempinfa].[midname]) +  ' ' + [tbempinfa].[lastname])";
	
	if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
	  	$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE 
				'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` 
				LIKE '%$tfind%' OR `tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempresret`.`immadiatename` LIKE '%$tfind%' OR 
				`tbempresret`.`date` LIKE '%$tfind%' OR `tbempresret`.`type` LIKE '%$tfind%' OR `tbempresret`.`noletter` LIKE '%$tfind%'";
				
	  	$WHERE2="([tbempinfa].[empid] LIKE '%$tfind%' OR ".$SQLNAME2." LIKE '%$tfind%' OR [tbempinfa].[divisionid] LIKE 
				'%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR [tbempinfa].[titleid] LIKE '%$tfind%' OR [tbempinfa].[positionid] 
				LIKE '%$tfind%' OR [tbempinfa].[companyid] LIKE '%$tfind%') OR [tbempresret].[immadiatename] LIKE '%$tfind%' OR 
				[tbempresret].[date] LIKE '%$tfind%' OR [tbempresret].[type] LIKE '%$tfind%' OR [tbempresret].[noletter] LIKE '%$tfind%'";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' OR `tbempinfa`.`positionid`
				<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND 
				(".$pos."))) AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR `tbempinfa`.`divisionid` 
				LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' OR 
				`tbempinfa`.`positionid` LIKE '%$tfind%' OR `tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempresret`.`immadiatename` 
				LIKE '%$tfind%' OR `tbempresret`.`date` LIKE '%$tfind%' OR `tbempresret`.`type` LIKE '%$tfind%' OR `tbempresret`.`noletter` 
				LIKE '%$tfind%'";
				
	  	$WHERE2="([tbempinfa].[companyid]='' OR [tbempinfa].[divisionid]='' OR [tbempinfa].[deptid]='' OR [tbempinfa].[positionid]
				<>'' OR [tbempinfa].[titleid]='' OR ((".$company2.") AND (".$division2.") AND (".$dept2.") AND (".$title2.") AND 
				(".$pos."))) AND ([tbempinfa].[empid] LIKE '%$tfind%' OR `".$SQLNAME2." LIKE '%$tfind%' OR [tbempinfa].[divisionid] 
				LIKE '%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR [tbempinfa].[titleid] LIKE '%$tfind%' OR 
				[tbempinfa].[positionid] LIKE '%$tfind%' OR [tbempinfa].[companyid] LIKE '%$tfind%') OR [tbempresret].[immadiatename] 
				LIKE '%$tfind%' OR [tbempresret].[date] LIKE '%$tfind%' OR [tbempresret].[type] LIKE '%$tfind%' OR [tbempresret].[noletter] 
				LIKE '%$tfind%'";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){	
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' OR `tbempinfa`.`positionid`
				<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND 
				(".$pos."))) AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR `tbempinfa`.`divisionid` 
				LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' OR 
				`tbempinfa`.`positionid` LIKE '%$tfind%' OR `tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempresret`.`immadiatename` 
				LIKE '%$tfind%' OR `tbempresret`.`date` LIKE '%$tfind%' OR `tbempresret`.`type` LIKE '%$tfind%' OR 
				`tbempresret`.`noletter` LIKE '%$tfind%'";
				
		$WHERE2="([tbempinfa].[companyid]='' OR [tbempinfa].[divisionid]='' OR [tbempinfa].[deptid]='' OR [tbempinfa].[positionid]
				<>'' OR [tbempinfa].[titleid]='' OR ((".$company2.") AND (".$division2.") AND (".$dept2.") AND (".$title2.") AND 
				(".$pos."))) AND ([tbempinfa].[empid] LIKE '%$tfind%' OR ".$SQLNAME2." LIKE '%$tfind%' OR [tbempinfa].[divisionid] 
				LIKE '%$tfind%' OR [tbempinfa].[deptid] LIKE '%$tfind%' OR [tbempinfa].[titleid] LIKE '%$tfind%' OR 
				[tbempinfa].[positionid] LIKE '%$tfind%' OR [tbempinfa].[companyid] LIKE '%$tfind%') OR [tbempresret].[immadiatename] 
				LIKE '%$tfind%' OR [tbempresret].[date] LIKE '%$tfind%' OR [tbempresret].[type] LIKE '%$tfind%' OR 
				[tbempresret].[noletter] LIKE '%$tfind%'";
	}else{		
	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (`tbempinfa`.`empid` 
				LIKE '%$tfind%' OR " .$SQLNAME . " LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE '%$tfind%' OR 
				`tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` 
				LIKE '%$tfind%' OR `tbempinfa`.`companyid` LIKE '%$tfind%') OR `tbempresret`.`immadiatename` LIKE '%$tfind%' 
				OR `tbempresret`.`date` LIKE '%$tfind%' OR `tbempresret`.`type` LIKE '%$tfind%' OR `tbempresret`.`noletter` 
				LIKE '%$tfind%'";
				
	  	$WHERE2="(((".$company2.") AND (".$division2.") AND (".$dept2.") AND (".$title2.") AND (".$pos2."))) AND ([tbempinfa].[empid] 
				LIKE '%$tfind%' OR " . $SQLNAME2 . " LIKE '%$tfind%' OR [tbempinfa].[divisionid] LIKE '%$tfind%' OR 
				[tbempinfa].[deptid] LIKE '%$tfind%' OR [tbempinfa].[titleid] LIKE '%$tfind%' OR [tbempinfa].[positionid] 
				LIKE '%$tfind%' OR [tbempinfa].[companyid] LIKE '%$tfind%') OR [tbempresret].[immadiatename] LIKE '%$tfind%' 
				OR [tbempresret].[date] LIKE '%$tfind%' OR [tbempresret].[type] LIKE '%$tfind%' OR [tbempresret].[noletter] 
				LIKE '%$tfind%'";		
	}
	
	if (strtolower($tfind)=="pending" || $_GET['ntf'] == "pending"){
		$WHERE.= " OR `tbempresret`.`approved`=''";
		$WHERE2.= " OR [tbempresret].[approved]=''";
	}elseif ((strtolower($tfind)=="accept")){
		$WHERE.= " OR `tbempresret`.`approved`='c'";
		$WHERE2.= " OR [tbempresret].[approved]='c'";
	}elseif ((strtolower($tfind)=="reject")){
		$WHERE.= " OR `tbempresret`.`approved`='u'";
		$WHERE2.= " OR [tbempresret].[approved]='u'";
	}elseif ((strtolower($tfind)=="")){
		$WHERE.= ""; $WHERE2.= "";
	}	
	
	//if(!empty($WHERE))$WHERE.=" AND ";
		
	if(!empty($WHERE)) $WHERE=" WHERE  ".$WHERE;
	if(!empty($WHERE2)) $WHERE2=" WHERE  ".$WHERE2;
	
	// akhir pendifinisian	
  	$query="SELECT `tbempresret`.`noletter`,`tbempresret`.`empid`, CONCAT(`tbempinfa`.`firstname` , ' ' , `tbempinfa`.`midname` , ' ' , "; 	
	$query.="`tbempinfa`.`lastname`) As `fullname`, `tbempresret`.`immadiate`, `tbempresret`.`immadiatename`,`tbempresret`.`date`,`tbempresret`.`type`, 
	CASE WHEN `tbempresret`.`approved` = 'c' THEN 'Accept' WHEN `tbempresret`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `statusnya`, 
	`tbempresret`.`descr`";
	$query.=" from ".$FROM.$WHERE;
	
  	$query2="SELECT [tbempresret].[noletter], [tbempresret].[empid], RTRIM(RTRIM([tbempinfa].[firstname] + ' ' + 
			[tbempinfa].[midname]) + ' ' + [tbempinfa].[lastname]) As [fullname], [tbempresret].[immadiate], 
			[tbempresret].[immadiatename], [tbempresret].[date], [tbempresret].[type], CASE WHEN [tbempresret].[approved] 
			= 'c' THEN 'Accept' WHEN [tbempresret].[approved] = 'u' THEN 'Reject' ELSE 'Pending' END AS [statusnya], 
			[tbempresret].[descr] FROM " . $FROM2 . $WHERE2;
	
	$listview=new listview();
	$listview->query($query, $query2);
	$listview->keylist(array("empid"=>"empid", "noletter"=>"noletter", "immadiate"=>"immadiate", "type"=>"type", "date"=>"date", "keterangan"=>"descr"));
	$listview->keyapproval("status", "Accept, reject");
	$listview->actionlist(true, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, , 1, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, Emp. ID, full name, Emp. ID Supervisor , Immadiate Supervisor, Date , Type, status, Description");
	$listview->print_list();

}
?>
</form>
</body>
</html>