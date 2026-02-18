<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbaprparama.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Appraisal Parameter";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$stmntlst=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$lastnumber = 35;  //depand on number of field array

	$desc=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$stmnt=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$yn=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$weight=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	
	if ($_GET['action'] == "accesslist") {
		$appraisalid = $_POST['grpmenulista'];
		$ok_grpmenulista = "ok";

		$sqlquery="SELECT * FROM `hr_aprsl`.`tbaprparama` WHERE `tbaprparama`.`appraisalid`='$appraisalid' LIMIT 1";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ 
			$strdesc = $data[strdesc];

			$startdate=$data[datefr];
			$startdate_date='1';
			$startdate_month=substr($startdate,5,2);
			$startdate_years=substr($startdate,0,4);

			$enddate=$data[datetl];
			$enddate_date='28';
			$enddate_month=substr($enddate,5,2);
			$enddate_years=substr($enddate,0,4);

		} //end while($data=@mysql_fetch_array($Rquery)
	} //end if $_POST['ok_grpmenulista'

	else {
		$appraisalid = $_POST['appraisalid'];

		$strdesc = $_POST['strdesc'];

		$startdate_month=$_POST['startdate_month'];
		$startdate_years=$_POST['startdate_years'];
		$startdate=date("Y-m-d",mktime(0,0,0,(int)$_POST['startdate_month'],1,(int)$_POST['startdate_years']));

		$enddate_month=$_POST['enddate_month'];
		$enddate_years=$_POST['enddate_years'];
		$enddate=date("Y-m-d",mktime(0,0,0,(int)$_POST['enddate_month'],28,(int)$_POST['enddate_years']));

		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$desc[$i]=$_POST["desc$i"];
			$stmnt[$i]=$_POST["stmnt$i"];
			$yn[$i]=($_POST["yn$i"]=="on")?"checked":"unchecked";
			$weight[$i]=$_POST["weight$i"];
	 	} //next for i
	} //end else

	if ($_POST['save']=="save") {
		save();
    }
	
	if ($_POST['clear']=="clear") {
		clear();
    }

	if ($_POST['delete']=="delete") {
	if ($fndmenu>0){
		if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
	}else{
		$authorized=0;
	}
	
	if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
}

function delete() {
global $appraisalid;
global $hal;

		$sqlquery="DELETE FROM `hr_aprsl`.`tbaprparama` WHERE appraisalid ='$appraisalid' LIMIT 1";
    	$hasil=@mysql_query($sqlquery);
		if ($hasil)
	    	{ Log_User("Delete", $hal, $appraisalid); clear(); $msg="Data deleted";}
    	else
        	{ $msg="Delete fail";}
}

function save() {
global $appraisalid;
global $strdesc;
global $desc;
global $stmnt;
global $ynarr;
global $yn;
global $weight;
global $lastnumber;
global $startdate;
global $enddate;
  global $fndmenu;
  global $arrmenuupd;
  global $arrmenuwrt;
global $hal;

	for ($i=0;$i<=(int)$lastnumber;$i++) {
		$ynarr=$ynarr.substr($yn[$i],0,1);
 	} //next for i


	$sqlquery="SELECT * FROM `hr_aprsl`.`tbaprparama` WHERE appraisalid ='$appraisalid'";
    $Rquery=@mysql_query($sqlquery);
    $Rfetch=@mysql_fetch_array($Rquery);
    
	//echo var_dump($Rfetch);
	if ($Rfetch)
	    { 
          	if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="UPDATE `hr_aprsl`.`tbaprparama` SET `appraisalid` ='$appraisalid', `datefr` = '$startdate', `datetl` = '$enddate', `strdesc` = '$strdesc', `ynarr` = '$ynarr' ";
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery=$sqlquery.", desc$i = '$desc[$i]', weight$i = '$weight[$i]', stmnt$i = '$stmnt[$i]'";
				}
				$sqlquery=$sqlquery." WHERE `tbaprparama`.`appraisalid` ='$appraisalid'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
	} //end if ($Rfetch)
    else
        {
		  	if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="INSERT INTO `hr_aprsl`.`tbaprparama` (`appraisalid`, `datefr`, `datetl`, `strdesc`, `ynarr`";
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery=$sqlquery.",desc$i,weight$i,stmnt$i";
				}
				$sqlquery=$sqlquery.") VALUES ('$appraisalid', '$startdate', '$enddate', '$strdesc', '$ynarr'";
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery=$sqlquery.",'$desc[$i]','$weight[$i]','$stmnt[$i]'";
				}
				$sqlquery=$sqlquery.")";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}//echo $sqlquery;
	   } //end else
			
    	  $hasil=@mysql_query($sqlquery);
  if ($hasil)  { 
	if(empty($msg)){
		if($aktif==0){
			Log_User("Add", $hal, $appraisalid);
		}else{
			Log_User("Update", $hal, $appraisalid);
		}
		$msg="Save process success";
	}
  }else{
	if(empty($msg)){$msg="Save process fail";}
  }
} //end function save

