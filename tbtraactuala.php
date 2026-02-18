<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtraactuala.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Actual";

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

if($_GET['action']=='selectuser'){
  getCookies();
  $empid=$_GET['empid'];
}else if($_GET['action']=="search"){
  getPOST();
  setCookies();
  
  echo "
  		<script language='javascript'>
  			window.location='tblstempinfa.php?action=finduser&callphp=tbtraactuala.php';
		</script>
		";
}else if($_GET['action']=="search2"){
  getPOST();
  $query="select * from `hr_tra`.`tbtraplana` where `hr_tra`.`tbtraplana`.`training_id`='$trainingid'";
  $mysql=mysql_query($query);
  $r=mysql_fetch_array($mysql);
  if($r){
    $empid=(!empty($r['moderator']))?$r['moderator']:$empid;
    $location=(!empty($r['location']))?$r['location']:$location;
    $dept=(!empty($r['deptid']))?$r['deptid']:$dept;
    $tra_title=(!empty($r['training_title']))?$r['training_title']:$tra_title;
    $datefr=(!empty($r['datefr']))?$r['datefr']:$datefr;
    $datetl=(!empty($r['datetl']))?$r['datetl']:$datetl;
    $timefr=(!empty($r['timefr']))?$r['timefr']:$timefr;
    $timetl=(!empty($r['timetl']))?$r['timetl']:$timetl;
	$from_date=substr($datefr,8,2)+0;
	$from_month=substr($datefr,5,2)+0;
	$from_years=substr($datefr,0,4);
	$to_date=substr($datefr,8,2)+0;
	$to_month=substr($datefr,5,2)+0;
	$to_years=substr($datefr,0,4);
	$from_hour=substr($timefr,0,2);
	$from_minute=substr($timefr,3,2);
	$to_hour=substr($timetl,0,2);
	$to_minute=substr($timetl,3,2);
	$institut=(!empty($r['institut']))?$r['institut']:$institut;
	$street=(!empty($r['street']))?$r['street']:$street;
	$city=(!empty($r['city']))?$r['city']:$city;
	$country=(!empty($r['country']))?$r['country']:$country;
	$mentor=(!empty($r['mentor']))?$r['mentor']:$mentor;
	$objective=(!empty($r['objective']))?$r['objective']:$objective;
	$desc=(!empty($r['description']))?$r['description']:$desc;
	$remark=(!empty($r['remark']))?$r['remark']:$remark;
	$count_emp=(is_null($r['emp_count'])==false)?$r['emp_count']:$count_emp;
  }
}else if($_GET["action"]=="select"){
  $query="select * from `hr_tra`.`tbtraactuala` where `hr_tra`.`tbtraactuala`.`training_id`='".$_GET["idtraining"]."'";
  $mysql=mysql_query($query);
  $r=mysql_fetch_array($mysql);
  if($r){
    $trainingid=(!empty($r['training_id']))?$r['training_id']:$trainingid;
    $empid=(!empty($r['moderator']))?$r['moderator']:$empid;
    $location=(!empty($r['location']))?$r['location']:$location;
    $dept=(!empty($r['deptid']))?$r['deptid']:$dept;
    $tra_title=(!empty($r['training_title']))?$r['training_title']:$tra_title;
    $datefr=(!empty($r['datefr']))?$r['datefr']:$datefr;
    $datetl=(!empty($r['datetl']))?$r['datetl']:$datetl;
    $timefr=(!empty($r['timefr']))?$r['timefr']:$timefr;
    $timetl=(!empty($r['timetl']))?$r['timetl']:$timetl;
	$from_date=substr($datefr,8,2)+0;
	$from_month=substr($datefr,5,2)+0;
	$from_years=substr($datefr,0,4);
	$to_date=substr($datefr,8,2)+0;
	$to_month=substr($datefr,5,2)+0;
	$to_years=substr($datefr,0,4);
	$from_hour=substr($timefr,0,2);
	$from_minute=substr($timefr,3,2);
	$to_hour=substr($timetl,0,2);
	$to_minute=substr($timetl,3,2);
	$institut=(!empty($r['institut']))?$r['institut']:$institut;
	$street=(!empty($r['street']))?$r['street']:$street;
	$city=(!empty($r['city']))?$r['city']:$city;
	$country=(!empty($r['country']))?$r['country']:$country;
	$mentor=(!empty($r['mentor']))?$r['mentor']:$mentor;
	$objective=(!empty($r['objective']))?$r['objective']:$objective;
	$desc=(!empty($r['description']))?$r['description']:$desc;
	$remark=(!empty($r['remark']))?$r['remark']:$remark;
	$count_emp=(is_null($r['emp_count'])==false)?$r['emp_count']:$count_emp;
  }
}else{
  getPOST();
}

