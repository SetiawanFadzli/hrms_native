<?php 		
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require("function_file/function_getcomponent.php");
	require("function_file/function_convertmoney.php");
	require("function_file/function_crypt.php");	
	require("function_file/function_Pembulatan.php");
	getSystem();
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================	
	
	// Akhir Pendefinisian tgl
	$ArrComp=Cek_Access_Comp($keico_username);
	if (!empty($companyid)){$query_company=" and companyid='$companyid'";}
	
	$valuemenu="tbpaylockprocessa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Lock Process";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$now=date("Y-m-d H:i:s");
	$username=getMyCookies("keico_username");
	$load="onLoad='changePeriode();'";
	
	$from_years2=((getMyCookies("from_years2")=="")?date("Y"):getMyCookies("from_years2"));
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind(); changePeriode();'";	
	}
	if($_GET['action']=='selectmonth'){
		$category=$_GET['category'];
		$periode=$_GET['periode'];
		$from_month=$_GET['month'];
		$from_year=$_GET['year'];
		$process=$_GET['process'];
	}
	
	if ($_GET["action"] == "change"){
		clearMyCookies("from_years2");
		$from_years2=$_POST['from_years2'];
		setMyCookies("from_years2",$from_years2);
		
		
	}
	
	if (isset($_POST['save'])){		
		// Pendefinisian variable dari data yang dikirim melalui form
		
		$category=str_replace("*","",($_POST['category']));
		$from_month=$_POST['from_month'];
		$from_years=$_POST['from_years'];
		$from_years2=$_POST['from_years2'];
		$month_dump=$from_month;
		$years_dump=$from_years;
		$process=$_POST['process'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];	
		$type=$_POST['type'];	
		$code=$_POST['code'];	
		
		$to_month=substr($datepicker2, 5, 2);		
		if (strtolower($category) == "2,daily"){
			if ($periode=="1"){
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
				$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
			}else if ($periode=="2"){
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
				$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
			}else{
				$datepicker="0000-00-00";
				$datepicker2="0000-00-00";
			}
		}else if (strtolower($category) == "1,monthly"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		}
		
		// Pendefinisian tanggal pemrosessan
		$year_process=substr($datepicker2, 0, 4) + 0;
		$month_process=substr($datepicker2, 5, 2) + 0;
		$day_process=substr($datepicker2, 8, 2) + 0;
		
		if ($code<>""){				
			//masukkan datanya ke tabel
			$str="SELECT * FROM `tbpaylockprocessa` where `category`='$category' and `periode`='$periode' 
			and `month_periode`='$month_process' and `year_periode`='$year_process' and `process`='$process'".$query_company;		
			
			$cek=sql_query($str);
			//echo $str;exit;
			$data=sql_fetch_array($cek);
			if ($data){
				//ada di update 				
				if (strtolower($data['type'])!=strtolower($type)){
					//cek codenya apakah sama?				
					if (decrypt($data['code'])==$code){
						//lakukan delete
						$str="DELETE FROM `tbpaylockprocessa` where `category`='$category' and `periode`='$periode' 
						and `month_periode`='$month_process' and `year_periode`='$year_process' and `code`='".encrypt($code)."'".$query_company;
						//echo $str;exit;
						sql_query($str);				
					}else{
						$msg="Sorry your code not same..";
					}
				}else{
					$msg="The data has Already Lock..";
				}
			}else{
				if ($type==2){
					$msg="No data for to UnLock";
				}else{
					//cek dulu di tbpayprocessa kalau ada datanya baru bisa di lock, klo tidak ada ya tidak bisa
					$str="SELECT * FROM `tbpayprocessa` where `datefr`='$datepicker' and `datetl`='$datepicker2'";
					//convert_query($str);
					$mys=sql_query($str);
					while($d=sql_fetch_array($mys)){
						$empid=$d['empid'];
						$name=$d['name'];
						$leveltrk=$d['leveltrk'];
						$pph21param=$d['pph21param'];
						$empsts=$d['empsts'];
						$deptid=$d['deptid'];
						$titleid=$d['titleid'];
						$datefr=$d['datefr'];
						$datetl=$d['datetl'];
						$processpay=$d['processpay'];
						$incometxth=$d['incometxth'];
						$incometxnth = $d['incometxnth'];
						$incomentx=$d['incomentx'];
						$deducbtx=$d['deducbtx'];
						$deducatx=$d['deducatx'];
						$maritalsts=$d['maritalsts'];
						$ptkpbiayajbt=$d['ptkpbiayajbt'];
						$ptkpwpsendiri=$d['ptkpwpsendiri'];
						$ptkptunjangan=$d['ptkptunjangan'];
						$ptkptotal=$d['ptkptotal'];
						$pkp=$d['pkp'];
						$pph21annual=$d['pph21annual'];
						$pph21monthly=$d['pph21monthly'];
						$pph21paid=$d['pph21paid'];
						$netto=$d['netto'];
						$pnarr=$d['pnarr'];
						$desc1=$d['desc1'];
						$amount1=$d['amount1'];
						$desc2=$d['desc2'];
						$amount2=$d['amount2'];
						$desc3=$d['desc3'];
						$amount3=$d['amount3'];
						$desc4=$d['desc4'];
						$amount4=$d['amount4'];
						$desc5=$d['desc5'];
						$amount5=$d['amount5'];
						$desc6=$d['desc6'];
						$amount6=$d['amount6'];
						$desc7=$d['desc7'];
						$amount7=$d['amount7'];
						$desc8=$d['desc8'];
						$amount8=$d['amount8'];
						$desc9=$d['desc9'];
						$amoun9=$d['amount9'];
						$desc10=$d['desc10'];
						$amount10=$d['amount10'];
						$desc11=$d['desc11'];
						$amount11=$d['amount11'];
						$desc12=$d['desc12'];
						$amount12=$d['amount12'];
						$desc13=$d['desc13'];
						$amount13=$d['amount13'];
						$desc14=$d['desc14'];
						$amount14=$d['amount14'];
						$desc15=$d['desc15'];
						$amount15=$d['amount15'];
						$desc16=$d['desc16'];
						$amount16=$d['amount16'];
						$desc17=$d['desc17'];
						$amount17=$d['amount17'];
						$desc18=$d['desc18'];
						$amount18=$d['amount18'];
						$desc19=$d['desc19'];
						$amount19=$d['amount19'];
						$desc20=$d['desc20'];
						$amount20=$d['amount20'];
						$desc21=$d['desc21'];
						$amount21=$d['amount21'];
						$desc22=$d['desc22'];
						$amount22=$d['amount22'];
						$desc23=$d['desc23'];
						$amount23=$d['amount23'];
						$desc24=$d['desc24'];
						$amount24=$d['amount24'];
						$desc25=$d['desc25'];
						$amount25=$d['amount25'];
						$desc26=$d['desc26'];
						$amount26=$d['amount26'];
						$desc27=$d['desc27'];
						$amount27=$d['amount27'];
						$desc28=$d['desc28'];
						$amount28=$d['amount28'];
						$desc29=$d['desc29'];
						$amount29=$d['amount29'];
						$desc30=$d['desc30'];
						$amount30=$d['amount30'];
						$desc31=$d['desc31'];
						$amount31=$d['amount31'];
						$desc32=$d['desc32'];
						$amount32=$d['amount32'];
						$desc33=$d['desc33'];
						$amount33=$d['amount33'];
						$desc34=$d['desc34'];
						$amount34=$d['amount34'];
						$desc35=$d['desc35'];
						$amount35=$d['amount35'];
						$bankid=$d['bankid'];
						$arrnumber=$d['accnumber'];
						$accname=$d['accname'];
						$salrypertrans=$d['salrypertrans'];
						$bankamount=$d['bankamount'];
						$bankid2=$d['bankid2'];
						$accnumber2=$d['accnumber2'];
						$accname2=$d['accname2'];
						$salrypertrans2=$d['salrypertrans2'];
						$bankamount2=$d['bankamount2'];
						$bankid3=$d['bankid3'];
						$accnumber3=$d['accnumber3'];
						$accname3=$d['accname3'];
						$salrypertrans3=$d['salrypertrans3'];
						$bankamount3=$d['bankamount3'];
						$bankid4=$d['bankid4'];
						$accnumber4=$d['accnumber4'];
						$accname4=$d['accname4'];
						$bankamount4=$d['bankamount4'];
						$salrypertrans4=$d['salrypertrans4'];
						$kursvalue=$d['kursvalue'];
						$updated=$d['updated'];
						$username=$d['username'];
						$work_day=$d['work_day'];
						$ot_reguler=$d['ot_reguler'];
						$ot_holiday=$d['ot_holiday'];
						$salary_perday=$d['salary_perday'];
						$count_work=$d['count_work'];
						$ptkpbiayajbtthr=$d['ptkpbiayajbtthr'];
						$pkpnormal=$d['pkpnormal'];
						$pph21normalannual=$d['pph21normalannual'];
						$pph21npwp=$d['pph21npwp'];
						$disparr=$d['disparr'];
						$bruto=$d['bruto'];
						$jhtdeduc=$d['jhtdeduc'];
						$flagimport=$d['flagimport'];
						$taxarr=$d['taxarr'];
						
						sql_query("INSERT INTO `tbpayhistory` (`empid`, `name`, `leveltrk`, `pph21param`, `empsts`, `deptid`, `titleid`, `datefr`, `datetl`, `processpay`, `incometxth`, `incometxnth`, `incomentx`, `deducbtx`, `deducatx`, `maritalsts`, `ptkpbiayajbt`, `ptkpwpsendiri`, `ptkptunjangan`, `ptkptotal`, `pkp`, `pph21annual`, `pph21monthly`, `pph21paid`, `netto`, `pnarr`, `desc1`, `amount1`, `desc2`, `amount2`, `desc3`, `amount3`, `desc4`, `amount4`, `desc5`, `amount5`, `desc6`, `amount6`, `desc7`, `amount7`, `desc8`, `amount8`, `desc9`, `amount9`, `desc10`, `amount10`, `desc11`, `amount11`, `desc12`, `amount12`, `desc13`, `amount13`, `desc14`, `amount14`, `desc15`, `amount15`, `desc16`, `amount16`, `desc17`, `amount17`, `desc18`, `amount18`, `desc19`, `amount19`, `desc20`, `amount20`, `desc21`, `amount21`, `desc22`, `amount22`, `desc23`, `amount23`, `desc24`, `amount24`, `desc25`, `amount25`, `desc26`, `amount26`, `desc27`, `amount27`, `desc28`, `amount28`, `desc29`, `amount29`, `desc30`, `amount30`, `desc31`, `amount31`, `desc32`, `amount32`, `desc33`, `amount33`, `desc34`, `amount34`, `desc35`, `amount35`, `bankid`, `arrnumber`, `accname`, `salrypertrans`, `bankamount`, `bankid2`, `accnumber2`, `accname2`, `salrypertrans2`, `bankamount2`, `bankid3`, `accnumber3`, `accname3`, `salrypertrans3`, `bankamount3`, `bankid4`, `accnumber4`, `accname4`, `bankamount4`, `salrypertrans4`, `kursvalue`, `updated`, `username`, `work_day`, `ot_reguler`, `ot_holiday`, `salary_perday`, `count_work`, `ptkpbiayajbtthr`, `pkpnormal`, `pph21normalannual`, `pph21npwp`, `disparr`, `bruto`, `jhtdeduc`, `flagimport`, `taxarr`) VALUES ('$empid', '$name', '$leveltrk', '$pph21param', '$empsts', '$deptid', '$titleid', '$datefr', '$datetl', '$processpay', '$incometxth', '$incometxnth', '$incomentx', '$deducbtx', '$deducatx', '$maritalsts', '$ptkpbiayajbt', '$ptkpwpsendiri', '$ptkptunjangan', '$ptkptotal', '$pkp', '$pph21annual', '$pph21monthly', '$pph21paid', '$netto', '$pnarr', '$desc1', '$amount1', '$desc2', '$amount2', '$desc3', '$amount3', '$desc4', '$amount4', '$desc5', '$amount5', '$desc6', '$amount6', '$desc7', '$amount7', '$desc8', '$amount8', '$desc9', '$amount9', '$desc10', '$amount10', '$desc11', '$amount11', '$desc12', '$amount12', '$desc13', '$amount13', '$desc14', '$amount14', '$desc15', '$amount15', '$desc16', '$amount16', '$desc17', '$amount17', '$desc18', '$amount18', '$desc19', '$amount19', '$desc20', '$amount20', '$desc21', '$amount21', '$desc22', '$amount22', '$desc23', '$amount23', '$desc24', '$amount24', '$desc25', '$amount25', '$desc26', '$amount26', '$desc27', '$amount27', '$desc28', '$amount28', '$desc29', '$amount29', '$desc30', '$amount30', '$desc31', '$amount31', '$desc32', '$amount32', '$desc33', '$amount33', '$desc34', '$amount34', '$desc35', '$amount35', '$bankid', '$arrnumber', '$accname', '$salrypertrans', '$bankamount', '$bankid2', '$accnumber2', '$accname2', '$salrypertrans2', '$bankamount2', '$bankid3', '$accnumber3', '$accname3', '$salrypertrans3', '$bankamount3', '$bankid4', '$accnumber4', '$accname4', '$bankamount4', '$salrypertrans4', '$kursvalue', '$updated', '$username', '$work_day', '$ot_reguler', '$ot_holiday', '$salary_perday', '$count_work', '$ptkpbiayajbtthr', '$pkpnormal', '$pph21normalannual', '$pph21npwp', '$disparr', '$bruto', '$jhtdeduc', '$flagimport', '$taxarr')");
						
						
					}
					$cek=sql_num_rows($mys);
					if ($cek>0){
						$str="INSERT INTO `tbpaylockprocessa`(category,periode,datefr,datetl,month_periode,year_periode,
					    process,type,code,updated,username,companyid)values('$category','$periode','$datepicker','$datepicker2',
						'$month_process','$year_process','$process','$type','".encrypt($code)."','$now','$username','$companyid')";
						sql_query($str);				
						$msg="Lock Finished..";
					}else{					
						$msg="No data Process and then cant lock the data..";
					}
				}
			}
			
			Log_User("Add/Update", $hal, "-----");
		}else{
			$msg="Password cant empty...";
		}
	}
	
	
	
  	// Pendefinisian tgl	
  	if(empty($from_month)) $from_month=date("m");
  	if(empty($from_years)) $from_years=date("Y");
