<?php
	include "common/function/function.php";
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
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
	}
	
	if(empty($callphp)) $callphp=getMyCookies("callphp");
	
	$deptid=str_replace("*","",$_POST["deptid"]);
	$titleid=str_replace("*","",$_POST["titleid"]);
	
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
		}else if (parseInt(varEvent)==5){
			IDBG.style.background="#F7F0FF";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Employee Searching</p>
<form method="POST" action="tblstempinfa.php">
<table width="801" border="0">
  <tr>
    <th width="123" valign="top" style="padding: 6px 0 0 0;"><strong>Find user</strong></th>
    <td width="668">
      <input name="findid" type="text" value="<?php echo $findid; ?>"/>
      <input type="submit" name="search" id="search" class="go" value="GO">
      <input name="callphp" type="hidden" value="<?php echo $callphp; ?>" readonly="readonly" /></td>
    </tr>
  <tr>
    <th colspan="2" class="asADS" scope="row">&nbsp;</th>
  </tr>
</table>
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
	
	$n=0;

	$sqlquery="SELECT * FROM `hr_sec`.`tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT * FROM `hr_sec`.`tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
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
	
	$arrPos=array(1=>"001,Director", "002,General Manager", "002,Manager Representatif", "003,Manager", 
				  "004,Head Department", "005,Supervisor", "006,Staff");
	for($i=1;$i<=9;$i++){
		if ($i > 1) {$pos=$pos." OR ";}
		$pos=$pos." `tbempinfa`.`positionid` LIKE '%".$arrPos[$i]."%'";
	}
	
	// Pendifinisian variable pencarian
	/*edit 20 maret 2013	
	$FROM="`hr_emp`.`tbempinfa`";	
	
	$SQLNAME="CONCAT(`tbempinfa`.`firstname`, RTRIM(CONCAT(' ', `tbempinfa`.`midname`)), RTRIM(CONCAT(' ', `tbempinfa`.`lastname`)))";
	if (($viewallemployee == "c" && $viewnotcomplete == "c") || (strtolower($keico_username) == "admin")){
	  	$WHERE="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%'";
	} else if (($viewnotcomplete=="c") && ($viewallemployee!="c")){
	  	$WHERE="(`tbempinfa`.`companyid`='' OR `tbempinfa`.`divisionid`='' OR `tbempinfa`.`deptid='' ";
		$WHERE.="OR `tbempinfa`.`positionid`<>'' OR `tbempinfa`.`titleid`='' OR ((".$company.") AND (";
		$WHERE.=$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) AND (";
		$WHERE.="`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
	}else{
	  	$WHERE="((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$position.")) ";
		$WHERE.="AND (`tbempinfa`.`empid` LIKE '%$findid%' OR ".$SQLNAME." LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`divisionid` LIKE '%$findid%' OR `tbempinfa`.`deptid` LIKE '%$findid%' OR ";
		$WHERE.="`tbempinfa`.`titleid` LIKE '%$findid%' OR `tbempinfa`.`positionid` LIKE '%$findid%')";
	}
	
	$query="select *, ".$SQLNAME." As `fullname` from ".$FROM." where ".$WHERE." ORDER BY `fullname` ASC";
	edit 20 maret 2013*/
	
	$query="select *, CONCAT(`a`.`firstname`, ' ', `a`.`midname`, ' ', `a`.`lastname`) As `fullname` from `hr_emp`.`tbempinfa` `a` WHERE `a`.`companyid` = '$companyids' AND (`a`.`empid` LIKE '%$findid%' OR `a`.`firstname` LIKE '%$findid%' OR `a`.`midname` LIKE '%$findid%' OR `a`.`lastname` LIKE '%$findid%') ORDER BY `fullname` ASC";
	
$mysql=sql_query($query);
while($data=sql_fetch_array($mysql)){
  $inccolor+=1; $modcolor=$inccolor%2;
  
  $n++;
  
  $link="{$params[0]}?action=selectuser{$param}&empid=".$data['empid']."&firstname=".$data['firstname']."&midname=".$data['midname']."&lastname=".$data['lastname'];
  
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
		if($positionid=="manager"){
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
		}else if($positionid=="supervisor"){
?>
<tr id='list<?php echo $n;?>' onClick="gotoLocation('<?php echo $link;?>');" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 5);" bgcolor="#F7F0FF">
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
} //end while($data=sql_fetch_array
?>
</table>
<?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?>
</form>
</body>
</html>