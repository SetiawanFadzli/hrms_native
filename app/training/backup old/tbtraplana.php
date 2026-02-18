<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtralistplana.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Plan";

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if ($_GET["action"] == "change"){
		$traininglist=$_POST['traininglist'];
		
		//tampilkan datanya
		$query1="select * from `hr_tra`.`tbtratraininga` where `trasubject`='$traininglist'";
		$mys=@mysql_query($query1);
		$rr=@mysql_fetch_array($mys);
		$provider=$rr['traprovider'];					
		$tracategory=explode(",",$rr['tracategory']);
		
		//get divsision dan dept
		$query="select * from `hr_tra`.`tbtracategorya` where `categoryid`='$tracategory[0]' and `categoryname`='$tracategory[1]'";
		$mys=@mysql_query($query);
		$r=@mysql_fetch_array($mys);			
		$listn=explode(",",$r['organization']);
		$div=$listn[0];
		$deptn=trim($listn[1]);
		$dept=$div.",".$deptn;
		
		
		$datet=$r['datet'];
		$datet2=$r['datet2'];
		$hour=$r['hour'];
		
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
	
	if ($datet=="")$datet=date('Y-m-d');
	if ($datet2=="")$datet2=date('Y-m-d');
	if ($hour=="")$hour="00:00";
	
	list($usec, $sec) = explode(" ",microtime());
	$usec = (string)$usec;
	$usec = substr ($usec, 3, 4);
	if ($trainingid=="")$trainingid="TRA-".date('Y-m-d')." ".$usec;
	
	function save() {
	  global $msg;	  
	  global $hal;
	  
	  $trainingid=$_POST['trainingid'];
	  $traininglist=$_POST['traininglist'];
	  $dept=$_POST['dept'];
	  $provider=$_POST['provider'];
	  $location=$_POST['location'];
	  $mentor=$_POST['mentor'];
	  $datet=$_POST['datet'];
	  $datet2=$_POST['datet2'];
	  $hour=$_POST['hour'];
	  $count_emp=$_POST['count_emp'];
	  $ta=$_POST['ta'];
	  	  
	  $query="SELECT * FROM `hr_tra`.`tbtraplana` WHERE `hr_tra`.`tbtraplana`.training_id='$trainingid'";
	  $mysql=@mysql_query($query);
	  $row=@mysql_fetch_array($mysql);     
	  if ($row)
	  { 
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$query="UPDATE `hr_tra`.`tbtraplana` SET moderator='$empid', location='$location', deptid='$dept', training_title='$tra_title', ";
			$query.="datefr='$datefr', datetl='$datetl', timefr='$timefr', timetl='$timetl', institut='$institut', street='$street', ";
			$query.="city='$city', country='$country', mentor='$mentor', objective='$objective', description='$desc', remark='$remark', ";
			$query.="emp_count=$count_emp, updated='$now', username='$keico_username' WHERE `hr_tra`.`tbtraplana`.`training_id`='$trainingid'";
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
			$query="INSERT INTO `hr_tra`.`tbtraplana` VALUES ('$trainingid', '$empid', '$location', '$dept', '$tra_title', '$datefr', ";
			$query.="'$datetl', '$timefr', '$timetl', '$institut', '$street', 'city', 'country', '$mentor', '$objective', '$desc', ";
			$query.="'$remark', $count_emp, '$now', '$keico_username')";
			$aktif=0;
		}else{
			$msg="You don't have access to write data..";	
		}
	  }//end else
	  
	  $hasil=@mysql_query($query);
	  if ($hasil){
		if ($authorized==1){
			if($aktif==0){
				Log_User("Add", $hal, $trainingid);
			}else{
				Log_User("Update", $hal, $trainingid);
			}
			
			$msg="Save process success";
		
			$query="delete from `hr_tra`.`tbtraplanemplista` where `hr_tra`.`tbtraplanemplista`.`training_id`='$trainingid'";
			@mysql_query($query);
			
			for ($i=1;$i<=$list;$i++){
			  if ($chks[$i]=="c"){
				$query="INSERT INTO `hr_tra`.`tbtraplanemplista` VALUES ('$trainingid', '".$empids[$i]."', '".$names[$i]."', '".$companys[$i];
				$query.="', '".$depts[$i]."', '".$titles[$i]."')";
				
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
	  
	  $query="DELETE FROM `hr_tra`.`tbtraplana` WHERE `hr_tra`.`tbtraplana`.`training_id`='$trainingid'";
	  
	  $hasil=@mysql_query($query);  
	  if ($hasil){
		clear(); 
		$msg="Delete process success";
		
		$query="DELETE FROM `hr_tra`.`tbtraplanemplista` WHERE `hr_tra`.`tbtraplanemplista`.`training_id`='$trainingid'";
		
		$hasil=@mysql_query($query);
		if ($hasil){ Log_User("Delete", $hal, $trainingid);clear(); $msg="Delete process success";}else{ $msg="Delete process fail";}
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
	
	?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<style>
body,td,th {
	color:#00F;
	font-family: Tahoma, Arial, Verdana;
	font-size:11px;
	margin-top: 0;
	margin-bottom: 0;
	margin-left: auto;
	margin-right: auto;
	padding-left: 10px;
	padding-right: 10px;
	margin-top:15px;
	margin-left:5px;
	margin-right:35px;
	font-weight: bold;
}
</style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Plan</title>


<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
function gotolink(){
  document.frmPlan.action="tbtraplana.php?action=search";
  document.frmPlan.submit();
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

	$(function() {
		$( "#datet" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datet2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datet2" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function show_sel(a){
	  var selected = "";
	  var intcount=0;
	  for (var i=0; i<a.options.length; i++){
		if (a.options[i].selected){
		  intcount++;	
		  selected += a.options[i].text + "\n"; 
		}
	  }
	  document.getElementById("ta").value = selected;
	  document.getElementById("count_emp").value = intcount;
	}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Planning Training</span></p>
<form name="frmPlan" action="tbtraplana.php?action=change" method="post">
<table width="888" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="123" height="25" valign="top"><strong>Training List</strong></td>
    <td colspan="3"><select name="traininglist" id="traininglist" onChange="frmPlan.submit();">
    <option>===Select Training List===</option>
    <?php
		$query="select * from `hr_tra`.`tbtratraininga` order by `tracategory`";
		$mys=@mysql_query($query);
		while ($r=@mysql_fetch_array($mys)){
			$trl=$r['trasubject'];
			$ya=(strtolower($trl)==strtolower($traininglist))?"selected":"";
			echo "<option value=\"".$trl."\" $ya> ".$trl."</option>";
		}
	?>
      </select>
      <input name="trainingid" type="text" id="trainingid" value="<?php echo $trainingid;?>" style="visibility:hidden"></td>
  </tr>
  <tr>
    <td height="31" valign="top"><strong>Div,Dept</strong></td>
    <td colspan="3"><input name="dept" type="text" id="dept" value="<?php echo $dept;?>" size="53" maxlength="50" readonly="readonly" />
      
    </td>
    </tr>
  <tr>
    <td height="25" valign="top"><strong>Provider  Name</strong></td>
    <td colspan="3" valign="top"><textarea cols="40" rows="3" readonly="readonly" id="provider" name="provider"><?php echo $provider;?>
        </textarea></td>
  </tr>
  <tr>
    <td height="25" valign="top">Location</td>
    <td colspan="3" valign="top"><textarea name="location" id="location" cols="40" rows="2"></textarea></td>
  </tr>
  <tr>
    <td height="25" valign="top">Mentor</td>
    <td colspan="3" valign="top"><select name="mentor" id="mentor">
      <option>==Select Mentor==</option>
      <?php
		$query="select * from `hr_tra`.`tbtramentora`";
		$mys=@mysql_query($query);
		while($r=@mysql_fetch_array($mys)){
			$mntrid=$r['name'];
			$ya=(strtolower($mntrid)==strtolower($mentorid))?"selected":"";
			echo "<option value=\"".$mntrid."\" $ya> ".$mntrid."</option>";
		}
	?>
    </select></td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Planned Date</strong></td>
    <td colspan="3" valign="top"><input type="text" name="datet" id="datet" value="<?php echo $datet;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
      <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet').focus();" align="top"> to
      <input type="text" name="datet2" id="datet2" value="<?php echo $datet2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
      <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datet2').focus();" align="top"></td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Hour</strong></td>
    <td colspan="3" valign="top"><input name="hour" type="text" id="hour" value="<?php echo $hour;?>" size="5" maxlength="5" /></td>
  </tr>
  <tr>
    <td height="15" valign="top"><strong>No of Employee</strong></td>
    <td colspan="3"><input name="count_emp" type="text" id="count_emp" size="2" maxlength="4" value="<?php echo $count_emp;?>" /></td>
  </tr>
  <tr>
    <td height="15" valign="top"><strong>Employee List</strong></td>
    <td colspan="3"><select name="sel" size="4" multiple id="lsbox" onChange="show_sel(this)" style="height:auto; width:auto" >
      <?php
			$query="select * from `hr_emp`.`tbempinfa` where substring(`divisionid`,1,".strlen($div).")='$div' and substring(`deptid`,1,".strlen($deptn).")='$deptn'";
			$mys=@mysql_query($query);
			while ($r=@mysql_fetch_array($mys)){
				$dd=$r['firstname']." ".$r['midname']." ".$r['lastname']."[".$r['empid']."]";
				echo "<option value=\"".$dd."\" $ya> ".$dd."</option>";
			}
		?>
    </select>
      <textarea cols="40" rows="3" readonly="readonly" id="ta" name="ta"><?php echo $traprovider;?>
        </textarea></td>
    </tr>
  <tr>
    <td height="5" valign="top"></td>
    <td width="353"></td>
    <td width="38"></td>
    <td width="410"></td>
  </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td colspan="3"><input type="submit" name="save" id="save" value="save" onClick="return tanyasave();" />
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