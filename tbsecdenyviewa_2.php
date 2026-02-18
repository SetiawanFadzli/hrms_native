<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();

	$valuemenu="tbsecdenyviewa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Deny View Salary";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$row=intval($_POST["row"]);	
	if($row < 1) $row=1; 
	
	$tfind=$_POST["tfind"];
	$grpdenyviewa=$_POST['grpdenyviewa'];	
	
	for($i=1; $i <= $row; $i++){
		$num=$i;		
		if((strtolower($_GET["action"]) == "remove") && (intval($_GET["removerow"]) < $i)) {
			if($i > intval($_GET["removerow"])) $num=$i - 1;			
		}
		
		$empid[$num]=$_POST['empid'.$i];
		$name[$num]=$_POST['name'.$i];
		$division[$num]=$_POST['division'.$i];
		$department[$num]=$_POST['department'.$i];
		$title[$num]=$_POST['title'.$i];	
	}


	if(strtolower($_GET["action"]) == "search"){
		if(!empty($tfind)) setCookies("tfind", $tfind);
		if(!empty($grpdenyviewa)) setCookies("grpdenyviewa", $grpdenyviewa);
		if(!empty($loantype)) setCookies("loantype", $loantype);
	
		for($i=1; $i <= $row; $i++){
			if(!empty($empid[$i])) setCookies("empid".$i, $empid[$i]);
			if(!empty($name[$i])) setCookies("name".$i,$name[$i]);
			if(!empty($division[$i])) setCookies("division".$i, $division[$i]);
			if(!empty($department[$i])) setCookies("department".$i, $department[$i]);
			if(!empty($title[$i])) setCookies("title".$i, $title[$i]);
		}
		if(!empty($row)) setCookies("row", $row);
		
		setCookies("line", intval($_GET["line"]));
		
		header("location:tblstempinfa.php?action=finduser&callphp=tbsecdenyviewa.php");
		exit;
	}else if ($_POST['clear']){ 
		$row=1;
		
		clear();
	}else if ($_POST['delete']){                
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}else if ($_GET['action'] == "selectedgroup"){                
		$grpdenyviewa=$_POST["grpdenyviewa2"];              
		$grpdenyviewa2=$grpdenyviewa;
		
		$row=0;
		
		$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` WHERE `grpdenyviewa` = '$grpdenyviewa'";
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$row++;
			
			$empid[$row]=$r["empid"];
			
			$query="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid` = '".$empid[$row]."'";
			$mysql2=@mysql_query($query);
			$r2=@mysql_fetch_array($mysql2);
			
			$divisions=@explode(",", $r2['divisionid']);
			$departments=@explode(",", $r2['deptid']);
			$titles=@explode(",", $r2['titleid']);
			
			$name[$row]=$r2['firstname'];
			if (!empty($r2['midname'])) $name[$row].=" ".$r2['midname'];
			if (!empty($r2['lastname'])) $name[$row].=" ".$r2['lastname'];
			
			$division[$row]=$divisions[1];
			$department[$row]=$departments[1];
			$title[$row]=$titles[1];
		}		
	}
		
	if(getCookies("row") != ""){
		$row=getCookies("row");
		dropCookies("row");
	}
	
	if(getCookies("tfind") != ""){
		$tfind=getCookies("tfind");
		dropCookies("tfind");
	}
		
	if(getCookies("grpdenyviewa") != ""){
		$grpdenyviewa=getCookies("grpdenyviewa");
		dropCookies("grpdenyviewa");
	}
	
	for($i=1; $i <= $row; $i++){			
		if(getCookies("empid".$i) != ""){
			$empid[$i]=getCookies("empid".$i);
			dropCookies("empid".$i);
		}
		
		if(getCookies("name".$i) != ""){
			$name[$i]=getCookies("name".$i);
			dropCookies("name".$i);
		}
		
		if(getCookies("division".$i) != ""){
			$division[$i]=getCookies("division".$i);
			dropCookies("division".$i);
		}
			
		if(getCookies("department".$i) != ""){
			$department[$i]=getCookies("department".$i);
			dropCookies("department".$i);
		}
			
		if(getCookies("title".$i) != ""){
			$title[$i]=getCookies("title".$i);
			dropCookies("title".$i);
		}
	}
	
	if($_GET['action']=='selectuser' && getCookies("line") != ""){
		$lines=intval(getCookies("line"));
		
		$fnd=@array_search($_GET["empid"], $empid);
		if(empty($fnd)){
			$empid[$lines]=$_GET["empid"];
			$query="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid`='".$empid[$lines]."'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			
			$divisions=@explode(",", $r['divisionid']);
			$departments=@explode(",", $r['deptid']);
			$titles=@explode(",", $r['titleid']);
			
			$name[$lines]=$r['firstname'];
			if (!empty($r['midname'])) $name[$lines].=" ".$r['midname'];
			if (!empty($r['lastname'])) $name[$lines].=" ".$r['lastname'];
			
			$division[$lines]=$divisions[1];
			$department[$lines]=$departments[1];
			$title[$lines]=$titles[1];
		}else if($lines != $fnd){
			echo "<script language=\"javascript\">alert('Employee ID has been set in line $fnd..');</script>";
		}
		
		dropCookies("line");
	}
	
	if ($_POST['save']) save();
            
	function save() {
		global $msg;global $empid;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $grpdenyviewa;global $keico_username;global $now;global $row;
		global $grpdenyviewa2;
			 
		if ($fndmenu>0){
			if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		

		if ($authorized==1){				
			$sqlquery="DELETE FROM `hr_sec`.`tbsecdenyviewa` WHERE `grpdenyviewa`='$grpdenyviewa'";
			@mysql_query($sqlquery);
			for($i=1; $i <= $row; $i++){
				if(!empty($empid[$i])){
					//$sqlquery="DELETE FROM `hr_sec`.`tbsecdenyviewa` WHERE `empid`='$empid[$i]' AND `grpdenyviewa`='$grpdenyviewa'";
					//@mysql_query($sqlquery);
					
					$sqlquery="INSERT INTO `hr_sec`.`tbsecdenyviewa` (`grpdenyviewa`, `empid`, `updated`, `username`) VALUES ";
					$sqlquery.="('$grpdenyviewa', '$empid[$i]', '$now', '$keico_username')";
					@mysql_query($sqlquery);
				}
			}
			
			$grpdenyviewa2=$grpdenyviewa;
			
			$msg="Has been save..";
			
			echo "<script language=\"javascript\">alert('Has been save..');</script>";
		}else{
			$msg="You don't have access to write/update data..";	
			
			echo "<script language=\"javascript\">alert('You don`t have access to write/update data..');</script>";
		}
	}

	function delete(){
		global $msg;global $empid;global $grpdenyviewa;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $keico_username;global $now;global $WHERE;global $row;
		global $grpdenyviewa2;
	
		$sqlquery="DELETE FROM `hr_sec`.`tbsecdenyviewa` WHERE `grpdenyviewa`='$grpdenyviewa'";
		
		$hasil=@mysql_query($sqlquery);	
		if ($hasil){
			clear();
			$msg="Delete process success..";			
			echo "<script language=\"javascript\">alert('Delete process success..');</script>";
		}else{
			$msg="Delete process fail..";
			echo "<script language=\"javascript\">alert('Delete process fail..');</script>";
		}
	}

	function clear(){
		global $msg;global $empid;global $division;global $department;global $name;global $title;
		global $grpdenyviewa;global $row;
	
		$msg="";$grpdenyviewa="";$empid=array();$name=array();$division=array();$department=array();
		$title=array();$row=1;
	}
	
	if((strtolower($_GET["action"]) == "remove") && (intval($_GET["removerow"]) > 0)) $row=$row - 1;
	
	if($row < 1) {
		$empid=array();$name=array();$division=array();$department=array();
		$title=array();$row=1;
	}
	
	$border1="border:1px solid #CCCCCC; border-right:0;";
	$border2="border:1px solid #CCCCCC;";
	$border3="border:1px solid #CCCCCC; border-top:0; border-right:0;";
	$border4="border:1px solid #CCCCCC; border-top:0;";
	$padding="padding-top:5px; padding-bottom:5px;";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll - Loan Order</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
	function validData(){
		var a=document.getElementById("grpdenyviewa").value.replace(" ", "");
		
		if(a == ""){
			alert("Require is empty..");
			return false;
		}
	}
</script>
</head>

<body>
<p style="width:1040px; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Deny View Salary</span></p>
<form name="frmSEC" method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
  <div style="border:1px solid #CCC; width:1040px; overflow:hidden">
    <table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Information Form</strong></td>
      </tr>
      <tr>
        <th height="5" class="asADS" scope="row"></th>
      </tr>
      <tr>
        <td class="asADS">
        <table width="800" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td height="30" width="126"><strong>Group Name</strong></td>
            <td width="894">
            <input name="grpdenyviewa" type="text" id="grpdenyviewa" size="28" value="<?php echo $grpdenyviewa; ?>"/>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <strong>Group existing</strong> 
            &nbsp;&nbsp;&nbsp;
            <select name="grpdenyviewa2" id="grpdenyviewa2" onChange="frmSEC.action='tbsecdenyviewa.php?action=selectedgroup'; frmSEC.submit();">
            <?php 
				$sqlquery="SELECT DISTINCT(`grpdenyviewa`) FROM `hr_sec`.`tbsecdenyviewa`";
				$Rquery=@mysql_query($sqlquery);
				
				$num=@mysql_num_rows($Rquery);
				
				if($num==0){
					echo "<option value=\"\"> ==Group Empty== </option>";
				}else{
					echo "<option value=\"\"> ==Select One== </option>";
				}
			
				while($data=@mysql_fetch_array($Rquery)){ 			
					$ya=($data['grpdenyviewa'] == $grpdenyviewa2)?"selected":""; 
			?>
            <option value="<?php echo $data['grpdenyviewa']; ?>" <?php echo $ya;?>> <?php echo $data['grpdenyviewa']; ?></option>
            <?php 
				} 
			?>
            </select>
            </td>
          </tr>
          <tr>
            <td height="20">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td height="30" colspan="3">
            <table width="1000" border="0" align="left" cellpadding="0" cellspacing="0">
              <tr bgcolor="#F3F3F3">
                <td height="25" colspan="7" align="center" style="border:1px solid #CCC; border-bottom:0;">
                <table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
                  <tr>
                    <td height="5" colspan="3"></td>
                  </tr>
                  <tr>
                    <td width="101" height="35" style="color:#F00;"><strong>Count Records</strong></td>
                    <td width="59">
                    <select name="row" id="row">
                    <?php
						for ($i=1; $i <= 200; $i++){
							$no=(strlen($i) == 1)?"0".$i:$i;
							$ya=($i == $row)?"selected":"";
							echo "<option value=\"$i\" $ya> ".$no."&nbsp;&nbsp;&nbsp;</option>";
						}
					?>
                    </select>
                    </td>
                    <td style="padding:0;">
                    <input type="submit" name="go" id="go" value="   Go   ">
                    </td>
                  </tr>
                  <tr>
                    <td height="5" colspan="3"></td>
                  </tr>
                </table>
                </td>
              </tr>
              <tr bgcolor="#F3F3F3">
                <td width="40" height="30" align="center" style="<?php echo $border1;?>">&nbsp;
                
                </td>
                <td width="44" height="30" align="center" style="<?php echo $border1;?>">
                <strong>No.</strong>
                </td>
                <td width="174" align="center" style="<?php echo $border1;?>">
                <strong>Employee ID</strong>
                <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
                </td>
                <td width="181" align="center" style="<?php echo $border1;?>">
                <strong>Name</strong>
                </td>
                <td width="204" align="center" style="<?php echo $border1;?>">
                <strong>Division</strong>
                </td>
                <td width="185" align="center" style="<?php echo $border1;?>">
                <strong>Department</strong>
                </td>
                <td width="172" align="center" style="<?php echo $border2;?>">
                <strong>Title</strong>
                </td>
              </tr>
              <?php
				for($i=1; $i <= $row; $i++){
					if ($i % 2 != 0) $bgcolor="bgcolor=\"#FFFFFF\""; else $bgcolor="bgcolor=\"#F9F9F9\"";
			  ?>
              <tr <?php echo $bgcolor;?>>
                <td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>"><img src="image/delete.gif" height="20" title="  Remove records in list  " onClick="frmSEC.action='<?php echo $_SERVER['PHP_SELF']."?action=remove&removerow=$i";?>'; frmSEC.submit();"></td>
                <td align="center" valign="top" style="<?php echo $padding.'; '.$border3;?>"><strong><?php echo $i;?></strong></td>
                <td valign="top" style="<?php echo $padding.';'.$border3;?>">
                <input type="text" name="empid<?php echo $i;?>" id="empid<?php echo $i;?>" value="<?php echo $empid[$i]; ?>" readonly style="background:#FFF"/>
                <input type="button" name="search" id="search" value="..." onClick="frmSEC.action='<?php echo $_SERVER['PHP_SELF']."?action=search&line=$i";?>'; frmSEC.submit();">
                </td>
                <td valign="top" style="<?php echo $padding.';'.$border3;?>">
                <input name="name<?php echo $i;?>" type="text" id="name<?php echo $i;?>" style="background:#FFF; width:100%;" value="<?php echo $name[$i]; ?>" readonly/>
                </td>
                <td valign="top" style="<?php echo $padding.';'.$border3;?>">
                <input name="division<?php echo $i;?>" type="text" id="division<?php echo $i;?>2" style="background:#FFF; width:100%;" value="<?php echo $division[$i]; ?>" readonly/>
                </td>
                <td valign="top" style="<?php echo $padding.';'.$border3;?>">
                <input name="department<?php echo $i;?>" type="text" id="department<?php echo $i;?>3" style="background:#FFF; width:100%;" value="<?php echo $department[$i]; ?>" readonly/>
                </td>
                <td valign="top" style="<?php echo $padding.';'.$border4;?>">
                <input name="title<?php echo $i;?>" type="text" id="title<?php echo $i;?>" style="background:#FFF; width:100%;" value="<?php echo $title[$i]; ?>" readonly/>
                </td>
              </tr>
              <?php
				}
			  ?>
            </table>
            </td>
          </tr>
        </table>
        </td>
      </tr>
      <tr>
        <th height="5" class="asADS" scope="row"></th>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:1040px; overflow:hidden">
  <table width="100%" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS">
  	<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
    <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>

      <input type="submit" name="save" value="   save   " <?php echo $dis; ?> onClick="return validData();"/>
        <input type="submit" name="delete" id="delete" value="  delete  " <?php echo $dis ?>>
        <input type="submit" name="clear" value="   clear   " >
        <span style="color:#F00; line-height:25px; font-weight:bold;">
        <?php if (!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        </span><span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Require</span>
      </td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</form>
</body>
</html>