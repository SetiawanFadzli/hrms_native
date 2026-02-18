<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbpaymissionallwnca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Payroll Mission Allowance";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_GET['action']=='selectuser'){
  		$empid = $_GET['empid'];
	}else if ($_GET['action']=='select'){
	  	$empid = $_GET['empid'];
	  	$datepicker=$_GET['datefr'];
	  	$projectid=$_GET['projectid'];
	  	$sqlquery="SELECT * FROM `hr_pay`.`tbpaymissionallwnca` WHERE `empid`='$empid' AND `datefr`='$datepicker' and `projectid`='$projectid'";
	  	$Rquery=@mysql_query($sqlquery);
	  	while($data=@mysql_fetch_array($Rquery)){
			$projectid=$data['projectid'];
			$location=$data['location'];
			$pmanager=$data['project_manager'];
			$descr=$data['descr'];
			$datepicker2=$data['datetl'];
			$amount=number_format(floatval(decrypt($data['amount_mission'])), 0 , ".", ",");
	  	}
	}else{
	  	$empid=$_POST['empid'];
	  	$name=$_POST['name'];
	  	$projectid=$_POST['projectid'];
	  	$location=$_POST['location'];
	  	$datepicker=$_POST['datepicker'];
	  	$datepicker2=$_POST['datepicker2'];
	  	$pmanager=$_POST['pmanager'];
	  	$descr=$_POST['descr'];
	  	$amount=$_POST['amount'];
	}
	
	$from_date=(empty($from_date))?date("d"):$from_date;
	$from_month=(empty($from_month))?date("m"):$from_month;
	$from_years=(empty($from_years))?date("Y"):$from_years;
	$to_date=(empty($to_date))?date("d"):$to_date;
	$to_month=(empty($to_month))?date("m"):$to_month;
	$to_years=(empty($to_years))?date("Y"):$to_years;
	
	$query="select * from `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.`empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	if($r){
	  	$name=$r['firstname'];
	  	$name.=(empty($r['midname']))?"":" ".$r['midname'];
	  	$name.=(empty($r['lastname']))?"":" ".$r['lastname'];
	}
	
	if ($_POST['clear']=="clear"){clear();}
	else if ($_POST['save']=="save") {save();}
	else if ($_POST['delete']=="delete") {
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if(strtolower($keico_username)=="admin"){$authorized=1;}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	
	function save() {
		global $msg;global $empid;global $name;global $projectid;global $location;global $datepicker;global $datepicker2;
	  	global $pmanager;global $descr;global $amount;global $keico_username;global $now;global $hal;
		
		$a="";
		$as=explode(",", $amount);
		for($i=0;$i<count($as);$i++){
			$a.=$as[$i];
		}
		$amount=encrypt($a);
		
		$sqlquery="SELECT * FROM `hr_pay`.`tbpaymissionallwnca` WHERE empid='$empid' AND `projectid`='$projectid' and `datefr`='$datepicker'";
		$Rquery=@mysql_query($sqlquery);
		$Rfetch=@mysql_fetch_array($Rquery);
	  
		 if ($Rfetch)
		{ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if(strtolower($keico_username)=="admin"){$authorized=1;}
			
			if ($authorized==1){
				$sqlquery="UPDATE `hr_pay`.`tbpaymissionallwnca` SET updated='$now', username='$keico_username',  ";
				$sqlquery.="empid = '$empid', projectid='$projectid', amount_mission='$amount', location='$location'";
				$sqlquery.=", datefr='$datepicker', datetl='$datepicker2', project_manager='$pmanager', descr='$descr' ";
				$sqlquery.="WHERE empid='$empid' AND `projectid`='$projectid' AND `datefr`='$datepicker'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if(strtolower($keico_username)=="admin"){$authorized=1;}
		
			if ($authorized==1){
				$sqlquery="INSERT INTO `hr_pay`.`tbpaymissionallwnca` (`empid`, `projectid`, `location`, `datefr`, `datetl`, ";
				$sqlquery.="`project_manager`,`descr`, `amount_mission`, `username`, `updated`) VALUES  ";
				$sqlquery.="('$empid', '$projectid', '$location', '$datepicker', '$datepicker2', '$pmanager', '$descr', '$amount', ";
				$sqlquery.="'$keico_username', '$now')"; 
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}
	  
	  	$amount=number_format(floatval($a), 0, ".", ",");
		$hasil=@mysql_query($sqlquery); 
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$name);
				}
				$msg="Save process success";
			}
		}else{
			if(empty($msg)){$msg="Save process fail";}
		}
	}

	function delete(){
		global $msg;
		global $empid;
	  	global $projectid;
	  	global $datepicker;
		global $keico_username;
		global $now;
		global $hal;
	  
		$sqlquery="DELETE FROM `hr_pay`.`tbpaymissionallwnca` WHERE `empid` = '$empid' ";
		$sqlquery.="AND `projectid`='$projectid' and `datefr`='$datepicker'"; 
	  
		$hasil=@mysql_query($sqlquery);    
	  
		if ($hasil){ Log_User("Delete", $hal, $empid." | ".$name);$msg="Delete process success";clear();}else{$msg="Delete process fail";}  
	}

	function clear(){
		global $msg;
		global $empid;
	  	global $name;
	  	global $projectid;
	  	global $location;
	  	global $pmanager;
	  	global $descr;
	  	global $amount;
	
		$msg=""; $empid=""; $name=""; $projectid=""; $location=""; $datepicker=""; $datepicker2=""; 
		$pmanager=""; $descr=""; $amount="";
	}
  
  	if(empty($empid)){$name="";}
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 1, date("Y")));}
?>
<html>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll - Mission Allowance</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else if(parseInt(varEvent)==2){
			IDBG.style.background="#C4FFC4";
		}else if (parseInt(varEvent)==3){
			IDBG.style.background="#FFFFE1";
		}else if (parseInt(varEvent)==4){
			IDBG.style.background="#F0FBFF";
		}else if (parseInt(varEvent)==5){
			IDBG.style.background="#F7F0FF";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function validData(){
		var a=document.getElementById('empid').value;
		var b=document.getElementById('projectid').value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2");
	}
</script>
<head>
</head>

<body>
<p><span class="organization">Payroll -&gt; Mission Allowance</span></p>
<form name="frmMission" action="tbpaymissionallwnca.php" method="post">
<table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="131"><strong>Employee ID</strong></td>
    <td width="698"><input name="empid" type="text" id="empid" readonly="readonly" value="<?php echo $empid;?>" style="background:#FFF">
      <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=tbpaymissionallwnca.php'"/>
      <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
  </tr>
  <tr>
    <td><strong>Name</strong></td>
    <td><input name="name" type="text" id="name" size="35" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF"></td>
  </tr>
  <tr>
    <td><strong>Project ID</strong></td>
    <td><select name="projectid" id="projectid">
      <option value=""></option>
      <?php 
		$query="select * from `hr_atts`.`tbtprocntrcta`";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$projct=$r['projectid'];
			$ya=($projct==$projectid)?"selected":"";
			echo "<option value='$projct' $ya> $projct</option>";
		}
	?>
    </select>
    <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
  </tr>
  <tr>
    <td valign="top"><strong>Location</strong></td>
    <td><textarea name="location" cols="25" rows="3" id="location" onKeyPress="return NotCharSpecial(event)"><?php echo $location;?></textarea></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Date</th>
    <td height="22"><input name="datepicker" type="text" id="datepicker" onFocus="this.select();" value="<?php echo $datepicker;?>" size="12" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;
      <input name="datepicker2" type="text" id="datepicker2" onFocus="this.select();" value="<?php echo $datepicker2;?>" size="12" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" style="position:absolute"></td>
  
  <tr>
    <td><strong>Project Manager</strong></td>
    <td><input name="pmanager" type="text" id="pmanager" size="25" value="<?php echo $pmanager;?>" onKeyPress="return NotCharSpecial(event)"></td>
  </tr>
  <tr>
    <td valign="top"><strong>Description</strong></td>
    <td><textarea name="descr" cols="25" id="descr" onKeyPress="return NotCharSpecial(event)"><?php echo $descr;?></textarea></td>
  </tr>
  <tr>
    <td><strong>Total Amount</strong></td>
    <td><input name="amount" type="text" id="amount" size="20" value="<?php echo $amount;?>" onKeyPress="return CurrencyValue(event)">&nbsp;&nbsp;&nbsp;(Rp)</td>
  </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td><input type="submit" name="save" id="save" value="save" onClick="return validData()">
      <input type="submit" name="delete" id="delete" value="delete">
      <input type="submit" name="clear" id="clear" value="clear"><?php if(!empty($msg)){ echo "&nbsp;&nbsp;&nbsp;&nbsp;$msg";}?></td>
  </tr>
  <tr>
    <td class="asADS"></td>
    <td><span style="color:#F00000;font-weight:bold;padding-left:180px;">* = Require</span></td>
  </tr>
