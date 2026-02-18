<?php
	include "function_file/function_getsys.php";
	getSystem();	

	$valuemenu="tbsecmenuaccessa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Admin Access Menu";
	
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
	
	include "listmenu.php";
	$keico_username = strtolower(getMyCookies("keico_username"));
	$now=date("Y-m-d");

	$statusmenu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$modulename=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$mainmenu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$imagesmenu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$modulenamehide=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$mainmenuhide=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$countmenu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$submenu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$valuemenu=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$active=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$read=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$write=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$update=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$delete=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$approval=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	$publish=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
	
	if ($_GET['action'] == "accesslist") {
		$grpmenuaccessa = $_POST['grpmenulista'];
		$ok_grpmenulista = "ok";
	} else {
		$grpmenuaccessa = $_POST['grpmenuaccessa'];
	} 
	
	$lastnumber = $_POST['lastnumber'];
	$activebox = $_POST['activebox'];
	$readbox = $_POST['readbox'];
	$writebox = $_POST['writebox'];
	$updatebox = $_POST['updatebox'];
	$deletebox = $_POST['deletebox'];
	$approvalbox = $_POST['approvalbox'];
	$publishbox = $_POST['publishbox'];

	$unactivebox = $_POST['unactivebox'];
	$unreadbox = $_POST['unreadbox'];
	$unwritebox = $_POST['unwritebox'];
	$unupdatebox = $_POST['unupdatebox'];
	$undeletebox = $_POST['undeletebox'];
	$unpublishbox = $_POST['unpublishbox'];
	for ($i=1;$i<=(int)$lastnumber;$i++) {
		$statusmenu[$i]=$_POST["statusmenu".$i];
		$modulename[$i]=$_POST["modulename".$i];
		$mainmenu[$i]=$_POST["mainmenu".$i];
		$modulenamehide[$i]=$_POST["modulenamehide".$i];
		$mainmenuhide[$i]=$_POST["mainmenuhide".$i];
		$countmenu[$i]=$_POST["countmenu".$i];
		$submenu[$i]=$_POST["submenu".$i];
		$imagesmenu[$i]=$_POST["imagesmenu".$i];
		$valuemenu[$i]=$_POST["valuemenu".$i];

		if ($ok_grpmenulista == "ok") {
			$sqlquery="SELECT * FROM `tbsecmenuaccessa` WHERE `grpmenuaccessa`='$grpmenuaccessa' ";
			$sqlquery.="AND `modulename`='".$modulenamehide[$i]."' AND `mainmenu`='";
			$sqlquery.=$mainmenuhide[$i]."' AND `submenu`='".$submenu[$i]."'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$active[$i]=($data['active']=="c")?"checked":"unchecked";
				$read[$i]=($data['read']=="c")?"checked":"unchecked";
				$write[$i]=($data['write']=="c")?"checked":"unchecked";
				$update[$i]=($data['update']=="c")?"checked":"unchecked";
				$delete[$i]=($data['delete']=="c")?"checked":"unchecked";
				$approval[$i]=($data['approval']=="c")?"checked":"unchecked";
				$publish[$i]=($data['publish']=="c")?"checked":"unchecked";
			} 
		} else {
			$active[$i]=($_POST["active".$i]=="on")?"checked":"unchecked";
			$read[$i]=($_POST["read".$i]=="on")?"checked":"unchecked";
			$write[$i]=($_POST["write".$i]=="on")?"checked":"unchecked";
			$update[$i]=($_POST["update".$i]=="on")?"checked":"unchecked";
			$delete[$i]=($_POST["delete".$i]=="on")?"checked":"unchecked";
			$approval[$i]=($_POST["approval".$i]=="on")?"checked":"unchecked";
			$publish[$i]=($_POST["publish".$i]=="on")?"checked":"unchecked";
		} 
	 } 

	if ($_POST['save']) {
		if(strtolower($grpmenuaccessa)!="admin"){save();}else{$msg="Group Name not valid..";}
    }

	if ($_POST['delete']) delete();
	
	if ($_POST['clear']) clear();

