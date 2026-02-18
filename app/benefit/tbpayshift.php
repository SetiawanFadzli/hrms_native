<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();

	/*$valuemenu="tbpayshift.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));*/
	$hal="Payroll Tunjangan Shift";
	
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
	if ($_GET['action']=="changelist" || $_GET['action']=="changelist2" || $_GET['action']=="changelist3"){
		$grpmenuaccessa1=$_POST['grpmenulista'];
		$category=$_POST['category'];
		$tanggal=$_POST['date'];
		$tgl=explode("/",$tanggal);
		$datefr=$tgl[0];
		$datetl=$tgl[1];
		if($_GET['action']=='changelist'){
		   $query="select * from `tbpayshift` where `shiftpaygrp`='$grpmenuaccessa1'";
		}else if($_GET['action']=='changelist3'){
		   $query="select * from `tbpayshift` where `shiftpaygrp`='$grpmenuaccessa1' and 
		   		  `category='$category'";
		}else{
			$query="select * from `tbpayshift` where `shiftpaygrp`='$grpmenuaccessa1' and 
					`datefr`='$datefr' and `datetl`='$datetl' and `category`='$category'";
		}
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$grpmenuaccessa=$r['shiftpaygrp'];
			$datepicker=$r['datefr'];
			$datepicker2=$r['datetl'];
			$shift=$r['category'];
			$shift2=$r['category'];
			$datefr=$r['datefr'];
			$datetl=$r['datetl'];
			$fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
			
		}
		
	}
	 if ($_GET['action']=='change' || $_POST['save']){
		$grpmenuaccessa1=$_POST['grpmenulista'];
		$grpmenuaccessa=$_POST['grpmenuaccessa'];		
		$tanggal=$_POST['date'];
		$shift=$_POST['shift'];
		$shift2=$_POST['shift2'];
		$category=$_POST['category'];
		$datepicker=$_POST['datepicker'];
		$datefr=$_POST['datefr'];
		$datetl=$_POST['datetl'];
		$datepicker2=$_POST['datepicker2'];
		$fixamount=$_POST['fixamount'];
		
		if ($_POST["save"])save();
		
	}
	
	
	if ($_POST["clear"])clear();
	if ($_POST["delete"]){
		$grpmenuaccessa=$_POST['grpmenuaccessa'];	
		$shift=$_POST['shift'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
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
		global $slip;global $fromyear;global $toyear;global $fix;global $tehnik;global $datepicker2;global $grpmenuaccessa1;
		global $category;global $shift;global $shift2;global $baseday;global $basemonth;
		
			
		$amnt="";
		$amnts=explode(",", $fixamount);
		for($i=0;$i<count($amnts);$i++){
			$amnt.=$amnts[$i];
		}
		
		$authorized=1;
		$fixamount=encrypt($amnt);
		
			$sqlquery="SELECT * FROM `tbpayshift` WHERE `shiftpaygrp` ='$grpmenuaccessa' and 
					  `category`='$shift' order by `datetl` desc";
			$sqlquery_sql="SELECT * FROM `tbpayshift` WHERE `shiftpaygrp` ='$grpmenuaccessa' 
						  and `category`='$shift' order by `datetl` desc";
			//echo "sql ".$sqlquery;exit;
			
			$mysql=sql_query($sqlquery, $sqlquery_sql);
			$r=sql_fetch_array($mysql);
			if(!$r){
				/*if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}*/
				
				if ($authorized==1){
					$sqlquery="insert into `tbpayshift` (`shiftpaygrp`, `datefr`, `datetl`,`fixamount`,
							  `category`, `updated`, `username`) values ('$grpmenuaccessa', '$datepicker', 
							  '$datepicker2', '$fixamount','$shift', '$now', '$keico_username')";
					
					$aktif=0;
				}else{
					$msg="You don't have access to write data..";	
				}
			}else if ($r){
				if(strtotime($datepicker) >= strtotime($r['datetl'])){
					/*if ($fndmenu>0){
						if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}*/
				
					if ($authorized==1){
						$sqlquery="insert into `tbpayshift` (`shiftpaygrp`, `datefr`, `datetl`, `fixamount`,
								  `category`, `updated`, `username`) values ('$grpmenuaccessa', '$datepicker', 
								  '$datepicker2', '$fixamount', '$shift', '$now', '$keico_username')";
						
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
			
					if ($authorized==1){
						$sqlquery="update `tbpayshift` set `shiftpaygrp`='$grpmenuaccessa', `datefr`='$datepicker', 
								  `datetl`='$datepicker2', `fixamount`='$fixamount', `updated`='$now', `username`=
								  '$keico_username' ,`category`='$shift' where `shiftpaygrp`='$grpmenuaccessa1' 
								  and `datefr`='$datefr' and `datetl`='$datetl' and `category`='$shift2'";
						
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
		global $grpmenuaccessa;global $datepicker;global $msg;global $hal;global $datepicker2;global $shift;
		
		
		$sqlquery="DELETE FROM `tbpayshift` WHERE `shiftpaygrp`='$grpmenuaccessa' and `datefr`='$datepicker' and 
				  `datetl`='$datepicker2' and category='$shift'";
		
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
		global $ttlchk;
		
		echo "<script language='javascript'>function clearDocument(){document.execute.reset();}</script>";		
		
		$event_clear="clearDocument()";$grpmenuaccessa="";$grpleveltrka="";$strdesc="";$desc="";$fixamount="";
		$fix="u";$msg="";
		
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
	document.frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpayshift.php&action=changelist';
	document.frmTEHNIK.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	var shiftid=document.getElementById('shift').value;
	//|| shiftid.replace(" ","") !=""
	
	if (group.replace(" ","")!=""  ){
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Shift Allowance</div>
        <form method="POST" action="<?php echo $uri; ?>?menu=tbpayshift.php" name="frmTEHNIK">
          <div style="border:1px solid #CCC; width:850px; overflow:auto">
            <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Shift Allowance Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
    <td><strong>Level existing</strong>&nbsp;</td>
    <td  height="27"><select name="grpmenulista" id="grpmenulista" onChange="frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpayshift.php&action=changelist'; frmTEHNIK.submit();">
          <option value=""></option>
          <?php 
						$sqlquery="SELECT DISTINCT(`shiftpaygrp`) FROM `tbpayshift`";
						$Rquery=sql_query($sqlquery);
						while($data=sql_fetch_array($Rquery)){ 
							$ya=(strtolower($data['shiftpaygrp']) == strtolower($grpmenuaccessa1))?"selected":"";
							echo "<option value='".$data['shiftpaygrp']."' $ya> ".$data['shiftpaygrp']."</option>";
						} 
					?>
        </select>&nbsp;&nbsp;&nbsp;<strong>Shift</strong>&nbsp;<select name="category" id="category" onChange="frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpayshift.php&action=changelist3'; frmTEHNIK.submit();">
        <option value=""></option>
        <?php 
		$query="select distinct(`category`) from `tbpayshift` where `shiftpaygrp`='$grpmenuaccessa1'";
		$mysql=sql_query($query);
		while($ada=sql_fetch_array($mysql)){
			$ya=($ada['category']==$category)?"selected":"";
			echo "<option value=\"$ada[category]\" $ya>$ada[category]</option>";
		}
		?>
        </select>
        &nbsp;&nbsp;&nbsp;&nbsp;<strong>Date</strong><select name="date" id="date" onChange="frmTEHNIK.action='<?php echo $uri; ?>?menu=tbpayshift.php&action=changelist2'; frmTEHNIK.submit();">
        <option value=""></option>
        <?php 
		$query="select * from `tbpayshift` where `shiftpaygrp`='$grpmenuaccessa1' and `category`='$category'";
		$mysql=sql_query($query);
		while($sql=sql_fetch_array($mysql)){
			$date=$sql['datefr']."/".$sql['datetl'];
			$ya=($date==$tanggal)?"selected":"";
			echo "<option value=\"$date\" $ya>$date</option>";
		}
		?>
        </select></td>
    </tr>
    <tr>
      <td width="136" height="27"><strong>Allowance Group</strong></td>
      <td width="700"><input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="25"/> <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>        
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
    <td height="27"><strong>Shift</strong></td>
    <td><select name="shift" id="shift">
    <option value=""></option>
    <?php 
	$myquery="select distinct(`shiftworkname`) from `tbtshifta` ";
	$execute=sql_query($myquery);
	while($sql=sql_fetch_array($execute)){
		$ya=($sql['shiftworkname']==$shift)?"selected":"";
		echo "<option value=\"$sql[shiftworkname]\" $ya>$sql[shiftworkname]</option>";
	}
	?>
    </select><input type="hidden" name="shift2" id="shift2" value="<?php echo $shift2;?>"> 
    </td>
    </tr>
   
    <tr>
              <td><strong>Amount (Rp) </strong></td>
              <td width=700 valign="top">
              <input name='fixamount' type='text' maxlength='11' value="<?php echo $fixamount;?>" onKeyPress="return CurrencyValue(event);"><span style="color:#F00000">&nbsp;&nbsp;&nbsp;Per Day</span>
              </td>
            </tr>
	    
  <!--  <tr>
      <td colspan="2" style="padding:0"><table width="100%">
        <tr>
          <td width="37%" valign="top" style="padding:0;"><table width=100% border=0>
            
            <tr>
              <td valign="top" style="padding:0; padding-left:5px"><strong>Level Transaction</strong></td>
              <td valign="top"><select name='grpleveltrka' id='grpleveltrka' onChange="frmTEHNIK.action='tbpayshift.php?action=change'; frmTEHNIK.submit();">
                <option value=""></option>
                <?php
			  		$sqlquery="SELECT `leveltrk` FROM `tbpayleveltrka`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						if ($data['leveltrk'] == $grpleveltrka) { $ya="selected";}else{$ya="";}
			  ?>
                <option value="<?php echo $data[0];?>" <?php echo $ya;?>><?php echo $data[0];?></option>
                <?php } ?>
              </select></td>
            </tr>
            
          </table></td>
          <td width="63%" valign="top" style="padding:0;"></td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td colspan="2">
      <table width="600" align="left">
      <tr>
        <td width="46%" class="style5">
        <table width="90%" border="1">
        <tr>
          <td align="left" valign="top" class="style5">
          <table width="250" border="1" cellpadding="2" cellspacing="0">
          <tr bgcolor='#DBDBFD'>
           
            <td width="146" style="padding:0; text-align:center">Salary Component</td>
            <td width="100" style="padding:0; text-align:center">Shift Allw</td>
          </tr>
         <?php
	    $myquery="select * from   `tbpayleveltrka` where `leveltrk`='$grpleveltrka'";
		$execute=sql_query($myquery);
		
		while($sql=sql_fetch_array($execute)){
			for ($t=1;$t<=35;$t++){
				$arrStatement[$t]=$sql['stmnt'.$t];
				if(substr($sql['parr'],$t,1)=="+"){
					$arrDesc[$t]=$sql['desc'.$t];
				}
			}
		}
	//var_dump($arrStatement);
	
	for ($i=1;$i<=count($arrStatement);$i++){
		if(!empty($arrDesc[$i])){
			echo "<tr>";
			echo "<td height=\"25\" align=\"center\"><input type=\"text\" name=\"desc".$i."\" value='$arrDesc[$i]' size='40%' readonly></td>";
			echo "<td align=\"center\"><input type='checkbox' ".$ttlchk[$i]." name=\"chk".$i."\" ></td>";
			echo "</tr>";
		}
		
	}
?>
          </table>
          </td>
        </tr>
        </table>
        </td>
          <td width="54%" valign="top" align="left" class="style5"><table width="60%" border="1">
            <tr>
              <td align="left" valign="top" class="style5"><table width="295" border="1" cellpadding="2" cellspacing="0">
                <tr bgcolor='#DBDBFD'>
                  <td width="34" height="25" style="padding:0; text-align:center">No</td>
                  <td width="78" style="padding:0; text-align:center">Year From</td>
                  <td width="79" style="padding:0; text-align:center">Year Until</td>
                  <td width="78" style="padding:0; text-align:center">Multiply</td>
                </tr>
                <?php
           for ($i=1;$i<=$lastnumber2;$i++){
        ?>
                <tr>
                  <td height="30"><?php echo $i;?></td>
                  <td style="padding:0; text-align:center"><input name="fromyear<?php echo $i;?>" id="fromyear<?php echo $i;?>" type="text" value="<?php echo $fromyear[$i];?>" onKeyPress="return NumberOnly(event)" size="7" maxlength="2"></td>
                  <td style="padding:0; text-align:center"><input name="toyear<?php echo $i;?>" type="text" value="<?php echo $toyear[$i];?>" onKeyPress="return NumberOnly(event)" size="7" maxlength="2"></td>
                  <td style="padding:0; text-align:center"><input name="multi<?php echo $i;?>" type="text" value="<?php echo $multi[$i];?>" size="7" maxlength="3" ></td>
                </tr>
                <?php
		  }
		?>
              </table></td>
            </tr>
          </table></td>
        </tr>
      </table></td>
    </tr>!-->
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
