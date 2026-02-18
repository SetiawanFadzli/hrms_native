<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu=$menu;
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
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
		$empid=getMyCookies("keico_empid");
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbemplogcontainera.php&empid={$empid}");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] . "?menu=tbemplistloga.php");
		exit;
	}
	
	setMyCookies("pagetitle", $valuemenu);
	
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbemplogcontainera.php'</script>";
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
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Log Employee</title>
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
$(document).ready( function () {
			
			$( "#datepicker" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#datepicker2" ).datepicker({ 
				changeYear:true,                        
				changeMonth:true,
				dateFormat: 'yy-mm-dd'
			});
			$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			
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
		} );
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Log Data List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>?menu=tbemplistloga.php&page=1">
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
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Full name</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Position</strong>
							</th>
							<th width="150" align="center" style="<?php echo $border1;?>">
								<strong>Division</strong>
							</th>
							<th width="100" align="center" style="<?php echo $border2;?>">
								<strong>Department</strong>
							</th>
							
							
						</tr>
					</thead>
					<tbody>
						<?php	
							$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);	
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);	
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);	
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);	
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");//

	// Pendifinisian variable pencarian 
	$FROM="`tbempinfa`";//
	
	$SQLNAME="RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`))";
	
	if ($viewallemployee=="c" && (strtolower($keico_username) == "admin")){
		// echo "Masuk 1";
	  	$WHERE="(`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){		
		// echo "Masuk 2";
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR `".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){
		// echo "Masuk 3";
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
	}else{
		// echo "Masuk 4"; 
		$WHERE="(((".$company."))) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`companyid` LIKE '%$tfind%')";
	}//
	
	if(empty($order)){
		$order="`tbempinfa`.`firstname`";
		$sort="ASC";
	}else{		
		switch ($order){		
			case "fullname":
				$order="`tbempinfa`.`firstname`";
				$sort=$sort;
				break;
				
			case "empid" :
				$order="`tbempinfa`.`empid`";
				$sort=$sort;
				break;
				
			case "positionid" :
				$order="`tbempinfa`.`positionid`";
				$sort=$sort;
				break;

			case "division" :
				$order="`tbempinfa`.`divisionid`";
				$sort=$sort;
				break;
				
			case "dept" :
				$order="`tbempinfa`.`deptid`";
				$sort=$sort;
				break;
				
			case "companyid":
				$order="`tbempinfa`.`companyid`";
				$sort=$sort;
				break;			
		}
	}

	$WHERE.=" and `empstsid` <>'3,Not Active'";

  	$query="select `empid`, RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			As `fullname`, `positionid`, CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `divisionid` END AS 
			`division`,CASE WHEN `tbempinfa`.`positionid` = 'CEO,Director' THEN '--All Branch--' ELSE `deptid` END AS `dept`,  `companyid` , `firsttitle`,`edutitle` 
			from ".$FROM." where ".$WHERE." ORDER By `tbempinfa`.`firstname` ASC";
						
						
						$Q=sql_query($query);
						$i=0;
						
						while($D=sql_fetch_array($Q)){
							$i++;
							
							if($D['empactive']=="Not Active"){
								$bgColor="Style='color:red;'";
							}else{
								$bgColor="";
							}
							
						//echo $query;
						
						/*$listview=new listview();
						$listview->query($query);
						$listview->keylist("empid");
						$listview->actionlist(true, true, true);
						$listview->sortlist($order . " " . $sort);
						$listview->captionlist("userid,nik, full name,division, department,position,Category,status,active");
						$listview->print_list();*/
						?>
							<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									
									<a href="?menu=tbemplistloga.php&action=edit&id=<?php echo $D['empid'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td width="50" align="center" style="<?php echo $border4;?>">
									<?php echo $D['empid'];?>
								</td>
								<td width="150" align="LEFT" style="<?php echo $border1;?>">
									<?php
										/*echo $D['firsttitle'];
										if($D['firsttitle']<>""){
											echo ".";
										}*/
										echo $D['fullname'];//
										/*if($D['edutitle']<>""){
											echo ".";
										}
										echo $D['edutitle'];*/
									?>
								</td>
								<td width="150" align="left" style="<?php echo $border1;?>">
									<?php
										list($posid,$posname)=explode(",",$D['positionid']);
										echo $posname;
									?>
								</td>
								<td width="150" align="left" style="<?php echo $border1;?>">
									<?php
										list($divid,$divname)=explode(",",$D['division']);
										echo $divname;
									?>
								</td>
								<td width="100" align="left" style="<?php echo $border2;?>">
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
</form>
</body>
</html>