</table>
</form>
<table width="765" border="1" id="tbempbrothera">
  <tr>
    <td bgcolor="#F3F3F3" colspan="6" height='25'><strong>Mission Allowance  List</strong></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td width="114" height='25'><b>Emp ID</b></td>
    <td width="193" height='25'><b>Name</b></td>
    <td width="139"><b>Project ID</b></td>
    <td width="101"><b>Date From</b></td>
    <td width="104"><b>Date Until</b></td>
  </tr>
  <?php
//***** TABLE LIST *************************************************************************
// hitung total halaman
$valuemenu = "tbpaymissionallwnca.php";

$Rlimit = 10;
$page = @$_GET['page'];
if (empty($page)){
  $position = 1;
  $page = 1;
}else{
  $position = ($page * $Rlimit)-$Rlimit+1;
}

$sqlquery="SELECT * FROM `hr_sec`.`tbsecusernamea` WHERE username='$keico_username' LIMIT 1";
$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
  $grpmenuaccessa=$data[grpmenuaccessa];
  $grpcompaccessa=$data[grpcompaccessa];
  $viewnotcomplete= $data[viewnotcomplete];
  $viewallemployee= $data[viewallemployee];
}

$sqlquery="SELECT * FROM `hr_sec`.`tbsecmenuaccessa` WHERE grpmenuaccessa='$grpmenuaccessa' ";
$sqlquery.="AND valuemenu='$valuemenu' LIMIT 1";
$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
  $read=$data[read];
  $write=$data[write];
  $update=$data[update];
  $delete=$data[delete];
} //end while($data=@mysql_fetch_array($Rquery))

