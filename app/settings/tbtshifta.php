<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtshifta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Shift";
	
	$shiftgroup=$_GET['id']; 
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_POST['grptbtshift'] != "" || !empty($shiftgroup)) {	
		if (empty($shiftgroup)) $shiftgroup= $_POST['grptbtshift'];
		
		$sqlquery="SELECT * FROM `tbtshifta` WHERE `shiftgroup`='$shiftgroup' order by `shiftworkname`";		
		$i=0;
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 
			$i++;
			if ($i=='1') {
				$shiftname=$data[shiftname];$daylimit=$data["daylimit"];} //nama group
			
			if ($data['shiftcutbreak']=='u') {$shiftcutbreak[$i]='unchecked';}
			else {$shiftcutbreak[$i]='checked';}				
			
			if ($data['shiftffwh']=='u') {$shiftffwh[$i]='unchecked';}
			else {$shiftffwh[$i]='checked';}
			
			$shiftin[$i]=$data['shiftin'];
			$shiftout[$i]=$data['shiftout'];
			$shiftday[$i]=$data['shiftday'];
			$shiftworkname[$i]=$data['shiftworkname'];
			$shiftworktype[$i]=$data['shiftworktype'];
			$shifttoleransi[$i]=$data['shifttoleransi'];
			$shiftearlyin[$i]=$data['shiftearlyin'];
			$shiftmaxout[$i]=$data['shiftmaxout'];
			$shiftfkin[$i]=$data['shiftfkin'];		
			$shiftfkout[$i]=$data['shiftfkout'];		
		}//end while		
	} else { 
		$shiftgroup = $_POST['shiftgroup'];
		$shiftname = $_POST['shiftname'];	
		$daylimit=$_POST['daylimit'];
		$jumlahrow = $_POST['jumlahrow'];	
		$shiftday=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftworkname=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftworktype=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		$shiftin=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftout=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		$shiftearlyin=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftmaxout=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		$shiftfkin=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftfkout=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftcutbreak=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftffwh=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shifttoleransi=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		for ($i=1;$i<=32;$i++) {
			$shiftday[$i]=$_POST["shiftday".$i];
			$shiftworkname[$i]=$_POST["shiftworkname".$i];
			$shiftworktype[$i]=$_POST["shiftworktype".$i];		
			$shiftin[$i]=$_POST["shiftin".$i];
			$shiftout[$i]=$_POST["shiftout".$i];
			$shiftearlyin[$i]=$_POST["shiftearlyin".$i];		
			$shiftmaxout[$i]=$_POST["shiftmaxout".$i];		
			$shiftfkin[$i]=$_POST["shiftfkin".$i];
			$shiftfkout[$i]=$_POST["shiftfkout".$i];
			$shifttoleransi[$i]=$_POST["shifttoleransi".$i];
			if (isset($_POST["shiftcutbreak$i"])) {
				$shiftcutbreak[$i] = "checked";	
			}
			else {$shiftcutbreak[$i] = "unchecked";}
			
			if (isset($_POST["shiftffwh$i"])) {
				$shiftffwh[$i] = "checked";	
			}
			else {$shiftffwh[$i] = "unchecked";}
		}//end for
	}//endif

	$jumlahrow=30;
	$valuemenu="tbtshifta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Shift";

	if ($_POST['clear']) { clear(); 
	}else if ($_POST['save']) { save(); 
	}else if ($_POST['delete']) { 
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1) delete(); else $msg="You don't have access to delete data..";
	}else if ($_POST['create']=="1.create form") {
		createform();
	} else {
		createform();
	}
	
	function createform() {
		global $msg;
		global $jumlahrow;
	
		$i = 0;
		while ($i < $jumlahrow) {       
			$sqlquery="SELECT * FROM `tbtshifta` WHERE `shiftgroup`='$shiftgroup' LIMIT 1";
			$Rquery=sql_query($sqlquery);
			$data=sql_fetch_array($Rquery);
			if ($data) {
				if ($data[shiftcutbreak]=='u') 
					$shiftcutbreak[$i]='unchecked';
				else 
					$shiftcutbreak[$i]='checked';
				
				if ($data[shiftffwh]=='u') 
					$shiftffwh[$i]='unchecked';
				else 
					$shiftffwh[$i]='checked';		
				
				$shiftin[$i]=$data['shiftin'];
				$shiftout[$i]=$data['shiftout'];
				$shiftday[$i]=$data['shiftday'];
				$shiftworkname[$i]=$data['shiftworkname'];
				$shiftworktype[$i]=$data['shiftworktype'];
				$shifttoleransi[$i]=$data['shifttoleransi'];
				$shiftearlyin[$i]=$data['shiftearlyin'];
				$shiftmaxout[$i]=$data['shiftmaxout'];
				$shiftfkin[$i]=$data['shiftfkin'];		
				$shiftfkout[$i]=$data['shiftfkout'];						
			}else {
				$shiftcutbreak[$i]='unchecked';
				$shiftffwh[$i]='unchecked';		
				$shiftin[$i]="";
				$shiftout[$i]="";
				$shiftday[$i]="";
				$shiftworkname[$i]="";
				$shiftworktype[$i]="";
				$shifttoleransi[$i]="";
				$shiftealyin[$i]="";
				$shiftmaxout[$i]="";
				$shiftfkin[$i]="";
				$shiftfkout[$i]="";
			} //end if
			$i++;	
		} //end while	
	} //end function

	function save() {
		global $msg; global $shiftgroup; global $shiftname;	global $shiftday; global $shiftworkname;
		global $shiftworktype; global $shiftin; global $shiftout; global $shiftearlyin; global $shiftmaxout;
		global $shiftfkin; global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $shifttoleransi;
		global $jumlahrow; global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $hal; global $shiftgroup1;
		global $daylimit;
		
		//method post
		$shiftgroup = $_POST['shiftgroup'];
		$shiftname = $_POST['shiftname'];
		$daylimit=$_POST['daylimit'];
		$jumlahrow = $_POST['jumlahrow'];	
		$shiftday=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftworkname=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftworktype=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		$shiftin=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftout=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		$shiftearlyin=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftmaxout=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		$shiftfkin=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftfkout=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftcutbreak=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shiftffwh=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);
		$shifttoleransi=array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33);	
		for ($i=1;$i<=32;$i++) {
			$shiftday[$i]=$_POST["shiftday".$i];
			$shiftworkname[$i]=$_POST["shiftworkname".$i];
			$shiftworktype[$i]=$_POST["shiftworktype".$i];		
			$shiftin[$i]=$_POST["shiftin".$i];
			$shiftout[$i]=$_POST["shiftout".$i];
			$shiftearlyin[$i]=$_POST["shiftearlyin".$i];		
			$shiftmaxout[$i]=$_POST["shiftmaxout".$i];		
			$shiftfkin[$i]=$_POST["shiftfkin".$i];
			$shiftfkout[$i]=$_POST["shiftfkout".$i];
			$shifttoleransi[$i]=$_POST["shifttoleransi".$i];
			if (isset($_POST["shiftcutbreak$i"])) 
				$shiftcutbreak[$i] = "checked";	
			else 
				$shiftcutbreak[$i] = "unchecked";
			
			if (isset($_POST["shiftffwh".$i]))
				$shiftffwh[$i] = "checked";	
			else 
				$shiftffwh[$i] = "unchecked";
		}//end for
		/////////////////////////////////////////////////////////////////////////
	
		//cek dulu ya, kalau ada datanya hapus deh
		$sqlquery="SELECT * FROM `tbtshifta` WHERE `shiftgroup`='$shiftgroup' AND `shiftname`='$shiftname'";			
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);
		if ($Rfetch) {
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c") $authorized=1; else $authorized=0;
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="delete from `tbtshifta` WHERE `shiftgroup`='$shiftgroup' AND `shiftname`='$shiftname'";		
				$hasil=sql_query($sqlquery); 	
			}
		}
								
		//lalu isi dengan data baru
		$i = 1;
		$jumlahrow=30;
		while ($i <= $jumlahrow) {	
			if($shiftgroup!='' && $shiftname!=''){	
				if (trim($shiftday[$i])!=''){
					if ($fndmenu>0){
						if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
				
					if ($authorized==1){
						$sqlquery="INSERT INTO `tbtshifta` (`shiftgroup`, `shiftname`, `shiftday`, 
								  `shiftworkname`, `shiftworktype`, `shiftin`, `shiftout`, `shiftearlyin`, 
								  `shiftmaxout`, `shiftfkin`, `shiftfkout`, `shiftcutbreak`, `shiftffwh`, 
								  `shifttoleransi`,`daylimit`) VALUES ('$shiftgroup', '$shiftname', '"
								  .substr($shiftday[$i], 0, 3)."', '".$shiftworkname[$i]."', '"
								  .$shiftworktype[$i]."', '".$shiftin[$i]."', '".$shiftout[$i]."', 
								  '".$shiftearlyin[$i]."', '".$shiftmaxout[$i]."', '".$shiftfkin[$i]."', '"
								  .$shiftfkout[$i]."', '".substr($shiftcutbreak[$i], 0, 1)."', '"
								  .substr($shiftffwh[$i], 0, 1)."','".$shifttoleransi[$i]."','".
								  $daylimit."');";
						
						$hasil=sql_query($sqlquery);
						if ($hasil)  { 
							if(empty($msg)){
								Log_User("Add / Update", $hal, $shiftgroup);
								$msg="Save process success..";
								SaveSession();
							}
						}else{
							if(empty($msg)){$msg="Save process fail..";}
						}
					}else{
						$msg="You don't have access to write data..";	
					}
				}
			} else { 
				$msg="Please select day..";
			}			
			
			$i++;			
		}  //end while
	} //end save function

	function delete(){
		global $msg; global $shiftgroup; global $hal;
	
		$sqlquery="DELETE FROM `tbtshifta` WHERE `shiftgroup`='$shiftgroup'";
		$hasil=sql_query($sqlquery);	
		if ($hasil){ 
			Log_User("Delete", $hal, $shiftgroup);
			$msg="Delete process success";
			clear();
			SaveSession();
		} else { 
			$msg="Delete process fail";
		} 
	} //end function delete
	
	function clear(){
		global $shiftgroup;	global $shiftname; global $shiftday; global $shiftworkname; global $shiftworktype;
		global $shiftin; global $shiftout; global $shiftearlyin; global $shiftmaxout; global $shiftfkin;
		global $shiftfkout; global $shiftcutbreak; global $shiftffwh; global $shifttoleransi; global $daylimit;
				
		$shiftgroup=""; $shiftname=""; $daylimit=""; $shiftday=array(); $shiftworkname=array();
		$shiftworktype=array(); $shiftin=array(); $shiftout=array(); $shiftearlyin=array();
		$shiftmaxout=array(); $shiftfkin=array(); $shiftfkout=array(); $shiftcutbreak=array();
		$shiftffwh=array(); $shifttoleransi=array();
	}
	
	function SaveSession(){
		$query="select * from `tbsecusernamea`";
		$mysql=sql_query($query);
		while($row=sql_fetch_array($mysql)){
			$user=$row['username'];
			
			$query="select * from `tbempinfa` inner join `tbtshifta` on 
					`tbempinfa`.`shiftid` = `tbtshifta`.`shiftgroup` where 
					`tbtshifta`.`shiftworktype` = 'off' order by `shiftday` asc";
			$mysql=sql_query($query);
			while($row=sql_fetch_array($mysql)){
				$n++;
				$arrcurrent[$n]=strtolower($row['shiftday']).strtolower($row['shiftworkname']).strtolower($row['shiftgroup']);
			}
			
			$_SESSION['currentholiday_'.$user]=$arrcurrent;		
		}
	}
