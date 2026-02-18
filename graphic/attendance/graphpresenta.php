<?php
	$_SESSION["countprocess"]=0;
	
	include "function_file/function_getsys.php";
	include "function_file/function_processa.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	getSystem();

	$process=0;
	if ($_POST['preview'] || $_GET['action']=='change'){
		$empid=	str_replace("*", "", $_POST['empid']);
		$deptid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['deptid']);
		$titleid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['titleid']);	
		$companyid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['companyid']);
		$divisionid =  str_replace(array("*", "&"), array("", "-amp-"), $_POST['divisionid']);
		$from_years = (strlen($_POST[from_years])==1)?"0".$_POST[from_years]:$_POST[from_years];
		$from_month = (strlen($_POST[from_month])==1)?"0".$_POST[from_month]:$_POST[from_month];
		if($_POST['preview']){
			$from_date = "01";
			$startdate=$from_years."-".$from_month."-".$from_date;	
			$countday=cal_days_in_month(CAL_GREGORIAN, $from_month+0, $from_years+0);	
			$to_years = (strlen($_POST[from_years])==1)?"0".$_POST[from_years]:$_POST[from_years];
			$to_month = (strlen($_POST[from_month])==1)?"0".$_POST[from_month]:$_POST[from_month];
			$to_date = intval($countday);	
			$enddate=$to_years."-".$to_month."-".$to_date;			
			
			setMyCookies("criteria", "present");			
			setMyCookies("month_graphics", $from_month);
			setMyCookies("year_graphics", $from_years);
			setMyCookies("company_graphics", $companyid);
			
			ExecuteData("graphic", 1);
			echo "<script>window.location='$uri?menu=graphpresentagrp.php&startdate=$startdate&enddate=$enddate&companyid=$companyid&empid=$empid';</script>";
			exit;	
		}
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(trim($r['midname']) != "")?" ".$r['midname']:"";
		$name.=(trim($r['lastname']) != "")?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
	}

	if(strtolower($keico_username)=="everyone"){
		$empid=getMyCookies("keico_empid");
		$query="SELECT * FROM `tbempinfa` where `tbempinfa`.`empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	
	if ($to_years=='') $to_years = date("Y");
	if ($to_month=='') $to_month = date("m");
	if ($to_date=='') { 
		$to_date = (int)date("d");		
		$to=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
	} //endif

	$from=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
	if ($from_years==''){ $from_years=substr($from,0,4);}
	if ($from_month==''){ $from_month=substr($from,5,2);}
	if ($from_date=='') {
		$from_date =(int)date("d");		
		$from=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date,(int)$from_years));
	}//endif
	if (!empty($companyids)){$companyid=$companyids;}
	
	if(empty($empid) || trim($empid)=="*"){ $name="*"; $empid="*";}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics -> Present</title>