function clear(){
global $appraisalid;
global $strdesc;
global $desc;
global $stmnt;
global $ynarr;
global $yn;
global $weight;

$appraisalid="";
$strdesc="";
$desc=array();
$stmnt=array();
$ynarr=array();
$weight=array();
}
?>
<html>
<head>
<title>Appraisal -> Parameter</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
</head>

<body>
<p><span class="organization">Appraisal -&gt;Appraisal Parameter </span></p>
        <form method="POST" action="tbaprparama.php" name="frmAprslParam">
            <table width="1007" height="84" border="0">
                <tr>
                    <th width="118" class="asADS" scope="row">Appraisal Id</th>
                    <td width="216"><input type="text" name="appraisalid" value="<?php echo $appraisalid; ?>"/></td>
                  <td width="332">
        Existing &nbsp;&nbsp;&nbsp;
            <select name="grpmenulista" id="grpmenulista" onChange="frmAprslParam.action='tbaprparama.php?action=accesslist';frmAprslParam.submit();">
            <option></option>
        <?php 
		$sqlquery="SELECT DISTINCT `hr_aprsl`.`tbaprparama`.`appraisalid` FROM `hr_aprsl`.`tbaprparama`";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){ ?>
          <?php if ($data[appraisalid] == $appraisalid) { ?>
          <option value="<?php echo $data[appraisalid]; ?>"  selected>  <?php echo $data[appraisalid]; ?></option>
          <?php } else {?>
          <option value="<?php echo $data[appraisalid]; ?>" >  <?php echo $data[appraisalid]; ?></option>
          <?php }} ?>
          </select>
