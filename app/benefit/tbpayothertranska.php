<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require("function_file/function_crypt.php");
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbpaylistothertranska.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Fix Other Transaction";
	
	$s="SELECT * FROM `tbempinfa`";
	$q=sql_query($s);
	while($d=sql_fetch_array($q)){
		$arremp[$d['empid']]=array("firstname"=>$d['firstname'],"midname"=>$d['midname'],"lastname"=>$d['lastname'],"deptid"=>$d['deptid']);
	}
	
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$lastnumber = 35;  // Batas untuk banyaknya baris pada table	
	$sqlquery="SELECT * FROM `tbpaystmnttrka` where `status`='c' and `stmnt`<>'' order by `descr` asc";
	$Rquery=sql_query($sqlquery);
	$i = 0;
	
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$statementid[$i]=$data["stmnt"];
		$statementnm[$i]=$data["descr"];
	}
	
	
	if ($_GET['action'] == "selected"){	
		$datepicker=$_POST['datepicker'];
		$empid=$_GET['empid'];
		
		$str="select * from `tbempinfa` where empid='$empid'";		
		$query=sql_query($str);
		$r=sql_fetch_array($query);
		if ($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$department=(!empty($r['deptid']))?" ".$r['deptid']:"";
			$paygrpid=$r['paygrpid'];
		}
		
		$ok_grpmenulista = "ok";

		$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$strdesc = $data["strdesc"];
		for ($i=1; $i <= (int)$lastnumber; $i++) {
			$desc[$i]=$data["desc".$i];
			$stmnt[$i]=$data["stmnt".$i];
			$perc[$i]=$data["perc".$i];			
			$amount[$i]=number_format(floatval(decrypt($data["amount" . $i])));
			
			if($amount[$i] != 0 && $amount[$i] != ""){
				$lock1[$i]=" background: #e3e3e3;";		
				$lock2[$i]=" readonly";			
			} else {
				$lock1[$i]="";		
				$lock2[$i]="";		
			}
		}
	}else if ($_POST['save']){
		$empid=$_POST['empid'];
		$letternum=$_POST['letternum'];
		$name=$_POST['name'];
		$department=$_POST['department'];
		$datepicker=$_POST['datepicker'];
		$paygrpid = $_POST['paygrpid'];		
		$strdesc = $_POST['strdesc'];
		$j=0;
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($_POST["desc".$i])){
				$j++;
				
				$desc[$i]=$_POST["desc".$i];
				$stmnt[$i]=$_POST["stmnt".$i];
				$amount[$i]=$_POST["amount".$i];
			}
	 	} 
		
		$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$paygrpid'";		
		$Rquery=sql_query($sqlquery);
		$row=sql_fetch_array($Rquery);
		$j=0;
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($row["desc".$i])){
				$j++;
				
				if(floatval(decrypt($row["amount" . $i])) > 0){
					$lock1[$j]=" background: #e3e3e3;";		
					$lock2[$j]=" readonly";			
				} else {					
					$lock1[$j]="";		
					$lock2[$j]="";		
				}		
			}		
	 	} 
		
	 	save();
	}else{
		
		$letternum=getMyCookies("letternumpay");
		// echo "letternum =>".$letternum."<br/>";
		$str="select * from `tbpayothertranska` where `letternum`='$letternum' AND `company`='$companyids'";
		$query=sql_query($str);
		$data=sql_fetch_array($query);
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($data["desc".$i])){
				$arramount[$data["desc" . $i]]=floatval(decrypt($data["amount" . $i]));
			}
		}
		
		$empid=$data['empid'];
		
		$str="select * from `tbempinfa` where `empid` = '$empid'";
		$query=sql_query($str);
		$r=sql_fetch_array($query);
		if ($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$department=$r['deptid'];
		}	
			
		if($letternum != ""){
			$datepicker=$data['dateprocess'];
			// echo "Data =>".$data['dateprocess']."<br/>";
			$paygrpid = $data['leveltrk'];	
		} else {			
			$paygrpid=$r['paygrpid'];	
		}
		
		$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk` like '%$paygrpid%'";	
		
		$Rquery=sql_query($sqlquery);
		$row=sql_fetch_array($Rquery);
		$j=0;
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($row["desc".$i])){
				$j++;
				
				$desc[$j]=$row["desc".$i];		
				$stmnt[$j]=$row["stmnt".$i];
				
				if(floatval(decrypt($row["amount" . $i])) > 0){
					$lock1[$j]=" background: #e3e3e3;";		
					$lock2[$j]=" readonly";			
				} else {					
					$lock1[$j]="";		
					$lock2[$j]="";		
				}
				
				$amount[$j]=number_format($arramount[$desc[$j]]);			
			}		
	 	} 
	}
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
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
		$sqlquery="DELETE FROM `tbpayothertranska` WHERE `empid`='$empid' and `letternum`='$letternum`";
    	$hasil=sql_query($sqlquery);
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
		global $arrmenuwrt; global $name; global $paygrpid; global $letternum; global $companyids; global $uri;
		
		$sqlquery="SELECT * FROM `tbpayothertranska` WHERE `letternum`='$letternum'";
		
		$Rquery=sql_query($sqlquery);
		$Rfetch=sql_fetch_array($Rquery);    
		if ($Rfetch){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){			
										 
				$sqlquery="UPDATE `tbpayothertranska` SET `leveltrk` = '$paygrpid', `name` = '$name',
				`dateprocess`='$datepicker'";
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					if($desc[$i] != ""){
						$amount[$i]=str_replace(",", "", $amount[$i]);
						$sqlquery.=", `desc".$i."` = '$desc[$i]',`amount".$i."` = '".encrypt($amount[$i])."' ";
						$amount[$i]=number_format($amount[$i], 0, ".", ",");
					}
				}
				$sqlquery.=", `updated`='$now', `username`='$keico_username' WHERE `letternum`='$letternum'";
				// echo $sqlquery."<br>";	exit;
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
				$sqlquery="INSERT INTO `tbpayothertranska` (`empid`, `company`, `name`, `letternum`,`leveltrk`, ";
				$sqlquery.="`dateprocess`";
				
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$sqlquery.=", `desc".$i."`, `amount".$i."`";
				}
				
				$sqlquery.=", `updated`, `username`) VALUES ('$empid', '$companyids', '$name', '$letternum','$paygrpid','$datepicker' ";				
				for ($i=1;$i<=(int)$lastnumber;$i++) {
					$amount[$i]=str_replace(",", "", $amount[$i]);
					$sqlquery.=",'$desc[$i]','".encrypt(floatval($amount[$i]))."'";
					$amount[$i]=number_format(floatval($amount[$i]), 0, ".", ",");
				}
				
				$sqlquery.=", '$now', '$keico_username')";	

				// echo $sqlquery."<br>";	exit;
				
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language=\"javascript\">alert('You don`t have access to write data..\\nSave process fail..')</script>";
			}
		} 
		
		$hasil=sql_query($sqlquery);
		if ($hasil){
			$msg="Save process success..";
			echo "<script language=\"javascript\">alert('Save process success..'); window.location='$uri?menu=tbpaylistothertranska.php';</script>";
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
	// echo "Datepicker =>".$datepicker."<br/>";
?>
<html>
<head>
<title>Payroll -> Fix Other Transaction</title>
<?php echo $grabber;?>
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
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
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
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2", "datepicker3");
	}
	
	
