<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbtretiring.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Employee Retiring Age";		
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_GET['action']=="changelist" || $_GET['action']=='changelist2' ){
		$level2=$_POST['levellist'];
		$tanggal=$_POST['date'];
		$tgl=explode("/",$tanggal);
		$datefr=$tgl[0];
		$datetl=$tgl[1];
		
		if($_GET['action']=='changelist'){
		   $query="select * from `tbtretiring` where `level`='$level2'";
		}else {
		   $query="select * from `tbtretiring` where `level`='$level2' and datefr='$datefr' and `datetl`='$datetl'";
		}
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$level=$r['level'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$datefr=$r['datefr'];
			$datetl=$r['datetl'];
			$age=$r['age'];
			
		}
		
	}
	if($_GET['action']=='change' || $_POST['save']){
		$level=$_POST['level'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$level2=$_POST['levellist'];
		$age=$_POST['age'];
		
		if($_POST['save']){save();}
		
	}
	if ($_POST["delete"]){
		$level=$_POST['level'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$level2=$_POST['levellist'];
		$age=$_POST['age'];
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	if ($_POST["clear"]){clear();}

	function save(){
		global $msg;global $now;global $keico_username;global $fndmenu;global $level;global $level2;global $datefr;global $datetl;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $datepicker;global $datepicker2;global $age;
	
		$sqlquery="SELECT * FROM `tbtretiring` WHERE level ='$level' order by `datetl` desc";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$sqlquery="insert into `tbtretiring` (`level`, `datefr`, `datetl`,`age`,";
				$sqlquery.="`updated`, `username`) values ('$level', '$datepicker','$datepicker2','$age',";
				$sqlquery.="'$now', '$keico_username')";
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else if ($r){
			if(strtotime($datepicker) >= strtotime($r['datetl'])){
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
			
				if ($authorized==1){
					$sqlquery="insert into `tbtretiring` (`level`, `datefr`, `datetl`,`age`,";
					$sqlquery.="`updated`, `username`) values ('$level', '$datepicker','$datepicker2','$age',";
					$sqlquery.="'$now', '$keico_username')";
					
					$aktif=0;
				}else{
					$msg="You don't have access to write data..";	
				}
			}else {
				
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
				if ($authorized==1){
					$sqlquery="update `tbtretiring` set `level`='$level', `datefr`='$datepicker', 
					`datetl`='$datepicker2',";
					$sqlquery.="`age`='$age'";
					
					$sqlquery.=",`updated`='$now', `username`='$keico_username' where `level`";
					$sqlquery.="='$level' and `datefr`='$datefr' and `datetl`='$datetl'";
					
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";	
				}
			}
			
		}
		//echo $sqlquery;	
		$hasil=sql_query($sqlquery);
		  if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $level);
				}else{
					Log_User("Update", $hal, $level);
				}
				$msg="Save process success..";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail..";}
		  }
	}
	
	function delete(){
		global $level;global $msg;	global $hal;global $datefr;global $datetl;
		
		$sqlquery="DELETE FROM `tbtretiring` WHERE `level`='$level' and `datefr`='$datefr' and `datetl`='$datetl'";
    	$hasil=sql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $level); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $msg;global $now;global $keico_username;global $fndmenu;global $level;global $level2;global $datefr;global $datetl;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $datepicker;global $datepicker2;global $age;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$level="";$datetl="";$datefr="";$datepicker="";$datepicker2="";
		$level2="";$msg="";$age="";
	}	
?>
<html>
<head>
<title>Settings -> Retirement Table</title>
<?php echo $grabber; ?>
<script language="javascript">
$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
function cekDate(varID,varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M || !M2 || M2 <= M){alert('Date not valid..'); return false;}
}
function URLSubmit(){
	document.frmTrans.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtretiring.php&action=changelist';
	document.frmTrans.submit();
}

function saveClick(){
	var group=document.getElementById('level').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker','datepicker2');
			
		}else{
			alert('Required is empty..');
			return false;
		}
	}else{
		alert('Required is empty..');
		return false;
	}
}

function deleteClick(){
	var group=document.getElementById('level').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}
</script>
</head>

<body onLoad="<?php echo $event_clear;?>">
<p class="title_top_content">Retirement</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtretiring.php" name="frmTrans">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Retirement Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="212"><strong>Level Group</strong></td>
        <td width="624">
        <select name="level" id="level">
        <option value="All Level">All Level</option>
        <?php
			$lev_query="select * from `tbtpositiona` order by grade desc";
			$lev_exec=sql_query($lev_query);
			while($lev_ono=sql_fetch_array($lev_exec)){
				$lev_id=$lev_ono['positionid'].",".$lev_ono['descr'];
				$ya=($level==$lev_id)?"selected":"";
				echo "<option value=\"$lev_id\" $ya>$lev_ono[descr]</option>";
			}
		?>
        </select>

        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       
        <strong>Existing Level</strong>&nbsp;&nbsp;&nbsp;
        <select name="levellist" id="levellist" onChange="frmTrans.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtretiring.php&action=changelist'; frmTrans.submit();">
        <option value=""></option>
        <?php 
			$sqlquery="SELECT DISTINCT `level` FROM `tbtretiring`";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$posisi=explode(",",$data['level']);
				$ya=(strtolower($data["level"]) == strtolower($level2))?"selected":"";
				echo "<option value=\"$data[level]\" $ya> $posisi[1]</option>";
			} 
		?>
        </select>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Date</strong><select name="date" id="date" onChange="frmTrans.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtretiring.php&action=changelist2'; frmTrans.submit();">
        <option value=""></option>
        <?php 
		$sqlquery="SELECT * FROM `tbtretiring` where `level`='$level2' ";
		$mysql=sql_query($query);
		while($sql=sql_fetch_array($mysql)){
			$date=$sql['datefr']."/".$sql['datetl'];
			$ya=($date==$tanggal)?"selected":"";
			echo "<option value=\"$date\" $ya>$date</option>";
		}
		?>
        </select>
        </td>
      </tr>
       <tr>
      <td><strong>Valid Date</strong></td>
      <td>
      <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
      <input type="hidden" name="datefr" value="<?php echo $datefr;?>">&nbsp;&nbsp;&nbsp;<strong> To </strong>&nbsp;&nbsp; <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
      <input type="hidden" name="datetl" value="<?php echo $datetl;?>">
      </td>
    </tr>
    <tr>
              <td ><strong>Age </strong></td>
              <td width=80% valign="top">
              <input name='age' type='text' maxlength='11' value="<?php echo $age;?>" onKeyPress="return NumberOnly(event);">&nbsp;&nbsp;<span style="font-family:'Times New Roman', Times, serif; color:#F00"><strong>Years</strong></span>
              </td>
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
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          	
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis; ?> onClick="return saveClick();">
          <input type="submit" name="delete" class="button_delete" id="delete" class="button_delete" value="Delete" <?php echo $del; ?> onClick="return deleteClick();">
          <input type="submit" name="clear" class="button_other" value="Clear" onClick="document.frmTrans.reset();">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Required</span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>