function delete() {
	global $grpmenuaccessa; global $hal; global $msg;

	$sqlquery="DELETE FROM `tbsecmenuaccessa` WHERE `grpmenuaccessa` = '$grpmenuaccessa' ";    
    $hasil=sql_query($sqlquery);
	if($hasil){
		Log_Change("Delete Group Access Menu -> $grpmenuaccessa", $hal);
		clear();
		$msg="Delete process success.";
		SaveSession();
	}
}

function save() {
	global $statusmenu; global $modulename; global $mainmenu; global $modulenamehide; global $mainmenuhide; 
	global $countmenu; global $submenu; global $valuemenu; global $grpmenuaccessa; global $active; global $read;
	global $write; global $update; global $delete; global $lastnumber; global $keico_username; global $now; 
	global $hal; global $msg; global $approval; global $publish; global $imagesmenu;

	$sqlquery="DELETE FROM `tbsecmenuaccessa` WHERE `grpmenuaccessa` = '$grpmenuaccessa' ";    
    $Rquery=sql_query($sqlquery);

	if ($grpmenuaccessa != "") {	
		$aktif=0;
		
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			//echo $active[$i]."<br>";
			if (($read[$i]=="checked")||($write[$i]=="checked")||($update[$i]=="checked")||($delete[$i]=="checked")||($approval[$i]=="checked")||($publish[$i]=="checked")) {
				$active[$i]="checked";
				$sqlquery="INSERT INTO `tbsecmenuaccessa` (`grpmenuaccessa`, `statusmenu`, `modulename`, `mainmenu`, ";
				$sqlquery.="`countmenu`, `submenu`, `valuemenu`, `active`, `read`, `write`, `update`, `delete`, `updated`, ";
				$sqlquery.="`userupdated`, `approval`, `publish`, `imagesmenu`) VALUES ('$grpmenuaccessa', '".$statusmenu[$i]."', ";
				$sqlquery.="'".$modulenamehide[$i]."', '".$mainmenuhide[$i]."', '".$countmenu[$i]."', '".$submenu[$i]."', ";
				$sqlquery.="'".$valuemenu[$i]."', '".$active[$i]."', '".$read[$i]."', '".$write[$i]."', '".$update[$i]."', ";
				$sqlquery.="'".$delete[$i]."', '$now', '$keico_username', '".$approval[$i]."', '".$publish[$i]."', ";
				$sqlquery.="'".$imagesmenu[$i]."') ";
				//echo $sqlquery;
				$hasil=sql_query($sqlquery);
				if($hasil){
					$aktif=1;
				}
			} //end if $active[$i]
		} //end for $i
		
		if($aktif==1){
			Log_Change("Add/Update Group Access Menu -> $grpmenuaccessa", $hal);
			$msg="Save process success.";
			SaveSession();
		}
	} //end if $grpmenuaccessa
	else { echo "SAVE FAILED, GROUP NAME EMPTY !! ";}
} //end function save

function clear(){	
	global $grpmenuaccessa;
	global $active;
	global $read;
	global $write;
	global $update;
	global $delete;
	global $lastnumber;
	global $approval;
	global $publish;
	
	$grpmenuaccessa="";
	
	for ($i=1;$i<=$lastnumber;$i++){
		$active[$i]="unchecked";
		$read[$i]="unchecked";
		$write[$i]="unchecked";
		$update[$i]="unchecked";
		$delete[$i]="unchecked";
		$approval[$i]="unchecked";
		$publish[$i]="unchecked";
	}
}

