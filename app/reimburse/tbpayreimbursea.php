<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbpaylistreimbursea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Reimburse";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$empid = $_POST['empid'];
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
					
	if($_POST["save"] || strtolower($_GET["action"])=="selected"){
	  	$name = $_POST['name'];
	  	$datepicker = $_POST['datepicker'];
	  	$ttl_amount = $_POST['ttl_amount'];
	  	$strdesc = $_POST['strdesc'];
	  	$stmnt = $_POST['stmnt'];
	  	$process=(empty($_POST['processed']))?"u":$_POST['processed'];
	  	//$acc=($_POST['approved']=="on")?"c":"u";
	  	$accname=$_POST['acc'];	
  
  		for($i=1;$i<=10;$i++){
			$desc[$i]=$_POST['desc'.$i];
			$count_day[$i]=$_POST['count_day'.$i];
			$amount[$i]=$_POST['amount'.$i];
  		}
		
		if($_POST["save"]) save();
	}else{
  		$no = getMyCookies("noletterpay");	
		if(!empty($no)){
			$query="select * from `tbpayreimbursea` where `no`='$no'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r){
				$empid=$r['empid'];
				$datepicker=$r['date_treat'];
				$stmnt=$r['stmnt'];
				$strdesc=$r['strdesc'];
				$process=$r['processed'];
				$acc=$r['approved'];
				$ttl_amount=$r['ttl_amount'];
				for($i=1;$i<=10;$i++){
					$desc[$i]=$r['desc'.$i];
					if (trim($desc[$i])!=""){
						$count_day[$i]=$r['count_day'.$i];
						$amount[$i]=$r['amount'.$i];
					}
				}
			}
		}
	}
	
	if(getMyCookies("noletterpay") != "")
		$no=getMyCookies("noletterpay");
	else
		$no=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
	function save() {
  		global $msg;global $empid;global $datepicker;global $stmnt;global $strdesc;global $ttl_amount;global $process;
  		global $acc;global $desc;global $amount;global $count_day;global $keico_username;global $now;global $fndmenu;
  		global $arrmenuupd;global $arrmenuwrt;global $hal;global $cek; global $username; global $APPROVED; global $no;
		
		$process="c";
		if($acc=="c") $accname=getMyCookies("keico_username"); else $accname="";
		$microdate=microtime();
  
  		if(getMyCookies("noletterpay")!=""){
    		if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){
				if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}
				
				$query="update `tbpayreimbursea` set `empid`='$empid', `date_treat`='$datepicker', `stmnt`='$stmnt', 
						`strdesc`='$strdesc', `username`='$keico_username', `updated`='$now', `ttl_amount`='$ttl_amount'";
						
				for($i=1;$i<=10;$i++){
				  	if(str_replace(" ","",$desc[$i])!=""){
						$query.=", `desc".$i."`='".$desc[$i]."', `count_day".$i."`='".intval($count_day[$i])."'";
						$query.=", `amount".$i."`='".floatval($amount[$i])."'";
				  	}
				}
					
				$query.="{$UPD} where `no`='$no'";
			}else{
				$msg="You don't have access to update data..";	
			}
  		}else{
    		if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
	
			if ($authorized==1){	
				if($APPROVED == 1){
					$INS1=", `approved`, `acc`, `date_acc`";	
					$INS2=", 'c', '$username', '$now'";	
				}
				
				$query="insert into `tbpayreimbursea` (`no`, `empid`, `date_treat`, `ttl_amount`, `stmnt`, `strdesc`, ";
				$query.="`processed`, `username`, `updated`";
				
				for($i=1;$i<=10;$i++){
					if(str_replace(" ","",$desc[$i])!=""){
						$query.=", `desc".$i."`, `count_day".$i."`, `amount".$i."`";
					}
				}
				$query.="{$INS1}) values ('$no', '$empid', '$datepicker', '$ttl_amount', '$stmnt', '$strdesc', '', ";				
				$query.="'$keico_username', '$now'";
				
				for($i=1;$i<=10;$i++){
					if(trim($desc[$i])!=""){
						$query.=", '".$desc[$i]."', '".intval($count_day[$i])."', '".floatval($amount[$i])."'";
					}
				}
				
				$query.="{$INS2})";
			}else{
				$msg="You don't have access to write data..";	
			}
  		}
		//echo $query;exit;
		//convert_query($query);exit;
  		$hasil=sql_query($query);  
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $no);
				}else{
					Log_User("Update", $hal, "$no => $empid, $datepicker, $ttl_amount, $stmnt, $strdesc, $process, $acc");
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='{$uri}?menu=tbpaylistreimbursea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	} 
	
	//cek apakah bisa approved atau ngga
	$SQL="select * from `tbsecusernamea` inner join `tbseccompaccessa` on `tbsecusernamea`.`grpcompaccessa` ";
	$SQL.="=  `tbseccompaccessa`.`grpcompaccessa` where `tbsecusernamea`.`username` = '$keico_username'";
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$useraccess=$r['grpcompaccessa'];
	
	//cek apakah bisa approved atau ngga
	$SQL="select * from `tbsecusernamea` inner join `tbseccompaccessa` on `tbsecusernamea`.`grpcompaccessa` ";
	$SQL.="= `tbseccompaccessa`.`grpcompaccessa` where `tbsecusernamea`.`username` = '$keico_username'";
	
	$company=array();
	$n=0;
	$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='company'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$company[$n]=$r['sectionname'];
	}
		
	$division=array();
	$n=0;
	$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='division'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$division[$n]=$r['sectionname'];
	}
			
	$dept=array();
	$n=0;
	$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='dept'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$dept[$n]=$r['sectionname'];
	}
		
	$title=array();
	$n=0;
	$query=$SQL." and `tbseccompaccessa`.`sectionstatus`='title'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		$title[$n]=$r['sectionname'];
	}

  	$query="select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'";
  	$mysql=sql_query($query);
  	$r=sql_fetch_array($mysql);
  	if ($r){
		$mycomp=explode (",",$r['companyid']);
		$mydiv=explode (",",$r['divisionid']);
		$mydept=explode (",",$r['deptid']);
		$mytitle=explode (",",$r['titleid']);
		$mypos=explode (",",$r['positionid']);
  	}  
  
  	$fndcompany=intval(array_search($mycomp[1],$company));
	if($fndcompany==0 || empty($fndcompany)){
		$approved='0';
	}else{
		if(strtolower($mypos[1])=="director"){
			$approved='1';
		}else{
			$fnddivision=array_search($mydiv[1],$division);
			if($fnddivision==0 || empty($fnddivision)){
				$approved='0';
			}else{
				if(strtolower($mypos[1])=="head division"){
					$approved='1';
				}else{
					$fnddept=array_search($mydept[1],$dept);
					if($fnddept==0 || empty($fnddept)){
						$approved='0';
					}else{
						if(strtolower($mypos[1])=="head department"){
							$approved='1';
						}else{
							$fndtitle=array_search($mytitle[1],$title);
							if($fndtitle==0 || empty($fndtitle)){ $approved='0'; }else{ $approved='1';} // Find Title
						} // End MyPos = Head Department
					} // Find Department
				} // End MyPos = Head Division
			} // Find Division
		} // End MyPos = Director
	} // Find Company
	
	if($approved==1 || strtolower($keico_username)=="admin" || strtolower($useraccess)=="admin") $disabled=""; else $disabled='disabled="disabled"';
		
  	if(empty($datepicker)) $datepicker=date("Y-m-d");