if ($_POST['clear']=="clear") {clear(); }
else if ($_POST['save']=="save") { save(); }
else if ($_POST['delete']=="delete") {
	if ($fndmenu>0){
		if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	}else{
		$authorized=0;
	}
	
	if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
}         

function save() {
  global $msg;
  global $trainingid;
  global $empid;
  global $location;
  global $dept;
  global $tra_title;
  global $datefr;
  global $datetl;
  global $timefr;
  global $timetl;
  global $institut;
  global $street;
  global $city;
  global $country;
  global $mentor;
  global $objective;
  global $desc;
  global $remark;
  global $count_emp;
  global $now;
  global $keico_username;
  global $list;
  global $empids;
  global $names;
  global $companys;
  global $depts;
  global $titles;
  global $chks;
  global $fndmenu;
  global $arrmenuupd;
  global $arrmenuwrt;  
  global $hal;
  
  $query="SELECT * FROM `hr_tra`.`tbtraactuala` WHERE `hr_tra`.`tbtraactuala`.training_id='$trainingid'";
  $mysql=mysql_query($query);
  $row=@mysql_fetch_array($mysql);     
  if ($row)
  { 
   		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){
			$query="UPDATE `hr_tra`.`tbtraactuala` SET moderator='$empid', location='$name', deptid='$dept', training_title='$tra_title', ";
			$query.="datefr='$datefr', datetl='$datetl', timefr='$timefr', timetl='$timetl', institut='$institut', street='$street', ";
			$query.="city='$city', country='$country', mentor='$mentor', objective='$objective', description='$desc', remark='$remark', ";
			$query.="emp_count=$count_emp, updated='$now', username='$keico_username' WHERE `hr_tra`.`tbtraactuala`.`training_id`='$trainingid'";
			$aktif=1;
		}else{
			$msg="You don't have access to update data..";	
		}
  }else{
    	if ($fndmenu>0){
			if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){
			$query="INSERT INTO `hr_tra`.`tbtraactuala` VALUES ('$trainingid', '$empid', '$location', '$dept', '$tra_title', '$datefr', ";
			$query.="'$datetl', '$timefr', '$timetl', '$institut', '$street', 'city', 'country', '$mentor', '$objective', '$desc', ";
			$query.="'$remark', $count_emp, '$now', '$keico_username')";
			$aktif=0;
		}else{
			$msg="You don't have access to write data..";	
		}	
  }//end else
  
  $hasil=mysql_query($query);
  if ($hasil){
    if ($authorized==1){
	 	if($aktif==0){
			Log_User("Add", $hal, $trainingid);
		}else{
			Log_User("Update", $hal, $trainingid);
		}
		
		$msg="Save process success";
	
		$query="delete from `hr_tra`.`tbtraactemplista` where `hr_tra`.`tbtraactemplista`.`training_id`='$trainingid'";
		@mysql_query($query);
		
		for ($i=1;$i<=$list;$i++){
		  if ($chks[$i]=="c"){
			$query="INSERT INTO `hr_tra`.`tbtraactemplista` VALUES ('$trainingid', '".$empids[$i]."', '".$names[$i]."', '".$companys[$i];
			$query.="', '".$depts[$i]."', '".$titles[$i]."')";
			
			@mysql_query($query);
			
			$query="select * from `hr_emp`.`tbemptraininga` where `hr_emp`.`tbemptraininga`.empid='".$empids[$i]."' and ";
			$query="`hr_emp`.`tbemptraininga`.training_id='$trainingid' and `hr_emp`.`tbemptraininga`.datet='$datefr'";
			$mysql2=mysql_query($query);
			$row=mysql_fetch_array($mysql2);
			if(!$row){
			  $query="INSERT INTO `hr_emp`.`tbemptraininga` VALUES ('".$empids[$i]."', '$trainingid', '$tra_title', '$institut', ";
			  $query.="'$location', '$datefr', '', '$desc', 0, '$now', '$keico_username')";
			}else{
			  $query="update `hr_emp`.`tbemptraininga` set topic='$tra_title', address='$location', datet='$datefr', descr='$desc', ";
			  $query.="provider='$institut', updated='$now', username='$keico_username' where `hr_emp`.`tbemptraininga`.empid='";
			  $query.=$empids[$i]."' and `hr_emp`.`tbemptraininga`.training_id='$trainingid' and ";
			  $query.="`hr_emp`.`tbemptraininga`.datet='$datefr'";
			}
			
			@mysql_query($query);
		  }
		}
	}
  }else{ 
    if(empty($msg)){$msg="Save process fail";}
  }
}//end function

