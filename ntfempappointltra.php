<?php
	include "function_file/function_getsys.php";
	require ("function_file/function_getdate.php");	
	getSystem();
		
	date_default_timezone_set('Asia/Jakarta');
	$now=date("Y-m-d");
	$y=substr(date("Y-m-d"),0,4)+0;
	$m=substr(date("Y-m-d"),5,2)+0;
	$d=substr(date("Y-m-d"),8,2)+0;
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
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>Employment Contracts Office</span></p><br />
<table width="600" border="1" cellpadding="2" cellspacing="2" id="ntfempappointltra">
  <tr bgcolor="#F3F3F3">
    <td width="101" height="25"><b>Employee ID</b></td>
    <td width="189"><b>Full Name</b></td>
    <td width="137"><b>Join Date</b></td>
    <td width="145"><b>Resign Date</b></td>
  </tr>
  <?php
    $n=0;
  	$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `empstsid`='1,contract' and `resign_aktif` <> 'c' order by `empid` asc");
	while($r=@mysql_fetch_array($mysql)){	
		$dateExp=date("Y-m-d", mktime(0, 0, 0, substr($r['resigndate'], 5, 2), substr($r['resigndate'], 8, 2) - 14, substr($r['resigndate'], 0, 4)));
		if ($now>=$dateExp && $now<=$r['resigndate']){
			$n++;
			$name=$r['firstname'];
			if(!empty($r['midname'])){$name.=" ".$r['midname'];}
			if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
  ?>
  <tr onMouseOver="changeBG('listemp<?php echo $n;?>', 1); this.style.cursor='pointer'" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>" onClick="window.location='tbempinfa.php?action=selectuser&empid=<?php echo $r['empid'];?>'">
    <td height="28"><?php echo $r['empid']."<br />";?></td>
    <td><?php echo $name."<br />";?></td>
    <td><?php echo date("d F Y", strtotime($r['hiredate']))."<br />";?></td>
    <td><?php echo date("d F Y", strtotime($r['resigndate']))."<br />";?></td>
  </tr>
  <?php
		}//Pencarian data Contract Employee berdasarkan ID Employee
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