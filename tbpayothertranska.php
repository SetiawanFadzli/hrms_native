<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require("function_file/function_crypt.php");
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//echo $companyids;exit;
	getSystem();

	$valuemenu="tbpaylistothertranska.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Fix Other Transaction";
	
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$lastnumber = 35;  // Batas untuk banyaknya baris pada table	
	$sqlquery="SELECT * FROM `hr_pay`.`tbpaystmnttrka` where `status`='c' and `stmnt`<>'' order by `descr` asc";
	$Rquery=@mysql_query($sqlquery);
	$i = 0;
	while($data=@mysql_fetch_array($Rquery)){ 
		$i++;
		$statementid[$i]=$data["stmnt"];
		$statementnm[$i]=$data["descr"];
	}
	
	
	if ($_GET['action'] == "selected"){	
		$datepicker=$_POST['datepicker'];
		$empid=$_GET['empid'];
		
		$str="select * from`hr_emp`.`tbempinfa` where empid='$empid'";
		$query=@mysql_query($str);
		$r=@mysql_fetch_array($query);
		if ($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$department=(!empty($r['deptid']))?" ".$r['deptid']:"";
			$paygrpid=$r['paygrpid'];
		}
		
		$ok_grpmenulista = "ok";

		$sqlquery="SELECT * FROM `hr_pay`.`tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";		
		$Rquery=@mysql_query($sqlquery);
		$data=@mysql_fetch_array($Rquery);
		$strdesc = $data["strdesc"];
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$desc[$i]=$data["desc".$i];
			$stmnt[$i]=$data["stmnt".$i];
			$perc[$i]=$data["perc".$i];
			if (strtolower($desc[$i])=="rapelan"){
				//baca ke tabel rapeln
				$str="select * from `hr_pay`.`tbpayotherrapela` where empid='$empid' and date_process='$datepicker'";
				$ds=@mysql_query($str);
				$rf=@mysql_fetch_array($ds);
				$amount[$i]=round($rf['days']*decrypt($rf['salary']));
			}else{
				$amount[$i]=$data["amount".$i];
			}
		}
	}else if ($_POST['save']){
		$empid=$_POST['empid'];
		$letternum=$_POST['letternum'];
		$name=$_POST['name'];
		$companyids;
		$department=$_POST['department'];
		$datepicker=$_POST['datepicker'];
		$paygrpid = $_POST['paygrpid'];		
		$strdesc = $_POST['strdesc'];
		$j=0;
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($_POST["desc".$i])){
				$j++;
				$desc[$j]=$_POST["desc".$i];
				$stmnt[$j]=$_POST["stmnt".$i];
				$amount[$j]=$_POST["amount".$i];
			}
	 	} 
		
	 	save();
	}else{

		$letternum=getMyCookies("letternumpay");
		$str="select * from `hr_pay`.`tbpayothertranska` where letternum='$letternum'";
		$query=@mysql_query($str);
		$data=@mysql_fetch_array($query);
		
		$empid=$data['empid'];	
		
		$str="select * from`hr_emp`.`tbempinfa` where empid='$empid'";
		$query=@mysql_query($str);
		$r=@mysql_fetch_array($query);
		if ($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$department=(!empty($r['deptid']))?" ".$r['deptid']:"";
		}
		
		$datepicker=$data['dateprocess'];
		$paygrpid = $data['leveltrk'];		
		
		$j=0;
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($data["desc".$i])){
				$j++;
				$desc[$j]=$data["desc".$i];				
				$amount[$j]=($data["amount".$i]);				
			}
	 	} 
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}
	if ($_POST['delete']) {		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){delete();}else{$msg="You don't have access to delete data..";	}
	}

	function delete() {
		global $msg;
		
		$empid = $_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$letternum=$_POST['letternum'];
		$sqlquery="DELETE FROM `hr_pay`.`tbpayothertranska` WHERE `empid`='$empid' and `letternum`='$letternum`";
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

	function save() {
		global $empid;global $strdesc;global $desc;global $datepicker;global $paygrpid; global $amount;
		global $lastnumber;global $keico_username;global $now;global $fndmenu;global $arrmenuupd;global $msg;
		global $arrmenuwrt; global $name; global $paygrpid; global $letternum; global $companyids;
		
		
		$sqlquery="SELECT * FROM `hr_pay`.`tbpayothertranska` WHERE `letternum`='$letternum'";
		
		$Rquery=@mysql_query($sqlquery);
		$Rfetch=@mysql_fetch_array($Rquery);    
		if ($Rfetch){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){			
										 
				$sqlquery="UPDATE `hr_pay`.`tbpayothertranska` SET `leveltrk` = '$paygrpid', `name` = '$name',
				`dateprocess`='$datepicker'";
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery.=", `desc".$i."` = '$desc[$i]',`amount".$i."` = '".($amount[$i])."' ";
				}
				$sqlquery.=", `updated`='$now', `username`='$keico_username' WHERE `letternum`='$letternum'";
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language=\"javascript\">alert('You don`t have access to update data..\\nSave process fail..')</script>";
			}
		} else {
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$sqlquery="INSERT INTO `hr_pay`.`tbpayothertranska` (`empid`, `company`, `name`, `letternum`,`leveltrk`, ";
				$sqlquery.="`dateprocess`";
				
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery.=", `desc".$i."`, `amount".$i."`";
				}
				
				$sqlquery.=", `updated`, `username`) VALUES ('$empid', '$companyids', '$name', '$letternum','$paygrpid','$datepicker' ";				
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery.=",'$desc[$i]','".($amount[$i])."'";
				}
				
				$sqlquery.=", '$now', '$keico_username')";				
				
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language=\"javascript\">alert('You don`t have access to write data..\\nSave process fail..')</script>";
			}
		} //end else

		$hasil=@mysql_query($sqlquery);
		if ($hasil){
			$msg="Save process success..";
			echo "<script language=\"javascript\">alert('Save process success..');</script>";
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language=\"javascript\">alert('Save process fail..');</script>";
			}
		}
	} 
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $stmntlst;global $astek;global $desc;global $stmnt;
		global $yn;global $p;global $perc;global $amount;global $tax;global $th;global $td;global $disp;
		global $ynarr;global $parr;global $taxarr;global $tharr;global $tdarr;global $disparr;
		global $lastnumber;global $keico_username;global $now;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;
		
		$desc=array();$stmnt==array();$yn==array();$p==array();$perc==array();$amount==array();
		
		for($i=1; $i <= $lastnumber; $i++){
			$amount[$i]="";
		}
	}
	
	if (empty($datepicker)){$datepicker=date('Y-m-d');}
	if ($letternum==''){$letternum=date("YmdHis");};
