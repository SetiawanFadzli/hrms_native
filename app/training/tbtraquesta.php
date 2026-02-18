<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtrarequesta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Questioner Editor";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_GET['action']=='selectuser') {
  		$empid=$_GET['empid'];
		$mysql=@mysql_query("select `firstname`, `midname`, `lastname` from `tbempinfa` where `empid`='$empid'");
		$r=@mysql_fetch_array($mysql);
		if (($r)&&($name=="*")){
			$name=$r[0];
			if($r[1]!=""){$name.=" ".$r[1];}
			if($r[2]!=""){$name.=" ".$r[2];}
		}else{$name="*";}
  		$titleid=(empty($_GET['titleid']))?"*":$_GET['titleid'];
  		$deptid=(empty($_GET['deptid']))?"*":$_GET['deptid'];
  		$assessment=(empty($_GET['assessment']))?"*":$_GET['assessment'];
  		$numberquest=(empty($_GET['numberquest']))?"*":$_GET['numberquest'];
	}
	else if (!empty($_GET['empid'])) {
  		$empid=(empty($_GET['empid']))?"*":$_GET['empid'];
		$name=(empty($_GET['name']))?"*":$_GET['name'];
		$mysql=@mysql_query("select `firstname`, `midname`, `lastname` from `tbempinfa` where `empid`='$empid'");
		$r=@mysql_fetch_array($mysql);
		if (($r)&&($name=="*")){
			$name=$r[0];
			if($r[1]!=""){$name.=" ".$r[1];}
			if($r[2]!=""){$name.=" ".$r[2];}
		}else{$name="*";}
		$titleid="*";$deptid="*";
	}// end else if (!empty($_GE

	else if (!empty($_POST['empid'])) {
		$empid=(empty($_POST['empid']))?"*":$_POST['empid'];
		$name=(empty($_POST['name']))?"*":$_POST['name'];
		$titleid=$_POST['titleid'];
		$deptid=$_POST['deptid'];

	  	$startdate_month=(empty($_POST['startdate_month']))?date("m"):$_POST['startdate_month'];
 	 	$startdate_years=(empty($_POST['startdate_years']))?date("Y"):$_POST['startdate_years'];
		$startdate=date("Y-m-d",mktime(0,0,0,(int)$startdate_month,1,(int)$startdate_years));

 	 	$enddate_month=(empty($_POST['enddate_month']))?date("m"):$_POST['enddate_month'];
 	 	$enddate_years=(empty($_POST['enddate_years']))?(date("Y")+5):$_POST['enddate_years'];
		$enddate=date("Y-m-d",mktime(0,0,0,(int)$enddate_month,1,(int)$enddate_years));

  		$assessment=(empty($_POST['assessment']))?"":$_POST['assessment'];
  		$numberquest=(empty($_POST['numberquest']))?"1":$_POST['numberquest'];

	  	$strdesc=(empty($_POST['strdesc']))?"":$_POST['strdesc'];
	  	$choicea=(empty($_POST['choicea']))?"":$_POST['choicea'];
	  	$choiceb=(empty($_POST['choiceb']))?"":$_POST['choiceb'];
	  	$choicec=(empty($_POST['choicec']))?"":$_POST['choicec'];
	  	$choiced=(empty($_POST['choiced']))?"":$_POST['choiced'];
	  	$choicee=(empty($_POST['choicee']))?"":$_POST['choicee'];
	  	$choicef=(empty($_POST['choicef']))?"":$_POST['choicef'];

	  	$weighta=(empty($_POST['weighta']))?"":$_POST['weighta'];
	  	$weightb=(empty($_POST['weightb']))?"":$_POST['weightb'];
 	 	$weightc=(empty($_POST['weightc']))?"":$_POST['weightc'];
 	 	$weightd=(empty($_POST['weightd']))?"":$_POST['weightd'];
 	 	$weighte=(empty($_POST['weighte']))?"":$_POST['weighte'];
 	 	$weightf=(empty($_POST['weightf']))?"":$_POST['weightf'];
	} //end else if (!empty($_POST['empid']
	else {
		$empid="*";
		$name="*";
		$titleid="*";
		$deptid="*";

	  	$startdate_month=date("m");
 	 	$startdate_years=date("Y");
		$startdate=date("Y-m-d",mktime(0,0,0,(int)$startdate_month,1,(int)$startdate_years));

 	 	$enddate_month=date("m");
 	 	$enddate_years=date("Y")+5;
		$enddate=date("Y-m-d",mktime(0,0,0,(int)$enddate_month,1,(int)$enddate_years));

  		$assessment="";
  		$numberquest="1";
	}// end else
	
	if ($_POST['addnew']=="add new question") {
		addnew();
    }

	$sqlquery="SELECT * FROM `tbtraquesta` WHERE `deptid`='$deptid' AND `titleid`='$titleid' AND `empid`='$empid' AND `assessment`='$assessment' ";
    $sqlquery.="AND `numberquest`='$numberquest' ";
	$Rquery=@mysql_query($sqlquery);
	if ($data=@mysql_fetch_array($Rquery)){
  		$strdesc=(empty($data['askdesc']))?"":$data['askdesc'];
  		$choicea=(empty($data['choicea']))?"":$data['choicea'];
  		$choiceb=(empty($data['choiceb']))?"":$data['choiceb'];
  		$choicec=(empty($data['choicec']))?"":$data['choicec'];
  		$choiced=(empty($data['choiced']))?"":$data['choiced'];
  		$choicee=(empty($data['choicee']))?"":$data['choicee'];
  		$choicef=(empty($data['choicef']))?"":$data['choicef'];

	  	$weighta=(empty($data['weighta']))?"":$data['weighta'];
	  	$weightb=(empty($data['weightb']))?"":$data['weightb'];
 	 	$weightc=(empty($data['weightc']))?"":$data['weightc'];
 	 	$weightd=(empty($data['weightd']))?"":$data['weightd'];
 	 	$weighte=(empty($data['weighte']))?"":$data['weighte'];
 	 	$weightf=(empty($data['weightf']))?"":$data['weightf'];
	} //end if ($Rfetch)

	if ($_POST['delete']=="delete question") {
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";}
    }

	if ($_POST['clear']=="clear") {
		clear();
    }


