<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtraattsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Attendance";
	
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
	
	if($_POST["search1"]){
		$mentorid=$_POST["mentorid"];
		$name=$_POST["name"];
		$datet=$_POST["datet"];
		$hour1=$_POST["hour1"];
		$hour2=$_POST["hour2"];
		$minute1=$_POST["minute1"];
		$minute2=$_POST["minute2"];
		$typetra=$_POST["typetra"];
		$location=$_POST["location"];
		$postn=$_POST["postn"];
		//echo $mentorid.";;".$name.";;".$date.";;".$hour1.";;".$hour2;exit;

		for($i=0;$i<$postn;$i++){
			if($i!=0) $list.=",";
			if($i!=0) $s1.=",";
			if($i!=0) $s2.=",";
			if($i!=0) $s3.=",";
			if($i!=0) $s4.=",";
			if($_POST["chk".$i] == "on") $list.="c"; else $list.="u";
			if(!empty($_POST["s1".$i])) $s1.=$_POST["s1".$i]; else $s1.="";
			if(!empty($_POST["s2".$i])) $s2.=$_POST["s2".$i]; else $s2.="";
			if(!empty($_POST["s3".$i])) $s3.=$_POST["s3".$i]; else $s3.="";
			if(!empty($_POST["s4".$i])) $s4.=$_POST["s4".$i]; else $s4.="";
		}
		
		setcookie("mentortra", $mentorid, time()+60*60*24*100, "/");
		setcookie("nametra", $name, time()+60*60*24*100, "/");
		setcookie("datettra", $datet, time()+60*60*24*100, "/");
		setcookie("hour1tra", $hour1, time()+60*60*24*100, "/");
		setcookie("hour2tra", $hour2, time()+60*60*24*100, "/");
		setcookie("minute1tra", $minute1, time()+60*60*24*100, "/");
		setcookie("minute2tra", $minute2, time()+60*60*24*100, "/");
		setcookie("typetra", $typetra, time()+60*60*24*100, "/");
		setcookie("location", $location, time()+60*60*24*100, "/");
		setcookie("trafind", $tfind, time()+60*60*24*100, "/");
		setcookie("chkapp", $list, time()+60*60*24*100, "/");
		setcookie("s1app", $s1, time()+60*60*24*100, "/");
		setcookie("s2app", $s2, time()+60*60*24*100, "/");
		setcookie("s3app", $s3, time()+60*60*24*100, "/");
		setcookie("s4app", $s4, time()+60*60*24*100, "/");
		
		echo "
<script language='javascript'>
window.location='tblsttrarequesta.php?action=finduser&callphp={$uri}__menu=tbtraattsa.php';
</script>
";
	}else if($_POST["search2"]){
		$norequest=$_POST["norequest"];
		$datet=$_POST["datet"];
		$hour1=$_POST["hour1"];
		$hour2=$_POST["hour2"];
		$minute1=$_POST["minute1"];
		$minute2=$_POST["minute2"];
		$typetra=$_POST["typetra"];
		$location=$_POST["location"];
		$postn=$_POST["postn"];
		
		for($i=0;$i<$postn;$i++){
			if($i!=0) $list.=",";
			if($i!=0) $s1.=",";
			if($i!=0) $s2.=",";
			if($i!=0) $s3.=",";
			if($i!=0) $s4.=",";
			if($_POST["chk".$i] == "on") $list.="c"; else $list.="u";
			if(!empty($_POST["s1".$i])) $s1.=$_POST["s1".$i]; else $s1.="";
			if(!empty($_POST["s2".$i])) $s2.=$_POST["s2".$i]; else $s2.="";
			if(!empty($_POST["s3".$i])) $s3.=$_POST["s3".$i]; else $s3.="";
			if(!empty($_POST["s4".$i])) $s4.=$_POST["s4".$i]; else $s4.="";
		}
		
		setcookie("norequesttra", $norequest, time()+60*60*24*100, "/");
		setcookie("topictra", $topic, time()+60*60*24*100, "/");
		setcookie("datettra", $datet, time()+60*60*24*100, "/");
		setcookie("hour1tra", $hour1, time()+60*60*24*100, "/");
		setcookie("hour2tra", $hour2, time()+60*60*24*100, "/");
		setcookie("minute1tra", $minute1, time()+60*60*24*100, "/");
		setcookie("minute2tra", $minute2, time()+60*60*24*100, "/");
		setcookie("typetra", $typetra, time()+60*60*24*100, "/");
		setcookie("locationtra", $location, time()+60*60*24*100, "/");
		setcookie("trafind", $tfind, time()+60*60*24*100, "/");
		setcookie("chkapp", $list, time()+60*60*24*100, "/");
		setcookie("s1app", $s1, time()+60*60*24*100, "/");
		setcookie("s2app", $s2, time()+60*60*24*100, "/");
		setcookie("s3app", $s3, time()+60*60*24*100, "/");
		setcookie("s4app", $s4, time()+60*60*24*100, "/");
		
		echo "
<script language='javascript'>
window.location='tblstmentora.php?action=finduser&callphp={$uri}__menu=tbtraattsa.php';
</script>
";
	}else if($_POST["save"]){
		$norequest=$_POST["norequest"];
		$topic=$_POST["topic"];
		$datet=$_POST["datet"];
		$mentorid=$_POST["mentorid"];
		$name=$_POST["name"];
		$hour1=$_POST["hour1"];
		$hour2=$_POST["hour2"];
		$minute1=$_POST["minute1"];
		$minute2=$_POST["minute2"];
		$typetra=$_POST["typetra"];
		$location=$_POST["location"];
		$postn=$_POST["postn"];
		for($i=0;$i<$postn;$i++){
			if($i!=0) $list.=",";
			if($i!=0) $s1.=",";
			if($i!=0) $s2.=",";
			if($i!=0) $s3.=",";
			if($i!=0) $s4.=",";
			if($_POST["chk".$i] == "on") $list.="c"; else $list.="u";
			if(!empty($_POST["s1".$i])) $s1.=$_POST["s1".$i]; else $s1.="";
			if(!empty($_POST["s2".$i])) $s2.=$_POST["s2".$i]; else $s2.="";
			if(!empty($_POST["s3".$i])) $s3.=$_POST["s3".$i]; else $s3.="";
			if(!empty($_POST["s4".$i])) $s4.=$_POST["s4".$i]; else $s4.="";
		}
		
		$timefr=$hour1.":".$minute1;
		$timetl=$hour2.":".$minute2;
		
		$query="select * from `hr_tra`.`tbtraattsa` where `norequest` = '$norequest' and `datet` = '$datet'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$query="insert into `hr_tra`.`tbtraattsa` (`norequest`, `topic`, `mentorid`, `name`, `datet`, `timefr`, `timetl`, `typetra`, ";
				$query.="`location`, `chkarr`, `attendee`, `names`, `title_attendee`, `position_attendee`, `updated`, `username`) values ";
				$query.="('$norequest', '$topic', '$mentorid', '$name', '$datet', '$timefr', '$timetl', '$typetra', '$location', '$list', '$s1', ";
				$query.="'$s2', '$s3', '$s4', '$now', '$keico_username')";			
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$query="update `hr_tra`.`tbtraattsa` set `topic`='$topic', `mentorid`='$mentorid', `name`='$name', `timefr`='$timefr', ";
				$query.="`timetl`='$timetl', `typetra`='$typetra', `location`='$location', `chkarr`='$list', `attendee`='$s1', `names`='$s2', ";
				$query.="`title_attendee`='$s3', `position_attendee`='$s4', `updated`='$now', `username`='$keico_username' where ";
				$query.="`norequest`='$norequest' and `datet`='$datet'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";
			}
		}
		
		$s1=@explode(",", $s1);
		$s2=@explode(",", $s2);
		$s3=@explode(",", $s3);
		$s4=@explode(",", $s4);
		
		$hasil=@mysql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $idinterview);
				}else{
					Log_User("Update", $hal, $idinterview);
				}
				$msg="Save process success";
			}
		}else{
			if(empty($msg)){$msg="Save process fail";}
		}
	}else if($_POST["delete"]){
		$norequest=$_POST["norequest"];
		$datet=$_POST["datet"];
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$query="delete from `hr_tra`.`tbtraattsa` where `norequest` = '$norequest' and `datet` = '$datet'";
				
			$hasil=@mysql_query($query);
			
			if ($hasil){ 
				Log_User("Delete", $hal, $norequest." | ".$datet);
				$msg="Delete process success";
			}else{
				$msg="Delete process fail";
			}
		}else{
			$msg="You don't have access to delete data..";
		}
	}else if(strtolower($_GET["action"]) == "selectuser"){
		if(!empty($_GET["norequest"])){
			$mentorid=$_COOKIE["mentortra"];
			$name=$_COOKIE["name"];
			$norequest=$_GET["norequest"];
		}else{
			$norequest=$_COOKIE["norequesttra"];
			$topic=$_COOKIE["topictra"];
			$typetra=$_COOKIE["typetra"];
			$location=$_COOKIE["locationtra"];
			$mentorid=$_GET["mentorid"];
		}
		
		$query="select * from `hr_tra`.`tbtrarequesta` where `norequest` = '$norequest'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		if(!empty($r['topic'])){			
			if(empty($topic)) $topic=$r['topic'];
		}
		
		if(!empty($r['typetra'])){			
			$query="select * from `hr_tra`.`tbtratypea` where `trainingid` = '".$r['typetra']."'";
			$mysql2=@mysql_query($query);
			$row=@mysql_fetch_array($mysql2);
			$typetra=$row["trainingname"];
		}
		
		if(!empty($r['location'])){			
			if(empty($location)) $location=$r["location"];
		}
		
		if(empty($name)){
			$query="select * from `hr_tra`.`tbtramentora` where `mentorid` = '$mentorid'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			$name=$r['name'];
		}
		
		$datet=$_COOKIE["datettra"];
		$hour1=$_COOKIE["hour1tra"];
		$hour2=$_COOKIE["hour2tra"];
		$minute1=$_COOKIE["minute1tra"];
		$minute2=$_COOKIE["minute2tra"];
		$list=$_COOKIE["chkapp"];
		$s1=$_COOKIE["s1app"];
		$s2=$_COOKIE["s2app"];
		$s3=$_COOKIE["s3app"];
		$s4=$_COOKIE["s4app"];
		$s1=@explode(",", $s1);
		$s2=@explode(",", $s2);
		$s3=@explode(",", $s3);
		$s4=@explode(",", $s4);
	}else if(strtolower($_GET["action"]) == "dateselect"){
		$norequest=$_POST["norequest"];
		$topic=$_POST['topic'];
		$typetra=$_POST['typetra'];
		$datet=$_POST["datet"];
		$location=$_POST["location"];
		
		$query="select * from `hr_tra`.`tbtraattsa` where `datet` = '$datet' and `norequest` = '$norequest'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$mentorid=$r['mentorid'];
		$name=$r['name'];
		$timefr=$r['timefr'];
		$timetl=$r['timetl'];
		if(empty($typetra)) $typetra=$r['typetra'];
		if(empty($location)) $location=$r['location'];
		if(empty($mentorid)) $mentorid=$_POST['mentorid'];
		if(empty($name)) $name=$_POST['name'];
		if(empty($timefr)){
			$hour1=$_POST['hour1'];
			$minute1=$_POST['minute1'];
		}
		if(empty($timetl)){
			$hour2=$_POST['hour2'];
			$minute2=$_POST['minute2'];
		}
		$lists=@explode(",", $r['chkarr']);
		$s1=@explode(",", $r['attendee']);
		$s2=@explode(",", $r['names']);
		$s3=@explode(",", $r['title_attende']);
		$s4=@explode(",", $r['position_attende']);
		if(!empty($timefr) && !empty($timetl)){
			$hour1=substr($timefr, 0, 2);
			$minute1=substr($timefr, 3, 2);
			$hour2=substr($timetl, 0, 2);
			$minute2=substr($timetl, 3, 2);
		}else if(!empty($timefr) && empty($timetl)){
			$hour1=substr($timefr, 0, 2);
			$minute1=substr($timefr, 3, 2);
			if(mktime($hour1,$minute1,0, 1, 1, 1980) < mktime(17,0,0, 1, 1, 1980)){
				$hour2="17";
				$minute2="00";
			}else{
				$hour2=$hour1;
				$minute2=$minute1;
			}
		}else if(empty($timefr) && !empty($timetl)){
			$hour2=substr($timetl, 0, 2);
			$minute2=substr($timetl, 3, 2);
			if(mktime($hour2,$minute2,0, 1, 1, 1980) < mktime(8,0,0, 1, 1, 1980)){
				$hour1="08";
				$minute1="00";
			}else{
				$hour1=$hour2;
				$minute1=$minute2;
			}
		}else{
			$hour1="08";
			$minute1="00";
			$hour2="17";
			$minute2="00";
		}
	}else{
		$hour1="08";
		$minute1="00";
		$hour2="17";
		$minute2="00";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Attendance Training</title>
<?php echo $grabber; ?>
<script language="javascript">
	function cekHour(varID1, varID2){
		varValue1=document.getElementById(varID1).value;
		varValue2=document.getElementById(varID2).value;
		
		if(parseInt(varValue1, 10) > 24){
			if(parseInt(varValue2, 10) > 0){
				document.getElementById(varID1).value="00";
				document.getElementById(varID2).value="00";
			}else{
				document.getElementById(varID1).value="00";
			}
		}
		
		if(varValue1.length == 1){
			document.getElementById(varID1).value='0' + parseInt(varValue1, 10);
		}
	}
	
	function cekMinute(varID){
		var varValue=document.getElementById(varID).value;
		
		if(parseInt(varValue, 10) > 59){
			document.getElementById(varID).value="59";
		}
		
		if(varValue.length == 1){
			document.getElementById(varID).value='0' + varValue;
		}
	}
	
	function keynumbers(e){
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ if (unicode<48||unicode>57) return false }
	}
	
	function tanyasave(){
		var a=document.getElementById("norequest").value;
		var b=document.getElementById("datet").value;
		var c=document.getElementById("mentorid").value;
		
		if(confirm('Do you want to save this data ?!')){
			if(a=="" || b=="" || c==""){					
				alert('Require is empty..');
				return false;
			}else{
				return true;
			}
		}else{
			return false;
		}
	}
	
	function tanyadel(){
		var a=document.getElementById("norequest").value;
		var b=document.getElementById("datet").value;
		var c=document.getElementById("mentorid").value;
		
		if(confirm('Do you want to delete this data ?!')){
			return true;
		}else{
			return false;
		}
	}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Attendance Training</span></p>
