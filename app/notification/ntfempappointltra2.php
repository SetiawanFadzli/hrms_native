<?php
	include "function_file/function_getsys.php";
	require ("function_file/function_getdate.php");	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
		
	$y=substr($now, 0, 4) + 0;
	$m=substr($now, 5, 2) + 0;
	$d=substr($now, 8, 2) + 0;
	
	if ($_GET['action']=='delete'){
		$empid=$_GET['empid'];
		$nocontract=$_GET['nocontract'];
		$date1=$_GET['date1'];
		$date2=$_GET['date2'];
		$date3=$_GET['date3'];
		$now=date('Y-m-d');
		
		$query="UPDATE `tbempappointltra` SET `flags`='1', `datetl`='$now', `updated`='$now', 
				`username`='$keico_username' WHERE `empid`='$empid' AND `nocontract`='$nocontract' 
				AND `datefr`='$date2' AND `datetl`='$date3'";
		$update=sql_query($query);
		
		//update ke tbempinfa		
		$query="UPDATE `tbempinfa` SET `resigndate`='$now', `empstsid`='$now', `empstsid`='3,Not Active', 
				`updated`='$now', `username`='$keico_username', `resign_aktif`='' where `empid`='$empid'";
		$update=sql_query($query);
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> Employment Contract</title>
<?php echo $grabber; ?>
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
		
		if(varPage == 'addcontract'){linkPage='employee.php?menu=tbempappointltra.php?action=addcontract';
		}else if(varPage == 'viewcontract'){linkPage='employee.php?menu=tbempappointltra.php?action=selectuser2';}
		
		window.location=linkPage + "?" + varParam;
}//end function gotolink
	
function deleteRCD(varParam, varPage){
	if(confirm("Are you sure want to end contract?!")){
		window.location='<?php echo $uri; ?>?menu=ntfempappointltra2.php?action=delete&form=' + varPage + "&" + varParam;
	}
}
	
</script>