?>
<html>
<head>
<title>Reimburse - Request Claim</title>
<?php echo $grabber; ?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else if(parseInt(varEvent)==2){
			IDBG.style.background="#C4FFC4";
		}else if (parseInt(varEvent)==3){
			IDBG.style.background="#FFFFE1";
		}else if (parseInt(varEvent)==4){
			IDBG.style.background="#F0FBFF";
		}else if (parseInt(varEvent)==5){
			IDBG.style.background="#F7F0FF";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location=varLink	
	}
	
	function tanyadel(){
	  	var empid=document.getElementById("empid").value.replace(" ","");
	  
	  	if (empid!=""){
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
	  	var empid=document.getElementById("empid").value.replace(" ","");
	  
	  	if (empid!=""){
			if(confirm("Do yo want to save data ?")){
		  		return cekDate("datepicker");
			}else{
		  		return false;
			}
	  	}else{			
			return false;
	  	}
	}
	
	function autoSUM(){
	  	var desc=new Array();
	  	amount=new Array();
	  	ttl_amount=0;
	  
	  	for (i=1;i<=10;i++){
			desc[i]=document.getElementById("desc"+i).value;
			amount[i]=parseInt(document.getElementById("amount"+i).value);
			if (isNaN(amount[i])){amount[i]=0;}
			desc[i]=trimString(desc[i]);
	 	 }
	  
	  	for (i=1;i<=10;i++){	
			if (desc[i]!=""){
				ttl_amount=ttl_amount + amount[i];
			}
	  	}
	  
	  	document.getElementById("ttl_amount").value=ttl_amount;
	}
	
	function keynumbers(e){
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ if (unicode<48||unicode>57) return false }
	}
	
	function trimString(Char){
		return Char.replace(/^([\s]+)|([\s]+)$/gm, "");
	}
	
	function validProcess(){
		document.getElementById("cek").value="1";
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>
<body onLoad="<?php echo $load;?>" id="content">
<p class="title_top_content">Reimbursement Request</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbpayreimbursea.php" name="frmPayroll">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Sorting Method</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
        <?php
			if($BROWS == 1){
		?>
			<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
			<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
		<?php
			}else{
		?>
			<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
		<?php
			}
		?>
		<span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td><input type="text" name="name" value="<?php echo $name; ?>" readonly size="34" style="background:#FFF" /></td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
      </tr>
      <tr style="display:none;">
        <td height="27"><strong>Approved</strong></td>
        <td>
		<?php
			$ya=(strtolower($acc)=="c")?"checked":"";
		?>
        <input type="checkbox" name="approved" id="approved" <?php echo $disabled." ".$ya;?> onClick="validProcess()" ></td>
      </tr>
      <tr>
        <td height="27"><strong>Has Been Process</strong></td>
        <td>
		<?php
			$ya=(strtolower($process)=="c")?"checked":"";
		?>
        <input type="checkbox" name="processed2" id="processed2" <?php echo $ya;?> disabled>
        <input type="hidden" name="processed" id="processed" value="<?php echo strtolower($process);?>">
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Component</strong></td>
        <td>
        <select name="stmnt" id="stmnt">
        <option value=""></option>
        <?php
			$stmnts=array(1 => "Hospital", "Medical", "Transport", "Other");
			for ($i=1;$i<=4;$i++){
				if(strtolower($stmnt)==strtolower($stmnts[$i])){$ya="selected";}else{$ya="";}
		?>
        <option value="<?php echo strtolower($stmnts[$i]);?>" <?php echo $ya;?>> <?php echo $stmnts[$i];?></option>
         <?php
		 	}
		 ?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:5px">
        <textarea name="strdesc" cols="25" rows="3" id="strdesc"><?php echo $strdesc;?></textarea>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Claim Details </strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td height="27"><table width="400" border="1">
          <tr>
            <td width="400" align="left" valign="top" style="padding:0"><table width="393" border="1" cellpadding="2" cellspacing="0">
              <tr style="background:url(images/field.png);">
                <td width="153" height="25" align="center"><strong>Component Detail</strong></td>
                <td width="84" align="center"><strong>Days Count</strong></td>
                <td width="133" align="center"><strong>Amount</strong></td>
              </tr>
              <?php
          $sqlquery="SELECT * FROM `tbpayleveltrka` WHERE leveltrk ='$grpleveltrka'";
          $Rquery=sql_query($sqlquery);
		  $data=sql_fetch_array($Rquery);
		  if ($Rquery){
			  for($i=1;$i<=$lastnumber;$i++){ if (!empty($data["desc".$i])){$desc2[]=$data["desc".$i];}}  
		  }
		  for ($i=1;$i<=10;$i++){
        ?>
              <tr>
                <td height="30">&nbsp;&nbsp;
                  <input name="desc<?php echo $i;?>" id="desc<?php echo $i;?>" type="text" value="<?php echo $desc[$i];?>" size="18" maxlength="30" onKeyDown="autoSUM();" onKeyUp="autoSUM();" onKeyPress="return NotCharSpecial(event)"></td>
                <td>&nbsp;&nbsp;
                  <input name="count_day<?php echo $i;?>" type="text" value="<?php echo $count_day[$i];?>" size="7" maxlength="2" onKeyPress="return NumberOnly(event)"></td>
                <td>&nbsp;&nbsp;
                  <input name="amount<?php echo $i;?>" id="amount<?php echo $i;?>" type="text" value="<?php echo $amount[$i];?>" size="15" maxlength="11"  onKeyPress="return NumberOnly(event)" onKeyDown="autoSUM();" onKeyUp="autoSUM();"></td>
              </tr>
              <?php
		  }
		?>
              <tr>
                <td height="25" colspan="2" bgcolor="#EFEFEF">&nbsp;&nbsp;<strong>Grand Total</strong></td>
                <td width="133">&nbsp;&nbsp;
                  <input name="ttl_amount" id="ttl_amount" type="text" value="<?php echo $ttl_amount;?>" size="15" maxlength="11"  onKeyPress="return NumberOnly(event)"></td>
              </tr>
            </table></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong></strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php
			$query="SELECT `approved`, `approved2` FROM `tbpayreimbursea` WHERE `no`='$noletter'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r["approved"] == "c" && $r["approved2"] == "c"){
			} else {
		?>
		<input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
		<?php 
			}
		?>
        <input type="submit" name="reload" value="Reload" class="button_other">
        <input type="button" name="cancel" value="Cancel" class="button_delete" onClick="window.location='<?php echo $uri; ?>?menu=tbpaylistreimbursea.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br /><br />
        &nbsp;&nbsp;&nbsp;* = Required
        </span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>