function SaveSession(){
	$query="select * from `tbsecusernamea`";
	$mysql=sql_query($query);
	while($row=sql_fetch_array($mysql)){
		$user=$row['username'];
	
		$sql="SELECT * FROM `tbsecusernamea` WHERE `username`='$user'";
		$result=sql_query($sql);
		$r=sql_fetch_array($result);
		$vwsly=$r['viewsalary'];
		if($r['grpmenuaccessa']!=""){
			$query="select * from `tbsecmenuaccessa` where `grpmenuaccessa`='".$r['grpmenuaccessa']."' 
					and `statusmenu`='3sub' order by `valuemenu` ASC";
			$mysql=sql_query($query);
			$n=0;
			while($r=sql_fetch_array($mysql)){
				$n++;
				$myurls=explode("/", $_SERVER["PHP_SELF"]);
				$URI=strtolower($r['valuemenu']);			
				$find=stristr($URI , "?");
				if(!empty($find)){
					$params=substr($find, 1, strlen($URI) - 1);
					$param=explode("&", str_replace("&amp;", "&", $params));
					
					for($i=0; $i < count($param); $i++){
						$values=explode("=", $param[$i], 2);	
						$arrParam[strtolower($values[0])]=strtolower($values[1]);
					}
					
					$menu=$arrParam["menu"];
				}else{
					$menu=$URI;
				}				
				
				$arrmenu[$n]=$menu;
				$arrmenudel[$n]=strtolower($r['delete']);
				$arrmenuupd[$n]=strtolower($r['update']);
				$arrmenuread[$n]=strtolower($r['read']);
				$arrmenuwrt[$n]=strtolower($r['write']);
				$arrmenuapp[$n]=strtolower($r['approval']);
				$arrmenupub[$n]=strtolower($r['publish']);
			}
				
			$_SESSION['arrmenu_'.$user]=$arrmenu;
			$_SESSION['arrmenudel_'.$user]=$arrmenudel;
			$_SESSION['arrmenuupd_'.$user]=$arrmenuupd;
			$_SESSION['arrmenuread_'.$user]=$arrmenuread;
			$_SESSION['arrmenuwrt_'.$user]=$arrmenuwrt;		
			$_SESSION['viewsalary_'.$user]=$row['viewsalary'];
			$_SESSION['arrmenuapp_'.$user]=$arrmenuapp;		
			$_SESSION['arrmenupub_'.$user]=$arrmenupub;		
		}	
	}
	
	$arrmenu=array(1=>"tbamonthlysa.php");
	$arrmenudel=array(1=>"u");
	$arrmenuupd=array(1=>"c");
	$arrmenuread=array(1=>"c");
	$arrmenuwrt=array(1=>"c");
	$arrmenuapp=array(1=>"c");
	$arrmenupub=array(1=>"c");
	$vwsly="u";
	$_SESSION['arrmenu_'.$keico_username]=$arrmenu;
	$_SESSION['arrmenudel_'.$keico_username]=$arrmenudel;
	$_SESSION['arrmenuupd_'.$keico_username]=$arrmenuupd;
	$_SESSION['arrmenuread_'.$keico_username]=$arrmenuread;
	$_SESSION['arrmenuwrt_'.$keico_username]=$arrmenuwrt;
	$_SESSION['arrmenuapp_'.$keico_username]=$arrmenuapp;
	$_SESSION['arrmenupub_'.$keico_username]=$arrmenuapp;
	$_SESSION['viewsalary_'.$user]=$vwsly;
}

if(strtolower($keico_username) != "admin") $readonly=" style=\"background:#FFF;\" readonly=\"readonly\"";
?>
<html>
<head>
<title>Admin -> Menu Access Security</title>
<?php echo $grabber; ?>
<script language="javascript" type="text/javascript">
function checkAll(varObj, varCount){
	for (i=1;i<=varCount;i++){
		var box=document.getElementById(varObj+"("+i+")");
		if (box != null){
			document.getElementById(varObj+"("+i+")").checked = true;
			if(varObj != "active") checkAuto(i); else parentClick(i);
		}
	}
}

function uncheckAll(varObj, varCount){
	for (i=1;i<=varCount;i++){
		var box=document.getElementById(varObj+"("+i+")");
		if (box != null){		
			document.getElementById(varObj+"("+i+")").checked = false;	
			if(varObj != "active") checkAuto(i); else parentClick(i);
		}
	}
}