function delete(){
  global $msg;
  global $trainingid;
  global $hal;
  
  $query="DELETE FROM `hr_tra`.`tbtraactuala` WHERE `hr_tra`.`tbtraactuala`.`training_id`='$trainingid'";
  $hasil=mysql_query($query);  
  if ($hasil){
	clear(); 
  	$msg="Delete process success";
	
	$query="DELETE FROM `hr_tra`.`tbtraactualemplista` WHERE `hr_tra`.`tbtraactualemplista`.`training_id`='$trainingid'";
	
	$hasil=@mysql_query($query);
	if ($hasil){ Log_User("Delete", $hal, $location);clear(); $msg="Delete process success";}else{ $msg="Delete process fail";}
  }else{ 
  	$msg="Delete process fail";
  }
}

//***** CLEAR *************************************************************************
function clear(){
  global $msg;
  global $trainingid;
  global $empid;
  global $location;
  global $dept;
  global $tra_title;
  global $from_date;
  global $from_month;
  global $from_years;
  global $to_date;
  global $to_month;
  global $to_years;
  global $from_hour;
  global $from_minute;
  global $to_hour;
  global $to_minute;
  global $institut;
  global $street;
  global $city;
  global $country;
  global $mentor;
  global $objective;
  global $desc;
  global $remark;
  global $count_emp;
  global $empids;
  global $names;
  global $companys;
  global $depts;
  global $titles;
  global $chks;
  
  $empids=array();
  $names=array();
  $companys=array();
  $depts=array();
  $titles=array();
  $chks=array();
	
  $msg=""; $trainingid=""; $empid=""; $location=""; $dept=""; $tra_title=""; $from_date=""; $from_month=""; $from_years="";
  $to_date=""; $to_month=""; $to_years=""; $from_hour=""; $from_minute=""; $to_hour=""; $to_minute=""; $institut=""; $street="";
  $city=""; $country=""; $mentor=""; $objective=""; $desc=""; $remark=""; $count_emp="";
}

