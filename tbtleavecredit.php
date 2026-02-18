<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbtleavecredit.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Setting Leave Credits";
	$grpmenuaccessa=$_GET['id'];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	//Arrya
	$tahun_awal=array();
	$tahun_akhir=array();
	$multi=array();	
	if ($_GET['action']=="changelist" || $_GET['action']=="changelist2"){
		$grade2=$_POST['grade2'];
		$tanggal=$_POST['tanggal'];
		$tgl=explode("/",$tanggal);
		$datefr=$tgl[0];
		$datetl=$tgl[1];
		if($_GET['action']=='changelist'){
			$mysql=@mysql_query("select * from `hr_atts`.`tbtleavecredits` where `grade`='$grade2' limit 1");
		}else {
			$mysql=@mysql_query("select * from `hr_atts`.`tbtleavecredits` where `grade`='$grade2'  and `datefr`='$datefr' and `datetl`='$datetl' limit 1");
		}
		$r=@mysql_fetch_array($mysql);
		if($r){
			$grade=$r['grade'];
			$descr=$r['descr'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$int=0;
			for($x=1;$x<=10;$x++){
				if(!empty($r['value'.$x])){
					$int++;
					$tahun_awal[$int]=$r['limit_awal'.$x];
					$tahun_akhir[$int]=$r['limit_akhir'.$x];
					$multi[$int]=$r['value'.$x];
				}
			}
			$tanggal=$datepicker."/".$datepicker2;
			
		}
		
	}else{
		$grade=$_POST['grade'];
		$grade2=$_POST['grade2'];
		$tanggal=$_POST['date'];
		$descr=$_POST['descr'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$int_y=0;
		for($y=1;$y<=10;$y++){
			if(!empty($_POST['multi'.$y])){
				$int_y++;
				$tahun_akhir[$int_y]=$_POST['tahun_akhir'.$y];
				$tahun_awal[$int_y]=$_POST['tahun_awal'.$y];
				$multi[$int_y]=$_POST['multi'.$y];
			}
			
		}
		
	}
	
	if ($_POST["save"]){save();}
	if ($_POST["delete"]){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
	
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}
	if ($_POST["clear"]){clear();}

	function save(){
		global $grade;global $descr;global $tahun_awal;global $tahun_akhir;global $multi;global $datefr;global $datetl;
		global $msg;global $now;global $keico_username;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $datepicker;global $datepicker2;global $tanggal;
	
		
		$sqlquery="SELECT * FROM `hr_atts`.`tbtleavecredits` WHERE `grade`='$grade'";
		$mysql=@mysql_query($sqlquery);
		$r=@mysql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				$sqlquery="insert into `hr_atts`.`tbtleavecredits` (`grade`,`datefr`,`datetl`";
				for($z=1;$z<=count($multi);$z++){
					$sqlquery.=",`limit_awal".$z."`,`limit_akhir".$z."`,`value".$z."`";
				}
				$sqlquery.=",`descr`,`updated`,`username`) values ('$grade', '$datepicker',
				'$datepicker2'";
				for($z=1;$z<=count($multi);$z++){
					$sqlquery.=",'$tahun_awal[$z]','$tahun_akhir[$z]','$multi[$z]'";
				}
				$sqlquery.=",'$descr', '$now', '$keico_username')";	
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else{
			if(strtotime($datepicker) > strtotime($r['datetl'])){
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
		
				if ($authorized==1){
					$sqlquery="insert into `hr_atts`.`tbtleavecredits` (`grade`,`datefr`,`datetl`";
					for($z=1;$z<=count($multi);$z++){
						$sqlquery.=",`limit_awal".$z."`,`limit_akhir".$z."`,`value".$z."`";
					}
					$sqlquery.=",`descr`,`updated`,`username`) values ('$grade', '$datepicker',
					'$datepicker2'";
					for($z=1;$z<=count($multi);$z++){
						$sqlquery.=",'$tahun_awal[$z]','$tahun_akhir[$z]','$multi[$z]'";
					}
					$sqlquery.=",'$descr', '$now', '$keico_username')";	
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
					@mysql_query("delete from  `hr_atts`.`tbtleavecredits` where `grade`='$grade' and `datefr`='$datefr' and `datetl`='$datetl'");
					$sqlquery="insert into `hr_atts`.`tbtleavecredits` (`grade`,`datefr`,`datetl`";
					for($z=1;$z<=count($multi);$z++){
						$sqlquery.=",`limit_awal".$z."`,`limit_akhir".$z."`,`value".$z."`";
					}
					$sqlquery.=",`descr`,`updated`,`username`) values ('$grade', '$datepicker',
					'$datepicker2'";
					for($z=1;$z<=count($multi);$z++){
						$sqlquery.=",'$tahun_awal[$z]','$tahun_akhir[$z]','$multi[$z]'";
					}
					$sqlquery.=",'$descr', '$now', '$keico_username')";	
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";	
				}
				
			}
			
		}
		
		
	     //echo $sqlquery;	
		$hasil=@mysql_query($sqlquery);
		  if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $grade);
				}else{
					Log_User("Update", $hal, $grade);
				}
				$msg="Save process success..";
			}
		  }else{
			if(empty($msg)){$msg="Save process fail..";}
		  }
	}
	
	function delete(){
		global $grade;global $msg;	global $hal;global $datefr;global $datetl;
		
		$sqlquery="delete from  `hr_atts`.`tbtleavecredits` where `grade`='$grade' and `datefr`='$datefr' and `datetl`='$datetl' LIMIT 1";
    	$hasil=@mysql_query($sqlquery);
		if ($hasil){Log_User("Delete", $hal, $grade); clear(); $msg="Delete process success..";}else{$msg="Delete process fail..";}	
	}
	
	function clear(){
		global $grade;global $descr;global $tahun_awal;global $tahun_akhir;global $multi;global $datefr;global $datetl;
		global $msg;global $now;global $keico_username;global $fndmenu;global $tahun_akhir;global $tahun_awal;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $datepicker;global $datepicker2;global $tanggal;
		global $multi;
	
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";
		$grade="";$descr="";$grade2="";
		$msg="";$datepicker="";$datepicker2="";$datefr="";$datetl="";$tanggal="";
		$tahun_awal=array();
		$tahun_akhir=array();
		$multi=array();	
	}