</td>
                  <td width="26"></td>
                    <td width="293">&nbsp;</td>
                </tr>
                <tr>
                   <th width="118" class="asADS" scope="row">Description</th>
                   <td width="216"><input type="text" name="strdesc" value="<?php echo $strdesc; ?>"/></td>
                   <td width="332">&nbsp;</td>
                   <td width="26">&nbsp;</td>
                   <td width="293">&nbsp;</td>
                   
                <tr>
                  <th height="26" class="asADS" scope="row">Valid date</th>
                  <td bgcolor="#FFFFFF"><select class="textbox" name="startdate_month">
                    <option <?php if ($startdate_month==1) { print "selected ";}?>value=01>January</option>
                    <option <?php if ($startdate_month==2) { print "selected ";}?>value=02>February</option>
                    <option <?php if ($startdate_month==3) { print "selected ";}?>value=03>March</option>
                    <option <?php if ($startdate_month==4) { print "selected ";}?>value=04>April</option>
                    <option <?php if ($startdate_month==5) { print "selected ";}?>value=05>May</option>
                    <option <?php if ($startdate_month==6) { print "selected ";}?>value=06>June</option>
                    <option <?php if ($startdate_month==7) { print "selected ";}?>value=07>July</option>
                    <option <?php if ($startdate_month==8) { print "selected ";}?>value=08>August</option>
                    <option <?php if ($startdate_month==9) { print "selected ";}?>value=09>September</option>
                    <option <?php if ($startdate_month==10) { print "selected ";}?>value=10>October</option>
                    <option <?php if ($startdate_month==11) { print "selected ";}?>value=11>November</option>
                    <option <?php if ($startdate_month==12) { print "selected ";}?>value=12>December</option>
                  </select class="textbox">
                    <select class="textbox" name="startdate_years">
                      <?php
						for ($i=2000;$i<=date("Y");$i++)
						{
							if ($i == $startdate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
                  </select class="textbox"></td>
                  <td>Valid until &nbsp;&nbsp;&nbsp;                
                    <select class="textbox" name="enddate_month">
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
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                    <th height="40" colspan="5" class="asADS" scope="row"><span class="asADS">
                    <input type="submit" name="save" value="save">
                    <input type="submit" name="delete" id="delete" value="delete">
                    <input type="submit" name="clear" value="clear" ><?php if (!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
                    </span></th>
                </tr>
            </table>
<br />
		<?php

			echo "<table width=30% border=1>";
			echo  "<tr>";
			echo  "<td align=left valign=top style='padding:0'><table width=75% border=1 cellpadding=2 cellspacing=0>";
			echo  "<tr>";

					echo"<tr bgcolor='#DBDBFD'>";
					echo "<td width=1% height=25><div align=center class=style5>No</div></td>";
					echo "<td width=20% ><div align=center class=style5>Appraisal Component </div></td>";
					echo "<td width=20% ><div align=center class=style5>Variable </div></td>";
					echo "<td width=1% ><div align=center class=style5>Y/N </div></td>";
					echo "<td width=5% ><div align=center class=style5>Weight % </div></td>";
	  			    echo "</tr>";

$sqlquery="SELECT * FROM `hr_aprsl`.`tbaprstmntprma` ";
$Rquery=@mysql_query($sqlquery);
$stmntlstcnt = 0;
while($data=@mysql_fetch_array($Rquery)){ 
	$stmntlstcnt++;
	$stmntlst[$stmntlstcnt] = $data['stmnt'];
} //end while

if ($ok_grpmenulista=="ok") {
	$sqlquery="SELECT * FROM `hr_aprsl`.`tbaprparama` WHERE `appraisalid` ='$appraisalid' LIMIT 1";
	$Rquery=@mysql_query($sqlquery);
	while($data=@mysql_fetch_array($Rquery)){ 

		$ynarr=$data['ynarr'];

		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$desc[$i]=$data["desc$i"];
			$stmnt[$i]=$data["stmnt$i"];
			$weight[$i]=$data["weight$i"];

			$yn[$i]=(substr($ynarr,$i,1)=="c")?"checked":"unchecked";

				echo("<td><div align=\"center\">$i</div></td>");
				echo("<td><div align=\"left\" ><input type='text' name='desc$i' id='desc$i' value= '$desc[$i]' size='25'></div></td>");

				echo("</select></td>
				<td><div align=\"center\"> "."<select name='stmnt$i'>
				<option></option>");
				for ($j=1;$j<=$stmntlstcnt;$j++) {
					if ($stmntlst[$j] == $stmnt[$i]) {echo("<option selected>$stmntlst[$j]</option>");}
					else {echo("<option>$stmntlst[$j]</option>");}
				} //end for
				echo("</select></td>");
				echo("<td><div align=\"center\"> "." <input type='checkbox' name='yn$i' ".$yn[$i]."></td> ");
				echo("<td><div align=\"left\" ><input type='text' name='weight$i' id='weight$i' value='$weight[$i]' size='10'></div></td>");

			echo "</tr>";


		}//end for
	}//end while
}// end if ($ok_grpmenulista=="ok")
else {
	for ($i=1;$i<=$lastnumber;$i++) {
	
				echo("<td><div align=\"center\">$i</div></td>");
				echo("<td><div align=\"left\" ><input type='text' name='desc$i' id='desc$i' value= '$desc[$i]' size='25'></div></td>");

				echo("</select></td>
				<td><div align=\"center\"> "."<select name='stmnt$i'>
				<option></option>");
				for ($j=1;$j<=$stmntlstcnt;$j++) {
					if ($stmntlst[$j] == $stmnt[$i]) {echo("<option selected>$stmntlst[$j]</option>");}
					else {echo("<option>$stmntlst[$j]</option>");}
				} //end for
				echo("</select></td>");
				echo("<td><div align=\"center\"> "." <input type='checkbox' name='yn$i' ".$yn[$i]."></td> ");
				echo("<td><div align=\"left\" ><input type='text' name='weight$i' id='weight$i' value='$weight[$i]' size='10'></div></td>");

				echo "</tr>";


	}//end for ($i=1;$i<=$lastnumber;$i++)
} //end else
	echo "</table>";

	?>

		<span class="asADS">
        <input name="lastnumber" type="hidden" id="lastnumber" value="<?php echo $i; ?>">
        </span>
</form>
</body>
</html>
