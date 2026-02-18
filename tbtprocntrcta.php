<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbtlistprocntrcta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Project";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbtlistprocntrcta.php");exit();}
	
	if($_POST["save"]){
		$projectid=$_POST['projectid'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$descr=$_POST['descr'];
		$normalhr=$_POST['normalhr'];
		$overthr=$_POST['overthr'];
		$remark=$_POST['remark'];
		$name=$_POST['name'];
		$statusid=$_POST['statusid'];
		
		save();
	}else{
		$projectid = getMyCookies("projectidatts");
		$sqlquery="SELECT * FROM `hr_atts`.`tbtprocntrcta` WHERE `projectid`='$projectid'";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){
			$datepicker=$data['datefr'];
			$datepicker2=$data['datetl'];
			$descr=$data['descr'];
			$normalhr=$data['normalhr'];
			$overthr=$data['overthr'];
			$remark=$data['remark'];
			$name=$data['name'];
			$statusid=$data['statusid'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $projectid;global $name;global $datepicker;
		global $datepicker2;global $descr;global $normalhr;global $overthr;global $remark;global $statusid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
	
		if (getMyCookies("projectidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("projectidatts");
				if(strtolower($keyid) != strtolower($projectid)) {
					cekID($projectid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Project ID has used by another project in list..');</script>";
						$msg="Save process fail.. Project ID has used by another project in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($projectid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Project ID has used by another project in list..');</script>";
					$msg="Save process fail.. Project ID has used by another project in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}         
		
		$hasil=@mysql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $projectid);
				}else{
					Log_User("Update", $hal, getMyCookies("projectidatts")." => ".$projectid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='tbtlistprocntrcta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $projectid;global $name;global $datepicker;
		global $datepicker2;global $descr;global $normalhr;global $overthr;global $remark;global $statusid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		$query="INSERT INTO `hr_atts`.`tbtprocntrcta` (`projectid`, `name`, `datefr`, `datetl`, `descr`, ";
		$query.="`remark`, `updated`, `username`, `statusid`) VALUES ('$projectid', '$name', '$datepicker', ";
		$query.="'$datepicker2', '$descr', '$remark', '$now', '$keico_username', '$statusid')";
	}
	
	function deleteROW($id){
		$query="delete from `hr_atts`.`tbtprocntrcta` where `projectid` = '$id'";
		@mysql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `hr_atts`.`tbtprocntrcta` where `projectid` = '$id'";
		$mysql=@mysql_query($Rquery);
		$num=@mysql_num_rows($mysql);
	}

  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") + 1));}
?>
<html>
<head>
<title>Table -> Project Information</title>
<link href="style/style.css" media="screen" rel="stylesheet" type="text/css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value >= document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var projectid=frm.projectid.value.replace(" ","");
		var name=frm.name.value.replace(" ","");
		var statusid=frm.statusid.value.replace(" ","");
		if (projectid!="" || statusid!="" || name!=""){
			if(confirm("Do yo want to save data ?")){
				return cekDate('datepicker', 'datepicker2');
			}else{
				return false;
			}
		}else{			
			alert('Require is empty..');
			return false;
		}
	}
</script>
</head>
<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Project Information</span></p>
        <form method="POST" name="frmTable" action="tbtprocntrcta.php">
          <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Project Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Project ID</strong></td>
        <td width="786"><input type="text" name="projectid" value="<?php echo $projectid; ?>" onKeyPress="return NotSpace(event)"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Project Name</strong></td>
        <td><input name="name" type="text" value="<?php echo $name; ?>" size="32" maxlength="32"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
        &nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Remark</strong></td>
        <td><textarea name="remark" cols="35" rows="2" id="remark"><?php echo $remark; ?></textarea></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Description</strong></td>
        <td><textarea name="descr" cols="35" rows="2"><?php echo $descr; ?></textarea></td>
      </tr>
      <tr>
        <td height="27"><strong>Status</strong></td>
        <td><select name="statusid" id="statusid">
          <option value=""></option>
          <?php
					$arrStatus=array(1=>"1,Active", "2,Not Active");
					for ($i=1;$i<=2;$i++){
						$ya=($arrStatus[$i] == $statusid)?"selected":"";
						echo "<option value='".$arrStatus[$i]."' $ya> ".$arrStatus[$i]."</option>";
					}
				?>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
</div>
    <div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" value="  reload  ">
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbtlistprocntrcta.php'">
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
       </form>
</body>
</html>