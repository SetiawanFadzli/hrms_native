<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	getSystem();
	
	//Get from other file php , take the file name
	if ($_GET['action']=='finduser'){
		$callphp=$_GET['callphp'];
	}else if ($_GET['action']=='selectuser'){
		$callphp=$_GET['callphp'];
		$empid=$_GET['empid'];
		$midname=$_GET['midname'];
		$firstname=$_GET['firstname'];
		$lastname=$_GET['lastname'];
	}else{
		$callphp=$_POST['callphp'];
		$findid=$_POST['findid'];
		$findname=$_POST['findname'];
	}
	
	$params=explode("__", $callphp);
	$param="";
	for($i=0; $i < count($params); $i++){
		if($i > 0){
			$param.="&" . $params[$i];	
		}
	}
?>
<html>
<head>
<title>Search Request ID</title>
<link type="text/css" media="screen" rel="stylesheet" href="common/style/style.css" />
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
<p><span class="organization">Recruitment - Employee Plan Searching</span></p>

<form method="POST" action="tblstrctinfa.php">
<table width="801" border="0">
  <tr>
    <th width="135" class="asADS" scope="row">Find Request</th>
    <td width="153"><input name="findid" type="text" value="<?php echo $findid; ?>"/></td>
    <td width="259"><input type="submit" name="search" id="search" value="search"></td>
    <td width="236"><input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" /></td>
  </tr>
</table>
</form>

<table border="1" id="InputInfA">
  <tr>
    <td bgcolor="#F3F3F3" colspan="5" height="25"><b>Request Accept List</b></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td height="25" width="125"><b>Request ID</b></td>
    <td width="125"><b>Project</b></td>
    <td align="center" width="125"><b>Emp ID</b></td>
    <td align="center" width="175"><b>Name</b></td>
  </tr>

<?php
//***** TABLE LIST *************************************************************************
// hitung total halaman
$Rlimit=10;
$page=@$_GET['page'];

if (empty($page)){
  $position=1;
  $page=1;
}else{
  $position=($page * $Rlimit)-$Rlimit+1;
}

$valuemenu="tblstrctrequesta.php";

$keico_username=$_COOKIE['keico_username'];

$sqlquery="SELECT * FROM `hr_rct`.`tbrctrequesta` where `requestid` like '%$findid%' or `empid` like '%$findid%' or `name` like '%$findid%' or `projectid` like '%$findid%' ORDER BY `requestid` desc";

$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
  $inccolor+=1; $modcolor=$inccolor%2;

  if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
  {	
  	$n++;
	
	$link="{$params[0]}?action=select{$param}&requestid=".$data['requestid'];
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
<?php
    echo"<td height='25'>$data[requestid]"."<br></td>";
    echo"<td>$data[projectid]"."<br></td>";
    echo"<td height='25'>$data[empid]"."<br></td>";
    echo"<td>$data[name]"."<br></td>";
    echo"<tr>";
  } //end if (($inccolor>=$position)
} //end while($data=@mysql_fetch_array

?>
</table>
<p>
<?php
$Rcount=@mysql_num_rows($Rquery);
$Rpages=ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";

// link ke halaman sebelumnya Prev
if($page > 1){
  $prev=$page - 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev&callphp=$callphp\"><< Prev </a>";
}else{
  echo " << Prev ";
}

// menampilkan halaman 1 2 3 4 5 ...
for ($i=1; $i <=$Rpages;$i++){
  if($i != $page){
    echo "<a href=\"$_SERVER[PHP_SELF]?page=$i&callphp=$callphp\"> $i </a>";
  }else{
    echo (" $i ");
  }
}

// menampilkan halaman berikutnya Next
if($page < $Rpages){
  $next=$page + 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$next&callphp=$callphp\"> Next >> </a>";
}else{
  echo " Next >>";
}
?>
</p>
</body>
</html>