$icompany=0;
$idivision=0;
$idept=0;
$ititle=0;
$sqlquery="SELECT * FROM `hr_sec`.`tbseccompaccessa` WHERE grpcompaccessa='$grpcompaccessa'";
$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
  if ($data[sectionstatus]=="company") {
    $icompany++; 
    if ($icompany > 1) {$company=$company." OR ";}
    $company=$company."companyid LIKE '%".$data[sectionname]."%'";
  } //end if ($data[sectionstatus]
  else if ($data[sectionstatus]=="division") {
    $idivision++; 
    if ($idivision > 1) {$division=$division." OR ";}
    $division=$division."divisionid LIKE '%".$data[sectionname]."%'";
  } //end else if ($data[sectionstatus]
  else if ($data[sectionstatus]=="dept") {
    $idept++; 
    if ($idept > 1) {$dept=$dept." OR ";}
    $dept=$dept."deptid LIKE '%".$data[sectionname]."%'";
  } //end else if ($data[sectionstatus]
  else if ($data[sectionstatus]=="title") {
    $ititle++; 
    if ($ititle > 1) {$title=$title." OR ";}
    $title=$title."titleid LIKE '%".$data[sectionname]."%'";
  } //end else if ($data[sectionstatus]
} //end while($data=@mysql_fetch_array($Rquery))

