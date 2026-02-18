<?php
	include "function_file/function_getsys.php";
	getSystem();	
	$valuemenu="tbseccompaccessa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Admin Access Employee";
	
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
	
	function Log_Change($change, $modul){
		global $keico_username;
		
		if(!is_dir("log")){
			$dircr=mkdir("log", 0700);
		}
		
		$dateact=date("Y-m-d");
		$timet=date("H:i:s");
		$nw=date("Ymd");
		
		$name_file="log/log_change".$nw.".txt";
		
		if(file_exists($name_file)){
			$fo=fopen($name_file,"r");
			$fr=fread($fo, filesize($name_file));
			fclose($fo);
			
			$fo=fopen($name_file,"w");
			$wrtline = $fr."\n".$keico_username.", ".$modul.", ".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}else{
			$fo=fopen($name_file,"w");
			$wrtline = $keico_username.", ".$modul.", ".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}		
		
		/*$query="insert into `tbsecactivity` values ('$keico_username', '$dateact', '$timet', '$modul', '$activity', '$keyid')";
		sql_query($query);*/
	}
	
	$keico_username = strtolower(getMyCookies("keico_username"));
	$now=date("Y-m-d");

	$sectionstatus=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$sectionid=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$sectionname=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$active=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$approved=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$grppt=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$grpdiv=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$grpdept=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	
	if ($_GET['action'] == "accesslist") {
		$grpcompaccessa = $_POST['grpcomplista'];
		$ok_grpcomplista = "ok";
	} else {
		$grpcompaccessa = $_POST['grpcompaccessa'];
	} 
	
	$lastnumber = intval($_POST['lastnumber']);
	$activebox = $_POST['activebox'];
	$unactivebox = $_POST['unactivebox'];

	for ($i=1;$i<=$lastnumber;$i++) {
		$sectionstatus[$i]=$_POST["sectionstatus".$i];
		$sectionid[$i]=$_POST["sectionid".$i];
		$sectionname[$i]=$_POST["sectionname".$i];
		$approved[$i]=$_POST["approved".$i];
		$grppt[$i]=$_POST["grppt".$i];
		$grpdiv[$i]=$_POST["grpdiv".$i];
		$grpdept[$i]=$_POST["grpdept".$i];
	 
		if ($ok_grpcomplista == "ok") {
			$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa' AND 
					  `sectionstatus`='".$sectionstatus[$i]."' AND `sectionid`='".$sectionid[$i]."' 
					  AND `sectionname`='".$sectionname[$i]."'";

			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 					
				$active[$i]=(strtolower($data['active'])=="c")?"checked":"";
				$approved[$i]=(strtolower($data['approved'])=="c")?"checked":"";
			} 
		} else {
			$active[$i]=($_POST["active".$i]=="on")?"c":"u";
			$approved[$i]=($_POST["approved".$i]=="on")?"c":"u";
		}
	 }
	if ($_POST['save']) {
		//if(strtolower($grpcompaccessa)!="admin"){save();}else{$msg="Group Name not valid..";}
		save();
    }

	if ($_POST['delete']) delete();
	
	if ($_POST['clear']) clear();
	
	function delete() {
		global $msg; global $grpcompaccessa; global $hal;
	
		$sqlquery="DELETE FROM `tbseccompaccessa` WHERE `grpcompaccessa` = '$grpcompaccessa' ";    
		$hasil=sql_query($sqlquery);
		if($hasil){
			Log_Change("Delete Group Access Employee -> $grpcompaccessa", $hal);
			clear();
			$msg="Delete process success.";
		}
	}
	
	function save() {
		global $keico_username;	global $now; global $sectionstatus;	global $sectionid; global $sectionname;
		global $active;	global $grpcompaccessa; global $lastnumber;	global $approved; global $hal; global $msg;
		global $grppt; global $grpdiv; global $grpdept;
		
		
		$sqlquery="DELETE FROM `tbseccompaccessa` WHERE `grpcompaccessa` = '$grpcompaccessa' ";  
		
		$Rquery=sql_query($sqlquery);
			
		if ($grpcompaccessa != "") {
			$n=0; $y=0;
			
			for ($i=1;$i<=$lastnumber;$i++) {
				if ($sectionstatus[$i]<>""){
					$sqlquery="INSERT INTO `tbseccompaccessa` (`grpcompaccessa`, `sectionstatus`, `sectionid`, 
							  `sectionname`, `active`, `approved`, `updated`, `userupdated`, `grppt`, `grpdiv`, 
							  `grpdept`) VALUES ('$grpcompaccessa', '".$sectionstatus[$i]."', '".$sectionid[$i]."', 
							  '".$sectionname[$i]."', '".$active[$i]."', '".$approved[$i]."', '$now', '$keico_username', 
							  '".$grppt[$i]."','".$grpdiv[$i]."','".$grpdept[$i]."') ";
					$hasil=sql_query($sqlquery);
					
					if($hasil) $y++; else $n++;
				}
			} 
			
			if($n == 0){
				Log_Change("Add/Update Group Access Employee -> $grpcompaccessa", $hal);
				$msg="Save process success.";
			}else if($n > 0 && $y > 0){
				Log_Change("Add/Update Group Access Employee -> $grpcompaccessa", $hal);
				$msg="Save process success with errors.";
				if($n!=0) $msg.=" But, discovered the error as much as ".$n;
			}else if($y == 0){
				$msg="Save process failed.";
			}
		} else { 
			$msg="Save process failed.";
		}
	}
	
	function clear(){
		global $active; global $sectionstatus; global $sectionid; global $sectionname; global $grpcompaccessa;
		global $lastnumber; global $approved;
	  
		$grpcompaccessa="";
	  
		for($i=1;$i<=$lastnumber;$i++){
			$sectionstatus[$i]="";
			$sectionid[$i]="";
			$sectionname[$i]="";
			$active[$i]="unchecked";
			$approved[$i]="unchecked";
		}
	}

	if(strtolower($keico_username) != "admin") $readonly=" style=\"background:#FFF;\" readonly=\"readonly\"";

	
	function get_company(){
		global $p; global $sectionstatus; global $sectionid; global $sectionname; global $grppt; global $grpdiv;global $grpdept;
		
		$p=0;
		$resultcomp = sql_query("SELECT * FROM `tbtcompanya` order by `companyid`");		
		while($comp = sql_fetch_array($resultcomp)){
			//echo '<ul>';	
				$p++;
				$sectionstatus[$p] = "company";
				$sectionid[$p]=$comp['companyid'];
				$sectionname[$p]=$comp['companyname'];	
				$grppt[$p]=$comp['companyid'].",".$comp['companyname'];	
				//echo '<li>'.$comp['companyname'].'</li>';			
				get_division($comp['companyid'].",".$comp['companyname'], 0);
			//echo '</ul>';
		}
    }
	
	function get_division($parent, $level = 1){
		global $p; global $sectionstatus; global $sectionid; global $sectionname;global $grppt;global $grpdiv;global $grpdept;
		$resultdiv = sql_query("SELECT * FROM `tbtdivisiona` WHERE `branchfrid` = '$parent' order by `divisionid`");
		while ($div= sql_fetch_array($resultdiv)){
			//echo '<ul>';
				$p++;
				$sectionstatus[$p] = "division";
				$sectionid[$p]=$div['divisionid'];
				$sectionname[$p]=$div['divisionname'];
				$grppt[$p]=$parent;
				$grpdiv[$p]=$div['divisionid'].",".$div['divisionname'];	
				//echo '<li>'.$div['divisionname'].'</li>';			
				get_department($parent,$div['divisionid'].",".$div['divisionname'], $level+1);
			//echo '</ul>';
		}
    }
	
	function get_department($parent,$parent1, $level = 2){
		global $p; global $sectionstatus; global $sectionid; global $sectionname; global $grppt; 
		global $grpdiv; global $grpdept;
		
		$query="SELECT * FROM `tbtdepta` WHERE `branchfrid` = '$parent1' and `companyid`=
			   '$parent' order by `deptid`";
		$resultdept = sql_query($query);
		while ($dept= sql_fetch_array($resultdept)){
			$p++;
			$sectionstatus[$p] = "dept";
			$sectionid[$p]=$dept['deptid'];
			$sectionname[$p]=$dept['deptname'];
			$grppt[$p]=$parent;
			$grpdiv[$p]=$parent1;
			$grpdept[$p]=$dept['deptid'].",".$dept['deptname'];			
			get_title($parent,$parent1,$dept['deptid'].",".$dept['deptname'], $level+1);
		}
    }
	
	function get_title($parent,$parent1,$parent2, $level = 3){	
		global $p; global $sectionstatus; global $sectionid; global $sectionname; global $grppt; 
		global $grpdiv; global $grpdept;
		
		$resulttit = sql_query("SELECT * FROM `tbttitlea` WHERE `branchfrid` = '$parent2' and `companyid`='$parent' and 
		`division`='$parent1'");
		while ($title= sql_fetch_array($resulttit)){
			//echo '<ul>';	
				$p++;
				$sectionstatus[$p] = "title";
				$sectionid[$p]=$title['titleid'];
				$sectionname[$p]=$title['titlename'];
				$grppt[$p]=$parent;
				$grpdiv[$p]=$parent1;
				$grpdept[$p]=$parent2;	
				//echo '<li>'.$title['titlename'].'</li>';	
			//echo '</ul>';
		}
    }
	
	
?>
<html>
<head>
<title>Admin -> Access Employee</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">
	function tanyadel(){
		var frm=document.forms["frmAdmin"];
		var grpcompaccessa=frm.grpcompaccessa.value.replace(" ","");
		if(grpcompaccessa!=""){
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
		var frm=document.forms["frmAdmin"];
		var grpcompaccessa=frm.grpcompaccessa.value.replace(" ","");
		if(grpcompaccessa!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	function checkAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+i);
			if (box != null){
				document.getElementById(varObj+i).checked = true;
			}
		}
	}
	
	function uncheckAll(varObj, varCount){
		for (i=1;i<=varCount;i++){
			var box=document.getElementById(varObj+i);
			if (box != null){		
				document.getElementById(varObj+i).checked = false;	
			}
		}
	}
</script>	
</head>

<body>
<p class="title_top_content">Employee Access Security</p>
<form method="POST" name="frmAdmin" action="<?php echo $uri; ?>?menu=tbseccompaccessa.php">
<table width="800" height="84" border="0">
  <tr>
    <th width="98" height="30"><strong>Group Name</strong></th>
    <td width="245">                  
    <input type="text" name="grpcompaccessa" value="<?php echo $grpcompaccessa; ?>" onKeyPress="return NotSpace(event)" <?php echo $readonly;?> />
    </td>
    <td width="274"><strong>Group List</strong>&nbsp;&nbsp;&nbsp;
    <select name="grpcomplista" id="grpcomplista" onChange="frmAdmin.action='<?php echo $uri; ?>?menu=tbseccompaccessa.php&action=accesslist';frmAdmin.submit();">
    <option value=""></option>
    <?php 						
      if ($keico_username=='admin'){ //kalo untuk edit menjadi !=
          $sqlquery="SELECT DISTINCT `grpcompaccessa` FROM `tbseccompaccessa`";
          $Rquery=sql_query($sqlquery);
          while($data=sql_fetch_array($Rquery)){ 
              if ($data['grpcompaccessa'] == $grpcompaccessa) { $ya="selected";}else{$ya="";} 
              echo "<option value='".$data['grpcompaccessa']."' $ya>". $data['grpcompaccessa']."</option>";
          }
      }else{
          $sqlquery="SELECT * From `tbsecusernamea` where `username`='$keico_username'";
          $Rquery=sql_query($sqlquery);
          $data=sql_fetch_array($Rquery); 
          if ($data["grpcompaccessa"] == $grpcompaccessa) { $ya="selected";}else{$ya="";} 
          echo "<option value='".$data['grpcompaccessa']."' $ya>". $data['grpcompaccessa']."</option>";
      }
    ?>
    </select>
    </td>
    <td width="10" bgcolor="#A2B5CD" style="padding:0"></td>
    <td width="154">Company</td>
  </tr>
  <tr>
    <th height="30" class="asADS" scope="row">&nbsp;</th>
    <td colspan="2"><span class="asADS">
      <?php
      if (strtolower($grpcompaccessa)!="admin" && $keico_username=="admin" ){
    ?>
      <input type="submit" name="save" class="button_add" value="Save" />
      <?php
      }
      
      if (strtolower($grpcompaccessa)!="admin" && $keico_username=="admin" ){
          if(strtolower($grpcompaccessa)!="everyone"){
    ?>
      <input type="submit" name="delete" id="delete" class="button_delete" value="Delete" />
      <?php
          }
      }
    ?>
      <?php
      if($keico_username=="admin"){
    ?>
      <input type="submit" name="clear" class="button_other" value="Clear" />
      <?php
      }
      
      if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;&nbsp;$msg";}
    ?>
    </span></td>
    <td width="10" bgcolor="#BCD2EE" style="padding:0">&nbsp;</td>
    <td width="119"><span class="asADS">Division</span></td>
  </tr>
  <tr>
    <th height="30" class="asADS" scope="row">&nbsp;</th>
    <td colspan="2" bgcolor="#FFFFFF">&nbsp;</td>
    <td width="10" bgcolor="#CAE1FF" style="padding:0">&nbsp;</td>
    <td width="119"><span class="asADS">Department</span></td>                   
  </tr>
  <tr>
    <th height="30" class="asADS" scope="row">&nbsp;</th>
    <td colspan="2" bgcolor="#FFFFFF">&nbsp;</td>
    <td bgcolor="#F1F1FE" style="padding:0">&nbsp;</td>
    <td>Title</td>
  </tr>
</table>
<br />
		<?php

			echo "<table width=90% border=0>";
			echo  "<tr>";
			echo  "<td align=left valign=top><table width=800px border=0 cellpadding=2 cellspacing=0>";
			echo  "<tr>";
					echo"<tr bgcolor='#CCCCCC'>";
					echo "<td width=3% height=30 style='color:#000000; font-weight:bold;'><div align=center>No</div></td>";
					echo "<td width=5% style='color:#000000; font-weight:bold;'><div align=center>Active </div></td>";
					echo "<td width=5% style='color:#000000; font-weight:bold;'><div align=center>Approved </div></td>";
					echo "<td width=10% style='color:#000000; font-weight:bold;'><div align=center>Section </div></td>";
					echo "<td width=10% style='color:#000000; font-weight:bold;'><div align=center>ID Section </div></td>";
					echo "<td width=30% style='color:#000000; font-weight:bold;'><div align=center>Name </div></td>";
				  	echo "</tr>";
					echo"<tr bgcolor='#DBDBFD'><td colspan='7' height='5px'><div align=\"center\"></div></td></tr>";
					//ceklist
				echo"<tr bgcolor='#DBDBFD'>";
				echo" <td><div align=\"center\"></div></td>
				<td>
				<div onClick=\"checkAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('approved', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('approved', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td><div align=\"center\"></div></td>
				<td colspan='2'><div align=\"center\"></div></td>
				</tr>";
				
				echo"<tr bgcolor='#DBDBFD'><td colspan='7' height='5px'><div align=\"center\"></div></td></tr>";
get_company();

$j=$p;
for ($i=1;$i<=$j;$i++) {				
					if ($sectionstatus[$i]=="company") { 
						echo"<tr bgcolor='#A2B5CD'>";
					} 
					elseif ($sectionstatus[$i]=="division") { 
						echo"<tr bgcolor='#BCD2EE'>";
					}
					elseif ($sectionstatus[$i]=="dept") { 
						echo"<tr bgcolor='#CAE1FF'>";
					}
					else { 
						echo"<tr bgcolor='#F1F1FE'>";
					}
	
				echo("<td><div align=\"center\">$i</div></td>");				
						echo("<td><div align=\"center\"> "." <input type='checkbox' id='active".$i."' id='active".$i."' name='active".$i."' ".$active[$i]." readonly style='background:#FFFFFF'></td>");
				
				echo("<td><div align=\"center\"> "." <input type='checkbox' id='approved".$i."' name='approved".$i."' ".$approved[$i]." readonly style='background:#FFFFFF'></td>");		
				
				if ($sectionstatus[$i] == "company"){					
					echo("<td><div align=\"left\"><input type='text' name='sectionstatus$i' id='sectionstatus".$i."' value= '".$sectionstatus[$i]."' readonly style='background:#FF6; width:100%'></div></td>");
					echo("<td><div align=\"center\"><input type='text' name='sectionid$i' id='sectionid".$i."' value= '".$sectionid[$i]."' readonly style='background:#FF6; width:100%'></div></td>");
				}else{
					echo("<td><div align=\"left\"><input type='text' name='sectionstatus$i' id='sectionstatus".$i."' value= '".$sectionstatus[$i]."' readonly style='background:#FFFFFF; width:100%'></div></td>");
				echo("<td><div align=\"center\"><input type='text' name='sectionid$i' id='sectionid".$i."' value= '".$sectionid[$i]."' readonly style='background:#FFFFFF; width:100%'></div></td>");
				}			
				
				if ($sectionstatus[$i] == "company") {echo("<td><div align=\"left\" ><input type='text' name='sectionname".$i."' id='sectionname".$i."' value= '".$sectionname[$i]."' size='43'  readonly style='background:#FF6'></div></td>");}

				else if ($sectionstatus[$i] == "division") {echo("<td><div align=\"left\" ><input type='text' name='sectionname".$i."' id='sectionname".$i."' value= '".$sectionname[$i]."' size='43' readonly style='background:#FFFFFF'></div></td>");}

				else if ($sectionstatus[$i] == "dept") {echo("<td><div align=\"center\" ><input type='text' name='sectionname".$i."' id='sectionname".$i."' value= '".$sectionname[$i]."' size='43' readonly style='background:#FFFFFF'></div></td>");}

				else if ($sectionstatus[$i] == "title") {echo("<td><div align=\"right\" ><input type='text' name='sectionname".$i."' id='sectionname".$i."' value= '".$sectionname[$i]."' size='43' readonly style='background:#FFFFFF'></div></td>");}
	
		echo("<input type='hidden' name='grppt".$i."' id='grppt".$i."' value= '".$grppt[$i]."' size='43' readonly style='background:#FFFFFF'>");
		
		echo("<input type='hidden' name='grpdiv".$i."' id='grpdiv".$i."' value= '".$grpdiv[$i]."' size='43' readonly style='background:#FFFFFF'>");
		
		echo("<input type='hidden' name='grpdept".$i."' id='grpdept".$i."' value= '".$grpdept[$i]."' size='43' readonly style='background:#FFFFFF'>");
	
		
} //end for $i

				echo "</tr>";
				echo"<tr bgcolor='#DBDBFD'><td colspan='7' height='5px'><div align=\"center\"></div></td></tr>";
				echo"<tr bgcolor='#DBDBFD'>";
				echo" <td><div align=\"center\"></div></td>
				<td>
				<div onClick=\"checkAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('approved', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('approved', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				
				<td><div align=\"center\"></div></td>
				<td colspan='2'><div align=\"center\"></div></td>
				</tr>";
				
				echo"<tr bgcolor='#DBDBFD'><td colspan='7' height='5px'><div align=\"center\"></div></td></tr>";
			echo "</tr>";
			echo "</table>";

		?>

		<span class="asADS">

        <input name="lastnumber" type="hidden" id="lastnumber" value="<?php echo $i; ?>">
        </span>
</form>
</body>
</html>
