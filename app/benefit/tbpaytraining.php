<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	/*$valuemenu="tbpaytraining.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));*/
	$hal="Payroll Training Incentive";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	/*if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/
		
	$lastnumber = 35;  //depand on number of field array
	$lastnumber2 = 10;  //depand on number of field array
	
	if ($_GET['action']=="changelist" || $_GET['action']=='changelist2' ){
		$grpmenuaccessa1=$_POST['grpmenulista'];
		$tanggal=$_POST['date'];
		$tgl=explode("/",$tanggal);
		$datefr=$tgl[0];
		$datetl=$tgl[1];
		if($_GET['action']=='changelist'){
		   $query="select * from `tbpaytraining` where `traininggrp`='$grpmenuaccessa1'";
		}else {
		   $query="select * from `tbpaytraining` where `traininggrp`='$grpmenuaccessa1' and 
		   		  `datefr`='$datefr' and `datetl`='$datetl'";
		}
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$grpmenuaccessa=$r['traininggrp'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$datefr=$r['datefr'];
			$datetl=$r['datetl'];
			$fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
			
		}
		
	}
	 if ($_GET['action']=='change' || $_POST['save']){
		$grpmenuaccessa1=$_POST['grpmenulista'];
		$grpmenuaccessa=$_POST['grpmenuaccessa'];		
		$tanggal=$_POST['date'];
		$datepicker=$_POST['datepicker'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$datepicker2=$_POST['datepicker2'];
		$fixamount=$_POST['fixamount'];
		
		if ($_POST["save"])save();
		
	}
	
	
	if ($_POST["clear"])clear();
	if ($_POST["delete"]){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}

	function save(){
		global $grpmenuaccessa;global $strdesc;global $desc;global $grpleveltrka;global $thr;global $thrarr;global $lastnumber;
		global $lastnumber2;global $datepicker;global $datefr;global $datetl;global $multi;global $fixthr;global $fixamount;
		global $msg;global $now;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $slip;global $fromyear;global $toyear;global $fix;global $tehnik;global $datepicker2;global $baseday;
		global $basemonth;global $empstsid; global $uri;
						
		$amnt="";
		$amnts=explode(",", $fixamount);
		for($i=0;$i<count($amnts);$i++){
			$amnt.=$amnts[$i];
		}
		$fixamount=encrypt($amnt);
			
		$sqlquery="SELECT * FROM `tbpaytraining` WHERE `traininggrp` ='$grpmenuaccessa' order by `datetl` desc";
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		if(!$r){
			/*if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}*/
			$authorized=1;
			if ($authorized==1){
				$sqlquery="insert into `tbpaytraining` (`traininggrp`, `datefr`, `datetl`, `fixamount`,
						  `updated`, `username`) values ('$grpmenuaccessa', '$datepicker', '$datepicker2',
						  '$fixamount', '$now', '$keico_username')";
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
			}
		}else if ($r){
			if(strtotime($datepicker) > strtotime($r['datetl'])){
				/*if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}*/
				$authorized=1;
				if ($authorized==1){
					$sqlquery="insert into `tbpaytraining` (`traininggrp`, `datefr`, `datetl`,`fixamount`, 
							  `updated`, `username`) values ('$grpmenuaccessa', '$datepicker','$datepicker2', 
							  '$fixamount', '$now', '$keico_username')";
					$aktif=0;
				}else{
					$msg="You don't have access to write data..";	
				}
			}else {
				/*if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}*/
				$authorized=1;
				if ($authorized==1){
					$sqlquery="update `tbpaytraining` set `traininggrp`='$grpmenuaccessa', `datefr`='$datepicker', 
							  `datetl`='$datepicker2', `fixamount`='$fixamount', `updated`='$now', `username`=
							  '$keico_username' where `traininggrp`='$grpmenuaccessa' and `datefr`='$datefr' and 
							  `datetl`='$datetl'";
					
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";	
				}
			}
			
		}
		//echo $sqlquery;	
		$fixamount=number_format(floatval($amnt), 0, ".", ",");
		$mysql=sql_query($sqlquery);
		if ($mysql ){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $grpmenuaccessa);
				}else{
					Log_User("Update", $hal, $grpmenuaccessa." | ".$datepicker);
				}
				$msg="Save process success..";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
		}
	}
	
	function delete(){
		global $grpmenuaccessa;global $datepicker;global $msg;global $hal;global $datepicker2;
		
		$sqlquery="DELETE FROM `tbpaytraining` WHERE `traininggrp`='$grpmenuaccessa' and `datefr`='$datepicker' 
				   and `datetl`='$datepicker2'";
    	$hasil=sql_query($sqlquery);
		
		if ($hasil){
			Log_User("Delete", $hal, $grpmenuaccessa." | ".$datepicker); clear(); $msg="Deleted Process success..";
		}else{
			$msg="Delete process fail..";
		}
	}
	
	function clear(){
		global $grpleveltrka;global $grpmenuaccessa;global $strdesc;global $desc;global $thr;global $datefr;global $datetl;		
		global $multi;global $msg;global $fixamount;global $fix;global $msg;global $lastnumber;global $lastnumber2;
		global $ttlchk;global $empstsid;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$grpleveltrka="";$strdesc="";$desc="";$fixamount="";
		$fix="u";$msg="";$empstsid="";
		
		for($i=1;$i<=$lastnumber;$i++){
			$ttlchk[$i]="u";
		}
		
		for($i=1;$i<=$lastnumber2;$i++){
			$fromyear[$i]="";
			$toyear[$i]="";
			$multi[$i]="";
		}
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
	if(empty($datepicker2)){$datepicker2=date("Y-m-d",mktime(0,0,0,date("m"),date("d"),date("Y") + 5));}
?>
<html>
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
	document.frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpaytraining.php&action=changelist';
	document.frmTEHNIK.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	
	if (group.replace(" ","")!="" ){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker','datepicker2');
		}else{
			return false;
		}
	}else{
		if (group.replace(" ","")==""){
			alert('TEHNIK group empty..');
			return false;
		}
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Training Incentive</div>
        <form method="POST" action="<?php echo $uri; ?>?menu=tbpaytraining.php" name="frmTEHNIK">
          <div style="border:1px solid #CCC; width:850px; overflow:auto">
            <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Training Incentive Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="113" height="27"><strong>Training Group</strong></td>
      <td width="723"><input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="25"/>        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong>Level existing</strong>&nbsp;&nbsp;&nbsp;
        <select name="grpmenulista" id="grpmenulista" onChange="frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpaytraining.php&action=changelist'; frmTEHNIK.submit();">
          <option value=""></option>
          <?php 
			  $sqlquery="SELECT DISTINCT(`traininggrp`) FROM `tbpaytraining`";
			  $Rquery=sql_query($sqlquery);
			  while($data=sql_fetch_array($Rquery)){ 
				  $ya=(strtolower($data['traininggrp']) == strtolower($grpmenuaccessa1))?"selected":"";
				  echo "<option value='".$data['traininggrp']."' $ya> ".$data['traininggrp']."</option>";
			  } 
		  ?>
        </select>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Date</strong><select name="date" id="date" onChange="frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpaytraining.php&action=changelist2'; frmTEHNIK.submit();">
        <option value=""></option>
        <?php 
		$query="select * from `tbpaytraining`  where `traininggrp`='$grpmenuaccessa1'";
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
      <td><strong>Date Valid</strong></td>
      <td>
      <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
      <input type="hidden" name="datefr" value="<?php echo $datefr;?>">&nbsp;&nbsp;&nbsp;<strong> To </strong>&nbsp;&nbsp; <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
      <input type="hidden" name="datetl" value="<?php echo $datetl;?>">
      </td>
    </tr>
    
   
    <tr>
              <td ><strong>Amount (Rp) </strong></td>
              <td width=80% valign="top">
              <input name='fixamount' type='text' maxlength='11' value="<?php echo $fixamount;?>" onKeyPress="return CurrencyValue(event);">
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
        <td height="30" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php //if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php //if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>		
          <input type="submit" name="save" value="    save    " <?php echo $dis;?>  onClick="return saveClick();" class="button_add">
          <input type="submit" name="delete" id="delete" value="   delete   " <?php echo $del;?>  onClick="return deleteClick();" class="button_delete">
          <input type="submit" name="clear" value="    clear    " onClick="document.frmTEHNIK.reset();" class="go">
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