?>
<html>
<head>
<title>Payroll -> Process Lock Payroll</title>
<?php echo $grabber; ?>
<script language="javascript">
	function tanya(){
		var a=document.getElementById("category").value.replace(" ", "");
		var ty=document.getElementById("type").value;
		
		if (ty==1){
			b="Lock";
		}else{
			b="UnLock";
		}
		if(a != ""){
			if(confirm("Are you sure want to "+b+ " process records ?!")){
				return showWait();
			}else{
				return false;	
			}
		}else{
			alert("Require is empty..");
			return false;
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if(parseInt(varEvent) == 1){
			BG.style.background="#F5F5F5";
		}else{
			BG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location = varLink;	
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Payroll Lock / Unlock</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpaylockprocessa.php&action=change" runat="server" method="post">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Process Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
<td width="123" height="27"><strong>Company</strong></td>
        <td width="713">
			<?php
				if(strtolower(getMyCookies("keico_username"))=="everyone"){
			?>
					<input type="text" value="<?php echo $companyid;?>" name="companyid" id="companyid" readonly="readonly" size="34"/>
			<?php
				}else{
			?>
					<select name="companyid" id="companyid" onChange="frmPayroll.submit();">
					  <?php 
						echo $companyid;
						$comp= explode(",",$companyid);
						$i=0;
						
						if (!empty($companyid)){
							$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
						}else{
							$sqlquery="SELECT * FROM `tbtcompanya`";
							?><option value="" >*</option><?php
						}
						
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$compName=$data['companyname'];
							$companys=$data['companyid'].','.$data['companyname'];
							$find=array_search($compName,$ArrComp);
							if($find){
								$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
								echo "<option value='$companys' $ya> $compName</option>";
							}
						}
					?>
					</select>
			<?php
				}
			?>
		</td>
      <tr>
        <td width="123" height="27" scope="row"><strong>Category</strong></td>
        <td width="713"><select name="category" id="category" onChange="changePeriode();">
          <option value="">==Select One==</option>
          <?php
		$arrcat=array(1 => "1,Monthly", "2,Daily");
		for ($i=1; $i <= count($arrcat); $i++){
			$categoryid=$arrcat[$i];
			$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
			echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
		}
		?>
          </select>          <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
          </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Date</strong></td>
        <td><select class="textbox" name="from_month">
          <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
	  ?>
        </select class="textbox">
          <select class="textbox" name="from_years">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
          </select class="textbox"> </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Process</strong></td>
        <td><select class="textbox" name="process">
          <?php
	  	$processes=array(1 => "Salary Slip","THR","Bonus");
		for ($i=1;$i<=3;$i++){
			$ya=($process==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
		}
	  ?>
        </select class="textbox">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Type</strong></td>
        <td><select class="textbox" name="type" id="type">
          <?php
	  	$type=array(1 => "Lock","UnLock");
		for ($i=1;$i<=2;$i++){
			$ya=($type==$i)?"selected":"";
            echo "<option value=\"$i\" $ya> ".$type[$i]."</option>";
		}
	  ?>
        </select class="textbox">
          --&gt;<strong>Password 
          <input type="password" name="code" id="code">
          </strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box2">Locked Payroll List</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="42" height="27" scope="row"><strong>Year</strong></td>
        <td width="794"><select class="textbox" name="from_years2" onChange="frmPayroll.submit();">
          <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years2) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
	  ?>
        </select class="textbox"></td>
      </tr>
      <tr>
        <td colspan="2" scope="row"><?php
			$n=0;
			$arrmonth=array(1=>'January','February','March','April','May','June','July','August','September','October','November',
			'December');
			$arrprocess=array(1=>'Salary Slip','THR','Bonus');
			echo "<table border='1' cellpadding='0' cellspacing='0' style='border-collapse: collapse;'><tr bgcolor='#F3F3F3'>
			<th height='25' style='min-width: 200px; padding: 5px;'>Company</th>
			<th style='min-width: 105px; padding: 5px;'>Category</th>
			<th style='min-width: 125px; padding: 5px;'>Periode</th>
			<th style='min-width: 75px; padding: 5px;'>Process</th>
			<th style='min-width: 75px; padding: 5px;'>Month</th>
			<th style='min-width: 55px; padding: 5px;'>Year</th></tr>";
			$str="SELECT * FROM `tbpaylockprocessa` where `year_periode`='$from_years2' ".$query_company." order by month_periode desc,year_periode asc";		
			$sql=sql_query($str);
			while ($data=sql_fetch_array($sql)){	
				$n++;				
				$prd=$data[periode]==""?"--":$data[periode];								
				$month=$data['month_periode'];
				$proc=$data['process'];
				$link="$uri?menu=tbpaylockprocessa.php&action=selectmonth&category=".$data['category']."&periode=".$data['periode']."&month=".$month."&year=".$data['year_periode']."&process=".$proc;	
				?>
                <tr id="list<?php echo $n;?>" onMouseOver="changeBG('list<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list<?php echo $n;?>', 0)" onClick="gotoLink('<?php echo $link;?>');">
                <?php
				echo "<td height='25' style='padding: 5px;'>$data[companyid]</td>
					<td style='padding: 5px;'>$data[category]</td>
					<td style='padding: 5px;'>$prd</td>
					<td style='padding: 5px;'>$arrprocess[$proc]</td>
					<td style='padding: 5px;'>$arrmonth[$month]</td>
					<td style='padding: 5px;'>$data[year_periode]</td>
				</tr>";
			}
			echo "</table>";
        ?>&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box2"></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td class="asADS">
      <input type="submit" name="save" id="process" value="Process" onClick="return tanya();" class="button_add" />    
      <input type="submit" name="clear" id="clear" value="Clear"  class="button_delete" />
	  <?php if(!empty($msg)){
		  echo "<script language='javascript'>alert('$msg');</script>";
		  }?>
      <br /><br />
      <span style="color:#F00; font-weight:bold;">* = Require</span>
      </td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>