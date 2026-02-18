<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	$valuemenu="tbpaymasakerja.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Year Of Service Allowance";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
		
	
	$lastnumber2 = 10;  //depand on number of field array
	
	if ($_GET['action']=="changelist" || $_GET['action']=="changelist1" || isset($_GET['id'])){
		if(isset($_GET['id'])){
			$grpmenuaccessa1=$_GET['id'];
			
		}else{
			$grpmenuaccessa1=$_POST['grpmenulista'];
		}	
		$tanggal=$_POST['date'];
		$tgl=explode("/",$tanggal);
		$datefr=$tgl[0];
		$datetl=$tgl[1];
		if(($_GET['action']=='changelist') || (isset($_GET['id']))){
		   $query="select * from `tbpaymasakerja` where `tenuregrp`='$grpmenuaccessa1'";
		}else {
		  $query="select * from `tbpaymasakerja` where `tenuregrp`='$grpmenuaccessa1' and datefr='$datefr' and `datetl`='$datetl'";
		}
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$grpmenuaccessa=$r['tenuregrp'];
			$strdesc=$r['descr'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$amount=number_format(floatval(decrypt($r['amount'])), 0, ".", ",");
			
		}
		
	}else{
		$grpmenuaccessa=$_POST['grpmenuaccessa'];
		$grpmenuaccessa1=$_POST['grpmenulista'];
		$tanggal=$_POST['date'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$strdesc=$_POST['strdesc'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$amount=number_format(floatval(str_replace(",", "", $_POST['amount'])));
	}
	
	if ($_POST["save"])save();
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
		global $slip;global $datepicker2;global $amount;global $grpmenuaccessa1;global $tanggal;
			
		$amount=encrypt(str_replace(",", "", $amount));
		$sqlquery="SELECT * FROM `tbpaymasakerja` WHERE tenuregrp ='$grpmenuaccessa'";
		
		$mysql=sql_query($sqlquery);
		$r=sql_fetch_array($mysql);
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$sqlquery="insert into `tbpaymasakerja` (`tenuregrp`, `datefr`, `datetl`, `amount`, `descr`, ";
				$sqlquery.="`updated`,`username`) values ('$grpmenuaccessa','$datepicker','$datepicker2','$amount',
				'$strdesc',";				
				$sqlquery.="'$now', '$keico_username')";	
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
					$sqlquery="insert into `tbpaymasakerja` (`tenuregrp`, `datefr`, `datetl`, `amount`, `descr`, 
								`updated`,`username`) values ('$grpmenuaccessa','$datepicker','$datepicker2','$amount',  
								'$strdesc', '$now', '$keico_username')";	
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
					$sqlquery="update `tbpaymasakerja` set `tenuregrp`='$grpmenuaccessa', `datefr`='$datepicker',
								`datetl`='$datepicker2', `amount`='$amount', `updated`='$now', `username`='$keico_username' 
								where `tenuregrp`='$grpmenuaccessa' and `datefr`='$datepicker' and `datetl`='$datepicker2'";
					
					$aktif=1;
				}else{
					$msg="You don't have access to update data..";	
				}
				
			}
			
		}
		
		$amount=decrypt($amount);
		$fixamount=number_format(floatval($amount), 0, ".", ",");
       // echo $sqlquery;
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
		global $grpmenuaccessa;global $datepicker;global $msg;global $hal;global $datefr;global $datetl;
		
		$sqlquery="DELETE FROM `tbpaymasakerja` WHERE `tenuregrp`='$grpmenuaccessa' and datefr='$datefr' and datetl='$datetl' LIMIT 1";
    	$hasil=sql_query($sqlquery);
		
		if ($hasil ){
			Log_User("Delete", $hal, $grpmenuaccessa); clear(); $msg="Deleted Process success..";
		}else{
			$msg="Delete process fail..";
		}
	}
	
	function clear(){
		global $grpleveltrka;global $grpmenuaccessa;global $strdesc;global $desc;global $thr;global $datefr;global $datetl;		
		global $multi;global $msg;global $fixamount;global $fixthr;global $msg;global $lastnumber;global $lastnumber2;
		global $amount;global $datepicker;global $datepicker2;global $grpmenuaccessa1;global $tanggal;
		global $datefr;global $datetl;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$amount="";$strdesc="";
		
		for($i=1;$i<=$lastnumber2;$i++){
			$datefr[$i]="";
			$datetl[$i]="";
			$multi[$i]="";
		}
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
	if(empty($datepicker2)){$datepicker2=date("Y-m-d",mktime(0,0,0,date("m"),date("d"),date("Y") + 5));}
?>
<html>
<?php echo $grabber;?><script language="javascript">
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
		if(!M || !M2){alert('Date not valid..'); return false;}
	}
	
function URLSubmit(){
	document.frmTHR.action='settings.php?menu=tbpaymasakerja.php&action=changelist';
	document.frmTHR.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	if (group.replace(" ","")!="" && group2.replace(" ","")!=""){
		if(confirm("Do yo want to save data ?")){
			return cekDate('datepicker','datepicker2');
		}else{
			return false;
		}
	}else{
		if (group.replace(" ","")==""){
			alert('Tenure group empty..');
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
<p class="title_top_content">Service Allowance Table</p>
        <form method="POST" action="settings.php?menu=tbpaymasakerja.php" name="frmTHR">
          <div style="border:1px solid #CCC; width:850px; overflow:auto">
            <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC;"><strong>Service Allowance Table Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="133" height="27"><strong>Years Of Service Group</strong></td>
      <td width="733"><input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp; <strong>Existing Group</strong>&nbsp;&nbsp;&nbsp;
        <select name="grpmenulista" id="grpmenulista" onChange="frmTHR.action='settings.php?menu=tbpaymasakerja.php&action=changelist'; frmTHR.submit();">
          <option value=""></option>
          <?php 
						$sqlquery="SELECT DISTINCT `tenuregrp` FROM `tbpaymasakerja`";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$ya=(strtolower($data['tenuregrp']) == strtolower($grpmenuaccessa1))?"selected":"";
							echo "<option value='".$data['tenuregrp']."' $ya> ".$data['tenuregrp']."</option>";
						} 
					?>
        </select>&nbsp;&nbsp;<strong> Date</strong>&nbsp;&nbsp;<select name="date" id="date" onChange="frmTHR.action='settings.php?menu=tbpaymasakerja.php&action=changelist2'; frmTHR.submit();">
        <option value=""></option>
        <?php 
		$query="select * from `tbpaymasakerja`  where `tenuregrp`='$grpmenuaccessa1'";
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
      <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
      <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea></td>
    </tr>
    <tr>
      <td><strong>Valid Date</strong></td>
      <td>
      <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"><input type="hidden" name="datefr" id="datefr" value="<?php echo $datefr;?>"><input type="hidden" name="datetl" id="datetl" value="<?php echo $datetl;?>">
      </td>
    </tr>
    <tr>
    <td><strong>Amount (Rp) </strong></td>
    <td><input type="text" name="amount" id="amount" value="<?php echo $amount;?>" onKeyPress="return NumberOnly(event)">
    </tr>
    <tr>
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
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC;"><strong></strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>		
          <input type="submit" name="save" value="    save    " <?php echo $dis;?>  onClick="return saveClick();" class="button_add">
          <input type="submit" name="delete" id="delete" value="   delete   " <?php echo $del;?>  onClick="return deleteClick();" class="button_delete">
          <input type="submit" name="clear" value="    clear    " onClick="document.frmTHR.reset();" class="button_other">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br />
            <br />
            &nbsp;&nbsp;&nbsp;* = Required</span></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>
