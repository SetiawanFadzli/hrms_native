<?php
	include "function_file/function_getsys.php";
	require ("function_file/function_getdate.php");
	//include "function_file/function_CekAccess.php";	
	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$username=getMyCookies('keico_username');
		
	$y=substr($now, 0, 4) + 0;
	$m=substr($now, 5, 2) + 0;
	$d=substr($now, 8, 2) + 0;
	
	if ($_GET['action']=='delete'){
		$empid=$_GET['empid'];
		$nocontract=$_GET['nocontract'];
		$category=$_GET['category'];
		$date2=$_GET['date2'];
		$date3=$_GET['date3'];
		$now=date('Y-m-d');
		
		$update=@mysql_query("update `hr_emp`.`tbempappointltra` set flags='1',datetl='$now', updated='$now', 
		username='$keico_username' where empid='$empid' and nocontract='$nocontract' and datefr='$date2' and datetl='$date3' and `category`='$category'");
		
		//update ke tbempinfa		
		$update=@mysql_query("update `hr_emp`.`tbempinfa` set resigndate='$now',empstsid='3,Not Active',updated='$now', 
		username='$keico_username',resign_aktif='' where empid='$empid'");
		
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> Employment Contract</title>
<link href="style/style.css" media="screen" type="text/css" rel="stylesheet" />
<script language="javascript">
function changeBG(IDSelect, IDEvent){
	if(parseInt(IDEvent) == 1){
		document.getElementById(IDSelect).style.background="#F9F9F9";
	}else{
		document.getElementById(IDSelect).style.background="#FFFFFF";
	}
}


function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'addcontract'){linkPage='tbempappointltra.php?action=addcontract';
		}else if(varPage == 'viewcontract'){linkPage='tbempappointltra.php?action=selectuser2';}
		
		window.location=linkPage + "?" + varParam;
}//end function gotolink
	
function deleteRCD(varParam, varPage){
	if(confirm("Are you sure want to end probation?!")){
		window.location='ntfempappointltra2.php?action=delete&form=' + varPage + "&" + varParam;
	}
}
	
</script>

<style type="text/css">
	td{
		font-size:10px;	
	}
	
	td a:link, td a:visited{
		text-decoration:none;
		color:#00F;
		font-weight:700;
	}
	
	td a:hover{
		text-decoration:none;
		color:#306;
	}
</style>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>Employment Probations</span></p>
<table width="100%" border="1" cellpadding="2" cellspacing="2" id="ntfempappointltra">
  <tr bgcolor="#F3F3F3"><br>
	<td  height="25"><b>Seting</b></td>
    <td  height="25"><b>Employee ID</b></td>
    <td><b>Full Name</b></td>
    <td><b>Probation Number</b></td>
    <td><b>Position</b></td>
    <td><b>Probation Expire</b></td>
    <td><b>Category</b></td>
  </tr>
  <?php
    $n=0;
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username); 
	$sekarang=date("Y-m-d");
	$Habis=date("Y-m-d",mktime(0,0,0,substr($sekarang,5,2),substr($sekarang,8,2)+30,substr($sekarang,0,4)));
	$query_contract="select tbempappointltra.datetl,tbempappointltra.category as cat,tbempappointltra.datefr,
	tbempappointltra.datet,	tbempappointltra.nocontract,tbempinfa.* from `hr_emp`.`tbempinfa` inner join 
	`hr_emp`.`tbempappointltra` on tbempinfa.empid=tbempappointltra.empid where ($company) and	 (tbempappointltra.flags='0' or tbempappointltra.flags='') 
	and (tbempappointltra.datetl between '$sekarang' and '$Habis')  order by `empid` asc";
	//echo $query_contract;
  	$mysql=@mysql_query($query_contract);
	while($r=@mysql_fetch_array($mysql)){
		$n++;
		$EMPLOY=$r['empid'];
		$EMPLOYNAME=$r['firstname'];
		$EMPLOYNAME.=(!empty($r['midname']))?" ".$r['midname']:"";
		$EMPLOYNAME.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$NOCONTRACT=$r['nocontract'];
		$TGHABIS=$r['datetl'];	
		$TGAWAL=$r['datefr'];	
		$TGL=$r['datet'];	
		$CATEGORY=$r['cat'];

		
  ?>
  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1); onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
  	<td align="center" style="padding:0"><a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $EMPLOY;?>', 'addcontract')" onMouseOver="this.cursor.style='pointer'"><img src="image/add.gif" width="17" height="17" title="Add Probation" style="vertical-align:middle"></a> &nbsp; <a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $EMPLOY;?>&nocontract=<?php echo $NOCONTRACT;?>&category=<?php echo $CATEGORY;?>&date2=<?php echo $TGAWAL;?>&date3=<?php echo $TGHABIS;?>', 'viewcontract')" onMouseOver="this.cursor.style='pointer'"><img src="image/view.gif" width="19" height="19" title="View Probation" style="vertical-align:middle"></a>&nbsp; <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $EMPLOY;?>&nocontract=<?php echo $NOCONTRACT;?>&category=<?php echo $CATEGORY;?>&date2=<?php echo $TGAWAL;?>&date3=<?php echo $TGHABIS;?>', 'endcontract')"  onMouseOver="this.cursor.style='pointer'"><img src="image/closed.jpg" width="19" height="19" title="End Probation" style="vertical-align:middle"></a></td>
    <td height="28"><?php echo $EMPLOY;?></td>
    <td><?php echo $EMPLOYNAME."<br />";?></td>
    <td><?php echo $NOCONTRACT."<br />";?></td>
    <td><?php echo $r['titleid']."<br />";?></td>
    <td style="color:#F00"> <blink><?php echo date("d F Y", strtotime($TGHABIS))."<br />";?></blink></td>
    <td><?php echo $CATEGORY."<br />";?></td>
  </tr>
  <?php
  
			
	}//Pencarian data Master Employee berdasarkan status karyawan

	function expireDate($count, $maxDay){
		global $d;
		global $m;
		global $y;
		$maxDay=$maxDay+0;
		$d=$maxDay + $d;
		if ($d>$count){
			$d=$d-$count;
			$m++;
			if ($m>12){
				$m=1;
				$y++;
			}
		}
		if (strlen($d)==1){ $to_day="0".$d;}else{$to_day=$d;}
		if (strlen($m)==1){ $to_month="0".$m;}else{$to_month=$m;}
		$to_year=$y;
		$expDate=$to_year."-".$to_month."-".$to_day;
		return $expDate;
	}
?>
</table>
<div style="line-height:50px;">
<a href="main.php" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'">Back To First Page</a>
</div>
</body>
</html>