function clear() {
global $strdesc;

global $choicea;
global $choiceb;
global $choicec;
global $choiced;
global $choicee;
global $choicef;

global $weighta;
global $weightb;
global $weightc;
global $weightd;
global $weighte;
global $weightf;

  		$strdesc="";
  		$choicea="";
  		$choiceb="";
  		$choicec="";
  		$choiced="";
  		$choicee="";
  		$choicef="";

	  	$weighta="";
	  	$weightb="";
 	 	$weightc="";
 	 	$weightd="";
 	 	$weighte="";
 	 	$weightf="";

}// end function clear()

function delete(){
global $keico_username;
global $startdate;
global $enddate;
global $empid;
global $name;
global $titleid;
global $deptid;
global $assessment;
global $numberquest;
global $strdesc;

global $choicea;
global $choiceb;
global $choicec;
global $choiced;
global $choicee;
global $choicef;

global $weighta;
global $weightb;
global $weightc;
global $weightd;
global $weighte;
global $weightf;
global $hal;


	$sqlquery="SELECT * FROM `tbtraquesta` WHERE `deptid`='$deptid' AND `titleid`='$titleid' AND `empid`='$empid' AND `assessment`='$assessment' ";
    $sqlquery.="AND `numberquest`='$numberquest' ";
	$Rquery=@mysql_query($sqlquery);
    $Rfetch=@mysql_fetch_array($Rquery);
    
	//echo var_dump($Rfetch);
	if ($Rfetch)
	    { 
          	$sqlquery="DELETE FROM `tbtraquesta` WHERE `deptid`='$deptid' AND `titleid`='$titleid' AND `empid`='$empid' AND `assessment`='$assessment' ";
		    $sqlquery.="AND `numberquest`='$numberquest' ";
			$hasil=@mysql_query($sqlquery);
			if ($hasil){ Log_User("Delete", $hal, $empid." | ".$deptid." | ".$titleid." | ".$assessment);clear(); $msg="Delete process success";}else{ $msg="Delete process fail";}
	} //end if ($Rfetch)
}// end function delete