function getPOST(){
  global $msg;
  global $trainingid;
  global $empid;
  global $location;
  global $dept;
  global $tra_title;
  global $from_date;
  global $from_month;
  global $from_years;
  global $datefr;
  global $to_date;
  global $to_month;
  global $to_years;
  global $datetl;
  global $from_hour;
  global $from_minute;
  global $timefr;
  global $to_hour;
  global $to_minute;
  global $timetl;
  global $institut;
  global $street;
  global $city;
  global $country;
  global $mentor;
  global $objective;
  global $desc;
  global $remark;
  global $count_emp;
  global $list;
  global $empids;
  global $names;
  global $companys;
  global $depts;
  global $titles;
  global $chks;
	
  $trainingid=$_POST['trainingid'];
  $empid=$_POST['empid'];
  $location=$_POST['location'];
  $dept=$_POST['dept'];
  $tra_title=$_POST['training'];
  $from_date=(!empty($_POST['from_date']))?$_POST['from_date']:date("d")+0;
  $from_month=(!empty($_POST['from_month']))?$_POST['from_month']:date("m")+0;
  $from_years=(!empty($_POST['from_years']))?$_POST['from_years']:date("Y");
  $datefr=$from_years."-".$from_month."-".$from_date;
  $to_date=(!empty($_POST['to_date']))?$_POST['to_date']:date("d")+0;
  $to_month=(!empty($_POST['to_month']))?$_POST['to_month']:date("m")+0;
  $to_years=(!empty($_POST['to_years']))?$_POST['to_years']:date("Y");
  $datetl=$to_years."-".$to_month."-".$to_date;
  $from_hour=(!empty($_POST['from_hour']))?$_POST['from_hour']:date("h")+0;
  $from_minute=(!empty($_POST['from_minute']))?$_POST['from_minute']:date("i")+0;
  $timefr=$from_hour.":".$from_minute;
  $to_hour=(!empty($_POST['to_hour']))?$_POST['to_hour']:date("h")+0;
  $to_minute=(!empty($_POST['to_minute']))?$_POST['to_minute']:date("i")+0;
  $timetl=$to_hour.":".$to_minute;
  $institut=$_POST['institut'];
  $street=$_POST['street'];
  $city=$_POST['city'];
  $country=$_POST['country'];
  $mentor=$_POST['mentor'];
  $objective=$_POST['objective'];
  $desc=$_POST['desc'];
  $remark=$_POST['remark'];
  $count_emp=$_POST['count_emp'];  
  $list=$_POST["nocounter"];
  
  $empids=array();
  $names=array();
  $companys=array();
  $depts=array();
  $titles=array();
  $chks=array();
  
  for ($i=1;$i<=$list;$i++){
	  $chks[$i]=($_POST["chk".$i]=="on")?"c":"u";
	  $empids[$i]=$_POST["empid".$i];
	  $names[$i]=$_POST['name'.$i];
	  $companys[$i]=$_POST["company".$i];
	  $depts[$i]=$_POST["dept".$i];
	  $titles[$i]=$_POST["title".$i];
  }
}

function setCookies(){
  global $trainingid;
  global $empid;
  global $location;
  global $dept;
  global $tra_title;
  global $from_date;
  global $from_month;
  global $from_years;
  global $datefr;
  global $to_date;
  global $to_month;
  global $to_years;
  global $datetl;
  global $from_hour;
  global $from_minute;
  global $timefr;
  global $to_hour;
  global $to_minute;
  global $timetl;
  global $institut;
  global $street;
  global $city;
  global $country;
  global $mentor;
  global $objective;
  global $desc;
  global $remark;
  global $count_emp;
  
  setcookie("trainingid_actual",$trainingid,time()+60*60*24*100, "/");
  setcookie("location_actual",$location,time()+60*60*24*100, "/");
  setcookie("dept_actual",$dept,time()+60*60*24*100, "/");
  setcookie("tra_title_actual",$tra_title,time()+60*60*24*100, "/");
  setcookie("from_date_actual",$from_date,time()+60*60*24*100, "/");
  setcookie("from_month_actual",$from_month,time()+60*60*24*100, "/");
  setcookie("from_years_actual",$from_years,time()+60*60*24*100, "/");
  setcookie("to_date_actual",$to_date,time()+60*60*24*100, "/");
  setcookie("to_month_actual",$to_month,time()+60*60*24*100, "/");
  setcookie("to_years_actual",$to_years,time()+60*60*24*100, "/");
  setcookie("from_hour_actual",$from_hour,time()+60*60*24*100, "/");
  setcookie("from_minute_actual",$from_minute,time()+60*60*24*100, "/");
  setcookie("to_hour_actual",$to_hour,time()+60*60*24*100, "/");
  setcookie("to_minute_actual",$to_minute,time()+60*60*24*100, "/");
  setcookie("institut_actual",$institut,time()+60*60*24*100, "/");
  setcookie("street_actual",$street,time()+60*60*24*100, "/");
  setcookie("city_actual",$city,time()+60*60*24*100, "/");
  setcookie("country_actual",$country,time()+60*60*24*100, "/");
  setcookie("mentor_actual",$mentor,time()+60*60*24*100, "/");
  setcookie("objective_actual",$objective,time()+60*60*24*100, "/");
  setcookie("desc_actual",$desc,time()+60*60*24*100, "/");
  setcookie("remark_actual",$remark,time()+60*60*24*100, "/");
  setcookie("count_emp_actual",$count_emp,time()+60*60*24*100, "/");
}