function parentClick(valbox){
	var activebox=document.getElementById("active("+valbox+")").checked;	
	var box1=document.getElementById("read("+valbox+")");
	var box2=document.getElementById("delete("+valbox+")");
	var box3=document.getElementById("write("+valbox+")");
	var box4=document.getElementById("update("+valbox+")");
	var box5=document.getElementById("approval("+valbox+")");
	var box6=document.getElementById("publish("+valbox+")");
	
	if(box1 != null) document.getElementById("read("+valbox+")").checked=activebox;
	if(box2 != null) document.getElementById("delete("+valbox+")").checked=activebox;
	if(box3 != null) document.getElementById("write("+valbox+")").checked=activebox;
	if(box4 != null) document.getElementById("update("+valbox+")").checked=activebox;
	if(box5 != null) document.getElementById("approval("+valbox+")").checked=activebox;
	if(box6 != null) document.getElementById("publish("+valbox+")").checked=activebox;
}

function checkAuto(valbox){
	var box1=document.getElementById("read("+valbox+")");
	var box2=document.getElementById("delete("+valbox+")");
	var box3=document.getElementById("write("+valbox+")");
	var box4=document.getElementById("update("+valbox+")");
	var box5=document.getElementById("approval("+valbox+")");
	var box6=document.getElementById("publish("+valbox+")");
	
	if(box1 != null) a=box1.checked; else a=false; 
	if(box2 != null) b=box2.checked; else b=false; 
	if(box3 != null) c=box3.checked; else c=false; 
	if(box4 != null) d=box4.checked; else d=false; 
	if(box5 != null) e=box5.checked; else e=false; 
	if(box6 != null) f=box6.checked; else f=false; 
	
	if (a==true || b==true || c==true || d==true || e==true || f==true){
		document.getElementById("active("+valbox+")").checked=true;
	}else{
		document.getElementById("active("+valbox+")").checked=false;
	}
}
</script>
</head>

<body>
<p class="title_top_content">Menu Access Security</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbsecmenuaccessa.php" name="frmAdmin">
<table width="800" height="84" border="0">
  <tr>
    <th width="97" height="30"><strong>Group Name</strong></th>
    <td width="245">
    <input type="text" name="grpmenuaccessa" value="<?php echo $grpmenuaccessa; ?>" onKeyPress="return NotSpace(event)" <?php echo $readonly;?> />
    </td>
    <td width="276"> 
    <strong>Group List </strong>&nbsp;&nbsp;
    <select name="grpmenulista" id="grpmenulista" onChange="frmAdmin.action='<?php echo $uri; ?>?menu=tbsecmenuaccessa.php&action=accesslist';frmAdmin.submit();">
    <option value=""></option>
    <?php 
      if ($keico_username=='admin'){
          $sqlquery="SELECT DISTINCT(`grpmenuaccessa`) FROM `tbsecmenuaccessa`";
          $Rquery=sql_query($sqlquery);
          while($data=sql_fetch_array($Rquery)){ 
              if ($data['grpmenuaccessa'] == $grpmenuaccessa) { $ya="selected";}else{$ya="";} 
              echo "<option value='".$data['grpmenuaccessa']."' $ya>". $data['grpmenuaccessa']."</option>";
          }
      }else{
          $sqlquery="SELECT * From `tbsecusernamea` where `username`='$keico_username'";
          $Rquery=sql_query($sqlquery);
          $data=sql_fetch_array($Rquery); 
          if ($data['grpmenuaccessa'] == $grpmenuaccessa) { $ya="selected";}else{$ya="";} 
          echo "<option value='".$data['grpmenuaccessa']."' $ya>". $data['grpmenuaccessa']."</option>";
      }
    ?>
    </select>
    </td>
    <td width="10" bgcolor="#A2B5CD" style="padding:0"></td>
    <td width="154">Module</td>
  </tr>
  <tr>
    <th width="97" height="30" class="asADS" scope="row">&nbsp;</th>
    <td colspan="2"><span class="asADS">
    <?php
      if (strtolower($grpmenuaccessa)!="admin" && $keico_username=="admin" ){
    ?>
    <input type="submit" name="save" value="save">
    <?php
      }
      
      if (strtolower($grpmenuaccessa)!="admin" && $keico_username=="admin" ){
          if(strtolower($grpmenuaccessa)!="everyone"){
    ?>
    <input type="submit" name="delete" id="delete" value="delete">
    <?php
          }
      }
    ?>
    <?php
      if($keico_username=="admin"){
    ?>
    <input type="submit" name="clear" value="clear" >
    <?php
      }
      
      if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;&nbsp;$msg";}
    ?>
    </span>
    </td>
    <td width="10" bgcolor="#BCD2EE" style="padding:0">&nbsp;</td>
    <td width="154"><span class="asADS">Main Menu</span></td>
  </tr>   
  <tr>
    <th width="97" height="30" class="asADS" scope="row">&nbsp;</th>
    <td colspan="2" bgcolor="#FFFFFF">&nbsp;</td>
    <td width="10" bgcolor="#CAE1FF" style="padding:0">&nbsp;</td>
    <td width="154"><span class="asADS">Sub Menu</span></td>                   
  </tr>