function addnew(){
global $keico_username;
global $startdate;
global $enddate;
global $empid;
global $name;
global $titleid;
global $deptid;
global $assessment;
global $numberquest;
global $strdesc;

global $choicea;
global $choiceb;
global $choicec;
global $choiced;
global $choicee;
global $choicef;

global $weighta;
global $weightb;
global $weightc;
global $weightd;
global $weighte;
global $weightf;
global $fndmenu;
global $arrmenuupd;
global $arrmenuwrt;
global $hal;

    $datefr="01"."-".$_POST['startdate_month']."-".$_POST['startdate_years'];
	$datetl=date("Y-m-d",mktime(0,0,0,$_POST['startdate_month'],"01",$_POST['startdate_years']));
	
	$sqlquery="SELECT * FROM `tbtraquesta` WHERE `deptid`='$deptid' AND `titleid`='$titleid' AND `empid`='$empid' AND `assessment`='$assessment' ";
    $sqlquery.="AND `numberquest`='$numberquest' ";
	$Rquery=@mysql_query($sqlquery);
    $Rfetch=@mysql_fetch_array($Rquery);
    
	//echo var_dump($Rfetch);
	if ($Rfetch){ 
		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
          	$sqlquery="UPDATE `tbtraquesta` SET `numberquest` = '$numberquest', `datefr` = '$datefr', `datetl` = '$datetl', `deptid` = '$deptid', `titleid` = '$titleid'";
		  	$sqlquery.=" , `empid` = '$empid', `assessment` = '$assessment', `askdesc` = '$strdesc', `choicea` = '$choicea', `choiceb` = '$choiceb', `choicec` = '$choicec'";
			$sqlquery.=" , `choiced` = '$choiced', `choicee` = '$choicee', `choicef` = '$choicef', `weighta` = '$weighta', `weightb` = '$weightb', `weightc` = '$weightc'";
			$sqlquery.=" , `weightd` = '$weightd', `weighte` = '$weighte', `weightf` = '$weightf', `updated` = '$now', `username` = '$keico_username'";
			$sqlquery.=" WHERE `deptid`='$deptid' AND `titleid`='$titleid' AND `empid`='$empid' AND `assessment`='$assessment' AND `numberquest`='$numberquest'";
		  	$aktif=1;
		}else{
			$msg="You don't have access to update data..";	
		}
	} //end if ($Rfetch)
    else{	
		if ($fndmenu>0){
			if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$sqlquery="INSERT INTO `tbtraquesta` (`numberquest`, `datefr`, `datetl`, `companyid`, `divisionid`, `deptid`, `titleid`, `empid`, `assessment`";
			$sqlquery.=", `askdesc`, `choicea`, `choiceb`, `choicec`, `choiced`, `choicee`, `choicef`, `weighta`, `weightb`, `weightc`, `weightd`, `weighte`, `weightf`";
			$sqlquery.=", `updated`, `username`) VALUES ('$numberquest', '$datefr', '$datetl', '', '', '$deptid', '$titleid', '$empid', '$assessment'";
			$sqlquery.=", '$strdesc', '$choicea', '$choiceb', '$choicec', '$choiced', '$choicee', '$choicef', '$weighta', '$weightb', '$weightc', '$weightd', '$weighte'";
			$sqlquery.=", '$weightf', '$now', '$keico_username')";
			$aktif=0;
		}else{
			$msg="You don't have access to write data..";	
		}
	} //end else

    	  $hasil=@mysql_query($sqlquery);
  if ($hasil){
  	if(empty($msg)){
  		if($aktif==0){
			Log_User("Add", $hal, $empid);
		}else{
			Log_User("Update", $hal, $empid." | ".$deptid." | ".$titleid." | ".$assessment);
		}
		$msg="Save process success";
	}
  }else{ 
  	if(empty($msg)){$msg="Save process fail";}
  }
}// end function addnew
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Questioner Editor</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

  <?php