?>
<html>
<head>
<title>Payroll -> Fix Other Transaction</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript" src="js/event_keypress.js"></script><link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
	var stile = "top=450, left=400, width=500, height=450, location=1,status=1,scrollbars=1";
    function Popup(apri) {
        window.open(apri, "", stile);	
		
    }
	 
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
	
	function tanyasave(){
  		var notransfer=document.getElementById("notransfer").value.replace(" ","");
  
		if (notransfer!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("notransfer").value;
		var c=document.getElementById("companyid").value;
		var d=document.getElementById("positionid").value;
		var e=document.getElementById("divisionid").value;
		var f=document.getElementById("deptid").value;
		var g=document.getElementById("titleid").value;

		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")==""
		|| f.replace(" ","")==""|| g.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2", "datepicker3");
	}
	
	
</script>	
</head>

<body id="content" <?php echo $load;?>>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Fix Other Transaction</div>
</p>
<form method="POST" action="tbpayothertranska.php?action=change" name="frmLvlTrk">
<div id='container'>
<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Fix Other Transaction each Empoyee for every calculation payroll based periode</strong></td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td height="27"><strong>Employee ID</strong></td>
    <td><input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly="readonly"/>
      <input type="button" name="searchemp" id="search" value="search" onClick="showFind();"/>
      <strong><strong><strong><strong>
      <input name="letternum" style="visibility:hidden" type="text" id="letternum" onKeyPress="return NumberOnly(event)" value="<?php echo $letternum; ?>" size="34"/>
      </strong></strong></strong></strong></td>
  </tr>
  <tr>
    <td height="27"><strong>Name</strong></td>
    <td><input name="name" type="text" id="name" style="background:#FFF" value="<?php echo $name;?>" size="45" readonly="readonly"/></td>
  </tr>
  <tr>
    <td height="27"><strong>Department</strong></td>
    <td><input name="department" type="text" style="background:#FFF" value="<?php echo $department; ?>" size="40" readonly="readonly"/></td>
  </tr>
  <tr>
    <td height="27"><strong>Level Transaction</strong></td>
    <td><input name="paygrpid" type="text" id="paygrpid" style="background:#FFF" onKeyPress="return NotSpace(event)" value="<?php echo $paygrpid; ?>" size="34" readonly="readonly"/></td>
  </tr>
  <tr>
    <td width="144" height="27"><strong>Date Process</strong></td>
    <td width="692"><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
      <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
  </tr>
  <tr>
    <td height="15" colspan="2"></td>
  </tr>
  <tr> 
    <td height="27" colspan="2" valign="top">
    <table width="50%" border="1">
      <tr>
        <td align="left" valign="top" style="padding:0">
          <table width="75%" border="1" cellpadding="2" cellspacing="0">
            <tr bgcolor="#DBDBFD">
              <td width="1%" height="25" align="center" >No</td>
              <td width="20%" align="center">Salary Component</td>             
              <td width="5%" align="center">In Amount</td>
              
              </tr>
<?php
	for ($i=1; $i<=$lastnumber; $i++){
		echo "
			<tr>
			  <td align=\"center\">$i</td>";
			 	
			  if (strtolower($desc[$i])=="rapelan" ){
				echo "<td align=\"left\"><a href=\"javascript:Popup('tbpayotherrapela.php?data=rapel&empid=$empid&dateproces=$datepicker')\"><input readonly='readonly' type=\"text\" name=\"desc".$i."\" id=\"desc".$i."\" value= \"$desc[$i]\" size=\"25\"></a></td>";  
			  }else{
			  echo "<td align=\"left\"><input readonly='readonly' type=\"text\" name=\"desc".$i."\" id=\"desc".$i."\" value= \"$desc[$i]\" size=\"25\"></td>";
			  }
			  
			  echo "
			  <td align=\"left\">
			  ";
			  if(strtolower($stmnt[$i])=='other'){
				 echo " <input type=\"text\" name=\"amount".$i."\" id=\"amount".$i."\" value=\"$amount[$i]\" size=\"13\" style=\"text-align:right;\" onKeyPress=\"return NumberOnly(event)\"  >"; 
			  }else {
				  echo " <input type=\"text\" name=\"amount".$i."\" id=\"amount".$i."\" value=\"$amount[$i]\" size=\"13\" style=\"text-align:right;\" onKeyPress=\"return NumberOnly(event)\" readonly>";
			  }
			 
			 echo " </td>
		
			</tr>";
	}
?>
		  </table>
        </td>
      </tr>
    </table>
    </td>
  </tr>
  <tr>
    <td colspan="2">
    <br /></td>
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
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS"><input type="submit" name="save" value="    save    ">
          <input type="submit" name="delete" id="delete" value="   delete   ">
          <input type="button" name="clear" value="    clear    " onClick="document.location='<?php echo $_SERVER['PHP_SELF'];?>'">
          <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Require</span>
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
 </div>
  <?php printListEmp("frmLvlTrk");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>