<?php echo $grabber; ?>
<script language="javascript">
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="block";
		container.display="none";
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
	
	function Tanya(){
		var a=document.getElementById("companyid").value.replace(" ","");
		if(a ==""){
			alert('Please select Company First......');
			return false;
		}else {
			return showWait();
		}
		
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Present (Graphic)</p>
<form action="<?php echo $uri;?>?menu=graphpresenta.php&action=change" method="post" name="frmGraph" id="frmATTS" runat="server">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr style="display:none">
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr style="display:none">
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td width="150" height="27" valign="middle"><strong>Company</strong></td>
        <td><?php if(strtolower($keico_username) != "everyone"){ ?>
        <select name="companyid" id="companyid" onChange="frmGraph.submit()">
        <?php 
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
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
					$ya=($companys == $companyid)?"selected":"";
					echo "<option value='$companys' $ya>$compName</option>";
				}
			} 
		?>
        </select><?php } else {?>
        	<input type="text" id="companyid" name="companyid" value="<?php echo $companyid;?>" readonly>
        <?php } ?>
         <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>      
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
			for($i=1;$i<=12;$i++){
				if (empty($from_month)){$from_month=date("m")+0;}
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
				echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
			for($i=1995;$i<=date("Y");$i++){
				if (empty($from_years)){$from_years=date("Y");}
				if($i==$from_years){$ya="selected";}else{$ya="";}
				echo "<option value=\"$i\" $ya> $i</option>";
			}
	  	?>
        </select class="textbox">
        </td>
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
        <td class="asADS"><input type="submit" name="preview" id="preview" class="button_add" value="View Graphics" onClick="return Tanya();"/ />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmATTS.action='<?php echo $uri; ?>?menu=graphpresenta.php';frmATTS.submit();">
        <input name="tag" type="hidden" id="tag" value="overtimereport"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  </div>
</form>
<form name="frmsearch" action="<?php echo $uri; ?>?menu=graphpresenta.php&action=findemp" method="post">
<?php printListEmp("frmsearch");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
<?php
	function insertData(){
	global $startdate;
	global $enddate;
	$keico_username=getMyCookies("keico_username");
	
		$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
		$s="select * from `tbempinfa` where `companyid`='$companyids'";
		
		$startdate=$startdate;
		$enddate=$enddate;
		
		$q=sql_query($s);
			$str="DELETE FROM `rep_sum_daily` WHERE `rep_sum_daily`.`username`='$keico_username'";
				$str2="DELETE FROM [rep_sum_daily] WHERE [rep_sum_daily].[username]='$keico_username'";
				
				sql_query($str, $str2);
		while($r=sql_fetch_array($q)){
		
	$keico_username=getMyCookies("keico_username");
	

	
		$output="";
		$empid=$r['empid'];
		$companyid=$companyids;
		$titleid=$r['titleid'];
		$deptid=$r['deptid'];
				$name=$firstname;
	$name=$r['firstname']." ".$r['midname']." ".$r['lastname'];
	
	$titles=explode(",", $titleid);
	$title=$titles[1];
	$depts=explode(",", $deptid);
	$dept=$depts[1];
	
	// Menjumlahkan total bekerja
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(convert(`totalworking`, time)))) as `ttl` from 
			`rpt_dailytsa_fix` where `empid`='$empid' and `datem` between '$startdate' and '$enddate'";
	
	$squery2="select SUM(DATEPART(second,[totalworking]) + 60 * datepart(minute,[totalworking]) + 3600 * datepart(hour,[totalworking])) as [ttl]
			  from [rpt_dailytsa_fix] where [empid]='$empid'  and [datem] between '$startdate' and '$enddate'";
			  

	
	$execute=sql_query($squery, $squery2);
		
	$row=sql_fetch_array($execute);
	$ttlwork=$row['ttl'];
	if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
		$ttlwork=gmdate("H:i",$row['ttl']);
	}
	$ttlworks=explode(":", $row['ttl']);
	if(empty($ttlwork)){$ttlwork="00:00";}
	$vwork1=($ttlworks[1] + 0) * 60;
	$vwork2=($ttlworks[0] + 0) * 3600;
	$vwork=$vwork1 + $vwork2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total normal bekerja
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`normalhour`, time)))) as `ttl` from 
			`rpt_dailytsa_fix` where `rpt_dailytsa_fix`.`empid`='$empid' and `datem` between '$startdate' and '$enddate'";

	$squery2="select SUM(DATEPART(second,[totalworking]) + 60 * datepart(minute,[totalworking]) + 3600 * datepart(hour,[totalworking])) as [ttl]
			 from [rpt_dailytsa_fix] where [empid]='$empid' and [datem] between '$startdate' and '$enddate'";
	
	

	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlnrml=$row['ttl'];
	$ttlnrmls=explode(":", $row['ttl']);
	if(empty($ttlnrml)){$ttlnrml="00:00";}
	$vnrml1=($ttlnrmls[1] + 0) * 60;
	$vnrml2=($ttlnrmls[0] + 0) * 3600;
	$vnrml=$vnrml1 + $vnrml2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total terlambat (Time)
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`late`, time)))) as `ttl` from `rpt_dailytsa_fix` 
			 where `empid`='$empid' and `datem` between '$startdate' and '$enddate'";
			 
	$squery2="select CONVERT(TIME, CAST(DATEADD(SS, SUM(DATEDIFF(SECOND, 0, CAST([late] AS TIME))), 0) AS CHAR(20))) 
			  AS [ttllate] from [rpt_dailytsa_fix] where [empid]='$empid' and [datem] between '$startdate' and '$enddate'";
			  
	
	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttllate=$row['ttl'];
	$ttllates=explode(":", $row['ttl']);
	if(empty($ttllate)){$ttllate="00:00";}
	$vlate1=($ttllates[1] + 0) * 60;
	$vlate2=($ttllates[0] + 0) * 3600;
	$vlate=$vlate1 + $vlate2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total overtime
	$squery="select SEC_TO_TIME(SUM((`overtime` * 3600))) as `ttl` from `rpt_dailytsa_fix` where 
			`empid`='$empid' and `datem` between '$startdate' and '$enddate'";
			
	$squery2="select CONVERT(TIME, DATEADD(SS, SUM(CONVERT(FLOAT,[overtime]) * 3600), 0)) as [ttl] from [rpt_dailytsa_fix] 
			  where [empid]='$empid' and [datem] between '$startdate' and '$enddate'";	
			  
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlot=$row['ttl'];
	if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
		$ttlot=gmdate("H:i",$row['ttl']);
	}
	$ttlots=explode(":", $row['ttl']);
	if(empty($ttlot)){$ttlot="00:00";}
	$vot1=($ttlots[1] + 0) * 60;
	$vot2=($ttlots[0] + 0) * 3600;
	$vot=$vot1 + $vot2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total spl
	$squery="select SEC_TO_TIME(SUM(TIME_TO_SEC(CONVERT(`spl_ot`, time)))) as `ttl` from `rpt_dailytsa_fix` 
			where `empid`='$empid' and `datem` between '$startdate' and '$enddate'";

	$squery2="select SUM(DATEPART(second,[spl_ot]) + 60 * datepart(minute,[spl_ot]) + 3600 * datepart(hour,[spl_ot])) as [ttl] from 
			 [rpt_dailytsa_fix] where [empid]='$empid' and [datem] between '$startdate' and '$enddate'";
	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlspl=$row['ttl'];
	if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
		$ttlspl=gmdate("H:i",$row['ttl']);
	}
	$ttlspls=explode(":", $row['ttl']);
	if(empty($ttlspl)){$ttlspl="00:00";}
	$vspl1=($ttlspls[1] + 0) * 60;
	$vspl2=($ttlspls[0] + 0) * 3600;
	$vspl=$vspl1 + $vspl2;
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total masuk
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and ((`timein`<>'' and `timeout`<>'') and 
			(`timein`<>'' and `timeout`<>'')) and `datem` between '$startdate' and '$enddate'";
			
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and (([timein]<>'' and [timeout]<>'') and 
			([timein]<>'' and [timeout]<>'')) and [datem] between '$startdate' and '$enddate'";
			
	
	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlabsent=intval($row['ttl']);
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total masuk pada hari libur
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and ((`day`='1' or `day`='2') and (`timein`<>'' and 
			`timeout`<>'')) and `datem` between '$startdate' and '$enddate'";
			
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and (([day]='1' or [day]='2') and ([timein]<>'' and 
			[timeout]<>'')) and [datem] between '$startdate' and '$enddate'";
			
	
	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlabshol=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and `day`='1' and `datem` between '$startdate' and '$enddate'";
	
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and [day]='1' and [datem] between '$startdate' and '$enddate'";
			
	
	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttllibur=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total libur holiday
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and `day`='2' and `datem` between '$startdate' and '$enddate'";
			
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and [day]='2' and [datem] between '$startdate' and '$enddate'";
		

	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlholiday=$row['ttlholiday'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total tidak masuk
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and `descr`='Record Not Found' and `datem` between '$startdate' and '$enddate'";
			
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and [descr]='Record Not Found' and [datem] between '$startdate' and '$enddate'";
			
	
	$execute=sql_query($squery, $squery2);
		
	$row=sql_fetch_array($execute);
	$ttlalpha=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total tidak valid
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and ((`timein`<>'' and `timeout`='' and 
			`timein` <> null) or (`timein`='' and `timeout`<>'' and 
			`timeout` <> null) or (`timein`=`timeout` and `timein`<>'' and `timeout`<>'')) and `datem` between '$startdate' and '$enddate'";		
	
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and (([timein]<>'' and [timeout]='' and 
			[timein] <> null) or ([timein]='' and [timeout]<>'' and 
			[timeout] <> null) or ([timein]=[timeout] and [timein]<>'' and [timeout]<>'')) and [datem] between '$startdate' and '$enddate'";

	
	
	$execute=sql_query($squery, $squery2);

	$row=sql_fetch_array($execute);
	$ttlnotvalid=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menjumlahkan total terlambat (Int)
	$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `empid`='$empid' and (`timein`<>'' and `timeout`<>'' and `timein` <> null 
			and `timeout` <> null) and (`late`<>'' and `late`<>'00:00') and `datem` between '$startdate' and '$enddate'";						
			
	$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [empid]='$empid' and ([timein]<>'' and [timeout]<>'' and [timein] <> null 
			and [timeout] <> null) and ([late]<>'' and [late]<>'00:00') and [datem] between '$startdate' and '$enddate'";
			
	
	
	$execute=sql_query($squery, $squery2);
	
	$row=sql_fetch_array($execute);
	$ttlintlate=$row['ttl'];
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	// Menghitung Jumlah Leave Permit
	$ncount=0;
	$qquery="select `leaveid`, `leavename` from `tbtleavea` order by `leaveid` asc";
	$qquery2="select [leaveid], [leavename] from [tbtleavea] order by [leaveid] asc";	
	
	$qmysql=sql_query($qquery, $qquery2);
	
	$ttlleave=array();
	while($qr=sql_fetch_array($qmysql)){
		$ncount++;
		$squery="select count(`empid`) as ttl from `rpt_dailytsa_fix` where `leaveid`='" . $qr['leaveid'] . 
				"," . $qr['leavename'] . "' and `empid`='$empid' and `datem` between '$startdate' and '$enddate'";
				
		$squery2="select count([empid]) as [ttl] from [rpt_dailytsa_fix] where [leaveid]='" . $qr['leaveid'] . 
				"," . $qr['leavename'] . "' and [empid]='$empid' and [datem] between '$startdate' and '$enddate'";
			
		
		$smysql=sql_query($squery);
		$sr=sql_fetch_array($smysql);
		$ttlleave[$ncount]=$sr['ttl'];
		sql_free_result($smysql);
	}
	sql_free_result($qmysql);
	if(sql_error($qmysql)) echo sql_error($qmysql)."<br />";
	
	$numleave=$ncount;
	
	$squery="insert into `rep_sum_daily` (`username`, `empid`, `name`, `companyid`, `titleid`, `deptid`, `vt_normal`, `tot_normal`, `vt_jam_kerja`,	
	`tot_jam_kerja`, `vt_terlambat`, `tot_terlambat`, `vt_overtime`, `real_overtime`, `vt_srtlbr`,`tot_srtlbr`, `masuk`, `masuklibur`, `tdk_masuk`, 
	`lbr_kerja`, `hari_libur`, `tdk_lengkap`, `late`, ";
	
	for ($i=1;$i<=62;$i++){
		$output.="`day_".$i."`, ";
	}
	
	for($i=1;$i<=$numleave;$i++){
		$output.="`leave".$i."`, ";
	}
	
	$output.="`Non_Shift`, `Shift_1`, `Shift_2`, `Shift_3`, ";
	$ttlot=substr($ttlot, 0, 5);	
	
	$squery.=$output;
	$squery=substr($squery,0,strlen($squery)-2);	
	
	$squery.=") Values ('$keico_username', '$empid', '$name', '$companyid', '$title', '$dept', '$vnrml', 
	'$ttlnrml', '$vwork', '$ttlwork', '$vlate', '$ttllate', '$vot', '$ttlot', '$vspl', '$ttlspl', '$ttlabsent', 
	'$ttlabshol', '$ttlalpha','$ttllibur', '$ttlholiday', '$ttlnotvalid', '$ttlintlate', ";
	
	for ($i=1;$i<=62;$i++){
		$output.="'', ";
	}
	
	for($i=1;$i<=$numleave;$i++){
		$output.="'', ";
	}
	
	$n=0;
	$output="";
	$squery2="select `timein`, `day`, `leaveid`, `timeout`, `datem`, `empid` from `rpt_dailytsa_fix` where 
			`empid`='$empid' and `datem` between '$startdate' and '$enddate' order by `datem`";	
	$squery22="select [timein], [day], [leaveid], [timeout], [datem], [empid] from [rpt_dailytsa_fix] where 
			[empid]='$empid' and [datem] between '$startdate' and '$enddate' order by [datem]";	
			
	$execute=sql_query($squery2, $squery22);
	
	while($row=sql_fetch_array($execute)){
		if ($datembfr!=$row['datem']){
			$n++;
			if (trim($row['timein'])=="" || $row['timein']=="-----"){
				if($row['day']=="2"){
					$timein="|||";
				}else if($row['day']=="1"){
					$timein=":::";
				}else if($row['day']=="0"){
					if (intval($row['leaveid']) <> '0'){
						$leaves=explode(',',$row['leaveid']);
						$timein=$leaves[0];
					}else{
						$timein="A";
					}
				}
			}else{
				$timein=$row['timein'];
			}

			$output.="'$timein', ";
			if (trim($row['timeout'])=="" || $row['timeout']=="-----"){
				if($row['day']=="2"){
					$timeout="|||";
				}else if($row['day']=="1"){
					$timeout=":::";
				}else if($row['day']=="0"){
					if(intval($row['leaveid']) <> '0'){
						$leaves=explode(',',$row['leaveid']);
						$timeout=$leaves[0];
					}else{
						$timeout="A";
					}
				}
			}else{
				$timeout=$row['timeout'];
			}
			$output.="'$timeout', ";
		}
		$datembfr=$row['datem'];		
		if ($empidbfr!=$row['empid']){$datembfr='';}
		$empidbfr=$row['empid'];
	}
	
	sql_free_result($execute);
	if(sql_error($execute)) echo sql_error($execute)."<br />";
	
	if ($n<31){
		for ($i=($n+1);$i<=31;$i++){
			$output.="'-----', '-----', ";
		}
	}

	for($i=1;$i<=$numleave;$i++){
		$output.="'" . intval($ttlleave[$i])."', ";
	}
	
	
	$output.="' ', ' ', ' ', ' ', ";
	$squery.=$output;	
	$squery=substr($squery,0,strlen($squery)-2);
	$squery.=")";
	//echo $squery;
	//convert_query($squery);
	//convert_query($squery);

		
	$return=sql_query($squery);
	sql_free_result($return);
	if(sql_error($return)) echo sql_error($return)."<br />";

	
	
		}

	
	
	}
?>