</script>	
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Other Transaction</p>
<form method="POST" action="<?php echo $uri;?>?menu=tbpayothertranska.php&action=change" name="frmLvlTrk">
<div id='container'>
<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td height="27"><strong>Employee ID</strong></td>
    <td>
    <?php
    	if(getMyCookies("letternumpay") != ""){
	?>
    <input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly/>
    <?php
		} else {
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
				$empid=getMyCookies("keico_empid");
			}
	?>
			<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid;?>" size="25" readonly/>
			<?php
				if(strtolower(getMyCookies("keico_username"))<>"everyone"){
			?>
					<input type="button" name="searchemp" id="search" value="search" onClick="showFind();"/>
			<?php
				}
			?>
    <?php
		} 
	?>
    <input name="letternum" style="visibility:hidden" type="text" id="letternum" onKeyPress="return NumberOnly(event)" value="<?php echo $letternum; ?>" size="34"/>
      </strong></strong></strong></strong></td>
  </tr>
  <tr>
    <td height="27"><strong>Name</strong></td>
    <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
				$firstname=$arremp[$empid]["firstname"];
				$midname=$arremp[$empid]["midname"];
				$lastname=$arremp[$empid]["lastname"];
				
				$name=$firstname ." ". $midname ." " .$lastname;
			}
			
		?>
		<input name="name" type="text" id="name" style="background:#FFF" value="<?php echo $name;?>" size="45" readonly/></td>
  </tr>
  <tr>
    <td height="27"><strong>Department</strong></td>
    <td>
		<?php
			if(strtolower(getMyCookies("keico_username"))=="everyone"){
				$department=$arremp[$empid]["deptid"];
			}
		?>
		<input name="department" type="text" style="background:#FFF" value="<?php echo $department; ?>" size="40" readonly/></td>
  </tr>
  <tr>
    <td height="27"><strong>Transaction Level </strong></td>
    <td><input name="paygrpid" type="text" id="paygrpid" style="background:#FFF" onKeyPress="return NotSpace(event)" value="<?php echo $paygrpid; ?>" size="34" readonly/></td>
  </tr>
  <tr>
    <td width="144" height="27"><strong>Process Date</strong></td>
    <td width="692">    
    <?php
    	if(getMyCookies("letternumpay") != ""){
	?>  
    <input type="text" name="datepicker" value="<?php echo $datepicker;?>" readonly>
    <?php
		} else {
	?>
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    <?php
		}
	?>
    </td>
  </tr>
  <tr>
    <td height="15" colspan="2"></td>
  </tr>
  <tr> 
    <td height="27" colspan="2" valign="top">
    <table width="35%" border="0">
      <tr>
        <td align="left" valign="top" style="padding:0">
          <table width="350" border="1" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
            <tr bgcolor="#116B8D"> 
              <th width="35" height="25" align="center"><div style="color:#FFF;">No</div></th>
              <th width="175" align="center"><div style="color:#FFF;">Salary Component</div></th>             
              <th align="center"><div style="color:#FFF;">In Amount</div></th>
            </tr>
			<?php
                $n=0;
				// echo "Lastnumber =>".$lastnumber."<br/>"; 
                for ($i=1; $i <= (int)$lastnumber; $i++){
                    if(strtolower($stmnt[$i]) == "other"){//
                        $n++;
                        echo "<tr>
                            <td align=\"left\" style=\"padding: 0 5px;\">$n</td>
                            <td align=\"left\" style=\"padding: 0 5px;\" nowrap>{$desc[$i]}</td>
                            <td align=\"left\">
                                <input type=\"hidden\" name=\"desc".$i."\" id=\"desc".$i."\" value=\"$desc[$i]\"  />
                                <input type=\"hidden\" name=\"stmnt".$i."\" id=\"stmnt".$i."\" value=\"$stmnt[$i]\"  />
                                <!--<input type=\"text\" name=\"amount".$i."\" id=\"amount".$i."\" value=\"$amount[$i]\" size=\"13\" style=\"text-align: right; width: 100%; border: none; {$lock1[$i]}\" onKeyPress=\"return NumberOnly(event)\"{$lock2[$i]}  />-->
                                <input type=\"text\" name=\"amount".$i."\" id=\"amount".$i."\" value=\"$amount[$i]\" size=\"13\" style=\"text-align: right; width: 100%; border: none; {$lock1[$i]}\" {$lock2[$i]}  />
                            </td>		
                        </tr>";
                    }
                }
            ?>
		  </table>
        </td>
      </tr>
    </table>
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
        <td class="asADS"><input type="submit" name="save" value="Save" class="button_add" />
          <input type="submit" name="delete" id="delete" value="Delete" class="button_delete" />
          <input type="button" name="clear" value="Clear" onClick="document.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbpayothertranska.php'" class="button_other">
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
 </div>
  <?php printListEmp("frmLvlTrk");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>
