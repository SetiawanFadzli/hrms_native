<?php
	include "function_file/function_getsys.php";
	include "function_file/function_CekAccess.php";
	getSystem();
	
	$username=getMyCookies("keico_username");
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
	
	$company2=Cek_Access_ListComp("`companyid`",$username); 
	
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Retirement</div>
<table width="1000"  cellpadding="0" cellspacing="0" id="ntfempretire" style="margin-top:20px;">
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
    <td align="center" class="fieldlisth" width="100" height="25">Employee ID</td>
    <td align="center" class="fieldlisth" width="196">Full Name</td>
    <td align="center" class="fieldlisth" width="206">Company</td>
    <td align="center" class="fieldlisth" width="169">Division</td>
    <td align="center" class="fieldlisth" width="151">Department</td>
    <td align="center" class="fieldlisth" width="78">Birthday</td>
    <td align="center" class="fieldlisth" width="78">Retirement Age Limit</td>
  </tr>
  <?php
    $before=date("Y-m-d",mktime(0,0,0,date("m"),date("d") - 14,date("Y")));  
  	$now=date("Y-m-d");
	$query="select `tbempinfa`.*,`tbemppersinfa`.`birthday`  from `tbempinfa` inner join `tbemppersinfa` on `tbempinfa`.`empid`=`tbemppersinfa`.`empid` where ";
	$query.="substring(`tbemppersinfa`.`birthday`,6,5) between '".substr($before,5,5)."' and '".substr($now,5,5)."' and `tbempinfa`.`empstsid` !='3,Not Active' and ({$company2})";
	//$query.="`tbempinfa`.`titleid`, `tbempinfa`.`empid` ";
	
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$lahir=$r['birthday'];
		$abs=abs(strtotime($now) - strtotime($lahir));
		$year=floor($abs / (60 * 60 * 24 * 365));
	
		$positions=@explode(",", strtolower($r["positionid"]));
		$position=$positions[1];
		
		$query_cek="select * from `tbtretiring` where `level`='$r[positionid]' and `datefr` <= '$before' 
												and `datetl` >='$now' order by `datetl` desc";
		$query_cek_sql="select * from `tbtretiring` where level='$r[positionid]' and datefr <= '$before' and datetl >='$now' order by datetl desc";
		
		//echo $query_cek."<br/>";
		
		$ketemu=sql_query($query_cek, $query_cek_sql);
		$ono=sql_fetch_array($ketemu);
		
		if($ono){
			$batasan=$ono['age'];
		}else {
			$query_cek="select * from `tbtretiring` where level='$r[positionid]' and datefr <= '$before' and datetl >='$now' order by datetl desc";
			$query_cek_sql="select * from `tbtretiring` where level='All Level' and datefr <= '$before' and datetl >='$now' order by datetl desc";
			
			//echo $query_cek."<br/>";
			
			$ketemu=sql_query($query_cek, $query_cek_sql);
			$ono=sql_fetch_array($ketemu);
			
			if($ono){
				$batasan=$ono['age'];
			}
		}
		
		//echo "Year=>".$year." == ".$batasan."<br/>";
		
		if(($year >= $batasan) && ($batasan <>"")){	
			$name=$r['firstname'];
		
			if($r['midname']!=""){$name.=" ".$r['midname'];}
			if($r['lastname']!=""){$name.=" ".$r['lastname'];}
			
			
			
			if ($position=="director"){
				$division="All Branch";
				$department="All Branch";
				$title="All Branch";
			}else if($position=="head division"){
				$division=$r["divisionid"];
				$department="All Branch";
				$title="All Branch";
			}else if($position=="head department"){
				$division=$r["divisionid"];
				$department=$r["deptid"];
				$title="All Branch";
			}else{
				$division=$r["divisionid"];
				$department=$r["deptid"];
				$title=$r["titleid"];
			}
	  ?>
	 <tr>
		<td class="fieldvalue" align="center" width="100" height="25"><?php echo $r['empid']."<br />";?></td>
		<td class="fieldvalue" align="center" width="196"><?php echo $name."<br />";?></td>
		<td class="fieldvalue" align="center" width="206"><?php echo $r['companyid']."<br />";?></td>
		<td class="fieldvalue" align="center" width="169"><?php echo $division."<br />";?></td>
		<td class="fieldvalue" align="center" width="151"><?php echo $department."<br />";?></td>
		<td class="fieldvalue" align="center" width="78"><?php echo date("d F Y",strtotime($lahir))."<br />";?></td>
        <td class="fieldvalue" align="center" width="78"><?php echo $batasan." Years <br />";?></td>
	  </tr>
	  <?php
		}
		$batasan=0;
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
	if($_GET['retire']=="retire"){
?>
<div style="line-height:50px;">
<a href="javascript:window.close()" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'"></a>
</div>
<?php
	}
?>
</body>
</html>