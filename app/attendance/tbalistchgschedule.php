<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbalistchgschedule.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Change Schedule";
	
	$fstatus=$_GET['ntf'];
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if ((getMyCookies("pagetitle") != $valuemenu) and ($fstatus=='') ){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbalistchgschedule.php");
		exit;
	}

	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
		$companyid=getMyCookies("companyid");
		$divisionid=getMyCookies("divisionid");
		$deptid=getMyCookies("deptid");
		$subdeptid=getMyCookies("subdeptid");
		$datepicker=getMyCookies("datepicker");
		$tfind=getMyCookies("tfindtas");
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
		
		header("location:tbachangeschedule.php");
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval($_POST["num"]);$i++){
				$id=$_POST["empid".$i];
				$tgl=$_POST['tanggal'.$i];
				$old=$_POST['old'.$i];
				
				if($_POST["chk".$i] == "on"){
					$mysql=sql_query("select * from `tbempchangesch` where `empid`='$id'");
					$r=sql_fetch_array($mysql);
					$query_del="delete from `tbempchangesch` where `empid`='$id' and `startdate`='$tgl'";	
					//echo $query_del;exit;				
					$hasil=sql_query($query_del);
					if ($hasil){ 
						//sql_query("update `tbempinfa` set `groupid`='$old' where `empid`='$id'");
						$yes++;						
						Log_User("Delete", $hal, $id." || ".$tgl);	
						list($year, $month, $day)=explode("-", $r["startdate"]);
						update_history_sum_daily($r["empid"], $year, $r["startdate"]);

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
		clearCOOKIES();
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$subdeptid=$_POST['subdeptid'];
		$datepicker=$_POST['datepicker'];
		setMyCookies("datepicker", $_POST["datepicker"]);
		setMyCookies("divisionid", $_POST["divisionid"]);
		setMyCookies("companyid", $_POST["companyid"]);
		setMyCookies("deptid", $_POST["deptid"]);
		setMyCookies("subdeptid", $_POST["subdeptid"]);
	}
	function clearCOOKIES(){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("datepicker");
		clearMyCookies("companyid");
		clearMyCookies("divisionid");
		clearMyCookies("deptid");
		clearMyCookies("subdeptid");
	}
	//if(empty($datepicker)){$datepicker=date("Y-m-d");}
	if(empty($companyid))$companyid=$companyids;
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Attendance -> Change Schedule</title>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>

<link href="style/style.css" type="text/css" media="screen" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<link type="text/css" rel="stylesheet" href="style/table.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		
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

function checkall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = true;
	}
}

function uncheckall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = false;
	}
}

function cekSelected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for delete..");
	}else{
		if(confirm("Are your sure for delete selected records..?!")){
			document.forms["myFRM"].action='tbalistchgschedule.php?action=delete'; 
			document.forms["myFRM"].submit();
		}
	}
}

function Approved(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for approved..");
	}else{
		if(confirm("Are your sure for approved selected records..?!")){
			document.forms["myFRM"].action='tbalistchgschedule.php?action=approved'; 
			document.forms["myFRM"].submit();
		}
	}
}

function Rejected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for Rejected..");
	}else{
		if(confirm("Are your sure for rejected selected records..?!")){
			document.forms["myFRM"].action='tbalistchgschedule.php?action=rejected'; 
			document.forms["myFRM"].submit();
		}
	}
}

function Pending(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for Pending..");
	}else{
		if(confirm("Are your sure for pending selected records..?!")){
			document.forms["myFRM"].action='tbalistchgschedule.php?action=pending'; 
			document.forms["myFRM"].submit();
		}
	}
}