if ($viewallemployee=="c"){
  $sqlquery="SELECT * FROM `hr_emp`.`tbempinfa`";
}
else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
  $sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE companyid='' OR divisionid='' OR deptid='' ";
  $sqlquery.="OR titleid='' OR ((".$company.") AND (".$division.") AND (".$dept.") AND (".$title."))";
}else{
  $sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE (".$company.") AND (".$division.") AND (";
  $sqlquery.=$dept.") AND (".$title.")";
}

$Rquery=@mysql_query($sqlquery);
$iuserslist=0;
while($data=@mysql_fetch_array($Rquery)){
  $iuserslist++; 
  if ($iuserslist > 1) {$userslist=$userslist.",";}
  $userslist=$userslist."'".$data['empid']."'";
} //end while($data=@mysql_fetch_array

//echo $userslist;

if ($viewallemployee=="c"){$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` inner join `hr_pay`.`tbpaymissionallwnca` on `hr_emp`.`tbempinfa`.`empid`=`hr_pay`.`tbpaymissionallwnca`.`empid` order by `hr_pay`.`tbpaymissionallwnca`.`datefr`";}else{$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` inner join `hr_pay`.`tbpaymissionallwnca` on `hr_emp`.`tbempinfa`.`empid`=`hr_pay`.`tbpaymissionallwnca`.`empid` where `hr_pay`.`tbpaymissionallwnca`.`empid` IN (".$userslist.") order by `hr_pay`.`tbpaymissionallwnca`.`datefr`";}

$n=0;

$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
  $inccolor+=1; $modcolor=$inccolor%2;
  if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
  {	
    if ($modcolor==0) { echo"<tr bgcolor='#FFFFFF'>";}
    else { echo"<tr bgcolor='#CCFFFF'>";}
	
	$name=$data['firstname'];
	$name.=(!empty($data['midname']))?" ".$data['midname']:"";
	$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";
	$n++;

	$link="tbpaymissionallwnca.php?action=select&empid=".$data['empid'];
	$link.="&projectid=".$data['projectid']."&datefr=".$data['datefr'];

	$positions=@explode(",", $data['positionid']);
	$positionid=strtolower($positions[1]);
	
	if($positionid=="director"){
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 2);" bgcolor="#C4FFC4">
<?php
	}else if($positionid=="head division"){
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 3);" bgcolor="#FFFFE1">
<?php		
	}else if($positionid=="head department"){
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 4);" bgcolor="#F0FBFF">
<?php		
	}else if($positionid=="supervisor" || $positionid=="superintendent"){
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 5);" bgcolor="#F7F0FF">
<?php		
	}else{
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
<?php
	}
	
    echo"<td height='25'>".$data['empid']."<br></td>";
    echo"<td>".$name."<br></td>";
    echo"<td>".$data['projectid']."<br></td>";
    echo"<td>".$data['datefr']."<br></td>";
    echo"<td>".$data['datetl']."<br></td>";
    echo"<tr>";
  }
}
?>
</table>
<p>
  <?php
$Rcount=mysql_num_rows($Rquery);
$Rpages = ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";

// link ke halaman sebelumnya Prev
if($page > 1){
  $prev = $page - 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev\"><< Prev </a>";
}else{
  echo " << Prev ";
}

// menampilkan halaman 1 2 3 4 5 ...
for ($i = 1; $i <=$Rpages;$i++){
  if($i != $page){
    echo "<a href=\"$_SERVER[PHP_SELF]?page=$i\"> $i </a>";
  }else{
    echo (" $i ");
  }
}

// menampilkan halaman berikutnya Next
if($page < $Rpages){
  $next = $page + 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$next\"> Next >> </a>";
}else{
  echo " Next >>";
}
?>
</p>
</body>
</html>