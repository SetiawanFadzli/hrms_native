<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralocationa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Training Location";

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

if($_GET['action']=='selectuser'){
  $location=$_GET['location'];
  $query="SELECT * FROM `hr_tra`.`tbtralocationa` WHERE `hr_tra`.`tbtralocationa`.location_id='$location'";
  $mysql=@mysql_query($query);
  $r=@mysql_fetch_array($mysql);
  if($r){
    $name=$r["name"];
    $empid=$r["empid"];
    $address=$r["address"];
	$floor=$r["floor"];
	$room=$r["room"];
  }
}else{
  getPOST();
}

if ($_POST['clear']=="clear") {clear(); }
else if ($_POST['save']=="save") { save(); }
else if ($_POST['delete']=="delete") {
	if ($fndmenu>0){
		if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	}else{
		$authorized=0;
	}
	
	if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
}      

function save() {
  global $keico_username;
  global $now;
  global $msg;
  global $location;
  global $name;
  global $address;
  global $floor;
  global $room;
  global $fndmenu;
  global $arrmenuupd;
  global $arrmenuwrt;
  global $hal;
  
  $query="SELECT * FROM `hr_tra`.`tbtralocationa` WHERE `hr_tra`.`tbtralocationa`.location_id='$location'";
  $mysql=@mysql_query($query);
  $row=@mysql_fetch_array($mysql);     
  if ($row)
  { 
    if ($fndmenu>0){
		if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	}else{
		$authorized=0;
	}
	
	if ($authorized==1){
		$query="UPDATE `hr_tra`.`tbtralocationa` SET name='$name', address='$address', floor='$floor', room='$room', ";
		$query.=" updated='$now', username='$keico_username' WHERE `hr_tra`.`tbtralocationa`.`location_id`='$location'";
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
	
	if ($authorized==1){
		$query="INSERT INTO `hr_tra`.`tbtralocationa` VALUES ('$location', '$name', '$address', '$floor', '$room', ";
		$query.="'$now','$keico_username')";
		$aktif=0;
  	}else{
		$msg="You don't have access to write data..";	
	}
  }//end else
  
  $hasil=@mysql_query($query);
  if ($hasil){
  	if(empty($msg)){
  		if($aktif==0){
			Log_User("Add", $hal, $location);
		}else{
			Log_User("Update", $hal, $location);
		}
		$msg="Save process success";
	}
  }else{ 
  	if(empty($msg)){$msg="Save process fail";}
  }
}//end function

function delete(){
  global $msg;
  global $location;
  global $hal;
  
  $query="DELETE FROM `hr_tra`.`tbtralocationa` WHERE `hr_tra`.`tbtralocationa`.`location_id`='$location'";
  
  $hasil=@mysql_query($query);  
  if ($hasil){ Log_User("Delete", $hal, $location);clear(); $msg="Delete process success";}else{ $msg="Delete process fail";}
}

//***** CLEAR *************************************************************************
function clear(){
  global $msg;
  global $location;
  global $name;
  global $address;
  global $floor;
  global $room;

  $location="";
  $name="";
  $address="";
  $floor="";
  $room="";
}

function getPOST(){
  global $msg;
  global $location;
  global $name;
  global $address;
  global $floor;
  global $room;
	
  $location=$_POST["location"];
  $name=$_POST["name"];
  $address=$_POST["address"];
  $floor=$_POST["floor"];
  $room=$_POST["room"];
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> location List</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">	
function gotolink(){
  document.frmlocation.action="tbtralocationa.php?action=search";
  document.frmlocation.submit();
}

function tanyadel(){
  var location=document.getElementById("location").value.replace(" ","");
  if (location!=""){
    if(confirm("Do yo want delete data ?")){
      return true;
    }else{
      return false;
    }
  }else{
    return false;
  }
}
	
function tanyasave(){
  var location=document.getElementById("location").value.replace(" ","");
  
  if (location!=""){
    if(confirm("Do yo want to save data ?")){
      return true;
    }else{
      return false;
    }
  }else{			
    return false;
  }
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Location List</span></p>
<form name="frmlocation" action="tbtralocationa.php" method="post">
<table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="116" height="25"><strong>Location ID</strong></td>
    <td width="570"><input name="location" type="text" id="location" value="<?php echo $location;?>" size="17" maxlength="10" /></td>
    </tr>
  <tr>
    <td height="25"><strong>Name</strong></td>
    <td><input name="name" type="text" id="name" value="<?php echo $name;?>" size="35" maxlength="35" /></td>
    </tr>
  <tr>
    <td height="25" valign="top"><strong>Address</strong></td>
    <td><textarea name="address" cols="30" rows="3" id="address"><?php echo $address;?></textarea></td>
    </tr>
  <tr>
    <td height="25"><strong>floor</strong></td>
    <td><input name="floor" type="text" id="floor" size="10" maxlength="3" value="<?php echo $floor;?>" /></td>
    </tr>
  <tr>
    <td height="25"><strong>Room</strong></td>
    <td><input type="text" name="room" id="room" size="10" maxlength="5" value="<?php echo $room;?>" /></td>
    </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td><input type="submit" name="save" id="save" value="save" onClick="return tanyasave();" />
      <input type="submit" name="delete" id="delete" value="delete" onClick="return tanyadel();" />
      <input type="submit" name="clear" id="clear" value="clear" />
      <?php
      	if (!empty($msg)){
			echo "&nbsp;&nbsp;&nbsp;$msg";	
		}
	  ?></td>
    </tr>
</table>
<br /><br />
<table width="700" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td width="98" height="25" align="center"><strong>Location ID</strong></td>
    <td width="149" align="center"><strong>Name</strong></td>
    <td width="267" align="center"><strong>Address</strong></td>
    <td width="64" align="center"><strong>Room</strong></td>
    <td width="78" align="center"><strong>Select</strong></td>
    </tr>
  <?php
  	$valuemenu = "tbtralocationa.php";

	$Rlimit = 10;
	$page = @$_GET['page'];
	if (empty($page)){
		$position = 1;
		$page = 1;
		}
	else {
		$position = ($page * $Rlimit)-$Rlimit+1;
	}

	$pos=0;
	$query="SELECT * FROM `hr_tra`.`tbtralocationa`";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$pos++;
		if (($pos>=$position) && ($pos<($position+$Rlimit))){
			$address=$r['address'];
			if(strlen($address)>53){$address=substr($address,0,50)."...";}
  ?>
  <tr>
    <td height="25"><?php echo $r['location_id'];?></td>
    <td><?php echo $r['name'];?></td>
    <td><?php echo $address;?></td>
    <td><?php echo $r['room'];?></td>
    <td>
    <div align="center">
    <a href='tbtralocationa.php?action=selectuser&location=<?php echo $r['location_id'];?>'>Select</a>
    </div>
    </td>
    </tr>
  <?php
		}
	}
  ?>
</table>
<br />
<?php
$Rcount=@mysql_num_rows($mysql);
$Rpages = ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";


// link ke halaman sebelumnya Prev
if($page > 1){
	$prev = $page - 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev\"><< Prev </a>";
}
else echo " << Prev ";
// menampilkan halaman 1 2 3 4 5 ...
for ($i = 1; $i <=$Rpages;$i++){
if($i != $page){
echo "<a href=\"$_SERVER[PHP_SELF]?page=$i\"> $i </a>";
}
else {echo (" $i ");}
}

// menampilkan halaman berikutnya Next

if($page < $Rpages){
	$next = $page + 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?page=$next\"> Next >> </a>";
	}
else echo " Next >>";

?>
</form>
</body>
</html>