</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Change Schedule</span></p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="tbalistchgschedule.php?action=change&page=1">
<?php if(strtolower($keico_username) != "everyone"){ ?>
<table width="100%" border="0" cellspacing="2" cellpadding="2">
<tr>
<td align="left" style="padding:0"><strong>Company</strong></td>
<td align="left"><?php echo $companyid;?><input type="hidden" name="companyid" id="companyid" value="<?php echo $companyid;?>"></td>
<td align="left"><strong>Division</strong></td>
<td align="left"><select name="divisionid" id="divisionid" onChange="myFRM.submit();">
<option value="">*</option>
<?php
	$div_query="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
	$Rquery=sql_query($div_query);
	while($data=sql_fetch_array($Rquery)){ 
		$divs=$data['divisionid'].','.$data['divisionname'];
		$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
		echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
	} 
?>
</select>
</td>
</tr>
<tr>
<td align="left" style="padding:0"><strong>Department</strong></td>
<td align="left"><select name="deptid" id="deptid" onChange="myFRM.submit();">
<option value="">*</option>
<?php
$dept_query="select * from `tbtdepta` where `branchfrid`='$divisionid' and companyid='$companyid' ";

$proses_dept=sql_query($dept_query);
while($ada_dept=sql_fetch_array($proses_dept)){
	$depta=$ada_dept['deptid'].",".$ada_dept['deptname'];
	$ya=($depta==$deptid)?"selected":"";
	echo "<option value=\"$depta\" $ya>$ada_dept[deptname]</option>";
}
?>
</select></td>
<td align="left"><strong>Date</strong></td>
<td align="left"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onChange="myFRM.submit();">
          <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'>
</td>
</tr>

  <tr>
    <td align="right" style="padding:0" colspan="4"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<?php } ?>