?>
<html>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" src="js/event_keypress.js"></script>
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
	
	function cekDate(varID,varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M || !M2 || M2 <= M){alert('Date not valid..'); return false;}
		return cek('nums');
	}

function deleteClick(){
	var group=document.getElementById('grade').value;
	if (group.replace(" ","")!=""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}
function saveClick(){
	var group=document.getElementById('grade').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker','datepicker2');
			
		}else{
			alert('Require is empty..');
			return false;
		}
	}else{
		alert('Require is empty..');
		return false;
	}
}
function cek(VAR){
	var y=document.getElementById(VAR).value;
	h=0;
	for(x=1;x<=y;x++){
		var b=document.getElementById('multi'+x).value.replace(" ","");
		if(b !=""){
			h++;
			break;
		}
	}
	if(h==0){
		alert('No Leave Credit Was Setup........');
		return false;
	}
	
}


function keynumbers(e){
	var unicode=e.charCode? e.charCode : e.keyCode
	if (unicode!=8){ if (unicode<48||unicode>57) return false }
}
</script>
    <style type="text/css">
        <!--
		#Note{
			font-family:Tahoma, "Trebuchet MS", Arial;
			font-size:12px;
			color:#F00;
			line-height:20px;
		}
		
		.style5{
			padding:0;	
		}
        -->
    </style>