<form action="<?php echo $uri; ?>?menu=tbtraattsa.php" method="post" name="frmTRA">
  <table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box2" lang="en">Attendance Training Information</span></strong></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" scope="row" style="padding:0"><table width="843" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="121" height="27"><strong>Training :</strong></td>
          <td width="240">&nbsp;</td>
          <td width="121"><strong>Mentor :</strong></td>
          <td width="335">&nbsp;</td>
        </tr>
        <tr>
          <td height="27"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No. Request</strong></td>
          <td><input name="norequest" type="text" id="norequest" size="26" readonly="readonly" value="<?php echo $norequest;?>">
            <input type="submit" name="search1" id="search1" value=" search ">
            <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          <td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ID</strong></td>
          <td><input name="mentorid" type="text" id="mentorid" size="18" readonly="readonly"  value="<?php echo $mentorid;?>">
            <input type="submit" name="search2" id="search2" value=" search ">
            <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td valign="top" style="padding-top:5px;"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Topic</strong></td>
          <td style="padding-top:3px;"><textarea name="topic" cols="25" rows="3" readonly="readonly" id="topic" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:100%"><?php echo $topic;?></textarea></td>
          <td valign="top"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name</strong></td>
          <td valign="top"><input name="name" type="text" id="name" size="30" readonly="readonly"  value="<?php echo $name;?>"></td>
        </tr>
        <tr>
          <td colspan="4" height="10"></td>
        </tr>
        <tr>
          <td height="27"><strong>Date</strong></td>
          <td><select name="datet" id="datet" onChange="frmTRA.action='<?php echo $uri; ?>?menu=tbtraattsa.php&action=dateselect'; frmTRA.submit();">
            <?php
		$query="select * from `hr_tra`.`tbtrarequesta` where `norequest` = '$norequest'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$datefr=$r['datefr'];
		$datetl=$r['datetl'];
		
		if(!empty($datefr) && !empty($datetl)){
			$y=substr($datefr, 0, 4);
			$m=substr($datefr, 5, 2);
			$d=substr($datefr, 8, 2);
			
			$y2=substr($datetl, 0, 4);
			$m2=substr($datetl, 5, 2);
			$d2=substr($datetl, 8, 2);
		
			$date = @mktime(0,0,0,$m,$d,$y);
			$date1 = @mktime(0,0,0,$m2,$d2,$y2); 
			$difference = $date1-$date; 
			$daysago = floor($difference /60/60/24);
			
			echo "<option value=''></option>";
			
			$i = 1;
			$date = $date - 86400;
			while ($i <= $daysago +1) {
				if ($i != 0) { $date = $date + 86400; }
				$today = date('Y-m-d',$date);
				$ya=($today==$datet)?"selected":"";
				echo "<option value='$today' $ya> $today</option>";
				$i++;
			}
		}else{
			echo "<option value='' selected> -- empty date -- </option>";
		}
	?>
          </select>
            <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
          <td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Time</strong></td>
          <td><input name="hour1" type="text" id="hour1" size="5" maxlength="2" onChange="cekHour('hour1', 'minute1')" style="text-align:center" value="<?php echo $hour1;?>" onKeyPress="return NumberOnly(event)">
            :
            <input name="minute1" type="text" id="minute1" size="5" maxlength="2" onKeyPress="return NumberOnly(event)" onChange="cekMinute('minute1')" style="text-align:center" value="<?php echo $minute1;?>">
            &nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;
            <input name="hour2" type="text" id="hour2" size="5" maxlength="2" onKeyPress="return NumberOnly(event)" onChange="cekHour('hour2', 'minute2')" style="text-align:center" value="<?php echo $hour2;?>">
            :
            <input name="minute2" type="text" id="minute2" size="5" maxlength="2" onKeyPress="return NumberOnly(event)" onChange="cekMinute('minute2')" style="text-align:center" value="<?php echo $minute2;?>"></td>
        </tr>
        <tr>
          <td height="27"><strong>Training Type</strong></td>
          <td><input name="typetra" type="text" id="typetra" size="25" readonly="readonly"  value="<?php echo $typetra;?>"></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td valign="top" style="padding-top:5px"><strong>Location</strong></td>
          <td style="padding-top:5px"><textarea name="location" cols="25" rows="3" id="location" onKeyPress="return NotCharSpecial(event) style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:100%""><?php echo $location;?></textarea></td>
          <td>&nbsp;</td>
          <td valign="top"><input name="save" type="submit" value="   save   " onClick="return tanyasave(); changeHour('hour1', 'minute1'); changeMinute('minute1'); changeHour('hour2', 'minute2'); changeMinute('minute2');">
            <input name="delete" type="submit" value="  delete  " onClick="return tanyadel();">
            <span style="color:#F00000">&nbsp;&nbsp;&nbsp;* = Require</span>
            <?php if(!empty($msg)) echo "<br /><br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$msg";?></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