?>
<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Questioner Editor</span></p>
<form method="POST" action="tbtraquesta.php" name="frmAprslParam">
<div id="container">
  <table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="25" colspan="4" valign="top"><strong>This Questioner is used to : </strong></td>
    </tr>
  <tr>
    <td width="116"><strong>Employee ID</strong></td>
    <td colspan="3"><input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly/> <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=tbtraquesta.php'"/></td>
  </tr>
  <tr>
    <td><strong>Name</strong></td>
    <td colspan="3"><input type="text" name="name" value="<?php echo $name; ?>" readonly size="32"/></td>
  </tr>
  <tr>
    <td><strong>Department</strong></td>
    <td width="270">
    <select name="deptid" id="deptid">
    <option>*</option>
    <?php
		$mysql=@mysql_query("select `tbtdepta`.`deptid`, `tbtdepta`.`deptname` from `tbtdepta`");
		while($r=@mysql_fetch_array($mysql)){
			$vardept=$r['deptid'].",".$r['deptname'];
			if($vardept==$deptid){$ya="selected";}else{$ya="";}
	?>
    <option value="<?php echo $r['deptid'].",".$r['deptname'];?>" <?php echo $ya;?>> <?php echo $r['deptid'].",".$r['deptname'];?></option>
	<?php
		}
	?>
    </select>    </td>
  <td width="94"><strong>Title</strong></td>
  <td width="394"><select name="titleid" id="select3">
    <option>*</option>
    <?php
		$mysql=@mysql_query("select * from `tbttitlea`");
		while($r=@mysql_fetch_array($mysql)){
			if($r['titleid'].",".$r['titlename']==$titleid){$ya="selected";}else{$ya="";}
	?>
    <option value="<?php echo $r['titleid'].",".$r['titlename'];?>" <?php echo $ya;?>> <?php echo $r['titleid'].",".$r['titlename'];?></option>
    <?php
		}
	?>
  </select></td>
  </tr>
  <tr>
    <td><strong>Valid date </strong></td>
    <td><select class="textbox" name="startdate_month">
      <?php
	  	for ($i=1;$i<=12;$i++){
			$nmmonth=date("F", mktime(0, 0, 0, $stardate_month, 1, 1980));
			$valmonth=(strlen($i) == 1)?"0".$i:$i;
			$ya=($i == $stardate_month+0)?"selected":"";
			echo "<option value='$valmonth' $ya> $nmmonth</option>";
		}
	  ?>
    </select class="textbox">
      <select class="textbox" name="startdate_years">
        <?php
						for ($i=2000;$i<=(date("Y")+2);$i++)
						{
							if ($i == $startdate_years) { print "<option selected>$i</option>";}
				else {print "<option>$i</option>";}
			}
		?>
      </select class="textbox">
    </td>
  <td><strong>Valid until : </strong></td>
    <td><select class="textbox" name="enddate_month">
      <option <?php if ($enddate_month==1) { print "selected ";}?>value=01>January</option>
      <option <?php if ($enddate_month==2) { print "selected ";}?>value=02>February</option>
      <option <?php if ($enddate_month==3) { print "selected ";}?>value=03>March</option>
      <option <?php if ($enddate_month==4) { print "selected ";}?>value=04>April</option>
      <option <?php if ($enddate_month==5) { print "selected ";}?>value=05>May</option>
      <option <?php if ($enddate_month==6) { print "selected ";}?>value=06>June</option>
      <option <?php if ($enddate_month==7) { print "selected ";}?>value=07>July</option>
      <option <?php if ($enddate_month==8) { print "selected ";}?>value=08>August</option>
      <option <?php if ($enddate_month==9) { print "selected ";}?>value=09>September</option>
      <option <?php if ($enddate_month==10) { print "selected ";}?>value=10>October</option>
      <option <?php if ($enddate_month==11) { print "selected ";}?>value=11>November</option>
      <option <?php if ($enddate_month==12) { print "selected ";}?>value=12>December</option>
    </select class="textbox">
      <select class="textbox" name="enddate_years">
        <?php
						for ($i=2000;$i<=2028;$i++)
						{
							if ($i == $enddate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
      </select class="textbox"></td>
  </tr>
  <tr>
    <td><strong>Training ID</strong></td>
    <td bgcolor="#FFFFFF">
    <select class="textbox" name="assessment">
      <?php
	  	$query="select * from `tbtraplana`";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			if(empty($assesment)){$assesment=$r['training_id'];}
			$ya=($assessment==$r['training_id'])?"selected":"";
	  ?>
      <option value="<?php echo $r['training_id'];?>" <?php echo $ya;?>> <?php echo $r['training_id'];?></option>
      <?php
		}
	  ?>
    </select class="textbox">
    </td>
  <td bgcolor="#FFFFFF"><span class="asADS">
    <input type="submit" name="refresh" value="   refresh   " />
  </span></td>
    <td bgcolor="#FFFFFF"><span class="asADS">
    </span></td>
  </tr>
</table>
  <p>
    <input type="submit" name="addnew" value="add new question" />
    <input type="submit" name="delete" id="delete2" value="delete question" />
    <input type="submit" name="clear" value="clear" />
	<input type="button" name="viewquestion" value="view question" onClick="window.location='report/rpttraquesta.php?action=<?php echo "selectuser&empid=$empid&deptid=$deptid&titleid=$titleid&numberquest=$numberquest&askdesc=$askdesc&assessment=$assessment";?>'" /><span class="asADS"><td>&nbsp;</td>
  </span></p>
  <table width="1064" border="1" cellpadding="2" cellspacing="2">

    <tr>
      <td width="21" height="30"><select class="textbox" name="numberquest">
        <?php
			for ($i=1;$i<=60;$i++)
				{
					if ($i == $numberquest) { print "<option selected>$i</option>";}
					else {print "<option>$i</option>";}
				}// end for ($i=1;$i<=60
		?>
      </select class="textbox"></td>
      <td colspan="4"> <input name="strdesc" type="text" value="<?php echo $strdesc; ?>" size="150" maxlength="255" onKeyPress="return NotCharSpecial(event)"/> </td>
    </tr>
    <tr>
      <td width="21" height="30"><strong>weight</strong></td>
      <td width="14"><input name="weighta" type="text" value="<?php echo $weighta; ?>" size="4" maxlength="4" style="text-align:center" onKeyPress="return NumberOnly(event)"/></td>
      <td width="42"><strong>a</strong></td>
      <td width="951"><input name="choicea" type="text" value="<?php echo $choicea; ?>" size="100" maxlength="100" onKeyPress="return NotCharSpecial(event)"/></td>
    </tr>
    <tr>
      <td height="30"><strong>weight</strong></td>
      <td><input name="weightb" type="text" value="<?php echo $weightb; ?>" size="4" maxlength="4" style="text-align:center" onKeyPress="return NumberOnly(event)"/></td>
      <td><strong>b</strong></td>
      <td><input name="choiceb" type="text" value="<?php echo $choiceb; ?>" size="100" maxlength="100" onKeyPress="return NotCharSpecial(event)"/></td>
    </tr>
    <tr>
      <td height="30"><strong>weight</strong></td>
      <td><input name="weightc" type="text" value="<?php echo $weightc; ?>" size="4" maxlength="4" style="text-align:center" onKeyPress="return NumberOnly(event)"/></td>
      <td><strong>c</strong></td>
      <td>      <input name="choicec" type="text" value="<?php echo $choicec; ?>" size="100" maxlength="100" onKeyPress="return NotCharSpecial(event)"/></td>
    </tr>
    <tr>
      <td height="30"><strong>weight</strong></td>
      <td><input name="weightd" type="text" value="<?php echo $weightd; ?>" size="4" maxlength="4" style="text-align:center" onKeyPress="return NumberOnly(event)"/></td>
      <td><strong>d</strong></td>
      <td>      <input name="choiced" type="text" value="<?php echo $choiced; ?>" size="100" maxlength="100" onKeyPress="return NotCharSpecial(event)"/></td>
    </tr>
    <tr>
      <td height="30"><strong>weight</strong></td>
      <td bgcolor="#FFFFFF"><input name="weighte" type="text" value="<?php echo $weighte; ?>" size="4" maxlength="4" style="text-align:center" onKeyPress="return NumberOnly(event)"/></td>
      <td bgcolor="#FFFFFF"><strong>e</strong></td>
      <td bgcolor="#FFFFFF"><input name="choicee" type="text" value="<?php echo $choicee; ?>" size="100" maxlength="100" onKeyPress="return NotCharSpecial(event)"/></td>
    </tr>
    <tr>
      <td height="30"><strong>weight</strong></td>
      <td><input name="weightf" type="text" value="<?php echo $weightf; ?>" size="4" maxlength="4" onKeyPress="return NumberOnly(event)"/></td>
      <td><strong>f</strong></td>
      <td><input name="choicef" type="text" value="<?php echo $choicef; ?>" size="100" maxlength="100" onKeyPress="return NotCharSpecial(event)"/></td>
    </tr>
  </table>
  </div>
  </form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
<p>&nbsp;</p>
<table width="765" border="1" id="tbempcareera">
<tr>
<td height="25" colspan="4" bgcolor="#CCCCCC"><strong>Questioner List </strong>
<tr>
<td width="42" height="25"  bgcolor="#CCCCCC"><strong>No</strong></td>
<td  bgcolor="#CCCCCC"><b>Questioner Description </b></td>
<td width="95" align="center" bgcolor="#CCCCCC"><b>Select</b></td>
</tr>

<?php
//***** TABLE LIST *************************************************************************
// hitung total halaman

$valuemenu = "tbtraquesta.php";

$Rlimit = 10;
$page = @$_GET['page'];
if (empty($page)){
	$position = 1;
	$page = 1;
	}
else {
	$position = ($page * $Rlimit)-$Rlimit+1;
}

$SQLWHERE="";

if ($deptid!="*"){
	$SQLWHERE.="`deptid`='$deptid'";
}

if ($titleid!="*"){
	if (!empty($SQLWHERE)){
		$SQLWHERE.=" AND `titleid`='$titleid'";
	}else{
		$SQLWHERE.="`titleid`='$titleid'";
	}
}

if ($empid!="*"){
	if (!empty($SQLWHERE)){
		$SQLWHERE.=" AND `empid`='$empid'";
	}else{
		$SQLWHERE.="`empid`='$empid'";
	}
}

if (!empty($assessment)){
	if (!empty($SQLWHERE)){
		$SQLWHERE.=" AND `assessment`='$assessment'";
	}else{
		$SQLWHERE.="`assessment`='$assessment'";
	}
}

if (!empty($SQLWHERE)){$SQLWHERE=" WHERE ".$SQLWHERE;}
$sqlquery="SELECT * FROM `tbtraquesta`";
$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
$inccolor+=1; $modcolor=$inccolor%2;

if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	{	
	if ($modcolor==0) { echo"<tr bgcolor='#FFFFFF'>";}
	else { echo"<tr bgcolor='#CCFFFF'>";}
	echo"<td>$data[numberquest]"."<br></td>";
	echo"<td>$data[askdesc]"."<br></td>";
	echo"<td><div align=\"center\"><a href='tbtraquesta.php?action=selectuser&empid=$data[empid]&deptid=$data[deptid]&titleid=$data[titleid]&numberquest=$data[numberquest]&askdesc=$data[askdesc]&assessment=$data[assessment]'>Select</a></div></td>";
	echo"</tr>";
	
	}// end if (($inccolor>=$posi
}// end while($data=mysql_fet
?>
</table>
<p>
<?php


$Rcount=@mysql_num_rows($Rquery);
$Rpages = ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";


// link ke halaman sebelumnya Prev
if($page > 1){
	$prev = $page - 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev\"><< Prev </a>";
}
else echo " << Prev ";
// menampilkan halaman 1 2 3 4 5 ...
for ($i = 1; $i <=$Rpages;$i++){
if($i != $page){
echo "<a href=\"$_SERVER[PHP_SELF]?page=$i\"> $i </a>";
}
else {echo (" $i ");}
}

// menampilkan halaman berikutnya Next

if($page < $Rpages){
	$next = $page + 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?page=$next\"> Next >> </a>";
	}
else echo " Next >>";

?>
</p>

</body>
</html>