</table>
<br /><br />
		<?php

			echo "<table width=100% border=0>";
			echo "<tr>";
			echo "<td align=left valign=top><table width=90% border=0 cellpadding=2 cellspacing=0>";
			echo "<tr>";
				echo "<tr bgcolor='#CCCCCC'>";
				echo "<td width=3% height=30 style='color:#000000; font-weight:bold;'><div align=center class=style5>No</div></td>
				<td width=10% style='color:#000000; font-weight:bold;'><div align=center class=style5>Active </div></td>
				<td width=30% style='color:#000000; font-weight:bold;'><div align=center class=style5>Menu </div></td>
				<td width=5% style='color:#000000; font-weight:bold;'><div align=center class=style5>Read </div></td>
				<td width=5% style='color:#000000; font-weight:bold;'><div align=center class=style5>Write </div></td>
				<td width=5% style='color:#000000; font-weight:bold;'><div align=center class=style5>Update </div></td>
				<td width=5% style='color:#000000; font-weight:bold;'><div align=center class=style5>Delete </div></td>
				<td width=5% style='color:#000000; font-weight:bold;'><div align=center class=style5>Approval </div></td>
				<td width=5% style='color:#000000; font-weight:bold;'><div align=center class=style5>Publish </div></td>";
				echo "</tr>";

$sqlquery="SELECT * FROM `tbsecmenulista` ORDER BY `modulename`, `mainmenu`, `statusmenu`, `countmenu` ASC";
$Rquery=sql_query($sqlquery);
$i=sql_num_rows($Rquery);

				echo"<tr bgcolor='#E2E9E6'><td colspan='9' height='5px'><div align=\"center\"></div></td></tr>";
				echo"<tr bgcolor='#E2E9E6'>";
				echo" <td><div align=\"center\"></div></td>
				<td>
				<div onClick=\"checkAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td><div align=\"center\"></div></td>
				<td>
				<div onClick=\"checkAll('read', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('read', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('write', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('write', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('update', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('update', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('delete', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('delete', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('approval', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('approval', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('publish', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('publish', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				</tr>";

				echo"<tr bgcolor='#E2E9E6'><td colspan='9' height='5px'><div align=\"center\"></div></td></tr>";

