<?php
	include "function_file/function_getsys.php";
	require ("function_file/function_getdate.php");
	//include "function_file/function_CekAccess.php";	
	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$username=getMyCookies('keico_username');
		
	
	
	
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
		
		if(varPage == 'viewcertificate'){linkPage='tbempcertificatea.php';}
		
		window.location=linkPage + "?" + varParam;
}//end function gotolink
	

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
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>Certificate Employee</span></p>
<table width="100%" border="1" cellpadding="2" cellspacing="2" id="ntfempcertificate">
  <tr bgcolor="#F3F3F3"><br>
	<td  height="25"><b>Seting</b></td>
    <td  height="25"><b>Employee ID</b></td>
    <td><b>Full Name</b></td>
    <td><b>Certificate</b></td>
    <td><b>Valid Until</b></td>
  </tr>
  <?php
    $n=0;
	$WWW="";
	$PERS=Cek_Access_Comp($username);
	$PES=explode(",",$companyids);
	$ono=array_search($PES[1],$PERS);
	if($ono){
		$WWW="`tbempinfa`.`companyid`='$companyids'";
	}// Medical Check Up
	$Sak=date("Y-m-d");
	$Next=date("Y-m-d",mktime(0,0,0,substr($Sak,5,2)+3,substr($Sak,8,2),substr($Sak,0,4)));	
	$PTs=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username);
	$BR=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$username);
	$CB=Cek_Access_ListDept("`tbempinfa`.`deptid`",$username);
	$WHERE_CER="(".$PTs.") AND (".$BR.") AND (".$CB.") AND empstsid<>'3,Not Active' and (`tbempcertificatea`.`yearfr` between '$Sak' and '$Next')";
	if(!empty($WWW))$WHERE_CER.=" and ".$WWW;
	
	$query_cer="select `tbempcertificatea`.*  from `hr_emp`.`tbempcertificatea` inner join `hr_emp`.`tbempinfa` on `tbempcertificatea`.`empid`=`tbempinfa`.`empid` where ".$WHERE_CER;	
	
  	$mysql=@mysql_query($query_cer);
	while($r=@mysql_fetch_array($mysql)){
		$n++;
		$EMPLOY=$r['empid'];
		$query_infa="select * from `hr_emp`.`tbempinfa` where `empid`='$EMPLOY'";
		$exec=@mysql_query($query_infa);
		while($ada=@mysql_fetch_array($exec)){
		  $EMPLOYNAME=$ada['firstname'];
		  $EMPLOYNAME.=(!empty($ada['midname']))?" ".$ada['midname']:"";
		  $EMPLOYNAME.=(!empty($ada['lastname']))?" ".$ada['lastname']:"";
		}
		$CERTIFICATE=$r['certificate'];
		$TGHABIS=$r['yearfr'];	

		
  ?>
  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
  	<td align="center" style="padding:0"><a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $EMPLOY;?>&certificate=<?php echo $CERTIFICATE;?>&year=<?php echo $TGHABIS;?>&descr=<?php echo $r['descr'];?>', 'viewcertificate')" onMouseOver="this.cursor.style='pointer'"><img src="image/view.gif" width="19" height="19" title="View Probation" style="vertical-align:middle"></a></td>
    <td height="28"><?php echo $EMPLOY;?></td>
    <td><?php echo $EMPLOYNAME."<br />";?></td>
    <td><?php echo $CERTIFICATE."<br />";?></td>
    <td><?php echo date("d F Y",strtotime($TGHABIS))."<br />";?></td>
  </tr>
  <?php
  
			
	}//Pencarian data Master Employee berdasarkan status karyawan

	
?>
</table>
<div style="line-height:50px;">
<a href="main.php" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'">Back To First Page</a>
</div>
</body>
</html>