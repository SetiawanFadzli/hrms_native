<?php
  	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";

	getSystem();	
	
	$valuemenu="tbrctlistrequesta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Log Employee Request For Job Applicant";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbrctlistrequesta.php");exit();}

	if($_POST['save']){		
		getPOST();
		save();
	}elseif($_GET['action'] =='change'){
		getPOST();
	}elseif(getMyCookies("requestidrct")!=""){
		getCookies_requestid();
	}

	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		setAction();
	}


	if($_POST["title"] || getMyCookies("requestidrct")!="")
	{
		list($titleid,$b1)=explode(",",$title);
		$sqlquery="SELECT * FROM `tbttitlea_duties` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row1=0;
		$duties[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row1++;
			$duties[$row1]=$data['duties'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_skill` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row2=0;
		$skill[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row2++;
			$skill[$row2]=$data['skill'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_healthy` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row3=0;
		$health[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row3++;
			$health[$row3]=$data['Healthy'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_certific` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row4=0;
		$certific[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row4++;
			$certific[$row4]=$data['certific'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_educat` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row5=0;
		$education[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row5++;
			$education[$row5]=$data['educat'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_lang` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row6=0;
		$lang[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row6++;
			$lang[$row6]=$data['language'];
		}

		$sqlquery="SELECT * FROM `tbttitlea_experien` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		$row7=0;
		$experien[1]='';
		while($data=sql_fetch_array($Rquery)){
			$row7++;
			$experien[$row7]=$data['experien'];
		}

		$environ='';
		$specializ='';
		$role='';
		$nation='';
		$ethnic='';
		$religion='';
		$agerange1='';
		$agerange2='';
		$highrange1='';
		$highrange2='';
		$weightrange1='';
		$weightrange2='';
		$gender='';

		$sqlquery="SELECT * FROM `tbttitlea_attr` WHERE `titleid`='$titleid' ";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$environ=$data['wrkenvi']; 
			$specializ=$data['specializ'];
			$role=$data['role'];
			$nation=$data['nationality'];
			$ethnic=$data['ethnic'];
			$religion=$data['religion'];
			$agerange1=$data['agerange1'];
			$agerange2=$data['agerange2'];
			$highrange1=$data['highrange1'];
			$highrange2=$data['highrange2'];
			$weightrange1=$data['weightrange1'];
			$weightrange2=$data['weightrange2'];
			$gender=$data['gender'];
		}
	}
	
  	if($_POST["addrow1"] || $_POST["addrow2"] || $_POST["addrow3"] || $_POST["addrow4"] || $_POST["addrow5"] || $_POST["addrow6"] || $_POST["addrow7"]){
   		if($_POST["addrow1"]){ getPOST(); $row1++;}
  		if($_POST["addrow2"]){ getPOST(); $row2++;}
  		if($_POST["addrow3"]){ getPOST(); $row3++;}
		if($_POST["addrow4"]){ getPOST(); $row4++;}
		if($_POST["addrow5"]){ getPOST(); $row5++;}
		if($_POST["addrow6"]){ getPOST(); $row6++;}
		if($_POST["addrow7"]){ getPOST(); $row7++;}
  	} 

	function setAction(){
		global $requestid;global $empid;global $name_rq;global $company_rq;global $division_rq;global $dept_rq;
		global $title_rq;global $position_rq;
		
		$empid=$_GET["empid"];
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		$name_rq=$row['firstname'];
		$name_rq.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name_rq.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company_rq=$row['companyid'];
		$position_rq=$row['positionid'];
		if(strtolower($position_rq) == "001,director"){
			$division_rq="===All Branch===";
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "002,head division"){
			$division_rq=$row['divisionid'];
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "003,head department"){
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
			$title_rq="===All Branch===";
		}else{
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
			$title_rq=$row['titleid'];
		}
	}


function getCookies_requestid() {
		global $empid; global $name_rq; global $company_rq; global $position_rq; global $division_rq;
		global $dept_rq; global $title_rq; global $company; global $division; global $dept;
	  	global $title; global $updated; global $username; global $requestid;
	  	global $empstatus; global $numperson; global $rangesal1; global $rangesal2;

		$requestid=getMyCookies("requestidrct");
		//echo $requestid;
		$query="select * from `tbrctrequesta` where `requestid`='$requestid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if ($r){
				$empid=$r['empid'];
				$name_rq=$r['name_rq'];
				$company_rq=$r['company_rq'];
				$position_rq=$r['position_rq'];
				$division_rq=$r['division_rq'];
				$dept_rq=$r['dept_rq'];
	  			$title_rq=$r['title_rq'];
		  		$company=$r['company'];
		  		$division=$r['division'];
	  			$dept=$r['department'];
	  			$title=$r['title'];
		  		$updated=$r['updated'];
		  		$username=$r['username'];
	  			$empstatus=$r['empstatus'];
	  			$numperson=$r['numperson'];
		  		$rangesal1=$r['rangesal1'];
		  		$rangesal2=$r['rangesal2'];
		} // End if ($r){
} //End function getCookies() {

function getPOST(){		
		global $keico_username;global $now;global $msg;global $title; global $dept;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $division;global $company;
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;global $row7;
		
		global $skill;global $health; global $certific; global $education; global $lang; global $experien;
		global $environ; global $specializ; global $role; global $nation; global $ethnic; global $religion;
		global $agerange1; global $agerange2; global $highrange1; global $highrange2; global $weightrange1;
		global $weightrange2; global $duties; global $gender;

		global $empid; global $name_rq; global $company_rq; global $position_rq; global $division_rq;
		global $dept_rq; global $title_rq;global $requestid;

	  	global $empstatus; global $numperson; global $rangesal1; global $rangesal2;


		$requestid=(getMyCookies("requestidrct")!="")?getMyCookies("requestidrct"):date("YmdHis");
		$empid=$_POST["empid"];
		$name_rq=$_POST["name_rq"];
		$company_rq=$_POST["company_rq"];
		$position_rq=$_POST["position_rq"];
		$division_rq=$_POST["division_rq"];
		$dept_rq=$_POST["dept_rq"];
		$title_rq=$_POST["title_rq"];

		$title=$_POST['title'];
		$dept=$_POST['dept'];
		$company=$_POST['company'];
		$division=$_POST['division'];

		$empstatus=$_POST['empstatus'];
		$numperson=$_POST['numperson'];
  		$rangesal1=$_POST['rangesal1'];
  		$rangesal2=$_POST['rangesal2'];

		$row1=$_POST["row1"];
		$row2=$_POST["row2"];
		$row3=$_POST["row3"];
		$row4=$_POST["row4"];
		$row5=$_POST["row5"];
		$row6=$_POST["row6"];
		$row7=$_POST["row7"];
	
		for ($i=1;$i<=$row1;$i++){
	  		$duties[$i]=$_POST["duties".$i];
		}
	
		for ($i=1;$i<=$row2;$i++){
	 		 $skill[$i]=$_POST["skill".$i];
		}
	
		for ($i=1;$i<=$row3;$i++){
	  		$health[$i]=$_POST["health".$i];
		}
	
		for ($i=1;$i<=$row4;$i++){
	  		$certific[$i]=$_POST["certific".$i];
		}
	
		for ($i=1;$i<=$row5;$i++){
	  		$education[$i]=$_POST["education".$i];
		}
		for ($i=1;$i<=$row6;$i++){
	  		$lang[$i]=$_POST["lang".$i];
		}
	
		for ($i=1;$i<=$row7;$i++){
	  		$experien[$i]=$_POST["experien".$i];
		}

		$environ=$_POST['environ'];
		$specializ=$_POST['specializ'];
		$role=$_POST['role'];
		$nation=$_POST['nation'];
		$ethnic=$_POST['ethnic'];
		$religion=$_POST['religion'];
		$agerange1=$_POST['agerange1'];
		$agerange2=$_POST['agerange2'];
		$highrange1=$_POST['highrange1'];
		$highrange2=$_POST['highrange2'];
		$weightrange1=$_POST['weightrange1'];
		$weightrange2=$_POST['weightrange2'];
		$gender=$_POST['gender'];
 	} //end function getPOST(){

//***************************************************************************************************************	
//***************************************************************************************************************	
	function save() {		
		global $keico_username; global $now; global $msg; global $num;
		global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $hal; global $query; global $keyname;

		global $title; global $dept; global $division; global $company;
		global $requestid; global $empid; global $name_rq; global $company_rq; global $position_rq; global $division_rq;
		global $dept_rq; global $title_rq;

	  	global $empstatus; global $numperson; global $rangesal1; global $rangesal2;

		if (getMyCookies("requestidrct")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		}
		$authorized=1;
		//echo $requestid."<BR>";
			if ($authorized==1){
					$query="select * from `tbrctrequesta` where `requestid` = '$requestid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r){
						$query="UPDATE `tbrctrequesta` SET `requestid` = '$requestid',`empid` = '$empid',`name_rq` = '$name_rq',`company_rq` = '$company_rq',`position_rq` = '$position_rq',`division_rq` = '$division_rq',`dept_rq` = '$dept_rq',`title_rq` = '$title_rq',`company` = '$company',`division` = '$division',`department` = '$dept',`title` = '$title',`updated` = '$now',`username` = '$keico_username',`empstatus` = '$empstatus',`numperson` = '$numperson',`rangesal1` = '$rangesal1',`rangesal2` = '$rangesal2' WHERE `tbrctrequesta`.`requestid` = '$requestid'";
						//echo "$query<br>";
						sql_query($query);
						echo "<script language='javascript'>alert('Save process success..'); window.location='tbrctlistrequesta.php';</script>";
					}else{// End if($r){
						$query="INSERT INTO `tbrctrequesta` (`requestid`, `empid`, `name_rq`, `company_rq`, `position_rq`, `division_rq`, `dept_rq`, `title_rq`, `company`, `division`, `department`, `title`, `updated`, `username`, `empstatus`, `numperson`, `rangesal1`, `rangesal2`) VALUES ";
						$query.="('$requestid', '$empid', '$name_rq', '$company_rq', '$position_rq', '$division_rq', '$dept_rq', '$title_rq', '$company', '$division', '$department', '$title', '$now', '$keico_username', '$empstatus', '$numperson', '$rangesal1', '$rangesal2')";
						$hasil=sql_query($query);
					}

echo $query."<br>";
			}else{
				$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";
	  		}
	}// End function save() {
	
function deleteROW($requestid,$empid){
		$query="DELETE FROM `tbrctrequesta` WHERE `tbrctrequesta`.`requestid` = '$requestid' AND `tbrctrequesta`.`empid` = '&empid'";
		sql_query($query);

	} //End function deleteROW($id,$dept,$divisi,$company){
	
function cekID($requestid,$empid){
		global $num;
		
		$Rquery="SELECT * FROM `tbrctrequesta` WHERE `tbrctrequesta`.`requestid` = '$requestid' AND `tbrctrequesta`.`empid` = '&empid'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
}// End function cekID($id,$dept,$divisi,$company){

?>

<html>
<head>
<title>Recruitment -&gt; Process Payroll</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	function tanya(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a != ""){
			if(confirm("Are you sure want to process records ?!")){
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
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">NEW EMPLOYEE REQUEST</p>
<form method="POST" name="frmTable" action="tbrctrequesta.php?action=change">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1"><strong>Request By</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="136" height="25"><strong>Employee ID</strong></td>
        <td width="299" ><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="22">
          <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" /></td>
        <td width="163"><strong>Division</strong></td>
        <td width="226"><input name="division_rq" type="text" id="division_rq" size="34" value="<?php echo $division_rq;?>"></td>
      </tr>
      <tr>
        <td width="136" height="25"><strong>Name</strong></td>
        <td width="299" ><input name="name_rq" type="text" id="name_rq" value="<?php echo $name_rq; ?>" size="34"></td>
        <td width="163"><strong>Department</strong></td>
        <td><input name="dept_rq" type="text" id="dept_rq" size="34" value="<?php echo $dept_rq;?>"></td>
      </tr>
      <tr>
        <td height="25"><strong>Company</strong></td>
        <td><input name="company_rq" type="text" id="company_rq" size="34" value="<?php echo $company_rq;?>"></td>
        <td><strong>Title</strong></td>
        <td><input name="title_rq" type="text" id="title_rq" size="34" value="<?php echo $title_rq;?>"></td>
      </tr>
      <tr>
        <td width="136" height="25"><strong>Position</strong></td>
        <td><input name="position_rq" type="text" id="position_rq" size="34" value="<?php echo $position_rq;?>"></td>
        <td>&nbsp;</td>
        <td valign="top">&nbsp;</td>
      </tr>
    </table>
    <tr>
      <td height="5" colspan="4"></td>
    </tr>
  </div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    </td>
    </tr>
    <tr>
    <td height="5" colspan="4"></td>
  </tr>
  <table width="850" border="0" cellpadding="2" cellspacing="2">
    <tr>
      <td height="30" colspan="2" class="title_in_box1"><strong>Placement of New Employees</strong></td>
      </tr>
    <tr>
      <td height="5" colspan="2"></td>
      </tr>
    <tr>
      <td height="27"><strong>Number of Persons</strong></td>
      <td><input name="numperson" type="text" id="numperson" value="<?php echo $numperson; ?>" size="22"> 
        person</td>
    </tr>
    <tr>
      <td height="27"><strong>Ranges of Salary</strong></td>
      <td><input name="rangesal1" type="text" id="rangesal1" value="<?php echo $rangesal1; ?>" size="22"> 
        to 
          <input name="rangesal2" type="text" id="rangesal2" value="<?php echo $rangesal2; ?>" size="22"> 
          IDR (Rupiah)</td>
      </tr>
    <tr>
      <td height="27"><strong>Employee Status</strong></td>
      <td><select name="empstatus" id="empstatus">
        <option value=""></option>
            <?php 
				$arrStatus=array(1 => "1,Contract", "2,Permanent", "3,Honorer");
				for($i=1; $i <= count($arrStatus); $i++){
					$ya=(strtolower($empstatus)==strtolower($arrStatus[$i]))?"selected":"";
            		echo "<option value=\"".$arrStatus[$i]."\" $ya> ".$arrStatus[$i]."</option>";
				}
			?>
      </select></td>
      </tr>
    <tr>
      <td width="126" height="27"><strong>Company</strong></td>
      <td width="786"><select name="company" id="company"	 onChange="frmTable.submit();">
        <option value=""></option>
        <?php 
		  $query="select * from `tbtcompanya`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['companyid'].",".$r['companyname'];
			$ya=($comp==$company)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
      </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
    <tr>
      <td height="27"><strong>Division</strong></td>
      <td><select name="division" id="division" onChange="frmTable.submit();">
        <option value=""></option>
        <?php 
		  $query="select * from `tbtdivisiona` where branchfrid ='$company'";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$div=$r['divisionid'].",".$r['divisionname'];
			$ya=($div==$division)?"selected":"";
		    echo "<option value='$div' $ya> $div</option>";  
		  }
		?>
      </select>
        <span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
    <tr>
      <td height="27"><strong>Department</strong></td>
      <td><select name="dept" id="dept" onChange="frmTable.submit();">
        <option value=""></option>
        <?php 
		  $query="select * from `tbtdepta` where `branchfrid`='$division' and `companyid`='$company' ";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$dpt=$r['deptid'].",".$r['deptname'];
			$ya=($dpt==$dept)?"selected":"";
		    echo "<option value='$dpt' $ya> $dpt</option>";  
		  }
		?>
      </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
    <tr>
      <td height="27"><strong>Title</strong></td>
      <td><select name="title" id="title" onChange="frmTable.submit();">
        <option value=""></option>
        <?php 
		  $query="SELECT * FROM `tbttitlea` ";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$ttl=$r['titleid'].",".$r['titlename'];
			$ya=($ttl==$title)?"selected":"";
		    echo "<option value='$ttl' $ya> $ttl</option>";  
		  }
		?>
      </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*<span style="visibility:hidden"><strong>Request ID
        <input name="requestid" type="text" id="requestid" value="<?php echo $requestid; ?>" size="22" readonly>
        <style="visibility:hidden">auto increment</strong></span></span></td>
    </tr>
  </table>
</div>
<table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td width="912" height="5"></td>
    </tr>
  </table>

  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Duties &amp; Responsibility</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
            </tr>
          <?php
		  $row1=(intval($row1)==0)?1:intval($row1);
		  for ($i=1;$i<=$row1;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;"><input name="duties<?php echo $i;?>" type="text" id="duties<?php echo $i;?>" value="<?php echo $duties[$i];?>" style="width:100%" /></td>
            </tr>
          <?php
		  }
		?>
          </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow1" type="submit" value="add row" />
            <input type="hidden" name="row1" id="row1" value="<?php echo $row1;?>" />
          </div></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Skill and Knowledge</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
          </tr>
          <?php
		  $row2=(intval($row2)==0)?1:intval($row2);
		  for ($i=1;$i<=$row2;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="skill<?php echo $i;?>" id="skill<?php echo $i;?>">
            <option value="<?php echo $skill[$i];?>" selected></option>
            <?php 
		  $query="select * from `tbtskilla`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['skillid'].",".$r['descr'];
			$ya=($comp==$skill[$i])?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow2" type="submit" value="add row" />
            <input type="hidden" name="row2" id="row2" value="<?php echo $row2;?>" />
          </div></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Healhty &amp; Physical</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
          </tr>
          <?php
		  $row3=(intval($row3)==0)?1:intval($row3);
		  for ($i=1;$i<=$row3;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="health<?php echo $i;?>" id="health<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbthealtha`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['healthid'].",".$r['descr'];
			$ya=($comp==$health[$i])?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow3" type="submit" value="add row" />
            <input type="hidden" name="row3" id="row3" value="<?php echo $row3;?>" />
          </div></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Certification</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
          </tr>
          <?php
		  $row4=(intval($row4)==0)?1:intval($row4);
		  for ($i=1;$i<=$row4;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="certific<?php echo $i;?>" id="certific<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtcertifica`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['certificid'].",".$r['descr'];
			$ya=($comp==$certific[$i])?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow4" type="submit" value="add row" />
            <input type="hidden" name="row4" id="row4" value="<?php echo $row4;?>" />
          </div></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Education</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
          </tr>
          <?php
		  $row5=(intval($row5)==0)?1:intval($row5);
		  for ($i=1;$i<=$row5;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="education<?php echo $i;?>" id="education<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbteducationa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['eduid'].",".$r['descr'];
			$ya=($comp==$education[$i])?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow5" type="submit" value="add row" />
            <input type="hidden" name="row5" id="row5" value="<?php echo $row5;?>" />
          </div></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Language</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
          </tr>
          <?php
		  $row6=(intval($row6)==0)?1:intval($row6);
		  for ($i=1;$i<=$row6;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="lang<?php echo $i;?>" id="lang<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtlanga`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['langid'].",".$r['descr'];
			$ya=($comp==$lang[$i])?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow6" type="submit" value="add row" />
            <input type="hidden" name="row6" id="row6" value="<?php echo $row6;?>" />
          </div></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td width="848" height="30" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Experience</td>
      </tr>
      <tr>
        <td height="10"></td>
      </tr>
      <tr>
        <td height="27"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="95%" style="border:1px solid #CCCCCC;"><strong>Description</strong></td>
          </tr>
          <?php
		  $row7=(intval($row7)==0)?1:intval($row7);
		  for ($i=1;$i<=$row7;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="experien<?php echo $i;?>" id="experien<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtexperiena`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['experienid'].",".$r['descr'];
			$ya=($comp==$experien[$i])?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input name="addrow7" type="submit" value="add row" />
            <input type="hidden" name="row7" id="row7" value="<?php echo $row7;?>" />
          </div></td>
      </tr>
    </table>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="126" height="27"><strong>Work Environment</strong></td>
          <td width="786"><span style="vertical-align:top;color:#F00000">
            <select name="environ" id="environ"">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtenvirona`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['environid'].",".$r['descr'];
			$ya=($comp==$environ)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Specialization</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="specializ" id="specializ">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtspecializa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['specializid'].",".$r['descr'];
			$ya=($comp==$specializ)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Role</strong></td>
          <td><select name="role" id="role">
            <option value=""></option>
            <?php 
		  $query="select * from `tbtrolea`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['roleid'].",".$r['descr'];
			$ya=($comp==$role)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
          </select>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Gender</strong></td>
          <td><select name="gender" id="gender">
            <option value=""></option>
            <?php
				  	$arrgen=array(1=>"1,Male","2,Female");
					for ($i=1;$i<=count($arrgen);$i++){
						$ya=(strtolower($arrgen[$i])==strtolower($gender))?"selected":"";
						echo "<option value='".$arrgen[$i]."' $ya> ".$arrgen[$i]."</option>";
					}
				  ?>
          </select><span style="vertical-align:top;color:#F00000"> &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Age Ranges</strong></td>
          <td><input name="agerange1" id="agerange1" type="text" value="<?php echo $agerange1;?>" size="8"> 
            to 
            <input name="agerange2" id="agerange2" type="text" value="<?php echo $agerange2;?>" size="8"> 
          year(s)</td>
        </tr>
        <tr>
          <td height="27"><strong>High Ranges</strong></td>
          <td><input name="highrange1" id="highrange1" type="text" value="<?php echo $highrange1;?>" size="8">
to
  <input name="highrange2" id="highrange2" type="text" value="<?php echo $highrange2;?>" size="8"> 
  cm(s)</td>
        </tr>
        <tr>
          <td height="27"><strong>Weight Ranges</strong></td>
          <td><input name="weightrange1" id="weightrange1" type="text" value="<?php echo $weightrange1;?>" size="8">
to
  <input name="weightrange2" id="weightrange2" type="text" value="<?php echo $weightrange2;?>" size="8">
  Kg(s)</td>
        </tr>
        <tr>
          <td height="27"><strong>Nationality</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="nation" id="nation">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtnationa`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['nationid'].",".$r['descr'];
			$ya=($comp==$nation)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Ethnic</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="ethnic" id="ethnic">
              <option value=""></option>
              <?php 
		  $query="select * from `tbtethnica`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['ethnicid'].",".$r['descr'];
			$ya=($comp==$ethnic)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
            </select>
          &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Religion</strong></td>
          <td><span style="vertical-align:top;color:#F00000">
            <select name="religion" id="religion">
              <option value=""></option>
              <?php
				  	$arrrel=array(1=>"1,Islam","2,Kristen","3,Khatolik","4,Hindu","5,Budha");
					for ($i=1;$i<=count($arrrel);$i++){
						$ya=(strtolower($arrrel[$i])==strtolower($religion))?"selected":"";
						echo "<option value='".$arrrel[$i]."' $ya> ".$arrrel[$i]."</option>";
					}
				  ?>
            </select>
          &nbsp;&nbsp;&nbsp;optional</span></td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
      </table>
    </div>
  </div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden"></div>
<div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" class="title_in_box1"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" value="  reload  ">
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbrctlistrequesta.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Require</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</div>
<?php printListEmp("frmTable");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>