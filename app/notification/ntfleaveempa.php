<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	// hitung total halaman
	$Rlimit = 10;
	$page = @$_GET['page'];
	if (empty($page)){
		$position = 1;
		$page = 1;
		}
	else {
		$position = ($page * $Rlimit)-$Rlimit+1;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> New Employment</title>
<?php echo $grabber; ?>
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Cuti Tahunan</div>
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
					<tr style="background:url(images/field.png);">
						<td class="fieldlisth" width="100" height="25">Employee ID</td>
						<td class="fieldlisth" width="196">Full Name</td>
						<td class="fieldlisth" width="206">Company</td>
						<td class="fieldlisth" width="169">Division</td>
						<td class="fieldlisth" width="151">Department</td>
						<td class="fieldlisth" width="138">Title</td>
						<td class="fieldlisth" width="138">Hiredate</td>
					</tr>
					 <?php
					$now=date("Y-m-d");
					//$mysql=sql_query("select * from `tbempinfa` order by 1 asc");
					$mysql=sql_query("select * from `tbempinfa` where  left(`empid`,2)='18'");
					
					while($sql2=sql_fetch_array($mysql)){
						$EMP_HIRE=$sql2['hiredate'];
						list($ydate,$mdate,$ddate)=explode("-",$EMP_HIRE);
						$tanggal_banding=date("Y")."-".$mdate."-".$ddate;
						for($i=0;$i<=6;$i++){
							$dateExp=date("Y-m-d", mktime(0, 0, 0, $mdate, $ddate + $i, $ydate));
							list($yexp,$mexp,$dexp)=explode("-",$dateExp);
							list($ynow,$mnow,$dnow)=explode("-",$now);
							$sisa_tahun=$ynow - $yexp;
							
							if($sisa_tahun>=1){
								if($mexp==$mnow && $dexp==$dnow){
									if($sql2['updated']<$tanggal_banding){
										$name=$sql2['firstname']." ".$sql2['midname']." ".$sql2['lastname'];
										list($cid,$cmpny)=explode(",",$sql2['companyid']);
										list($divid,$division)=explode(",",$sql2['divisionid']);
										list($deptid,$department)=explode(",",$sql2['deptid']);
										list($posid,$title)=explode(",",$sql2['positionid']);
					?>
										  <tr>
											<td class="fieldvalue" width="100" height="25"><?php echo $sql2['empid']."<br />";?></td>
											<td class="fieldvalue" width="196"><?php echo $name."<br />";?></td>
											<td class="fieldvalue" width="206"><?php echo $cmpny."<br />";?></td>
											<td class="fieldvalue" width="169"><?php echo $division."<br />";?></td>
											<td class="fieldvalue" width="151"><?php echo $department."<br />";?></td>
											<td class="fieldvalue" width="138"><?php echo $title."<br />";?></td>
											<td class="fieldvalue" width="138"><?php echo date("d-M-y",strtotime($sql2['hiredate']))."<br />";?></td>
										  </tr>
					<?php
									}
								}
							}
						}
					}
					?>
<tr>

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
	if($_GET['notife']=="notife"){
?>
<div style="line-height:50px;">
<a href="javascript:window.close()" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'">Back To First Page</a>
</div>
<?php
	}
?>
</body>
</html>