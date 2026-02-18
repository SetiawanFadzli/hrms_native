<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	//Get from other file php , take the file name
	if ($_GET['action']=='finduser'){
		$callphp=$_GET['callphp'];
		//echo $callphp;exit;
	}else if ($_GET['action']=='selectuser'){
		$callphp=$_GET['callphp'];
	}else{
		$callphp=$_POST['callphp'];
		$findid=$_POST['findid'];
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
<link href="common/style/style.css" media="screen" rel="stylesheet" type="text/css" />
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
<p><span class="organization">Training - Request Training Searching</span></p>

<form method="POST" action="tblsttrarequesta.php">
<table width="801" border="0">
  <tr>
    <th width="123" class="asADS" scope="row">Find Request</th>
    <td width="410"><input name="findid" type="text" value="<?php echo $findid; ?>"/>
      </a>
      <input type="submit" name="search" id="search" value="search"></td>
    <td width="254"><input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" /></td>
  </tr>
</table>
</form>

<table width="900" border="1" id="InputInfA">
  <tr>
    <td bgcolor="#F3F3F3" colspan="5" height="25"><b>Request List</b></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td height="25" width="124"><b>No Request</b></td>
    <td width="226"><b>Topic</b></td>
    <td align="center" width="110"><b>Type</b></td>
    <td width="412"><b>Location</b></td>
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

$compn = explode(',',$companyids);
$WHERE.="`companyid` = '$compn[1]'";
$WHERE.=" AND (`approved`='0' or `approved`='')";
$WHERE.=" AND (`norequest` LIKE '%$findid%' OR `topic` LIKE '%$findid%' OR `typetra` LIKE '%$findid%' OR `location` LIKE '%$findid%')";

$sqlquery="SELECT * FROM `hr_tra`.`tbtrarequesta` WHERE ".$WHERE." ORDER BY `norequest` DESC";

/* edit 20 Maret 2013
$sqlquery="SELECT * FROM `hr_tra`.`tbtrarequesta` where `norequest` like '%$findid%' or `topic` like '%$findid%' or `typetra` like '%$findid%' or `location` like '%$findid%' ORDER BY `norequest` desc";
edit 20 Maret 2013 */
$Rquery=sql_query($sqlquery);
while($data=sql_fetch_array($Rquery)){
  $inccolor+=1; $modcolor=$inccolor%2;

  if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
  {	
  	$n++;
	
	$link="{$params[0]}?action=selectuser{$param}&norequest=".$data['norequest'];
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
<?php
    echo"<td height='25'>".$data['norequest']."<br></td>";
    echo"<td>".$data['topic']."<br></td>";
    echo"<td height='25'>".$data['typetra']."<br></td>";
    echo"<td>".$data['location']."<br></td>";
    echo"<tr>";
  } //end if (($inccolor>=$position)
} //end while($data=sql_fetch_array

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
<!--
<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	//Get from other file php , take the file name
	if ($_GET["action"]=="finduser"){
		$callphp=$_GET["callphp"];
	}else if ($_GET['action']=="selectuser"){
		$callphp=$_GET["callphp"];
		$empid=$_GET["empid"];
		$midname=$_GET["midname"];
		$firstname=$_GET["firstname"];
		$lastname=$_GET["lastname"];
	}else if($_POST["search"]){
		$callphp=$_POST["callphp"]; 
		$findid=$_POST["findid"];
		$findname=$_POST["findname"];
	}else{
		$callphp=$_GET["callphp"];  
		if(empty($callphp)){
			$callphp=getMyCookies("callphp");
		}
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
<link href="common/style/style.css" media="screen" rel="stylesheet" type="text/css" />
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
<p class="title_top_content">Training - Request Training Searching</p>
<form method="POST" action="tblsttrarequesta.php">
<?php
	$compn = explode(',',$companyids);
	$WHERE.="`companyid` = '$compn[1]'";
	$WHERE.=" AND (`approved`='0' or `approved`='')";
	$WHERE.=" AND (`norequest` LIKE '%$findid%' OR `topic` LIKE '%$findid%' OR `typetra` LIKE '%$findid%' OR `location` LIKE '%$findid%')";

	$query="SELECT `norequest`, `topic`, `typetra`, `location` FROM `hr_tra`.`tbtrarequesta` WHERE ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);	
	$listview->linkselect("norequest");
	$listview->keylist("norequest");
	$listview->modelist(1); // 0 show button action, 1 show view only
	$listview->sortlist("`norequest` DESC");
	$listview->captionlist("No. Request, Topic, Type, Location");
	$listview->print_list();
?>
<input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" />
</form>
</body>
</html>
-->