</table>
<div style="clear:both; height:10px"></div>	
  <table width="849" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong><span id="result_box" lang="en">List Attendee</span></strong></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" align="center" style="padding:0" scope="row"><table width="830" border="1" cellspacing="1" cellpadding="1">
        <tr bgcolor="#F3F3F3">
          <td width="67" height="28" align="center" style="font-size:9px;"><strong>Attendees</strong></td>
          <td width="136" align="center" style="font-size:11px;"><strong>Employee ID</strong></td>
          <td width="140" align="center" style="font-size:11px;"><strong>Full Name</strong></td>
          <td width="225" align="center" style="font-size:11px;"><strong>Title</strong></td>
          <td width="231" align="center" style="font-size:11px;"><strong>Position</strong></td>
          <td width="231" align="center" style="font-size:11px;"><strong>Status</strong></td>
        </tr>
        <?php		
  		$query="select * from `hr_tra`.`tbtrarequesta` where `norequest` = '$norequest'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		if(!empty($list)) $lists=@explode(",", $list);
		if(!empty($r['attendee'])) $attendee=@explode(",", $r['attendee']);
		if(!empty($r['names'])) $names=@explode(",", $r['names']);
		if(!empty($r['title_attendee'])) $titles=@explode(",", $r['title_attendee']);
		if(!empty($r['position_attendee'])) $positions=@explode(",", $r['position_attendee']);
		
		if(!empty($r['names'])){
			for($n=0;$n<count($names);$n++){
  ?>
        <tr>
          <td height="28" align="center" style="font-size:9px;padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" 
	<?php 
		$fnd="";
		$fnd=@in_array($attendee[$n], $s1, true);
		
		if($fnd == true){
			$fnd=array_search($attendee[$n], $s1);
			if (strtolower($lists[$fnd]) == "c"){ echo "checked";}
		}		
		if (strtolower($lists[$fnd]) == "c"){
			$present="Present";
		}else{
			$present="Absent";
		}
	?>
    
    ></td>
          <td height="28" align="center" style="font-size:9px;padding:0"><input name="s1<?php echo $n;?>" type="text" id="s1<?php echo $n;?>" size="24" readonly="readonly" style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $attendee[$n];?>"></td>
          <td align="center" style="padding:0"><input name="s2<?php echo $n;?>" type="text" id="s2<?php echo $n;?>" size="30" readonly="readonly" style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $names[$n];?>"></td>
          <td align="center" style="padding:0"><input name="s3<?php echo $n;?>" type="text" id="s3<?php echo $n;?>" size="50" readonly="readonly" style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $titles[$n];?>"></td>
          <td align="center" style="padding:0"><input name="s4<?php echo $n;?>" type="text" id="s4<?php echo $n;?>" size="35" readonly="readonly" style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $positions[$n];?>"></td>
          <?php if($present=="Absent"){?>
          <td align="center" style="padding:0"><strong><input name="s4<?php echo $n;?>" type="text" id="s4<?php echo $n;?>" size="35" readonly="readonly" style="font-size:11px;background:#FFF; border:none; width:100%; color:#F00" value="<?php echo $present;?>"></strong></td>
          <?php }else { ?>
          <td align="center" style="padding:0"><strong><input name="s4<?php echo $n;?>" type="text" id="s4<?php echo $n;?>" size="35" readonly="readonly" style="font-size:11px;background:#FFF; border:none; font-style:inherit; width:100%; color:#00F" value="<?php echo $present;?>"></strong></td>
          <?php } ?>
        </tr>
        <?php
			}
		}
  ?>
        <input name="postn" type="hidden" value="<?php echo $n;?>">
      </table>
      <br />
      </td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
<br /><br />
</form>
</body>
</html>