<style type="text/css">
	td{
		font-family: Tahoma,"Trebuchet MS",Consolas;
		font-size: 11px;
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
	
	.listheader2{
		background: url("images/header.png")repeat scroll 0% 0% transparent;
		height: 39px;
		color: rgb(255, 255, 255);
		width: 98.7%;
		border-radius: 7px 7px 0px 0px;
		text-align: right;
		padding-top: 1.5%;
		padding-right: 1.3%;

	}
	.listbawah2 {
    height: 59px;
    width: 100%;
    background: url("images/bawah.png") repeat scroll 0% 0% transparent;
    border-radius: 0px 0px 10px 10px;
}
</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employment Contracts</div>
<table width="1000"  cellpadding="0" cellspacing="0" id="ntfempappointltra" style="margin-top:20px;">
	<tbody>
		<tr>
			<td>
				<div id="listluar">
					<table>
						<tbody>
							<tr>
								<td>
									<div class="listheader2">
										<table width="100%" cellspacing="0" cellpadding="1" border="0">
											<tbody>
												<tr>
													<td width="450"></td>
													<td width="450"></td>
													<td width="450"></td>
												</tr>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
					<table width="100%" cellspacing="0" cellpadding="0">
						 <tr bgcolor="#116B8D">
	
	<td class="fieldlisth" width="102" height="25">Seting</td>
    <td class="fieldlisth" width="102" height="25">Employee ID</td>
    <td class="fieldlisth" width="167">Full Name</td>
    <td class="fieldlisth" width="135">Contract Number</td>
    <td class="fieldlisth" width="135">Position</td>
    <td class="fieldlisth" width="136">Contract Expire</td>
    <td class="fieldlisth" width="105">Status</td>
  </tr>
  <?php
    $n=0;
	$now=date("Y-m-d");
	$s="SELECT * FROM `tbempinfa` WHERE `empstsid`<>'3,not active' ORDER BY `empid` ASC"; 
	
	$mysql=sql_query($s);
	while($r=sql_fetch_array($mysql)){		
		$mysql2="select `empid`, `flags`, `datetl`, `nocontract`, `empstsid` from `tbempappointltra` 
											where `empid`='".$r['empid']."' and `empstsid`<>'3,Not Active' AND (`flags`='0' 
											or `flags`='') order by `datetl` desc";
		$aksimysql = sql_query($mysql2);
		$z=sql_fetch_array($aksimysql);
		if($z){
			//ada peringatan -30 hari sebelum tanggal end
			list($c, $a, $b)=explode("-", $z["datetl"]);
			$dateExp=date("Y-m-d", mktime(0, 0, 0, $a, $b - 30, $c));
			if ($now >= $dateExp){
				$n++;
				//echo $n."<br/>";
				$name=$r['firstname'];
				if(!empty($r['midname'])){$name.=" ".$r['midname'];}
				if(!empty($r['lastname'])){$name.=" ".$r['lastname'];}
				
				if ($now >= $z['datetl']){//jika tanggalnya sudah jatuh tempo dan tetep gak diupdate maka status jadi not active
					if ($z['flags'] != '1'){//klo flags =1 maka sudah gak berlaku kontraknya
						//update tbempappointltra
						$query="UPDATE `tbempappointltra` SET flags='1' WHERE `empid`='".$r['empid']."' 
								AND `nocontract`='".$z['nocontract']."'";
						$updatetable=sql_query($query);
						
						//update di tabel tbempinfa
						$query="UPDATE `tbempinfa` SET `empstsid`='3,Not Active', `resigndate`='".$now."'
								WHERE `empid`='".$r['empid']."'";
						$updatetable=sql_query($query);						
					}
				}
  ?>
  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
  	<td  class="fieldvalue" align="center" style="padding:0"><a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $z['empid'];?>&nocontract=<?php echo $z['nocontract']?>&date1=<?php echo $z['datet'];?>&date2=<?php echo $z['datefr'];?>&date3=<?php echo $z['datetl'];?>', 'addcontract')" onMouseOver="this.cursor.style='pointer'"><img src="image/add.gif" width="17" height="17" title="Add Contract" style="vertical-align:middle"></a> &nbsp; <a href="javascript:void()" onClick="gotoLink('&empid=<?php echo $z['empid'];?>&nocontract=<?php echo $z['nocontract'];?>&date1=<?php echo $z['datet'];?>&date2=<?php echo $z['datefr'];?>&date3=<?php echo $z['datetl'];?>', 'viewcontract')" onMouseOver="this.cursor.style='pointer'"><img src="image/view.gif" width="19" height="19" title="View Contract" style="vertical-align:middle"></a>&nbsp; <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $z['empid'];?>&nocontract=<?php echo $z['nocontract'];?>&date1=<?php echo $z['datet'];?>&date2=<?php echo $z['datefr'];?>&date3=<?php echo $z['datetl'];?>', 'endcontract')"  onMouseOver="this.cursor.style='pointer'"><img src="image/closed.jpg" width="19" height="19" title="End Contract" style="vertical-align:middle"></a></td>
    <td class="fieldvalue" height="28"><?php echo $z['empid'];?></td>
    <td class="fieldvalue"><?php echo $name."<br />";?></td>
    <td class="fieldvalue"><?php echo $z['nocontract']."<br />";?></td>
    <td class="fieldvalue"><?php echo $z['titleid']."<br />";?></td>
    <td class="fieldvalue"> <blink><?php echo date("d F Y", strtotime($z['datetl']))."<br />";?></blink></td>
    <td class="fieldvalue"><?php echo $r['empstsid']."<br />";?></td>
  </tr>
  <?php
  
			}//Pencarian data Contract Employee berdasarkan Tanggal Akhir Contract karyawan
		}//Pencarian data Contract Employee berdasarkan ID Employee
	}
	?><tr>

    <td colspan="8">
        <div class="listbawah2">
            <div style="float: left; margin-top: 6px; margin-left: 10px; width: 48%;"></div>
            <div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
            <div style="clear: both;"></div>
        </div>
    </td>

</tr>
					</table>
					
				</div>	
			</td>
		</tr>
	</tbody>
</table>
 
<?php 
 //Pencarian data Master Employee berdasarkan status karyawan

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

</body>
</html>