$i = 0;
while($data=sql_fetch_array($Rquery)){ 
	$i++;
	$statusmenu[$i] = $data[statusmenu];
	$imagesmenu[$i] = $data["imagesmenu"];
	$modulename[$i] = $data[modulename];
	$mainmenu[$i] = $data[mainmenu];
	$countmenu[$i] = $data[countmenu];
	$submenu[$i] = $data[submenu];
	$valuemenu[$i] = $data[valuemenu];
			
					if ($statusmenu[$i]=="1module") { 
						echo"<tr bgcolor='#A2B5CD'>";
					} 
					elseif ($statusmenu[$i]=="2main") { 
						echo"<tr bgcolor='#BCD2EE'>";
					}
					else { 
						echo"<tr bgcolor='#CAE1FF'>";
					}
				
				echo("<td><div align=\"center\">$i</div></td>");
				if ($activebox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='active".$i."' id='active($i)' onclick='parentClick($i);' checked></td>");}
				else if ($unactivebox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='active".$i."' id='active($i)' onclick='parentClick($i);' unchecked></td>");}
				else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='active".$i."' id='active($i)' onclick='parentClick($i);' ".$active[$i]."></td>");}
				
				if ($statusmenu[$i] == "1module") {echo("<td style='padding-left:0;'><div align=\"left\" ><input readonly='readonly' type='text' name='modulename".$i."' id='modulename".$i."' value= '".$modulename[$i]."' size='25'></div></td>");}

				if ($statusmenu[$i] == "2main") {echo("<td style='padding-left:25px;'><div align=\"left\"><input readonly='readonly' type='text' name='mainmenu".$i."' id='mainmenu".$i."' value= '".$mainmenu[$i]."' size='25'></div></td>");}

				if ($statusmenu[$i] == "3sub") {echo("<td style='padding-left:50px;'><div align=\"left\"><input readonly='readonly' type='text' name='submenu".$i."' id='submenu".$i."' value= '".$submenu[$i]."' size='25'></div></td>");}
				
				if (strtolower($statusmenu[$i]) == "1module" || strtolower($statusmenu[$i]) == "2main"){
					if ($readbox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='read".$i."' id='read($i)' onClick=\"checkAuto('$i')\" checked></td>");}
					else if ($unreadbox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='read".$i."' id='read($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
					else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='read$i' id='read($i)' onClick=\"checkAuto('$i')\" ".$read[$i]."></td>");}
	
					if ($writebox == "check all") {echo("<td>&nbsp;</td>");}
					else if ($unwritebox == "uncheck") {echo("<td>&nbsp;</td>");}
					else {echo("<td><div align=\"center\">&nbsp;</td>");}
					
					if ($updatebox == "check all") {echo("<td>&nbsp;</td>");}
					else if ($unupdatebox == "uncheck") {echo("<td>&nbsp;</td>");}
					else {echo("<td><div align=\"center\">&nbsp;</td>");}
					
					if ($deletebox == "check all") {echo("<td>&nbsp;</td>");}
					else if ($undeletebox == "uncheck") {echo("<td>&nbsp;</td>");}
					else {echo("<td><div align=\"center\">&nbsp;</td>");}
					
					if ($approvalbox == "check all") {echo("<td>&nbsp;</td>");}
					else if ($unapprovalbox == "uncheck") {echo("<td>&nbsp;</td>");}
					else {echo("<td><div align=\"center\">&nbsp;</td>");}
					
					if ($publishbox == "check all") {echo("<td>&nbsp;</td>");}
					else if ($unpublishbox == "uncheck") {echo("<td>&nbsp;</td>");}
					else {echo("<td><div align=\"center\">&nbsp;</td>");}
				}else{
					if ($readbox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='read".$i."' id='read($i)' onClick=\"checkAuto('$i')\" checked></td>");}
					else if ($unreadbox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='read".$i."' id='read($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
					else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='read$i' id='read($i)' onClick=\"checkAuto('$i')\" ".$read[$i]."></td>");}
					
					if(strtolower($mainmenu[$i]) == "report"){
						if ($writebox == "check all") {echo("<td>&nbsp;</td>");}
						else if ($unwritebox == "uncheck") {echo("<td>&nbsp;</td>");}
						else {echo("<td><div align=\"center\">&nbsp;</td>");}
						
						if ($updatebox == "check all") {echo("<td>&nbsp;</td>");}
						else if ($unupdatebox == "uncheck") {echo("<td>&nbsp;</td>");}
						else {echo("<td><div align=\"center\">&nbsp;</td>");}
						
						if ($deletebox == "check all") {echo("<td>&nbsp;</td>");}
						else if ($undeletebox == "uncheck") {echo("<td>&nbsp;</td>");}
						else {echo("<td>&nbsp;</td>");}
						
						if ($approvalbox == "check all") {echo("<td>&nbsp;</td>");}
						else if ($unapprovalbox == "uncheck") {echo("<td>&nbsp;</td>");}
						else {echo("<td>&nbsp;</td>");}
						
						if ($publishbox == "check all") {echo("<td>&nbsp;</td>");}
						else if ($unpublishbox == "uncheck") {echo("<td>&nbsp;</td>");}
						else {echo("<td>&nbsp;</td>");}
					}else{
						if ($writebox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='write".$i."' id='write($i)' onClick=\"checkAuto('$i')\" checked></td>");}
						else if ($unwritebox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='write".$i."' id='write($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
						else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='write".$i."'id='write($i)' onClick=\"checkAuto('$i')\" ".$write[$i]."></td>");}
						
						if ($updatebox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='update".$i."' id='update($i)' onClick=\"checkAuto('$i')\" checked></td>");}
						else if ($unupdatebox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='update".$i."' id='update($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
						else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='update".$i."' id='update($i)' onClick=\"checkAuto('$i')\" ".$update[$i]."></td>");}
						
						if ($deletebox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='delete".$i."' id='delete($i)' onClick=\"checkAuto('$i')\" checked></td>");}
						else if ($undeletebox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='delete".$i."' id='delete($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
						else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='delete".$i."'  id='delete($i)' onClick=\"checkAuto('$i')\" ".$delete[$i]."></td>");}
						
						if ($approvalbox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='approval".$i."' id='approval($i)' onClick=\"checkAuto('$i')\" checked></td>");}
						else if ($unapprovalbox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='approval".$i."' id='approval($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
						else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='approval".$i."'  id='approval($i)' onClick=\"checkAuto('$i')\" ".$approval[$i]."></td>");}
						
						if ($publishbox == "check all") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='publish".$i."' id='publish($i)' onClick=\"checkAuto('$i')\" checked></td>");}
						else if ($unpublishbox == "uncheck") {echo("<td><div align=\"center\"> "." <input type='checkbox' name='publish".$i."' id='publish($i)' onClick=\"checkAuto('$i')\" unchecked></td>");}
						else {echo("<td><div align=\"center\"> "." <input type='checkbox' name='publish".$i."'  id='publish($i)' onClick=\"checkAuto('$i')\" ".$publish[$i]."></td>");}
					}
				}

				echo "<input type='hidden' name='statusmenu".$i."' id='statusmenu".$i."' value= '".$statusmenu[$i]."' size='1'>
					  <input type='hidden' name='countmenu".$i."' id='countmenu".$i."' value= '".$countmenu[$i]."' size='1'>	
					  <input type='hidden' name='valuemenu".$i."' id='valuemenu".$i."' value= '".$valuemenu[$i]."' size='1'>	
					  <input type='hidden' name='imagesmenu".$i."' id='imagesmenu".$i."' value= '".$imagesmenu[$i]."' size='1'>
					  <input type='hidden' name='modulenamehide".$i."' id='modulenamehide".$i."' value= '".$modulename[$i]."' size='1'>
					  <input type='hidden' name='mainmenuhide".$i."' id='mainmenuhide".$i."' value= '".$mainmenu[$i]."' size='1'>";

	}//end while
				echo"<tr bgcolor='#E2E9E6'><td colspan='9' height='5px'><div align=\"center\"></div></td></tr>";
				echo"<tr bgcolor='#E2E9E6'>";
				echo" <td height=\"25\"><div align=\"center\"></div></td>
				<td>
				<div onClick=\"checkAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('active', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td><div align=\"center\"></div></td>
				<td>
				<div onClick=\"checkAll('read', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('read', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('write', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('write', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('update', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('update', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				<td>
				<div onClick=\"checkAll('delete', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('delete', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>				
				<td>
				<div onClick=\"checkAll('approval', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('approval', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>			
				<td height=\"25\">
				<div onClick=\"checkAll('publish', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"Check All\" style=\"float:left; width:50%; text-align:right;\">
				<img src='image/check.jpg' width='15' align='top' />&nbsp;&nbsp;
				</div>				
				<div onClick=\"uncheckAll('publish', '$i')\" onMouseOver=\"this.style.cursor='pointer'\" title=\"unCheck All\" style=\"float:left; width:50%;\">
				&nbsp;&nbsp;<img src='image/uncheck.gif' width='14' align='top' />
				</div>
				</td>
				</tr>";

				echo"<tr bgcolor='#E2E9E6'><td colspan='9' height='5px'><div align=\"center\"></div></td></tr>";
			echo "</tr>";
			echo "</table>";

		?>
		<span class="asADS">
        <input name="lastnumber" type="hidden" id="lastnumber" value="<?php echo $i; ?>">
        </span>
</form>
</body>
</html>