<body onLoad="<?php echo $event_clear;?>">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Leave Credit Setting</span></p>
  <form method="POST" action="tbtleavecredit.php" name="frmLEAVE">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Leave Credit Setting Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="113" height="27"><strong>Grade</strong></td>
      <td width="723"><select name="grade" id="grade">
      <option value="">== Select One ==</option>
      <?php
	  $query_pos="select * from `hr_atts`.`tbtpositiona` order by grade desc";
	  $Exec_pos=@mysql_query($query_pos);
	  while($DT_Pos=@mysql_fetch_array($Exec_pos)){
		$pos=$DT_Pos['positionid'].",".$DT_Pos['descr'];
		$ya=($grade==$pos)?"selected":"";
		echo"<option value=\"$pos\" $ya>$DT_Pos[descr]</option>";  
	  }
	  ?>
      
      </select>        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>Level existing</strong>&nbsp;&nbsp;&nbsp;
        <select name="grade2" id="grade2" onChange="frmLEAVE.action='tbtleavecredit.php?action=changelist'; frmLEAVE.submit();">
          <option value=""></option>
          <?php 
						$sqlquery="SELECT DISTINCT `grade` FROM `hr_atts`.`tbtleavecredits`";
						$Rquery=@mysql_query($sqlquery);
						while($data=@mysql_fetch_array($Rquery)){ 
							$ya=(strtolower($data['grade']) == strtolower($grade2))?"selected":"";
							$dts=explode(",",$data['grade']);
							echo "<option value='".$data['grade']."' $ya> ".$dts[1]."</option>";
						} 
					?>
        </select>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Date Existing</strong>&nbsp;&nbsp;&nbsp;        
        <select name="tanggal" id="tanggal" onChange="frmLEAVE.action='tbtleavecredit.php?action=changelist2'; frmLEAVE.submit();">
        <option value=""></option>
          <?php 
						$sqlquery="SELECT * FROM `hr_atts`.`tbtleavecredits` where `grade`='$grade2'";
						$Rquery=@mysql_query($sqlquery);
						while($data=@mysql_fetch_array($Rquery)){
							$date=$data['datefr']."/".$data['datetl'];
							$ya=(strtolower($tanggal)==strtolower($date))?"selected":"";
							echo "<option value=\"$date\" $ya> ".$date."</option>";
						} 
					?>
        </select>
        </td>
    </tr>
    <tr>
      <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
      <td width="723" style="padding-top:3px"><textarea name="descr" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
    </tr>
    <tr>
      <td><strong>Date</strong></td>
      <td>
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
      <input type="hidden" name="datefr" value="<?php echo $datefr;?>">&nbsp;&nbsp;&nbsp;<strong> To </strong>&nbsp;&nbsp; <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
      <input type="hidden" name="datetl" value="<?php echo $datetl;?>">
      </td>
    </tr>
    <tr>
    <td colspan="2"></td>
    </tr>
     
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
  </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  	<table width="60%" border="1" align="left" cellspacing="2" cellpadding="2">
           
                <tr bgcolor='#DBDBFD'>
                  <td width="34" height="25" style="padding:0; text-align:center">No</td>
                  <td width="78" style="padding:0; text-align:center">Year From</td>
                  <td width="79" style="padding:0; text-align:center">Year Until</td>
                  <td width="78" style="padding:0; text-align:center">Leavecredit</td>
                </tr>
                <?php
           for ($i=1;$i<=10;$i++){
        ?>
                <tr>
                  <td height="30" align="center"><?php echo $i;?></td>
                  <td style="padding:0; text-align:center"><input name="tahun_awal<?php echo $i;?>" id="tahun_awal<?php echo $i;?>" type="text" value="<?php echo $tahun_awal[$i];?>" onKeyPress="return NumberOnly(event)" size="7" maxlength="2"></td>
                  <td style="padding:0; text-align:center"><input name="tahun_akhir<?php echo $i;?>" type="text" value="<?php echo $tahun_akhir[$i];?>" onKeyPress="return NumberOnly(event)" size="7" maxlength="2"></td>
                  <td style="padding:0; text-align:center"><input name="multi<?php echo $i;?>" type="text" value="<?php echo $multi[$i];?>" size="7" maxlength="3" onKeyPress="return NumberPlus(event)"></td>
                </tr>
                <?php
		  }
		?>
              </table><input type="hidden" name="nums" id="nums" value="<?php echo $i;?>"></div>

<div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>		
          <input type="submit" name="save" value="    save    " <?php echo $dis;?>  onClick="return saveClick();">
          <input type="submit" name="delete" id="delete" value="   delete   " <?php echo $del;?>  onClick="return deleteClick();">
          <input type="submit" name="clear" value="    clear    " onClick="document.frmLEAVE.reset();">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br />
            <br />
            &nbsp;&nbsp;&nbsp;* = Require</span></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>
