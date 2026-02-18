<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Rating Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistloga.php"); exit;}

	if ($_GET['action']=='selectuser'){
		$empid=$_GET['empid'];
		setMyCookies("empid_selected", $empid);
	}else if ($_GET['action']=='select'){
		$empid=$_GET['empid'];
		$name=$_GET['firstname'].$_GET['midname'].$_GET['lastname'];
		$datepicker=$_GET['datepicker'];
		$sqlquery="SELECT * FROM `tbempratinga` WHERE empid='$empid' AND dater='$datepicker'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$empid=$data['empid'];
			$datepicker=$data['dater'];
			$descr=$data['descr'];
			$weight=intval($data['weighting']);
		}
	}else{
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$descr=$_POST['descr'];
		$weight=intval(intval($_POST['weighting']));
	}
            
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $datepicker;global $descr;global $weight;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	
		$sqlquery="SELECT * FROM `tbempratinga` WHERE empid='$empid' AND dater='$datepicker'";
		
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
		if ($Rfetch){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				save_History('`tbempratingh`','`tbempratinga`','empid',$empid);//pindahkan data lama ke history
				
				$sqlquery="UPDATE `tbempratinga` SET updated='$now', username='$keico_username', ";
				$sqlquery.="empid='$empid', dater='$datepicker', descr='$descr', weighting=$weight  WHERE ";
				$sqlquery.="`tbempratinga`.`empid`='$empid' AND dater='$datepicker'";
				$aktif=1;	
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbempratinga` (`empid`, `dater`, `descr`, `weighting`, `updated`, ";
				$sqlquery.="`username`) VALUES ('$empid','$datepicker','$descr', $weight, '$now','$keico_username')"; 
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	
		$hasil=sql_query($sqlquery);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='tbemplogcontainera.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
  
  	if(empty($empid)){$name="";}
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 7));}
?>
<html>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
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
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		
		if(a.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
		
		return cekDate("datepicker");
	}
</script>
<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Rating Log</div>

<form method="POST" name="frmTable" action="<?php echo $uri;?>?menu=tbempratinga.php">
<table width="934" border="0" style="margin-top:20px;">
  <tr>
    <th width="123" class="asADS" scope="row">Employee ID </th>
    <td width="801">
	<input type="text" name="empid" id="empid" readonly="readonly" value="<?php echo $empid; ?>" style="background:#FFF"/>
    <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=tbempratinga.php';">
    <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
	</td>
  </tr>
  <tr>
    <th width="123" class="asADS" scope="row">Name</th>
    <td width="801"><input type="text" name="name" value="<?php echo $name; ?>" readonly="readonly" style="background:#FFF"/></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Date </th>
    <td height="22"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
      <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute"></td>
  <tr>
    <th valign="top" class="asADS" scope="row">Description</th>
    <td><textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Weighting</th>
    <td>
    <select name="weighting">
    <option value=""></option>
    <?php
		for ($i=1;$i<=4;$i++){
			if($i==$weight){$ya="selected";}else{$ya="";}
	?>
    <option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
    <?php
		}
	?>
    </select>
    </td>
  </tr>
  <tr>
    <th height="40" class="asADS" scope="row"></th>
    <td><span class="asADS"><input type="submit" name="save"  onClick="return tanyasave();"/>
      <input type="submit" name="delete" id="delete" value="delete" onClick="return tanyadel();">
      <input type="submit" name="clear" id="clear" value="clear" />&nbsp;&nbsp;&nbsp;<?php if(!empty($msg)){echo $msg;}?></span></td>
  </tr>
  <tr>
    <th class="asADS" scope="row"></th>
    <td><span style="color:#F00000;font-weight:bold;padding-left:180px;">* = Require</span></td>
  </tr>
</table>
</form>

<table width="765" border="1" id="tbempratinga">
  <tr style="background:#116B8D;">
    <td colspan="6" height='25'><strong>Employee Rating List</strong></td>
  </tr>
  <tr style="background:url(images/field.png); text-align:center;">
    <td height='25' width="106"><b>Employee ID</b></td>
    <td width="160"><b>Name</b></td>
    <td width="105"><b>Date Rating</b></td>
    <td width="257"><b>Description</b></td>
  </tr>

<?php
//***** TABLE LIST *************************************************************************
// hitung total halaman
$valuemenu="tbempratinga.php";

$Rlimit=10;
$page=@$_GET['page'];
if (empty($page)){
  $position=1;
  $page=1;
}else{
  $position=($page * $Rlimit)-$Rlimit+1;
}

$sqlquery="SELECT * FROM `tbsecusernamea` WHERE username='$keico_username' LIMIT 1";
$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){
  $grpmenuaccessa=$data['grpmenuaccessa'];
  $grpcompaccessa=$data['grpcompaccessa'];
  $viewnotcomplete= $data['viewnotcomplete'];
  $viewallemployee= $data['viewallemployee'];
}

$sqlquery="SELECT * FROM `tbsecmenuaccessa` WHERE grpmenuaccessa='$grpmenuaccessa' ";
$sqlquery.="AND valuemenu='$valuemenu' LIMIT 1";
$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){
  $read=$data['read'];
  $write=$data['write'];
  $update=$data['update'];
  $delete=$data['delete'];
} //end while($data=sql_fetch_array($Rquery))

$icompany=0;
$idivision=0;
$idept=0;
$ititle=0;
$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE grpcompaccessa='$grpcompaccessa'";
$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){
  if ($data['sectionstatus']=="company") {
    $icompany++; 
    if ($icompany > 1) {$company=$company." OR ";}
    $company=$company."companyid LIKE '%".$data['sectionname']."%'";
  } //end if ($data['sectionstatus']
  else if ($data['sectionstatus']=="division") {
    $idivision++; 
    if ($idivision > 1) {$division=$division." OR ";}
    $division=$division."divisionid LIKE '%".$data['sectionname']."%'";
  } //end else if ($data['sectionstatus']
  else if ($data['sectionstatus']=="dept") {
    $idept++; 
    if ($idept > 1) {$dept=$dept." OR ";}
    $dept=$dept."deptid LIKE '%".$data['sectionname']."%'";
  } //end else if ($data['sectionstatus']
  else if ($data['sectionstatus']=="title") {
    $ititle++; 
    if ($ititle > 1) {$title=$title." OR ";}
    $title=$title."titleid LIKE '%".$data['sectionname']."%'";
  } //end else if ($data['sectionstatus']
} //end while($data=sql_fetch_array($Rquery))

if ($viewallemployee=="c"){
  $sqlquery="SELECT * FROM `tbempinfa`";
}
else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
  $sqlquery="SELECT * FROM `tbempinfa` WHERE companyid='' OR divisionid='' OR deptid='' ";
  $sqlquery.="OR titleid='' OR ((".$company.") AND (".$division.") AND (".$dept.") AND (".$title."))";
}else{
  $sqlquery="SELECT * FROM `tbempinfa` WHERE (".$company.") AND (".$division.") AND (";
  $sqlquery.=$dept.") AND (".$title.")";
}

$Rquery=sql_query($sqlquery);
$iuserslist=0;
while($data=sql_fetch_array($Rquery)){
  $iuserslist++; 
  if ($iuserslist > 1) {$userslist=$userslist.",";}
  $userslist=$userslist."'".$data['empid']."'";
} //end while($data=sql_fetch_array

//echo $userslist;

if ($viewallemployee=="c"){$sqlquery="SELECT * FROM `tbempratinga` inner join `tbempinfa` on `tbempratinga`.`empid`=`tbempinfa`.`empid` order by `tbempratinga`.`empid`";}else{$sqlquery="SELECT * FROM `tbempratinga` inner join `tbempinfa` on `tbempratinga`.`empid`=`tbempinfa`.`empid` WHERE `tbempinfa`.`empid` IN (".$userslist.") order by `tbempratinga`.`empid`";}
//***** TABLE LIST *************************************************************************

$n=0;

$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){
  $inccolor+=1; $modcolor=$inccolor%2;

  if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
  {	
    $n++;
	
	$link="tbempratinga.php?action=select&empid=".$data['empid']."&datepicker=".$data['dater'];
	
	$positions=@explode(",", $data['positionid']);
	$positionid=strtolower($positions[1]);
	
	$name=$data['firstname'];
	$name.=(!empty($data['midname']))?" ".$data['midname']:"";
	$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";
	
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
	}else if($positionid=="ssupervisor" || $positionid=="superintendent"){
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 5);" bgcolor="#F7F0FF">
<?php		
	}else{
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
<?php
	}
	
    echo"<td height='25' style='font-size:10px'>".$data['empid']."<br></td>";
	echo"<td style='font-size:10px'>".$name."<br></td>";
	echo"<td style='font-size:10px'>".$data['dater']."<br></td>";
	echo"<td style='font-size:10px'>".$data['descr']."<br></td>";
	echo"</tr>";
  }
}
?>
</table>
<p>
<?php
$Rcount=sql_num_rows($Rquery);
$Rpages=ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";

// link ke halaman sebelumnya Prev
if($page > 1){
  $prev=$page - 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev\"><< Prev </a>";
}else{
  echo " << Prev ";
}

// menampilkan halaman 1 2 3 4 5 ...
for ($i=1; $i <=$Rpages;$i++){
  if($i != $page){
    echo "<a href=\"$_SERVER[PHP_SELF]?page=$i\"> $i </a>";
  }else{
    echo (" $i ");
  }
}

// menampilkan halaman berikutnya Next
if($page < $Rpages){
  $next=$page + 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$next\"> Next >> </a>";
}else{
  echo " Next >>";
}
?>
</p>
</body>
</html>