?>
<html>
<head>
<title>Settings -> Shift</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Shift</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtshifta.php" name="frmTest">
  <table width="500" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCCCCC">
  <tr>
        <td style="padding:0"><table width="930" height="84" border="0">
          <tr>
            <td height="30" colspan="4" class="title_in_box1">Shift Information</td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
          <tr>
            <th align="left">Group ID </th>
            <td width="279"><input name="shiftgroup" type="text" value="<?php echo $shiftgroup; ?>" size="30" maxlength="10" onKeyPress="return NotSpace(event)"/></td>
            <td colspan="2"><strong>Existing Group</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              <select name="grptbtshift" id="grptbtshift" onChange="document.frmTest.submit();">
                <?php 
                $sqlquery="SELECT DISTINCT(`shiftgroup`) FROM `tbtshifta`";
                $Rquery=sql_query($sqlquery);
                    ?>
                <option value=" "  selected></option>
                <?php
                while($data=sql_fetch_array($Rquery)){ ?>
                <?php if ($data['shiftgroup'] == $shiftgroup) { $ya="selected";}else{$ya="";}?>
                <option value="<?php echo $data['shiftgroup']; ?>" <?php echo $ya;?>> <?php echo $data['shiftgroup']; ?></option>
                <?php }?>
              </select></td>
          </tr>
          <tr>
            <th align="left" valign="top" class="asADS" scope="row">Max Limit</th>
            <td colspan="3" ><input name="daylimit" type="text" style="text-align:center" value="<?php echo $daylimit; ?>" size="3" maxlength="2" onKeyPress="return NotSpace(event)"/>
              days</td>
          </tr>
          <tr>
            <th width="89" align="left" valign="top" class="asADS" scope="row">Description</th>
            <td colspan="3"><textarea name="shiftname" cols="30" rows="3"><?php echo $shiftname; ?></textarea></td>
          </tr>
          <tr>
            <th width="89" class="asADS" scope="row">&nbsp;</th>
            <td colspan="3"><span class="asADS">
              <input type="submit" name="save" class="button_add" value="Save"/>
              <input type="submit" name="delete" id="delete" class="button_delete" value="Delete" />
              <input type="submit" name="clear" class="button_other" value="Clear" />
              <?php if(!empty($msg)) echo "&nbsp;&nbsp;&nbsp;&nbsp;$msg";?>
            </span></td>
          <tr>
            <td height="25" colspan="4"></td>
          </tr>
          <tr>
            <td colspan="4">
            <?php
            echo "<table width='95%' border='1' cellpadding='2' cellspacing='0' style='border-collapse: collapse;'>";
            echo "<tr bgcolor=#F9F9F9>";
            echo "<td height='35' colspan='13' style='color:#F00;'>";
			echo "<div align=center><strong>Table Shift</strong></div></td>";
            echo "</tr><tr bgcolor=#F9F9F9>";
            echo "<td width=3% height=25><div align=center class=style5>No</div></td>";
            echo "<td width=12%><div align=center class=style5>Day</div></td>";
            echo "<td width=20%><div align=center class=style5>Work Name</div></td>";
            echo "<td width=10%><div align=center class=style5>Work Type</div></td>";
            echo "<td width=7%><div align=center class=style5>IN</div></td>";
            echo "<td width=7%><div align=center class=style5>OUT</div></td>";
            echo "<td width=7%><div align=center class=style5>Early IN</div></td>";
            echo "<td width=7%><div align=center >Max OUT</div></td>";
            echo "<td width=5%><div align=center >Late Tolerance</div></td>";
            echo "<td width=8%><div align=center><span class=style5>FK IN</span></div></td>";
            echo "<td width=8%><div align=center><span class=style5>FK OUT</span></div></td>";
            echo "<td width=4%><div align=center><span class=style5>Cut Break</span></div></td>";
            echo "<td width=5%><div align=center><span class=style5>OT FFWH</span></div></td>";
          echo "</tr>";
    

    $i = 0;				
    while ($i <= $jumlahrow ) {	
        $i++;
        echo(" 
        <td><div align=\"left\" style='padding-left: 2px;'>$i</div></td>	
        <td><div align=\"center\"> "."<select name='shiftday".$i."' style='width: 97%;'>
        <option></option>");
        $shift_day=array(1=>"every day","monday","tuesday","wednesday","thursday","friday","saturday","sunday","holiday");
        for ($j=1;$j<=9;$j++) {
            if (substr($shiftday[$i],0,3) == substr($shift_day[$j],0,3))  $ya="selected"; else $ya="";
            echo("<option value='".$shift_day[$j]."' $ya>".$shift_day[$j]."</option>");
        } //end for
        
        echo "<td><div align=\"center\" > "." <input name='shiftworkname".$i."' type='text' id='shiftworkname".$i."' value= '$shiftworkname[$i]' style='width: 97%;' MAXLENGTH='15' /></td>				
        <td><div align=\"center\"> "."<select name='shiftworktype".$i."' style='width: 97%;'>
        <option></option>";
        $shiftwork_type=array(1=>"work","break","overtime","off");
        for ($j=1;$j<=4;$j++) {
            if ($shiftworktype[$i]==$shiftwork_type[$j]) {echo("<option value='".$shiftwork_type[$j]."' selected>".$shiftwork_type[$j]."</option>");}					else{
                echo("<option value='".$shiftwork_type[$j]."'>".$shiftwork_type[$j]."</option>");
            }//endif
        }//end for
            
        echo "</select></td>				
        <td><div align=\"center\" > "." <input name='shiftin".$i."' type='text' id='shiftin".$i."' value= '".$shiftin[$i]."'  style='width: 97%;' MAXLENGTH='5'/></td>
        <td><div align=\"center\" > "." <input name='shiftout".$i."' type='text' id='shiftout".$i."' value= '".$shiftout[$i]."'  style='width: 97%;' MAXLENGTH='5' /></td>			
        
        <td><div align=\"center\" > "." <input name='shiftearlyin".$i."' type='text' id='shiftearlyin".$i."' value= '".$shiftearlyin[$i]."'  style='width: 97%;' MAXLENGTH='5' /></td>
        
        <td><div align=\"center\" > "." <input name='shiftmaxout".$i."' type='text' id='shiftmaxout".$i."' value= '".$shiftmaxout[$i]."'  style='width: 97%;' MAXLENGTH='5' /></td>
        
        <td><div align=\"center\" > "." <input name='shifttoleransi".$i."' type='text' id='shifttoleransi".$i."' value= '".$shifttoleransi[$i]."'  style='width: 97%;' MAXLENGTH='3' /></td>
        
        <td><div align=\"center\"> "."<select name='shiftfkin".$i."' style='width: 97%;'>
        <option></option>";				
        
        $shiftfk_in=array(1=>"0","1","I","O","F1","F1-1","F1-2","F1-3","F1-4","F1-5","F1-6","F1-7","F1-8","F1-9","F2","F2-1","F2-2","F2-3","F2-4","F2-5","F2-6","F2-7","F2-8","F2-9","F3","F3-1","F3-2","F3-3","F3-4","F3-5","F3-6","F3-7","F3-8","F3-9","F4","F4-1","F4-2","F4-3","F4-4","F4-5","F4-6","F4-7","F4-8","F4-9");
        for ($j=1;$j<=44;$j++) {
            if ($shiftfkin[$i]==$shiftfk_in[$j]) {echo("<option value='".$shiftfk_in[$j]."' selected>".$shiftfk_in[$j]."</option>");}					else{
                echo("<option value='".$shiftfk_in[$j]."'>".$shiftfk_in[$j]."</option>");
            }//endif
        }//end for
        echo "</select></td>				
        <td><div align=\"center\"> "."<select name='shiftfkout".$i."' style='width: 97%;'>
        <option></option>";
        $shiftfk_out=array(1=>"0","1","I","O","F1","F1-1","F1-2","F1-3","F1-4","F1-5","F1-6","F1-7","F1-8","F1-9","F2","F2-1","F2-2","F2-3","F2-4","F2-5","F2-6","F2-7","F2-8","F2-9","F3","F3-1","F3-2","F3-3","F3-4","F3-5","F3-6","F3-7","F3-8","F3-9","F4","F4-1","F4-2","F4-3","F4-4","F4-5","F4-6","F4-7","F4-8","F4-9");
        for ($j=1;$j<=44;$j++) {
            if ($shiftfkout[$i]==$shiftfk_out[$j]) {echo("<option value='".$shiftfk_out[$j]."' selected>".$shiftfk_out[$j]."</option>");}					else{
                echo("<option value='".$shiftfk_out[$j]."'>".$shiftfk_out[$j]."</option>");
            }//endif
        }//end for
        
        
        echo "</select></td>
        
        
        <td><div align=\"center\"> "." <input type='checkbox' name='shiftcutbreak".$i."' ".$shiftcutbreak[$i]."></td> 
        <td><div align=\"center\"> "." <input type='checkbox' name='shiftffwh".$i."' ".$shiftffwh[$i]."></td> 
        
        </tr>"; 	 
        
    }

        echo "</table>";
?></td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
</table></td>
      </tr>
    </table>
</form>
</body>
</html>
        