function getCookies(){
  global $trainingid;
  global $empid;
  global $location;
  global $dept;
  global $tra_title;
  global $from_date;
  global $from_month;
  global $from_years;
  global $datefr;
  global $to_date;
  global $to_month;
  global $to_years;
  global $datetl;
  global $from_hour;
  global $from_minute;
  global $timefr;
  global $to_hour;
  global $to_minute;
  global $timetl;
  global $institut;
  global $street;
  global $city;
  global $country;
  global $mentor;
  global $objective;
  global $desc;
  global $remark;
  global $count_emp;
	
  $trainingid=$_COOKIE["trainingid_actual"];
  $location=$_COOKIE["location_actual"];
  $dept=$_COOKIE["dept_actual"];
  $tra_title=$_COOKIE["tra_title_actual"];
  $from_date=(!empty($_COOKIE["from_date_actual"]))?$_COOKIE["from_date_actual"]:date("d")+0;
  $from_month=(!empty($_COOKIE["from_month_actual"]))?$_COOKIE["from_month_actual"]:date("m")+0;
  $from_years=(!empty($_COOKIE["from_years_actual"]))?$_COOKIE["from_years_actual"]:date("Y");
  $to_date=(!empty($_COOKIE["to_date_actual"]))?$_COOKIE["to_date_actual"]:date("d")+0;
  $to_month=(!empty($_COOKIE["to_month_actual"]))?$_COOKIE["to_month_actual"]:date("m")+0;
  $to_years=(!empty($_COOKIE["to_years_actual"]))?$_COOKIE["to_years_actual"]:date("Y");
  $from_hour=(!empty($_COOKIE["from_hour_actual"]))?$_COOKIE["from_hour_actual"]:date("h")+0;
  $from_minute=(!empty($_COOKIE["from_minute_actual"]))?$_COOKIE["from_minute_actual"]:date("i")+0;
  $to_hour=(!empty($_COOKIE["to_hour_actual"]))?$_COOKIE["to_hour_actual"]:date("h")+0;
  $to_minute=(!empty($_COOKIE["to_minute_actual"]))?$_COOKIE["to_minute_actual"]:date("i")+0;
  $institut=$_COOKIE["institut_actual"];
  $street=$_COOKIE["street_actual"];
  $city=$_COOKIE["city_actual"];
  $country=$_COOKIE["country_actual"];
  $mentor=$_COOKIE["mentor_actual"];
  $objective=$_COOKIE["objective_actual"];
  $desc=$_COOKIE["desc_actual"];
  $remark=$_COOKIE["remark_actual"];
  $count_emp=$_COOKIE["count_emp_actual"];
}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Actual And Attendance</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">	
function gotolink(src){
  if (src=="2"){
    document.frmActual.action="tbtraactuala.php?action=search";
  }else{
	document.frmActual.action="tbtraactuala.php?action=search2";
  }
  
  document.frmActual.submit();
}

