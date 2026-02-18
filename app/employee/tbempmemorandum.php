<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	include "function_file/function_history.php";
	//require "function_file/function_CekAccess.php";
		
	getSystem();
	
	
	$valuemenu="tbemplisttransfera.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Employee Transfer";
	$status=$_GET['ntf'];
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
		// setMyCookies("empidcookies", getMyCookies("keico_empid"));
		// header("location:". $_SERVER["PHP_SELF"] ."?menu=tbempmemorandum.php");
		// exit;
			
	}
	
	$arrkategori[1]="All";
	$arrkategori[2]="Promotion";
	$arrkategori[3]="Demotion";
	
	$status=$_GET['ntf']; //buat dapet status pending,approval, atau rejected
	$kategori=$_GET['ktg']; //buat dapet status pending,approval, atau rejected
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
	}

	if($_POST["import"]){
		
		
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
	
		$yes=0;
		$no=0;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		$FILES=explode(".", $path);
		$EXTENSION=strtolower($FILES[count($FILES)]);
		
		if (!empty($path) && $type=="application/vnd.ms-excel"){
			$arr=array();
			$n=0;
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				$empid=$value[0];
				$jenis=$value[2];
				$nomemo=$value[3];
				$datet=formatDate($value[4]);
				$isi=$value[5];
				$keico_username=getMyCookies('keico_username');
				
				$query="DELETE FROM `tbempmemorandum` WHERE `nomemo` = '$nomemo'"; 
				sql_query($query);
				
				sql_query("INSERT INTO `tbempmemorandum`(nomemo, empid, jenismemo, tgl, isi, updated, username, approved, flag2)VALUES(
				'$nomemo','$empid','$jenis','$datet','$isi', '".date("Y-m-d")."', '$keico_username', '', 'Manual')");
				
			}
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
			echo $msg;
		} 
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
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempmemoranduma.php'</script>";
	}
	
	if($_GET["action"]=="edit"){
		$empitget = $_GET["empid"];
		$nomemoget = $_GET["nomemo"];
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempmemoranduma.php&action=edit&empid=$empitget&nomemo=$nomemoget'</script>";
	}else if($_GET["action"]=="delete"){		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["nomemo".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbempmemorandum` where `nomemo`='$id'");
					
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
				$id=$_POST["nomemo".$i];
				$empid=$_POST["empid".$i];
				$datem=$_POST["tgl".$i];
				$warndesc=$_POST["jenismemo".$i];
				$descr=$_POST["isi".$i];
				$update=date("Y-m-d");
				
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("update `tbempmemorandum` set `approved`='c' where `nomemo`='$id'");					
					
					if ($hasil){ 														
						$yes++;	
						$sqlcek = sql_query("select * from `tbempmistakea` where `empid`='$empid' and `letterno`='$id'");
						$cek = sql_fetch_array($sqlcek);
						
						if($cek > 0){
							$str="UPDATE `tbempmistakea` set `warndescr`='$warndesc', `datem`='$datem', `descr`='$descr', `updated`='$update'";
							$str.=", `username`='$keico_username', `weighting`='' WHERE `empid`='$empid' and `letterno`='$id'";
							sql_query($str);
						}else{
							$str="INSERT INTO `tbempmistakea` (`empid`, `warndescr`, `letterno`, `datem`, `descr`, `updated`, `username`,";
							$str.=" `weighting`) VALUES ('$empid', '$warndesc', '$id', '$datem', '$descr', '$update', '$keico_username', '')";	
							sql_query($str);
						}
						Log_User("Approve", $hal, $id);	
					}else{
						$no++;
					}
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
				$id=$_POST["nomemo".$i];
				$empid=$_POST["empid".$i];
				
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete * from `tbempmistakea` where `empid`='$empid' and `letterno`='$id'");
					
					if ($hasil){ 
						$yes++;	
						sql_query();					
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
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Employee -> Memorandum Employee</title>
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
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Memorandum Employee List</div>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbempmemorandum.php&action=change&descr=<?php echo $_GET["descr"]; ?>&spdate=<?php echo $_GET["spdate"]; ?>" enctype="multipart/form-data">
			<?php 
				if($_POST['download']){
					header("location:common/bin/memorandum_import_template.xls");
				}
				
				if ($arrmenuwrt[$fndmenu]=="c"){
				$comp= explode(",",$companyids);
				$i=1;
		
				if (!empty($companyids)){
					$company="`tbempinfa`.`companyid` LIKE '%$comp[$i]%'";
				}else{
					$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				}
				
				$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
				$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
				$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
				$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
				
				$FROM="`tbempmemorandum` INNER JOIN `tbempinfa` on `tbempmemorandum`.`empid` =`tbempinfa`.`empid`";		// Pendifinisian variable pencarian	
				$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
		
				if($_GET["spdate"] != "")
					$filterDate="AND `tbempmemorandum`.`tgl` = '" . $_GET["spdate"] . "'";	
				else
					$filterDate="";	
		
				if($_GET["descr"] != "")
					$filterValue="AND `tbempmemorandum`.`isi` = '" . $_GET["descr"] . "'";	
				else
					$filterValue="";	
		
				if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){		
					if($filterDate == "" && $filterValue == ""){	
						$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
						$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' 
								OR `tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE 
								'%$tfind%')";
					} else {
						$VALUE="{$filterDate} {$filterValue}";
						$WHERE.=substr($VALUE, 3, strlen($VALUE));
					}
				} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
					$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
					$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
					$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")))";	
					
					if($filterDate == "" && $filterValue == ""){
						$WHERE.=" AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
						$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' 
								OR `tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE 
								'%$tfind%')";
					} else {
						$WHERE.="{$filterDate} {$filterValue}";
					}
				} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){	
					$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
					$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
					$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")))";
					
					if($filterDate == "" && $filterValue == ""){
						$WHERE.=" AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
						$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' 
								OR `tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE 
								'%$tfind%') {$filterDate} {$filterValue}";
					} else {
						$WHERE.="{$filterDate} {$filterValue}";
					}
				}else{		
					$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos.")) ";
					
					if($filterDate == "" && $filterValue == ""){
						$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
						$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbempmemorandum`.`nomemo` LIKE '%$tfind%' OR 
								`tbempmemorandum`.`jenismemo` LIKE '%$tfind%' OR `tbempmemorandum`.`approved` LIKE '%$tfind%' 
								OR `tbempmemorandum`.`tgl` LIKE '%$tfind%' OR `tbempmemorandum`.`isi` LIKE '%$tfind%')";
					} else {
						$WHERE.="{$filterDate} {$filterValue}";
					}
				}
		
				if (strtolower($tfind)=="pending"){
					$WHERE.= " OR `tbempmemorandum`.`approved`=''";
				}elseif ((strtolower($tfind)=="accept")){
					$WHERE.= " OR `tbempmemorandum`.`approved`='c'";
				}elseif ((strtolower($tfind)=="reject")){
					$WHERE.= " OR `tbempmemorandum`.`approved`='u'";
				}elseif ((strtolower($tfind)=="")){
					$WHERE.= "";	
				}	
		
				if(!empty($WHERE)) $WHERE=" where  ".$WHERE;

				if(isset($_GET['Mainfill'])){
					$WHERE="WHERE `flag`='1'";
				}else{
					$WHERE=$WHERE;
				}
				
				if($order == "") $order="`tbempmemorandum`.`nomemo` ASC";
		
				$query="select `tbempmemorandum`.`nomemo`,`tbempmemorandum`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', 
						`tbempinfa`.`midname`, ' ' , `tbempinfa`.`lastname`) As `fullname`,  `tbempmemorandum`.`jenismemo`, 
						CASE WHEN MID(`tbempmemorandum`.`tgl`,6,2)='01' THEN CONCAT('Januari', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='02' THEN CONCAT('Febuari', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='03' THEN CONCAT('Maret', ' ' , LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='04' THEN CONCAT('April', ' ' , LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='05' THEN CONCAT('Mei', ' ', LEFT(`tbempmemorandum`.`tgl`,4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='06' THEN CONCAT('Juni', ' ', LEFT(`tbempmemorandum`.`tgl`,4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='07' THEN CONCAT('Juli', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='08' THEN CONCAT('Agustus', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='09' THEN CONCAT('September', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='10' THEN CONCAT('Oktober', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='11' THEN CONCAT('November', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						WHEN MID(`tbempmemorandum`.`tgl`,6,2)='12' THEN CONCAT('Desember', ' ', LEFT(`tbempmemorandum`.`tgl`, 4)) 
						END, CASE WHEN `tbempmemorandum`.`flag2`='SYSTEM' THEN `tbempmemorandum`.`date` ELSE ' - ' END, 
						`tbempmemorandum`.`isi`, `tbempmemorandum`.`flag2` FROM ".$FROM.$WHERE;
						
				// echo $query;
				
				$listview=new listview();
				$listview->query($query);
				$listview->keylist(array("empid"=>"empid", "nomemo"=>"nomemo","jenismemo"=>"jenismemo","tgl"=>"tgl","isi"=>"isi"));
				$listview->keyapproval("approved", "Accept, Reject");
		
				if(isset($_GET['Mainfill'])){
					$listview->actionlist(false, false, false, false, false);
				}else{
					$listview->actionlist(true, true, true);
				}
		
				$listview->sortlist($order . " " . $sort);
				$listview->captionlist("Memorandum Number, Emp. ID, full name, Memorandum Type, Month, Date List, Description, Created by");
				$listview->print_list();
			}
		?>
		<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Manual Input From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td width="30%" height="60" valign="center">
						<input type="submit" name="import" id="import" class="button_add" value="import" />
						<input type="submit" name="download" id="download" class="button_delete" value="Download Example Format" />
						<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
					</td>
					</tr>
			</table>
	</form>
</body>
</html>
<?php
function formatDate($value){
	$value=date("Y-m-d", PHPExcel_Shared_Date::ExcelToPHP($value));
	return $value;
}
?>