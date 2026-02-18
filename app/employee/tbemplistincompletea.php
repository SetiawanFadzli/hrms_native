<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbemplistincompletea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Master Personal";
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
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbempinfa.php");
		exit;
	}
	
	
	$arrcriteria[1]="attendance";
	$arrcriteria[2]="payroll";
	$criteria=((getMyCookies("selectfor")=="")?$arrcriteria[1]:getMyCookies("selectfor"));
	
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistincompletea.php");
		exit;
	}
	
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
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		if ($criteria=="attendance"){
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempinfa.php'</script>";
		}else{
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempsalarya.php'</script>";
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
	
	
		
	if ($_GET["action"] == "change"){
		$criteria=$_POST['criteria'];
		setMyCookies("selectfor",$criteria);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Personal List</title>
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
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Incomplete Data Employee List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistincompletea.php&action=change">
	<div class="quest">For &nbsp;&nbsp; : &nbsp;
		<span style="padding:0">
			<select name="criteria" id="criteria" onChange="myFRM.submit();">
				<?php 
					for ($i=1;$i<=2;$i++){
						$ya=(strtolower($arrcriteria[$i])== strtolower($criteria))?"selected":"";
							echo "<option value=\"$arrcriteria[$i]\" $ya> $arrcriteria[$i]</option>";	
					}
				?>
			</select>
		</span>
	</div>
	<br />
	<table width="1200" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>EMPID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Full Name</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Department</strong>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$comp= explode(",",$companyids);
							$i=1;
		
							if (!empty($companyids)){
								$company="`tbempinfa`.`companyid` = '$companyids'";
							}else{
								$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
							}
		
							$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
							$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
							$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
							$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
							// Pendifinisian variable pencarian	
							$FROM="`tbempinfa`";	
		
							$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
							
							if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
								$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
							} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
								$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
								$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
								$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
								$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
							} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){	
								$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
								$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
								$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
								$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
							}else{		
								$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
								$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
								$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
							}
							
							if(!empty($WHERE))$WHERE.=" AND ";
							if (strtolower($criteria)=="attendance"){
								$WHERE.=" ((`tbempinfa`.`userid`='' or `tbempinfa`.`userid` is null) or (`tbempinfa`.`companyid`='' or `tbempinfa`.`companyid` 
								is null) or (`tbempinfa`.`divisionid`='' or `tbempinfa`.`divisionid` is null) or (`tbempinfa`.`deptid`='' or 
								`tbempinfa`.`deptid` is null) or (`tbempinfa`.`positionid`='' or `tbempinfa`.`positionid` is null) or (`tbempinfa`.
								`titleid`='' or `tbempinfa`.`titleid` is 	null) or (`tbempinfa`.`hiredate`='' or `tbempinfa`.`hiredate` is null)  or 
								(`tbempinfa`.`shiftid`='' or `tbempinfa`.`shiftid` is null))";
							}elseif ((strtolower($criteria)=="payroll")){
								$WHERE.="((`tbempinfa`.`empcatid`='' or 
								`tbempinfa`.`empcatid` is null) or (`tbempinfa`.`paygrpid`='' or `tbempinfa`.`paygrpid` is null) or (`tbempinfa`.
								`ovrautoid`='' or `tbempinfa`.`ovrautoid` is null) or 
								(`tbempinfa`.`taxmethodid`='' or `tbempinfa`.`taxmethodid` is null)) ";
							}
		
							if(empty($order)){
								$order="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
								$sort="ASC";
							}
		
							$query="select `empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) ";
							$query.="As `fullname`, `positionid`, CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `divisionid` END AS `division`,CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `deptid` END AS `dept`, `companyid`, `firsttitle`,`edutitle` from ".$FROM." where ".$WHERE;
							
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
									
									<a href="?menu=tbemplistincompletea.php&action=edit&id=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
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
										list($poid,$poname)=explode(",",$D['positionid']);
										echo $poname;
									?>
								</td>
								<td width="150" align="LEFT" style="<?php echo $border1;?>">
									<?php
										list($divid,$divname)=explode(",",$D['division']);
										echo $divname;
									?>
								</td>
								<td width="150" align="LEFT" style="<?php echo $border1;?>">
									<?php
										list($dpid,$dpname)=explode(",",$D['dept']);
										echo $dpname;
									?>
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








<!--<div class="quest">For &nbsp;&nbsp; : &nbsp;<span style="padding:0">
	<select name="criteria" id="criteria" onChange="myFRM.submit();">
    <?php 
		for ($i=1;$i<=2;$i++){
			$ya=(strtolower($arrcriteria[$i])== strtolower($criteria))?"selected":"";
				echo "<option value=\"$arrcriteria[$i]\" $ya> $arrcriteria[$i]</option>";	
		}
				
	?>
    </select>
</span></div><br />-->
<?php
  	
	//echo $query;
	//convert_query($query);
	/*$listview=new listview();
	$listview->query($query);
	$listview->keylist("empid");
	$listview->actionlist(false, true, false);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("employee id, full name, position, division, department, company");
	$listview->print_list();*/
?>
</form>
</body>
</html>