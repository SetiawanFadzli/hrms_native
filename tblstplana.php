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

<form method="POST" action="tblstplana.php">
<table width="801" border="0">
  <tr>
    <th width="123" class="asADS" scope="row">Find Request</th>
    <td width="583"><input name="findid" type="text" value="<?php echo $findid; ?>"/>
      <input type="submit" name="search" id="search" value="search"></td>
    <td width="81"></a>      <input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" /></td>
    </tr>
</table>
</form>

<table width="1100" border="1" id="InputInfA">
  <tr>
    <td bgcolor="#F3F3F3" colspan="8" height="25"><b>Job Planning List</b></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td height="25" width="73"><b>Emp ID</b></td>
    <td width="118"><b>Name</b></td>
    <td width="168"><b>Company</b></td>
    <td width="168"><b>Division</b></td>
    <td width="168"><b>Department</b></td>
    <td width="168"><b>Title</b></td>
    <td width="115"><b>Immediate</b></td>
    <td width="70"><b>Category</b></td>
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

$sqlquery="SELECT * FROM `hr_plan`.`tbplanjobplana` where `empid` like '%$findid%' or `name` like '%$findid%' or `companyid` like '%$findid%' or `divisionid` like '%$findid%' or `deptid` like '%$findid%' or `titleid` like '%$findid%' or `immediate` like '%$findid%' or `job_category` like '%$findid%' ORDER BY `empid` desc";

$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
	if($empid != $data['empid']){
		$empid=$data['empid'];
	  	$inccolor+=1; $modcolor=$inccolor%2;
	  
	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{	
			$n++;
			
			$link="{$params[0]}?action=selectuser{$param}&empid=".$data['empid']."&companyid=".$data['companyid']."&divisionid=".$data['divisionid'];
			$link.="&deptid=".$data['deptid']."&titleid=".$data['titleid']."&immediate=".$data['immediate']."&jobcategory=";
			$link.=$data['job_category']."&reportto=".$data['reportto']."&name=".$data['name'];
	
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
<?php
			echo"<td height='25' style='font-size:9px'>".$data['empid']."<br></td>";
			echo"<td style='font-size:9px'>".$data['name']."<br></td>";
			echo"<td style='font-size:9px'>".$data['companyid']."<br></td>";
			echo"<td style='font-size:9px'>".$data['divisionid']."<br></td>";
			echo"<td style='font-size:9px'>".$data['deptid']."<br></td>";
			echo"<td style='font-size:9px'>".$data['titleid']."<br></td>";
			echo"<td style='font-size:9px'>".$data['immediate']."<br></td>";
			echo"<td style='font-size:9px'>".$data['job_category']."<br></td>";
			echo"</tr>";
  		} //end if (($inccolor>=$position)
	}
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