<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	//Get from other file php , take the file name
	if ($_GET['action']=='finduser'){
		$callphp=$_GET['callphp'];
		$findid=$_GET['findid'];
	}else{
		$callphp=$_POST['callphp'];
		$findid=$_POST['findid'];
	}
	
	if(empty($callphp)) $callphp=getMyCookies("callphp");
	
	$params=explode("__", $callphp);
	$param="";
	for($i=0; $i < count($params); $i++){
		if($i > 0){
			$param.="&" . $params[$i];	
		}
	}
		
	setMyCookies("callphp", $callphp);
?>
<html>
<head>
<title>Search Recruitment</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
</script>
</head>
<body>
<p><span class="organization">Mentor Searching</span></p>

<form method="POST" action="tblstmentora.php">
<table width="801" border="0">
  <tr>
    <th width="80" class="asADS" scope="row">Find user</th>
    <td width="138"><input name="findid" type="text" value="<?php echo $findid; ?>"/></td>
    <td width="329"></a>
    <input type="submit" name="search" id="search" value="search"></td>
    <td width="236"><input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" /></td>
  </tr>
</table>
</form>
<table width="700" border="1" cellspacing="2" cellpadding="2">
  <tr bgcolor="#F3F3F3">
    <td height="25" colspan="4"><strong>Mentor List</strong></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td width="109" height="25" align="center"><strong>Mentor ID</strong></td>
    <td width="146" align="center"><strong>Status</strong></td>
    <td width="126" align="center"><strong>Emp. ID</strong></td>
    <td width="197" align="center"><strong>Name</strong></td>
  </tr>
  <?php
  	$valuemenu = "tbtramentora.php";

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
	$n=0;
	$query="SELECT * FROM `hr_tra`.`tbtramentora` where `mentorid` like '%mentorid%' or `status` like '%$findid%' or `empid` ";
	$query.="like '%$findid%' or `name` like '%$findid%'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){		
		$pos++;
		if (($pos>=$position) && ($pos<($position+$Rlimit))){
			$n++;
		
			$link="{$params[0]}?action=selectuser{$param}&mentorid=".$r['mentorid'];
  ?>
  <tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
    <td height="25"><?php echo $r['mentorid']."<br />";?></td>
    <td><?php echo $r['status']."<br />";?></td>
    <td><?php echo $r['empid']."<br />";?></td>
    <td><?php echo $r['name']."<br />";?></td>
  </tr>
  <?php
		}
	}
  ?>
</table>
<p>
  <?php
$Rcount=sql_num_rows($mysql);
$Rpages=ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";

// link ke halaman sebelumnya Prev
if($page > 1){
  $prev=$page - 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev&callphp=$callphp&findid=$findid\"><< Prev </a>";
}else{
  echo " << Prev ";
}

// menampilkan halaman 1 2 3 4 5 ...
for ($i=1; $i <=$Rpages;$i++){
  if($i != $page){
    echo "<a href=\"$_SERVER[PHP_SELF]?page=$i&callphp=$callphp&findid=$findid\"> $i </a>";
  }else{
    echo (" $i ");
  }
}

// menampilkan halaman berikutnya Next
if($page < $Rpages){
  $next=$page + 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$next&callphp=$callphp&findid=$findid\"> Next >> </a>";
}else{
  echo " Next >>";
}
?>
</p>
</body>
</html>