<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbemplistpersa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Master Personal";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:tbemppersinfa.php");
		exit;
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbemplistpersa.php");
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
		
		echo "<script language='javascript'>window.location='tbemppersinfa.php'</script>";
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
<title>Employee -> Employee Personal List</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Personal Information</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="tbemplistpersa.php?page=1">
<table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<br /><br />
<table width="900" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td width="81" height="25" align="center" style="font-size:9px; padding:0"><strong>Setting</strong></td>
    <td width="95" height="25" align="center" style="font-size:9px"><div onClick="window.location='tbemplistpersa.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Employee ID</strong>
	<?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    <td width="262" align="center" style="font-size:9px"><div onClick="window.location='tbemplistpersa.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="150" align="center" style="font-size:9px"><div onClick="window.location='tbemplistpersa.php?order=birthday'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Birthday</strong>
	<?php 
		if($order=="birthday") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="127" align="center" style="font-size:9px"><div onClick="window.location='tbemplistpersa.php?order=notelp'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>No. Telp</strong>
	<?php 
		if($order=="notelp") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="133" align="center" style="font-size:9px"><div onClick="window.location='tbemplistpersa.php?order=nohp'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>No. HP</strong>
	<?php 
		if($order=="nohp") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    </tr>
  <?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	/*$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		 $viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				if ($icompany > 1) {$company=$company." OR ";}
				$company=$company." `tbempinfa`.`companyid` LIKE '%".$data['sectionname']."%'";
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				if ($idivision > 1) {$division=$division." OR ";}
				$division=$division." `tbempinfa`.`divisionid` LIKE '%".$data['sectionname']."%'";
			} else if ($data['sectionstatus']=="dept") {
				$idept++; 
				if ($idept > 1) {$dept=$dept." OR ";}
				$dept=$dept." `tbempinfa`.`deptid` LIKE '%".$data['sectionname']."%'";
			} else if ($data['sectionstatus']=="title") {
				$ititle++; 
				if ($ititle > 1) {$title=$title." OR ";}
				$title=$title." `tbempinfa`.`titleid` LIKE '%".$data['sectionname']."%'";
			} 
		}
	}
	
	$arrPos=array(1=>"001,Director", "002,General Manager", "002,Manager Representatif", "003,Manager", 
				  "004,Head Department", "005,Supervisor", "006,Staff");
	for($i=1;$i<=9;$i++){
		if ($i > 1) {$pos=$pos." OR ";}
		$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
	}*/
	
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	
	// Pendifinisian variable pencarian	
	$FROM="`tbempinfa` LEFT JOIN `tbemppersinfa` ON `tbempinfa`.`empid`=`tbemppersinfa`.`empid`";	
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	
	if ($viewallemployee=="c" && strtolower($keico_username) == "admin" ){
	  	$WHERE=$SQLNAME." LIKE '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR `tbemppersinfa`.`hometelp` LIKE ";
		$WHERE.="'%$tfind%' OR `tbemppersinfa`.`homehp` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%'";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.=$SQLNAME." LIKE '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR `tbemppersinfa`.`hometelp` LIKE ";
		$WHERE.="'%$tfind%' OR `tbemppersinfa`.`homehp` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	} else if (($viewnotcomplete=="c") && ($viewallemployee=="c")){		
		$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid`='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$tfind%' OR ".$SQLNAME." LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$tfind%' OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}else{
	  	$WHERE="(((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";
		$WHERE.="AND (".$SQLNAME." LIKE '%$tfind%' OR `tbempinfa`.`empid` LIKE '%$tfind%' OR `tbemppersinfa`.`hometelp` LIKE ";
		$WHERE.="'%$tfind%' OR `tbemppersinfa`.`homehp` LIKE '%$tfind%' OR `tbempinfa`.`divisionid` LIKE ";
		$WHERE.="'%$tfind%' OR `tbempinfa`.`deptid` LIKE '%$tfind%' OR `tbempinfa`.`titleid` LIKE '%$tfind%' ";
		$WHERE.="OR `tbempinfa`.`positionid` LIKE '%$tfind%')";
	}
	
	if($order=="id") $ORDER="`tbempinfa`.`empid`";
	if($order=="name") $ORDER="`fullname`";
	if($order=="birthday") $ORDER="`tbemppersinfa`.`birthday`";
	if($order=="notelp") $ORDER="`tbemppersinfa`.`hometelp`";
	if($order=="nohp") $ORDER="`tbemppersinfa`.`homehp`";
	
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `empid` ASC";
	}
	// akhir pendifinisian
	
  	$query="select `tbempinfa`.`empid`, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname`, ";
	$query.="`tbemppersinfa`.`birthday`, `tbemppersinfa`.`hometelp`, `tbemppersinfa`.`homehp`, CONCAT(`tbempinfa`.`firstname`, ";
	$query.="' ', `tbempinfa`.`midname`,' ', `tbempinfa`.`lastname`) As `fullname`,`tbempinfa`.`empstsid` from ".$FROM." where ".$WHERE.$ORDER;
	//echo $query;
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; $modcolor=$inccolor%2;

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
			
			if ($r['empstsid']=='3,Not Active'){
				$warna="font-size:12px;color:#F00;";
			}else{
				$warna="font-size:11px;color:#000;";
			}
			
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			
			$date=date("d F Y", strtotime($r['birthday']));
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td height="30" align="center" style="padding:0">
  <?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbemplistpersa.php?action=edit&id=<?php echo $r['empid'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Employee" title="Edit Employee"></a><?php }?></td>
    <td height="30" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly="readonly" value="<?php echo $r['empid'];?>" style="background:#FFF; <?php echo $warna;?> width:100%"></td>
    <td style="padding:0"><input name="name<?php echo $n;?>" type="text" id="name<?php echo $n;?>" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF; <?php echo $warna;?> width:100%"></td>
    <td style="padding:0"><input name="birthday<?php echo $n;?>" type="text" id="birthday<?php echo $n;?>" size="28" readonly="readonly" value="<?php echo $date;?>" style="background:#FFF;<?php echo $warna;?> width:100%"></td>
    <td style="padding:0"><input name="notelp<?php echo $n;?>" type="text" id="notelp<?php echo $n;?>" readonly="readonly" value="<?php echo $r['hometelp'];?>" style="background:#FFF; <?php echo $warna;?> width:100%"></td>
    <td style="padding:0"><input name="nohp<?php echo $n;?>" type="text" id="nohp<?php echo $n;?>" readonly="readonly" value="<?php echo $r['homehp'];?>" style="background:#FFF;<?php echo $warna;?> width:100%"></td>
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
<br />
</div>
<?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>