function tanyadel(){
  var norequest=document.getElementById("trainingid").value.replace(" ","");
  if (norequest!=""){
    if(confirm("Do yo want delete data ?")){
      return true;
    }else{
      return false;
    }
  }else{
    return false;
  }
}
	
function tanyasave(){
  var norequest=document.getElementById("trainingid").value.replace(" ","");
  
  if (norequest!=""){
    if(confirm("Do yo want to save data ?")){
      return true;
    }else{
      return false;
    }
  }else{			
    return false;
  }
}

function changeVal(){
	
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Actual And Attendance</span></p>
<form name="frmActual" action="tbtraactuala.php" method="post">
<table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="116" height="25" valign="top"><strong>Training ID</strong></td>
    <td width="286">
    <select name="trainingid" id="trainingid" onChange="gotolink('1')">
    <option></option>
    <?php
	  $query="select * from `hr_tra`.`tbtraplana`";
	  $mysql=mysql_query($query);
	  while($r=mysql_fetch_array($mysql)){
		$ya=($r['training_id']==$trainingid)?"selected":"";  
		echo "<option value='".$r['training_id']."' $ya> ".$r['training_id']."</option>";
	  }
	?>
    </select>
    </td>
    <td width="116" valign="top"><strong>Moderator</strong></td>
    <td width="406"><input name="empid" type="text" id="empid" readonly="readonly" value="<?php echo $empid;?>" />
      <input type="button" name="search2" id="search2" value="search" onClick="gotolink('2')" /></td>
    </tr>
  <tr>
    <td width="116" height="25" valign="top"><strong>Location</strong></td>
    <td width="286"><textarea name="location" cols="27" id="location" onKeyPress="return NotCharSpecial(event)"><?php echo $location;?></textarea></td>
    <td width="116" valign="top">&nbsp;</td>
    <td width="406" valign="top">&nbsp;</td>
    </tr>
  <tr>
    <td height="31" valign="top"><strong>Dept</strong></td>
    <td>
    <select name="dept" id="dept">
    <?php
      $query="SELECT * FROM `hr_atts`.`tbtdepta`";
	  $mysql=mysql_query($query);
	  while($r=mysql_fetch_array($mysql)){ 
	    $deptmy=$r['deptid'].','.$r['deptname'];
	    if ($r['deptid']== substr($dept,0,strpos($dept,","))) {$ya="selected";}else{$ya="";}
	?>
    <option value="<?php echo $deptmy; ?>" <?php echo $ya; ?>> <?php echo $deptmy; ?></option>
    <?php
	  }
	?>
    </select>
    </td>
    <td valign="top">&nbsp;</td>
    <td>&nbsp;</td>
    </tr>
  <tr>
    <td height="25" valign="top"><strong>Training Title</strong></td>
    <td colspan="3" valign="top">
    <input name="training" type="text" id="training" value="<?php echo $tra_title;?>" size="35" maxlength="50" onKeyPress="return NotCharSpecial(event)" />
    </td>
    </tr>
  <tr>
    <td height="25" valign="top"><strong>Date From</strong></td>
    <td valign="top">
    <select name="from_date" id="from_date">
    <?php
      for ($i=1;$i<=31;$i++)
      {
        if ($i==$from_date){$ya="selected";}else{$ya="";}
        $valday=(strlen($i)==1)?"0".$i:$i;
        print "<option value='$i' $ya> $valday</option>";
      }
    ?>
    </select>
    <select name="from_month" id="from_month">
    <?php
      for ($i=1;$i<=12;$i++){
        if ($from_month==$i){$ya="selected";}else{$ya="";}
        $monthname=date("F",mktime(0,0,0,$i+1,0,0));
        echo "<option value='$i' $ya> $monthname</option>";
      }
    ?>
    </select>
    <select name="from_years" id="from_years">
    <?php
      for ($i=2000;$i<=date("Y") + 5;$i++) {
        if ($i == $from_years) { $ya="selected";}else{$ya="";}
		print "<option value='$i'$ya> $i</option>";
      }
    ?>
    </select>
    </td>
    <td valign="top"><strong>Date Until</strong></td>
    <td>
    <select name="to_date" id="to_date">
    <?php
      for ($i=1;$i<=31;$i++)
      {
        if ($i==$to_date){$ya="selected";}else{$ya="";}
        $valday=(strlen($i)==1)?"0".$i:$i;
        print "<option value='$i' $ya> $valday</option>";
      }
    ?>
    </select>
    <select name="to_month" id="to_month">
    <?php
      for ($i=1;$i<=12;$i++){
        if ($to_month==$i){$ya="selected";}else{$ya="";}
        $monthname=date("F",mktime(0,0,0,$i+1,0,0));
        echo "<option value='$i' $ya> $monthname</option>";
      }
    ?>
    </select>
    <select name="to_years" id="to_years">
    <?php
      for ($i=2000;$i<=date("Y") + 5;$i++) {
        if ($i == $to_years) { $ya="selected";}else{$ya="";}
		print "<option value='$i'$ya> $i</option>";
      }
    ?>
    </select>
    </td>
    </tr>
  <tr>
    <td height="15" valign="top"><strong>Time From</strong></td>
    <td>
    <select name="from_hour" id="from_hour">
    <?php
	  for ($i=0;$i<=23;$i++){
		$hourfr=(strlen($i)==1)?"0".$i:$i;
		$ya=($i==$from_hour)?"selected":"";
	    echo "<option value='$i' $ya>$hourfr</option>";
	  }
	?>
    </select>
    &nbsp;:&nbsp;
    <select name="from_minute" id="from_minute">
    <?php
	  for ($i=0;$i<=55;){
		$minutefr=(strlen($i)==1)?"0".$i:$i;
		$ya=($i==$from_minute)?"selected":"";
	    echo "<option value='$i' $ya>$minutefr</option>";
		$i=$i + 5;
	  }
	?>
    </select>
    </td>
    <td><strong>Time Until</strong></td>
    <td>
    <select name="to_hour" id="to_hour">
    <?php
	  for ($i=0;$i<=23;$i++){
		$hourtl=(strlen($i)==1)?"0".$i:$i;
		$ya=($i==$to_hour)?"selected":"";
	    echo "<option value='$i' $ya>$hourtl</option>";
	  }
	?>
    </select>
    &nbsp;:&nbsp;
    <select name="to_minute" id="to_minute">
    <?php
	  for ($i=0;$i<=55;){
		$minutetl=(strlen($i)==1)?"0".$i:$i;
		$ya=($i==$to_minute)?"selected":"";
	    echo "<option value='$i' $ya>$minutetl</option>";
		$i=$i + 5;
	  }
	?>
    </select></td>
  </tr>
  <tr>
    <td height="15" valign="top"></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Institut Name</strong></td>
    <td valign="top">
    <input name="institut" type="text" id="institut" size="30" maxlength="30" value="<?php echo $institut;?>" onKeyPress="return NotCharSpecial(event)" />
    </td>
    <td valign="top"><strong>Objective</strong></td>
    <td valign="top"><textarea name="objective" cols="27" rows="3" id="objective" onKeyPress="return NotCharSpecial(event)"><?php echo $objective;?></textarea>
    </td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Street</strong></td>
    <td valign="top"><textarea name="street" cols="27" id="street" onKeyPress="return NotCharSpecial(event)"><?php echo $street;?></textarea></td>
    <td valign="top"><strong>Description</strong></td>
    <td valign="top"><textarea name="desc" cols="27" rows="3" id="desc" onKeyPress="return NotCharSpecial(event)"><?php echo $desc;?></textarea></td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>City</strong></td>
    <td valign="top"><input name="city" type="text" id="city" size="20" maxlength="20" value="<?php echo $city;?>" /></td>
    <td valign="top"><strong>Remark</strong></td>
    <td valign="top"><textarea name="remark" id="remark" cols="27" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $remark;?></textarea></td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Country</strong></td>
    <td valign="top"><input name="country" type="text" id="country" size="20" maxlength="20" value="<?php echo $country;?>" /></td>
    <td valign="top"><strong>No of Employee</strong></td>
    <td valign="top">
    <input name="count_emp" type="text" id="count_emp" size="7" maxlength="6" value="<?php echo $count_emp;?>" />
    </td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Mentor</strong></td>
    <td valign="top">
    <select name="mentor" id="mentor">
    <option></option>
    <?php
	  $query="select * from `hr_tra`.`tbtramentora`";
	  $mysql=mysql_query($query);
	  while($r=mysql_fetch_array($mysql)){
		$mymentor=$r['mentorid'].",".$r['name'];
		$ya=($mymentor==$mentor)?"selected":"";
	    echo "<option value='$mymentor' $ya> $mymentor</option>";
	  }
	?>
    </select>
    </td>
    <td valign="top">&nbsp;</td>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="15" valign="top"></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="25" valign="top"><div style='width:100px'><strong>Employee List</strong></div></td>
    <td colspan="3"><div style="height:400px; overflow:scroll">
    <table width="77%" border="1" cellspacing="2" cellpadding="2">
      <tr bgcolor="#F3F3F3">
        <td width="22">&nbsp;</td>
        <td width="108" align="center"><strong>Emp. ID</strong></td>
        <td width="150" align="center"><strong>Name</strong></td>
        <td width="120" align="center"><strong>Company</strong></td>
        <td width="229" align="center"><strong>Dept. ID</strong></td>
        <td width="229" align="center"><strong>Title</strong></td>
      </tr>
      <?php
	  	  $lock="readonly='readonly' style='background:#FFFFFF'";
	      $query="select * from `hr_emp`.`tbempinfa` order by companyid, deptid, titleid, empid asc";
		  $mysql=mysql_query($query);
		  $n=0;
		  while ($r=mysql_fetch_array($mysql)){
			if (empty($r['companyid']) || empty($r['deptid']) || empty($r['titleid'])){
			}else{ 
			  $n++;
			  $name2=$r['firstname'];
			  if(!empty($r['midname'])){$name2.=" ".$r['midname'];}
			  if(!empty($r['lastname'])){$name2.=" ".$r['lastname'];}
			  
			  if ($chks[$n]=="c"){$ya="checked";}else{$ya="";}
	  ?>
      <tr>
        <td align="center"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" <?php echo $ya;?>/></td>
        <td><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" size="18" <?php echo $lock;?> value="<?php echo $r['empid'];?>" /></td>
        <td><input name="name<?php echo $n;?>" type="text" id="name<?php echo $n;?>" size="22" <?php echo $lock;?> value="<?php echo $name2;?>" /></td>
        <td><input name="company<?php echo $n;?>" type="text" id="company<?php echo $n;?>" size="30" <?php echo $lock;?> value="<?php echo $r['companyid'];?>" /></td>
        <td><input name="dept<?php echo $n;?>" type="text" id="dept<?php echo $n;?>" size="25" <?php echo $lock;?> value="<?php echo $r['deptid'];?>" /></td>
        <td><input name="title<?php echo $n;?>" type="text" id="title<?php echo $n;?>" size="25" <?php echo $lock;?> value="<?php echo $r['titleid'];?>" /></td>
      </tr>
      <?php
		    }
		  }
	  ?>
    </table>
      <input name="nocounter" type="hidden" value="<?php echo $n;?>" /></div></td>
  </tr>
  <tr>
    <td height="5" valign="top"></td>
    <td></td>
    <td></td>
    <td></td>
  </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td colspan="3"><input type="submit" name="save" id="save" value="save" onClick="return tanyasave();" />
      <input type="submit" name="delete" id="delete" value="delete" onClick="return tanyadel();" />
      <input type="submit" name="clear" id="clear" value="clear" />
      <?php
      	if (!empty($msg)){
			echo "&nbsp;&nbsp;&nbsp;$msg";	
		}
	  ?></td>
    </tr>
</table>
<br /><br />
</form>
</body>
</html>