<div class="quest"><?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<a href="javascript:void();" onClick="clickIMG('tbalistchgschedule.php?action=add');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Change Schedule" title="Add Change Schedule">&nbsp;&nbsp;ADD CHANGE SCHEDULE</a><br />
<br /><?php }?>
<div class="table">
<table width="100%" border="0" cellpadding="1" cellspacing="1">
  <tr bgcolor="#F9F9F9">
    <td height="25"  align="center" style="font-size:9px" ><strong>Setting</strong></td>
    <td  height="25" align="center" style="font-size:9px"><div onClick="window.location='tbalistchgschedule.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Employee ID</strong>
	<?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    <td align="center" style="font-size:9px"><div onClick="window.location='tbalistchgschedule.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Full Name</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td  align="center" style="font-size:9px"><div onClick="window.location='tbalistchgschedule.php?order=date'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Date</strong>
      <?php 
		if($order=="date") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td  align="center" style="font-size:9px"><div onClick="window.location='tbalistchgschedule.php?order=old'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>Old Schedule</strong>
      <?php 
		if($order=="old") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td  align="center" style="font-size:9px"><div onClick="window.location='tbalistchgschedule.php?order=new'" onMouseOver="this.style.cursor='pointer';this.style.color='#FFFF33'" onMouseOut="this.style.color='#FFF'"><strong>New Schedule</strong>
      <?php 
		if($order=="new") {
			$show="<span style='position:absolute'>&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    </tr>
  <?php
  
	$Rlimit=50;
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	$SQL_PARAMETER_WHERE="";
    if(!empty($deptid)){
		if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and ";
		$SQL_PARAMETER_WHERE.=" `tbempinfa`.`deptid`='$deptid'";
	}
	
	
	if(!empty($companyid)){
		if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and "; 
		$SQL_PARAMETER_WHERE.=" `tbempinfa`.`companyid`='$companyid'";
	}
	if(!empty($divisionid)){
		if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and "; 
		$SQL_PARAMETER_WHERE.=" `tbempinfa`.`divisionid`='$divisionid'";
	}
	if(!empty($subdeptid)){
		if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and "; 
		$SQL_PARAMETER_WHERE.=" `tbempinfa`.`subdeptid`='$subdeptid'";
	}
	
	
	if(!empty($datepicker)){
		if(!empty($SQL_PARAMETER_WHERE)) $SQL_PARAMETER_WHERE.=" and "; 
		$SQL_PARAMETER_WHERE.=" `tbempchangesch`.`startdate`='$datepicker'";
	}
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempchangesch` INNER JOIN `tbempinfa` ON `tbempchangesch`.`empid` = `tbempinfa`.`empid`";
	if(strtolower($keico_username) == "everyone"){
		$WHERE="((`tbempinfa`.`supervisor`='".getMyCookies("keico_empid")."') or (`tbempchangesch`.`empid` like '".getMyCookies("keico_empid")."'))";
	}else{
		$WHERE="( `tbempinfa`.`firstname` like '%$tfind%' or `tbempinfa`.`midname` like ";
		$WHERE.="'%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%' or `tbempchangesch`.`startdate` like '%$tfind%' or ";
		$WHERE.="`tbempchangesch`.`old_schedule` like '%$tfind%' or `tbempchangesch`.`new_schedule` like '%$tfind%'  ";
		$WHERE.=" or `tbempchangesch`.`empid` like '%$tfind%')";
	}
	
	
	if (strtolower(getMyCookies("keico_username"))<>"everyone")	$WHERE.=" AND(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") )) ";
	if($order=="id") $ORDER="`tbempchangesch`.`startdate` DESC, `tbempchangesch`.`empid`";
	if($order=="name") $ORDER="`tbempchangesch`.`startdate` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbempchangesch`.`startdate`";
	if($order=="old") $ORDER="`tbempchangesch`.`startdate` DESC, `tbempchangesch`.`old_schedule`";
	if($order=="new") $ORDER="`tbempchangesch`.`startdate` DESC, `tbempchangesch`.`new_schedule`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbempchangesch`.`startdate` DESC";
	}
	// akhir pendifinisian
	if(!empty($SQL_PARAMETER_WHERE))$WHERE.=" and ";
	$WHERE.=" ".$SQL_PARAMETER_WHERE;
	
  	$query="select `tbempchangesch`.*, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname` from ".$FROM." where ".$WHERE.$ORDER;
	
	//echo $query;
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; 

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
			
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			
			
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td width="75" height="30" align="center" style="padding:0; text-align:center;"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
    <td height="30" style="padding:0">&nbsp;<input name="empid<?php echo $n;?>" type="hidden" id="empid<?php echo $n;?>" readonly value="<?php echo $r['empid'];?>" style="background:#FFF; font-size:9px; width:100%;"><?php echo $r['empid'];?></td>
    <td style="padding:0">&nbsp;<input name="name" type="hidden" id="name" readonly value="<?php echo $name;?>" style="background:#FFF; font-size:9px; width:100%"><?php echo $name;?></td>
    <input name="tanggal<?php echo $n;?>" type="hidden" id="tanggal<?php echo $n;?>" readonly value="<?php echo $r['startdate'];?>" style="background:#FFF; font-size:9px; width:100%;">
    <td style="padding:0">&nbsp;<?php echo date("d F Y", strtotime($r['startdate']));?></td>
    <td style="padding:0">&nbsp;<input name="old<?php echo $n;?>" type="hidden" id="old<?php echo $n;?>" readonly value="<?php echo $r['old_schedule'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"><?php echo $r['old_schedule'];?></td>
    <td style="padding:0">&nbsp;<input name="new" type="hidden" id="new" readonly value="<?php echo $r['new_schedule'];?>" style="background:#FFF;font-size:9px; width:100%; text-align:center;"><?php echo $r['new_schedule'];?></td>
    </tr>
  <?php
		}
	}
  ?>
</table></div><input name="num" id="num" type="hidden" value="<?php echo $n;?>">

<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
<br /><br /><?php if ($arrmenudel[$fndmenu]=="c" ){ ?>
<a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="20" align="left" alt="Delete Change Schedule" title="Delete Change Schedule">&nbsp;&nbsp;DELETE CHANGE SCHEDULE</a><?php }?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;


&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
<?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>