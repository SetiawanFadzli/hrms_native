<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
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
	
	$deptid=str_replace("*","",$_POST["deptid"]);
	$titleid=str_replace("*","",$_POST["titleid"]);
		
	setMyCookies("callphp", $callphp);
?>
<html>
<head>
<title>Employee -> Search Employee</title>
<link href="common/style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script language="javascript" type="text/javascript">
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
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;">
<font class="judul_header"></font>
<span class="organization">Employee Searching</span>
</p>

<form method="POST" action="tblstempinfa.php">
<table width="801" border="0">
  <tr>
    <th width="123" class="asADS" scope="row">Find user</th>
    <td width="668" colspan="2"><input name="findid" type="text" value="<?php echo $findid; ?>"/>
      <input type="submit" name="search" id="search" value="search">      <input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" /></td>
    </tr>
  <tr>
    <th colspan="3" class="asADS" scope="row">&nbsp;</th>
    </tr>
</table>
</form>
<table border="1" id="InputInfA">
  <tr>
    <td height="25" colspan="6" bgcolor="#F3F3F3"><b>Employee List</b></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td width="86" height="25"><b>Employee ID</b></td>
    <td width="171"><b>Name</b></td>
    <td width="146"><b>Company</b></td>
    <td width="160"><b>Division</b></td>
    <td width="139"><b>Department</b></td>
    <td width="139"><b>Title</b></td>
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

$empid=getMyCookies("empidapr");
$positionid=getMyCookies("posapr");
$divisionid=getMyCookies("divapr");
$deptid=getMyCookies("deptapr");
$titleid=getMyCookies("titleapr");
$deptid=getMyCookies("deptapr");

if(strtolower($positionid) == "manager"){
	$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE (`divisionid` = '$divisionid' and ";
	$sqlquery.="(`positionid` = '003,head department' or `positionid` = '004,head sub department' or `positionid` ";
	$sqlquery.="= '005,supervisor' or `positionid` = '006,staff')) and (`firstname` like '%$findid%' or `midname` ";
	$sqlquery.="like '%$findid%' or `lastname` like '%$findid%' or `titleid` like '%$findid%' or `empid` like ";
	$sqlquery.="'%$findid%') and (`empid` <> '$empid')";
}else if(strtolower($positionid) == "head department"){
	$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE (`divisionid` = '$divisionid' and `deptid` = '$deptid' and ";
	$sqlquery.="(`positionid` = '004,head sub department' or `positionid` = '005,supervisor' or `positionid` = ";
	$sqlquery.="'006,staff')) and (`firstname` like '%$findid%' or `midname` like '%$findid%' or `lastname` like ";
	$sqlquery.="'%$findid%' or `titleid` like '%$findid%' or `empid` like '%$findid%') and (`empid` <> '$empid')";
}else if(strtolower($positionid) == "supervisor"){
	$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE (`divisionid` = '$divisionid' and `deptid` = '$deptid' and ";
	$sqlquery.="`titleid` = '$titleid' and (`positionid` = '005,supervisor' or `positionid` = '006,staff')) and ";
	$sqlquery.="(`firstname` like '%$findid%' or `midname` like '%$findid%' or `lastname` like '%$findid%' or ";
	$sqlquery.="`titleid` like '%$findid%' or `empid` like '%$findid%') and (`empid` <> '$empid')";
}else if(strtolower($positionid) == "director" || strtolower($positionid) == "general manager" || strtolower($positionid) == "manager representatif"){
	$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE (`divisionid` like ";
	$sqlquery.="'%$findid%' or `deptid` like '$deptid' or `firstname` like '%$findid%' or `midname` like '%$findid%' ";
	$sqlquery.="or `lastname` like '%$findid%' or `titleid` like '%$findid%' or `empid` like '%$findid%') and (`empid` ";
	$sqlquery.="<> '$empid')";
}

$n=0;

$mysql=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($mysql)){
  $inccolor+=1; $modcolor=$inccolor%2;
  
  $n++;
  
  $link="{$params[0]}?action=selectuser2&{$param}empid=".$data['empid']."&firstname=".$data['firstname']."&midname=".$data['midname']."&lastname=".$data['lastname'];
  
  if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
  {	
	$companys=@explode(",", $data['companyid']);
	$companyid=$companys[1];
	
	$positions=@explode(",", $data['positionid']);
	$positionid=strtolower($positions[1]);
	
    if($positionid=="director" || $positionid=="general manager" || $positionid=="manager representatif"){
		$divisionid="===All Branch===";
		$deptid="===All Branch===";
		$titleid="===All Branch===";
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 2);" bgcolor="#C4FFC4">
<?php		
	}else{
		$divisions=@explode(",", $data['divisionid']);
		$divisionid=$divisions[1];
		$depts=@explode(",", $data['deptid']);
		$deptid=$depts[1];
		$titles=@explode(",", $data['titleid']);
		$titleid=$titles[1];
		if($positionid=="head division"){
			$deptid="===All Branch===";
			$titleid="===All Branch===";
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 3);" bgcolor="#FFFFE1">
<?php		
		}else if($positionid=="head department"){
			$titleid="===All Branch===";
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 4);" bgcolor="#F0FBFF">
<?php		
		}else{
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
<?php
		}
	}//end if ($data['companyid']=='' ...
					  
	$name=$data['firstname'];
	$name.=(!empty($data['midname']))?" ".$data['midname']:"";
	$name.=(!empty($data['lastname']))?" ".$data['lastname']:"";

    echo"<td height='25'>".$data['empid']."<br></td>";
    echo"<td>".$name."<br></td>";
    echo"<td>".$companyid."<br></td>";
	echo"<td>".$divisionid."<br></td>";
	echo"<td>".$deptid."<br></td>";
	echo"<td>".$titleid."<br></td>";
    echo"</tr>";
  } //end if (($inccolor>=$position)
} //end while($data=@mysql_fetch_array
?>
</table>
<?php	
	$Rcount=@mysql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</body>
</html>