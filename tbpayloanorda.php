<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbpaylistloanorda.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan Order";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbpaylistloanorda.php"); exit;}
	
	$empid=$_POST['empid'];

	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	function HakAccess($id){  
		global $noactive; 
		global $keico_username;
	
		$query="select * from `hr_sec`.`tbsecusernamea` where `username`='".getMyCookies("keico_username")."'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$secure=$r["grpcompaccessa"];
		if(strtolower($secure) == "admin" || strtolower($keico_username)=="admin"){
			$noactive=1;
		}else{
			$query="select * from `hr_emp`.`tbempinfa` where `empid`='$id'";
			$mysql=@mysql_query($query);
			$r=@mysql_fetch_array($mysql);
			$mycomp=@explode(",", $r['companyid']);
			$mydiv=@explode(",", $r['divisionid']);
			$mytitle=@explode(",", $r['titleid']);
			$mydept=@explode(",", $r['deptid']);
			$positions=@explode(",", $r['positionid']);
			$position=$positions[1];
			
			$SQL="select * from `hr_sec`.`tbsecusernamea` inner join `hr_sec`.`tbseccompaccessa` on ";
			$SQL.="`hr_sec`.`tbsecusernamea`.`grpcompaccessa` = `hr_sec`.`tbseccompaccessa`.`grpcompaccessa` where ";
			$SQL.="`hr_sec`.`tbsecusernamea`.`username` = '$keico_username'";
			
			$company=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='company'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$company[$n]=$r['sectionname'];
			}
				
			$division=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='division'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$division[$n]=$r['sectionname'];
			}
					
			$dept=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='dept'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$dept[$n]=$r['sectionname'];
			}
				
			$title=array();
			$n=0;
			$query=$SQL." and `hr_sec`.`tbseccompaccessa`.`sectionstatus`='title'";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$n++;
				$title[$n]=$r['sectionname'];
			}
			
			$fndcompany=intval(array_search($mycomp[1],$company));
			if($fndcompany==0 || empty($fndcompany)){
				$noactive=0;
			}else{
				if(strtolower($position)=="director"){
					$noactive=1;
				}else{
					$fnddivision=array_search($mydiv[1],$division);			
					if($fnddivision==0 || empty($fnddivision)){
						$noactive=0;
					}else{
						if (strtolower($position)=="head division"){
							$noactive=1;
						}else{
							$fnddept=array_search($mydept[1],$dept);
							if($fnddept==0 || empty($fnddept)){
								$noactive=0;
							}else{
								if (strtolower($position)=="head department" || strtolower($position)=="manager" || strtolower($position)=="project manager" || strtolower($position)=="commissioning site leader" || strtolower($position)=="superintendent" || strtolower($position)=="supervisor"){
									$noactive=1;
								}else{
									$fndtitle=array_search($mytitle[1],$title);
									if($fndtitle==0 || empty($fndtitle)){
										$noactive=0;
									}else{
										$noactive=1;
									} // end if fndtitle
								}
							} // end if fnddept
						}
					} // end if fnddivision
				}
			} // end if fndcompany
		}		
	}	

	if($_POST['save'] || strtolower($_GET["action"]) == "selected"){		
		HakAccess($empid);
		
		$letternum=$_POST['letternum'];
		
		if($noactive==1){
			$approved=($_POST['approved'] == 'on')?"c":"u";
		}else{
			$approved=$_POST['approved'];
		}
		
		$descr=$_POST['descr'];
		$loantype=$_POST['loantype'];
		
		$totalloan=$_POST['totalloan'];
		$interest=floatval($_POST['interest']);
		$installment=intval($_POST['installment']);
	
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$datepicker3=$_POST['datepicker3'];
		$interest_type=$_POST['interest_type'];
		
		if($_POST['save']) save();
	}else{
		$letternum=getMyCookies("letternumpay");
		$sqlquery="SELECT * FROM `hr_pay`.`tbpayloanorda` WHERE `letternum`='$letternum'";
		$Rquery=@mysql_query($sqlquery);
		$data=@mysql_fetch_array($Rquery);
		$empid=$data['empid'];	
		$approved=$data['approved'];
		$descr=$data['descr'];
		$loantype=$data['loantype'];
		
		if(empty($r['totalloan'])){
	    	$totalloan=number_format(floatval(decrypt($data['totalloan'])), 0, '.', ',');
		}else{
			$totalloan=0;
		}
			
		$interest=$data['interest'];
		$installment=$data['installment'];
	
		$datepicker=$data['dtloandate'];	
		$datepicker2=$data['dtmoneyrcv'];
		$datepicker3=$data['dtstartpay'];	
		$interest_type=$data['interest_type'];
		
		HakAccess($empid);
	}            
	
	if ($letternum==''){$letternum=date("YmdHis");};
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $empid;global $name;global $letternum;global $approved;global $descr;
		global $loantype;global $totalloan;global $interest;global $installment;global $datepicker;
		global $datepicker2;global $datepicker3;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $keico_username;global $now;global $query;global $num;global $nullenc1;global $interest_type;
		
		if($installment < 1) $installment=1; else if ($installment > 60) $installment=60;
		
		$totalloans=explode(",",$totalloan);
		$ttlloan="";
		for($i=0;$i<count($totalloans);$i++){
			$ttlloan.=$totalloans[$i];
		}
		$totalloan=encrypt($ttlloan);
		$totalloans=number_format(floatval($ttlloan), 0, ".", ",");
		
		$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid`='$empid'";    
		$Rquery=@mysql_query($sqlquery);
		$r=@mysql_fetch_array($Rquery);
		  
		if ($r){
			$mycomp=explode (",", $r['companyid']);
			$mydiv=explode (",", $r['divisionid']);
			$mydept=explode (",", $r['deptid']);
			$mytitle=explode (",", $r['titleid']);
			$position=explode (",", $r['positionid']);
		}
		
		$null=round(($ttlloan * $interest) / 100);
		$otal=$ttlloan + $null; 
		$nullenc1=encrypt($otal);
		$nullenc=encrypt(0);
		
		if (getMyCookies("letternumpay")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$keyid=getMyCookies("letternumpay");
				if(strtolower($keyid) != strtolower($letternum)) {
					cekID($letternum);
					if($num > 0) {
						echo "<script language='javascript'>alert('Letter Number has used by another loan in list..');</script>";
						$msg="Save process fail.. Letter Number has used by another loan in list..";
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
		} else {
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				cekID($letternum);
				if($num > 0) {
					echo "<script language='javascript'>alert('Letter Number has used by another loan in list..');</script>";
					$msg="Save process fail.. Letter Number has used by another loan in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			} 
		}
	
		$totalloan=$totalloans;
		$hasil=@mysql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $letternum);
				}else{
					Log_User("Update", $hal, getMyCookies("letternumpay")." => ".$letternum);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='tbpaylistloanorda.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	function insertROW(){
		global $msg;global $empid;global $name;global $letternum;global $approved;global $descr;
		global $loantype;global $totalloan;global $interest;global $installment;global $datepicker;
		global $datepicker2;global $datepicker3;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
		global $keico_username;global $now;global $query;global $num;global $nullenc1;global $interest_type;
		
		$query="INSERT INTO `hr_pay`.`tbpayloanorda` (`empid`, `letternum`, `descr`, `loantype`, `loanaftertax`";
		$query.=", `loanpaid`, `approved`, `dtloandate`, `dtmoneyrcv`, `dtstartpay`, `totalloan`, `interest`, ";
		$query.="`installment`, `username`, `updated`,`interest_type`) VALUES ('$empid', '$letternum', '$descr', '$loantype', ";
		$query.="'$nullenc1', '$nullenc', '$approved', '$datepicker', '$datepicker2', '$datepicker3', '$totalloan' ";
		$query.=",'$interest', '$installment', '$keico_username', '$now','$interest_type')";
	}
	
	function deleteROW($id){
		$query="delete from `hr_pay`.`tbpayloanorda` where `letternum` = '$id'";
		@mysql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `hr_pay`.`tbpayloanorda` where `letternum` = '$id'";
		$mysql=@mysql_query($Rquery);
		$num=@mysql_num_rows($mysql);
	}
	
  	if(empty($datepicker)){$datepicker=date("Y-m-d");}
  	if(empty($datepicker2)){$datepicker2=$datepicker;}
  	if(empty($datepicker3)){$datepicker3=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 7, date("Y")));}
?>
<html>
<head>
<title>Benefit -> Loan Order</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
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
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID, varID2, varID3){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var el3= document.getElementById(varID3);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		var M3= el3.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		if(!M3){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2", "datepicker3");
	}
	
	function compareDate(varID, varID2, varID3){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		if(document.getElementById(varID2).value > document.getElementById(varID3).value){
			alert('Cek date loan, receive and payment..'); 
			return false;
		}
		
		return cekData();
	}
	
	function tanyasave(){
		var a=document.getElementById('empid').value;
		var b=document.getElementById('letternum').value;
		var c=parseInt(document.getElementById('installment').value);
		var d=document.getElementById('loantype').value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || d.replace(" ","")==""){
			alert ("Require is empty...");
			return false;
		}
		
		if (c > 60){
			alert('Installment max 60..');
			return false;
		}else if(c == 0){
			alert("Installment can't empty..");
			return false;
		}else if(isNaN(c) == true){
			alert("Installment can't be filled with string..");
			return false;
		}
		
		//return cekDate("datepicker", "datepicker2", "datepicker3");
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

<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Loan Order</span></p>
<form method="POST" action="tbpayloanorda.php" name="frmPayroll">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="828" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Loan Information</strong></td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="161" height="27" scope="row"><strong>Employee ID</strong></td>
      <td width="653">
      	<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF">
        <?php
			}
		?>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Name</strong></td>
      <td><input name="name" type="text" id="name" style="background:#FFF" value="<?php echo $name; ?>" size="34" readonly/></td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Loan Type</strong></td>
      <td>
      <select class="textbox" name="loantype" id="loantype">
      <?php 
			$sqlquery="SELECT DISTINCT `loantype` FROM `hr_pay`.`tbpayloanlsta`";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$ya=(strtolower($data["loantype"]) == strtolower($loantype))?"selected":"";
                echo "<option value=\"".$data["loantype"]."\" $ya> ".$data["loantype"]."</option>";        
			} 
	  ?>
      </select class="textbox">
      <span style="color:#F00000; vertical-align:top">&nbsp;&nbsp;&nbsp;*</span>
      </td>
    </tr>
    <tr>
      <td height="27" scope="row"  ><strong>Start Loan Payment</strong></td>
      <td><input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top"></td>
    </tr>
    <tr>
      <td height="27" scope="row"  ><strong>Total Loan</strong></td>
      <td><strong>
        <input name="totalloan" type="text" id="totalloan" value="<?php echo $totalloan; ?>" size="15" maxlength="15" onKeyPress="return CurrencyValue(event)">
      </strong> Rp</td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Interest</strong></td>
      <td><input name="interest" type="text" id="interest" value="<?php echo $interest; ?>" size="3" maxlength="3" style="text-align:right" onKeyPress="return NumberOnly(event)">
% (bunga) p.a </td>
    </tr>
    <tr>
      <td height="27" scope="row" ><strong>Installment</strong></td>
      <td><input name="installment" type="text" id="installment" value="<?php echo $installment; ?>" size="3" maxlength="2" style="text-align:right" onKeyPress="return NumberOnly(event)">
x (brp kali cicilan)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;==&gt; Max 60 kali cicilan</td>
    </tr>
     <tr>
      <td height="27" scope="row" ><strong>Interest Calculation</strong></td>
      <td><select name="interest_type" id="interest_type">
      <option value="">* </option>
      <?php 
      	$Arr_Type=array(1=>"Flat","Efektif","Anuitas");
		for($j=1;$j<=count($Arr_Type);$j++){
			$ya=($interest_type==$Arr_Type[$j])?"selected":"";
			echo "<option value=\"$Arr_Type[$j]\" $ya>$Arr_Type[$j]</option>";
		}
	  ?>
      </select></td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Approved</strong></td>
      <td><?php 
			  	if($noactive==1){
			  ?>
        <input name="approved" type="checkbox" <?php if($approved=='c') echo "checked";?>>
        <?php 
				}else{
			  ?>
        <input name="approved2" type="checkbox" <?php if($approved=='c') echo "checked";?> disabled>
        <input name="approved" type="hidden" value="<?php echo $approved;?>">
        <?php 
				}
			  ?>
        <span style="visibility:hidden"><strong>Money Receive<strong>
        <input type="text" style="visibility:hidden" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" style="visibility:hidden" onClick="document.getElementById('datepicker2').focus();" align="top"><strong><strong>Letter Number
        <input name="letternum" style="visibility:hidden" type="text" id="letternum" onKeyPress="return NumberOnly(event)" value="<?php echo $letternum; ?>" size="34"/>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;</span></strong></strong></strong></strong></span></td>
    </tr>
    <tr>
      <td height="27" scope="row"><span style="padding-top:5px"><strong>Description</strong></span></td>
      <td><span style="padding-top:3px">
        <textarea name="descr" cols="25" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
        <span style="visibility:hidden"><strong>Loan Date</strong></span>
        <input type="text" style="visibility:hidden" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" style="visibility:hidden" onClick="document.getElementById('datepicker').focus();" align="top">      </span></td>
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
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>    
      <td class="asADS">
        <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
        <input type="submit" name="reload" value="  reload  ">
        <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbpaylistloanorda.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br /><br />
          &nbsp;&nbsp;&nbsp;* = Require
          </span>
        </td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>