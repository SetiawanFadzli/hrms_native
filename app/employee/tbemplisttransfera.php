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
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php");
		exit;
	}
	
	
	//$arrtptransfer[1]="Transfer";
	$arrkategori[1]="All";
	$arrkategori[2]="Promotion";
	$arrkategori[3]="Demotion";
	//$kategori=((getMyCookies("selectfor")=="")?$arrkategori[1]:getMyCookies("selectfor"));	
	
	/*if (getMyCookies("pagetitle") != $valuemenu){			
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbemplisttransfera.php");
		exit;
	}*/
	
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
		
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php'</script>";
	}
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["empid"]);
		setMyCookies("notransfercookies", $_GET["notransfer"]);
		echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemptransfera.php&action=edit'</script>";
	}else if($_GET["action"]=="delete"){		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["notransfer".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbemptransfera` where `notransfer`='$id'");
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
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["notransfer".$i];
				if($_POST["chk".$i] == "on"){
				//1. update kedalam tabel transfera dan di ganti appronya jadi 'c'		
					//echo $id."</br>";			
					$sql = sql_query("select * from `tbemptransfera` where `notransfer` = '$id'");
					$ada = sql_fetch_array($sql);
					$type = $ada['type_transfer'];
					$deptid = $ada['new_deptid'];
					$divisi = $ada['new_divisionid'];
					$pos = $ada['new_positionid'];
					$empid = $ada['empid'];

					if(strtolower($type) == "mutasi"){						
						sql_query("update `tbempinfa` set `divisionid` = '".$divisi."', `deptid` = '".$deptid."', `positionid`= '".$pos."' where 
						`empid` = '".$empid."'");
					}

					$hasil=sql_query("update `tbemptransfera` set `approved`='c' where `notransfer`='$id'");
				//2. ambil dulu data nama2 divisi,dept,title yang baru di tabel transfer buat pindahin ke tabel tbempinfa dan tbempmutasiona
					$hasila=sql_query("select * from `tbemptransfera` where `notransfer`='$id'");
					$r=sql_fetch_array($hasila);
						if (!empty($r['notransfer'])){
							$empid=(!empty($r['empid']))?$r['empid']:"";
							$companyid=(!empty($r['new_companyid']))?$r['new_companyid']:"";
							$positionid=(!empty($r['new_positionid']))?$r['new_positionid']:"";
							$divisionid=(!empty($r['new_divisionid']))?$r['new_divisionid']:"";
							$deptid=(!empty($r['new_deptid']))?$r['new_deptid']:"";
							$titleid=(!empty($r['new_titleid']))?$r['new_titleid']:"";
							$supervisorid=(!empty($r['new_svp']))?$r['new_svp']:"";
							$placeid=(!empty($r['new_place']))?$r['new_place']:"";
							$jobdescid=(!empty($r['new_jobdesc']))?$r['new_jobdesc']:"";
							$reason=(!empty($r['reason']))?$r['reason']:"";
							$dttransfer=date("Y-m-d");
							$position=(!empty($r['old_positionid']))?$r['old_positionid']:"";
							
							//echo $empid."--".$companyid."--".$positionid."--".$divisionid."--".$deptid."--".$titleid."--".$supervisorid."--".$placeid."--".$jobdescid."--".$reason."</br>";
							
				//3.baru update kedalam tbempinfa diisi dengan data transfer yang baru karena diapprove
							$qry="update `tbempinfa` set companyid='$companyid',divisionid='$divisionid',deptid='$deptid',
							positionid='$positionid',titleid='$titleid',supervisor='$supervisorid',jobdesc='$jobdescid' where 
							empid='$empid'";
							sql_query($qry);
							
							checking_history($empid);
							
							sql_query("update `tbempinfa` set `companyid`='$companyid', `divisionid`='$divisionid', `deptid`='$deptid',
								`positionid`='$positionid', `titleid`='$titleid', `supervisor`='$supervisorid', `jobdesc`='$jobdescid' where 
								`empid`='$empid' AND `updated`='".date("Y-m-d")."'");
					
				//4. simpan kedalam tabel tbempmutasiona
							$str="SELECT * FROM `tbempmutationa` where empid='$empid' and notransfer='$id'";
							//echo $str."</br>";
							$mysql=sql_query($str);
							$cek=sql_fetch_array($mysql);
							if ($cek){
								//update
								$str="update `tbempmutationa` set provider='$companyid',oldpositionid='$position',
								newpositionid='$positionid',descr='$reason', updated='".date('Y-m-d')."',username='$keico_username'
								where empid='$empid' and notransfer='$id'";
								sql_query($str);
							}else{
								//add
								$str="INSERT INTO `tbempmutationa` (empid,provider,datec,oldpositionid,newpositionid,descr,
								updated,username,notransfer) values('$empid','$companyid','$dttransfer','$position','$positionid','$reason',
								'".date('Y-m-d')."','$keico_username','$id')";
								sql_query($str);					
							}//endif
						}					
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
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["notransfer".$i];
				if($_POST["chk".$i] == "on"){
					//1. ganti di tabel transfer ubah statusnya jadi reject					
					$hasil=sql_query("update `tbemptransfera` set `approved`='u' where `notransfer`='$id'");
					//2. hapus di tabel tbmutasiona
					$hasil=sql_query("delete from `tbempmutationa` where `notransfer`='$id'");
					//3. cari dulu data pindahan yang lama dan simpan kedalam variabel dan fungsinya untuk dikembaliin lagi ke tbempinfa karena direject ulang
					$hasil=sql_query("select * from `tbemptransfera` where `notransfer`='$id'");
					$r=sql_fetch_array($hasil);
					if (!empty($r['notransfer'])){
						$companyid=(!empty($r['old_companyid']))?$r['old_companyid']:"";
						$positionid=(!empty($r['old_positionid']))?$r['old_positionid']:"";
						$divisionid=(!empty($r['old_divisionid']))?$r['old_divisionid']:"";
						$deptid=(!empty($r['old_deptid']))?$r['old_deptid']:"";
						$titleid=(!empty($r['old_titleid']))?$r['old_titleid']:"";
						$supervisorid=(!empty($r['old_svp']))?$r['old_svp']:"";
						$empid=(!empty($r['empid']))?$r['empid']:"";
						$jobdescid=(!empty($r['old_jobdesc']))?$r['old_jobdesc']:"";
						
					//echo $empid."--".$companyid."--".$positionid."--".$divisionid."--".$deptid."--".$titleid."--".$supervisorid."--";

					//4.baru update kedalam tbempinfa diisi dengan data transfer yang lama karena direject
						$qry="update `tbempinfa` set companyid='$companyid',divisionid='$divisionid',deptid='$deptid',
						positionid='$positionid',titleid='$titleid',supervisor='$supervisorid',jobdesc='$jobdescid' where 
						empid='$empid'";
						sql_query($qry);
						//echo $qry;
					}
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
		$tfind="";
		$page=(intval($page) == 0)?1:$page;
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
<title>Employee -> Employee Transfer List</title>
<?php echo $grabber; ?>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
$(function() {
	$('#myTable').DataTable({
		initComplete: function () {
			// this.api().columns([0, 1, 9]).every( function () {
			this.api().columns().every( function () {
				var column = this;						
				var select = $('<select><option value=""></option></select>')
					.appendTo( $(column.footer()).empty() )
					.on( 'change', function () {
						var val = $.fn.dataTable.util.escapeRegex(
							$(this).val()
						);
 
						column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
					});
				
				column.data().unique().sort().each( function ( d, j ) {
					select.append( '<option value="'+d+'">'+d+'</option>' )
				} );
			} );
		}
	});
});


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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Transfer List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplisttransfera.php&action=change"><?php if ($arrmenuwrt[$fndmenu]=="c"){?>
	<table width="1200" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Transfer Number</strong>
							</th>
							<th width="50" height="50" align="center" style="<?php echo $border1;?>">
								<strong>Employee Id</Strong>
							</th>
							<th width="50" height="50" align="Center" style="<?php echo $border1;?>">
								<strong>Full Name</strong>
							</th>
							<th width="50" height="50" align="Center" style="<?php echo $border1;?>">
								<strong>Type</strong>
							</th>
							<th width="50" height="50" align="Center" style="<?php echo $border1;?>">
								<strong>New Company</strong>
							</th>
							<th width="50" height="50" align="Center" style="<?php echo $border1;?>">
								<strong>New Division</strong>
							</th>
							<th width="50" height="50" align="Center" style="<?php echo $border1;?>">
								<strong>New Department</strong>
							</th>
							<th width="50" height="50" align="center" style="<?php echo $border1;?>">
								<strong>New Position</strong>
							</th>
							<th width="50" height="50" align="center" style="<?php echo $border1;?>">
								<strong>Date</strong>
							</th>
							<th width="50" height="50" align="center" style="<?php echo $border1;?>">
								<strong>Approved</strong>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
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
							
							// Pendifinisian variable pencarian	
							$FROM="`tbemptransfera` INNER JOIN `tbempinfa` on `tbemptransfera`.`empid`
							=`tbempinfa`.`empid`";		
							$SQLNAME="CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`)";
							
							if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
								$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbemptransfera`.`notransfer` LIKE '%$tfind%' OR `tbemptransfera`.`type_transfer` LIKE '%$tfind%' OR `tbemptransfera`.`new_companyid` LIKE '%$tfind%')";
							} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
								$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
								$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
								$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
								$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbemptransfera`.`notransfer` LIKE '%$tfind%' OR `tbemptransfera`.`type_transfer` LIKE '%$tfind%' OR `tbemptransfera`.`new_companyid` LIKE '%$tfind%')";
							} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){	
								$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
								$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
								$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
								$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbemptransfera`.`notransfer` LIKE '%$tfind%' OR `tbemptransfera`.`type_transfer` LIKE '%$tfind%' OR `tbemptransfera`.`new_companyid` LIKE '%$tfind%')";
							}else{		
								$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
								$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%' OR `tbemptransfera`.`notransfer` LIKE '%$tfind%' OR `tbemptransfera`.`type_transfer` LIKE '%$tfind%' OR `tbemptransfera`.`new_companyid` LIKE '%$tfind%')";
							}
							
							
							if (strtolower($status)=="pending"){
								$approval.= " AND `tbemptransfera`.`approved`=''";
							}elseif ((strtolower($status)=="approval")){
								$approval.= " AND `tbemptransfera`.`approved`='c'";
							}elseif ((strtolower($status)=="rejected")){
								$approval.= " AND  `tbemptransfera`.`approved`='u'";
							}elseif ((strtolower($status)=="all")){
								$approval.= "";	
							}	
							
							//if(!empty($WHERE))$WHERE.=" AND ";
							
							//echo $kategori;
							if (strtolower($kategori)=="promotion"){		
								$WHERE.=" and `tbemptransfera`.`type_transfer`='Promotion'".$approval;
							}elseif ((strtolower($kategori)=="demotion")){
								$WHERE.=" and `tbemptransfera`.`type_transfer`='Demotion'".$approval;
							}elseif ((strtolower($kategori)=="all")){
								if (strtolower($status)=="pending"){
									$WHERE.= "and `tbemptransfera`.`approved`=''";
								}elseif ((strtolower($status)=="approval")){
									$WHERE.= "and `tbemptransfera`.`approved`='c'";
								}elseif ((strtolower($status)=="rejected")){
									$WHERE.= "and `tbemptransfera`.`approved`='u'";
								}	
							}
							
							if(!empty($WHERE)) $WHERE=" where  ".$WHERE;
							
							// akhir pendifinisian	
							$query="select `tbemptransfera`.`notransfer`,`tbemptransfera`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', "; 	
							$query.="`tbempinfa`.`lastname`) As `fullname`,  `tbemptransfera`.`type_transfer`, `tbemptransfera`.`new_companyid`, `tbemptransfera`.`new_divisionid`, ";
							$query.="`tbemptransfera`.`new_deptid`, `tbemptransfera`.`new_positionid`,  "; 
							$query.="`tbemptransfera`.`datet_transfer`, CASE WHEN `tbemptransfera`.`approved` = 'c' THEN 'Accept' WHEN `tbemptransfera`.`approved` = 'u' THEN 'Reject' ELSE 'Pending' END AS `approved`, `tbempinfa`.`firsttitle`, `tbempinfa`.`edutitle`";
							$query.=" from ".$FROM.$WHERE;
							
							$Q=sql_query($query);
					
							while($D=sql_fetch_array($Q)){
								$i++;
								
								if($D['empactive']=="Not Active"){
									$bgColor="Style='color:red;'";
								}else{
									$bgColor="";
								}
						?>
								<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
									<td style="<?php echo $padding.";".$border4;?>">
										
										<input type="checkbox" name="chk<?php echo $i;?>"/>
										
										<a href="?menu=tbempquit.php&action=edit&id=<?php echo $D['empid'];?>">
											<img src="image/edit.gif" width="20">
										</a>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['notransfer'];?>
									</td>
									<td width="50" align="center" style="<?php echo $border4;?>">
										<?php echo $D['empid'];?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['firsttitle'];
											if($D['firsttitle']<>""){
												echo ".";
											}
											echo $D['fullname'];//
											if($D['edutitle']<>""){
												echo ".";
											}
											echo $D['edutitle'];
										?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['type_transfer'];
										?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['new_companyid'];
										?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['new_divisionid'];
										?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php 
											echo $D['new_deptid'];
										?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php
											echo $D['new_positionid'];
										?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php echo $D['datet_transfer'];?>
									</td>
									<td width="150" align="LEFT" style="<?php echo $border1;?>">
										<?php echo $D['approved'];?>
									</td>
								</tr>
						<?php
							}
						?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>	
			</td>
		</tr>
	</table>			


<?php
	//echo $query;
	
	/*$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("empid"=>"empid", "notransfer"=>"notransfer"));
	$listview->keyapproval("approved", "accept, reject");
	$listview->actionlist(true, true, true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("Transfer Number,employee id, full name, type, new company, new division, new department, new position, date, approved");
	$listview->print_list();*/

}
?>
</form>
</body>
</html>