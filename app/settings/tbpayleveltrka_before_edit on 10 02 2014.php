<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbpaylistleveltrka.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Level Transaction";
	
	$company=Cek_Access_ListComp("`tbtcompanya`.`companyname`",getMyCookies('keico_username')); //get nama company
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$lastnumber = 35;  // Batas untuk banyaknya baris pada table\
	$sqlquery="SELECT * FROM `tbpaystmnttrka` where `status`='c' and `stmnt`<>'' order by `descr` asc";
	$Rquery=sql_query($sqlquery);
	$i = 0;
	while($data=sql_fetch_array($Rquery)){ 
		$i++;
		$statementid[$i]=$data["stmnt"];
		$statementnm[$i]=$data["descr"];
	}
			
	if ($_GET['action'] == "accesslist"|| !empty($grpmenuaccessa)) {	
		//$grpmenuaccessa = $_POST['grpmenulista'];
		if (empty($grpmenuaccessa)) {$grpmenuaccessa= $_POST['grpmenulista'];}
		$ok_grpmenulista = "ok";

		$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$grpmenuaccessa'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$strdesc = $data["strdesc"];
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$desc[$i]=$data["desc".$i];
			$stmnt[$i]=$data["stmnt".$i];
			$perc[$i]=$data["perc".$i];
			$amount[$i]=$data["amount".$i];

			$yn[$i]=(substr($data["ynarr"],$i,1)=="c")?"checked":"unchecked";
			$p[$i]=substr($data["parr"],$i,1);
			$tax[$i]=(substr($data["taxarr"],$i,1)=="c")?"checked":"unchecked";
			$th[$i]=(substr($data["tharr"],$i,1)=="c")?"checked":"unchecked";
			$td[$i]=(substr($data["tdarr"],$i,1)=="c")?"checked":"unchecked";
			$disp[$i]=(substr($data["disparr"],$i,1)=="c")?"checked":"unchecked";
		}
		$descr_slip=$data['descr_slip'];
	}else if ($_POST['save']){	
		$grpmenuaccessa = $_POST['grpmenuaccessa'];
		$strdesc = $_POST['strdesc'];
		$companyid=$_POST['companyid'];
		$j=0;
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			if (!empty($_POST["desc".$i])){
				$j++;
				$desc[$j]=$_POST["desc".$i];
				$stmnt[$j]=$_POST["stmnt".$i];
				
				if ($stmnt[$j]=="formslyemployee"){
					//untuk fungsi formslyemployee usahakan descripsinya tidak ada spasi, kalau ada spasi kasih tanda _
					//karena akan disimpan kedalam nama field di database `tbempinfa`
					//$nospaces_text = preg_replace("/[\s]+/"," ",$text); 
					$desc_x=explode(" ",$desc[$j]);
					$desc[$j]="";					
					if (count($desc_x)>=1){
						for ($d=1;$d<=count($desc_x);$d++){
							$desc[$j].=$desc_x[$d-1];
							if ($d<>count($desc_x))$desc[$j].="_";
						}						
					}
				}
				$yn[$j]=($_POST["yn".$i]=="on")?"checked":"unchecked";
				$p[$j]=$_POST["p".$i];
				$perc[$j]=$_POST["perc".$i];
				$amount[$j]=$_POST["amount".$i];
	
				$tax[$j]=($_POST["tax".$i]=="on")?"checked":"unchecked";
				$th[$j]=($_POST["th".$i]=="on")?"checked":"unchecked";
				$td[$j]=($_POST["td".$i]=="on")?"checked":"unchecked";
				$disp[$j]=($_POST["disp".$i]=="on")?"checked":"unchecked";
			}
	 	} 
		$descr_slip=$_POST['descr_slip'];
	 	save();
	}else{		
		$compy=getMyCookies('companyidattspay');
		$level=getMyCookies('companyidattslevel');
		$grpmenuaccessa=$_GET['id']; 	
		if (empty($grpmenuaccessa)){
			$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$level' and `companyid`='$compy'";
		}else{
			$sqlquery="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$grpmenuaccessa'";
		}
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$strdesc = $data["strdesc"];
		$grpmenuaccessa=$data["leveltrk"];
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$desc[$i]=$data["desc".$i];
			$stmnt[$i]=$data["stmnt".$i];
			$perc[$i]=round($data["perc".$i], 2);
			$amount[$i]=$data["amount".$i];

			$yn[$i]=(substr($data["ynarr"],$i,1)=="c")?"checked":"unchecked";
			$p[$i]=substr($data["parr"],$i,1);
			$tax[$i]=(substr($data["taxarr"],$i,1)=="c")?"checked":"unchecked";
			$th[$i]=(substr($data["tharr"],$i,1)=="c")?"checked":"unchecked";
			$td[$i]=(substr($data["tdarr"],$i,1)=="c")?"checked":"unchecked";
			$disp[$i]=(substr($data["disparr"],$i,1)=="c")?"checked":"unchecked";
		}
		
		$descr_slip=$data['descr_slip'];
	}
	
	function save() {
		global $grpmenuaccessa;global $strdesc;global $stmntlst;global $astek;global $desc;global $stmnt;
		global $yn;global $p;global $perc;global $amount;global $tax;global $th;global $td;global $disp;
		global $ynarr;global $parr;global $taxarr;global $tharr;global $tdarr;global $disparr;
		global $lastnumber;global $keico_username;global $now;global $fndmenu;global $arrmenuupd;global $msg;
		global $arrmenuwrt; global $descr_slip; global $companyid; global $sqlquery;
		
		$ynarr="1";$parr="1";$taxarr="1";$tharr="1";$tdarr="1";$disparr="1";

		for ($i=0;$i<=(int)$lastnumber;$i++) {
			$ynarr.=substr($yn[$i],0,1);			
			$parr.=substr($p[$i],0,1);
			$taxarr.=substr($tax[$i],0,1);
			$tharr.=substr($th[$i],0,1);
			$tdarr.=substr($td[$i],0,1);
			$disparr.=substr($disp[$i],0,1);
		}		
		
		$key1=getMyCookies("companyidattspay");
		$key2=getMyCookies("companyidattslevel");
				
		if (($key1 != "" && $key2 != "") || ($key1 != "" && $key2 == "") || ($key1 == "" && $key2 != "")){
			if(($key1 != $companyid) || ($key2 != $grpmenuaccessa)):
				$query="SELECT * FROM `tbpayleveltrka` WHERE `leveltrk`='$grpmenuaccessa' AND `companyid`='$companyid'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				if($num > 0):
					$msg="Company ID and Level Transaction has been used by another.. Save process fail..";	
					echo "<script language=\"javascript\">alert('Company ID and Level Transaction has been used by another..\\nSave process fail..')</script>";
				else:
					if ($fndmenu>0){
						if($arrmenuupd[$fndmenu]=="c") $authorized=1; else $authorized=0;
					}else{
						$authorized=0;
					}
					
					if ($authorized==1){
						insertdata();
					} else {
						$msg="You don't have access to update data..";	
						echo "<script language=\"javascript\">alert('You don`t have access to update data..\\nSave process fail..')</script>";
					}
				endif;
			else:
				delete(); 
				insertdata();
			endif;
		}else{
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c") $authorized=1; else $authorized=0;
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){ 
				delete(); 
				insertdata(); 
			} else {
				$msg="You don't have access to write data..";	
				echo "<script language=\"javascript\">alert('You don`t have access to write data..\\nSave process fail..')</script>";
			}
		}		
		
		$hasil=sql_query($sqlquery);
		if ($hasil){
			$msg="Save process success..";
			/*echo "<script language=\"javascript\">alert('Save process success..');window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistleveltrka.php';</script>";*/
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language=\"javascript\">alert('Save process fail..');</script>";
			}
		}
	} 
	
	function delete(){
		global $grpmenuaccessa;	global $companyid;
		
		$query="DELETE FROM `tbpayleveltrka` WHERE `leveltrk`='$grpmenuaccessa' AND `companyid`='$companyid'";
		$mysql=sql_query($query);
	}
	
	function insertdata(){
		global $grpmenuaccessa;	global $companyid; global $strdesc; global $stmntlst; global $astek; global $desc; 
		global $stmnt; global $yn; global $p; global $perc; global $amount; global $tax; global $th; global $td;
		global $disp; global $ynarr; global $parr; global $taxarr; global $tharr; global $tdarr; global $disparr;
		global $lastnumber; global $keico_username; global $now; global $sqlquery; global $descr_slip;
		
		$sqlquery="INSERT INTO `tbpayleveltrka` (`leveltrk`, `strdesc`, `astekarr`, `ynarr`, `parr`, `taxarr`, 
				  `tharr`, `tdarr`, `disparr`";
					
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$sqlquery.=", `desc".$i."`, `perc".$i."`, `amount".$i."`, `stmnt".$i."`";
		}
					
		$sqlquery.=", `updated`, `username`,`descr_slip`,`companyid`) VALUES ('$grpmenuaccessa', '$strdesc', '$astekarr', 
				   '$ynarr', '$parr', '$taxarr', '$tharr', '$tdarr', '$disparr'";
					
		for ($i=1;$i<=(int)$lastnumber;$i++) {
			$sqlquery.=",'$desc[$i]','$perc[$i]','$amount[$i]','$stmnt[$i]'";
		}
					
		$sqlquery.=", '$now', '$keico_username','$descr_slip','$companyid')";
	}
	
	function clear(){
		global $grpmenuaccessa;global $strdesc;global $stmntlst;global $astek;global $desc;global $stmnt;
		global $yn;global $p;global $perc;global $amount;global $tax;global $th;global $td;global $disp;
		global $ynarr;global $parr;global $taxarr;global $tharr;global $tdarr;global $disparr;
		global $lastnumber;global $keico_username;global $now;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;
		
		$desc=array();$stmnt==array();$yn==array();$p==array();$perc==array();$amount==array();
		
		for($i=1; $i <= $lastnumber; $i++){
			$tax[$i]="unchecked";
			$th[$i]="unchecked";
			$td[$i]="unchecked";
			$disp[$i]="unchecked";
		}
	}
?>
<html>
<head>
<title>Payroll -> Level Transaction</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Level Transaction</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayleveltrka.php" name="frmLvlTrk">
<br />
<div style="border:1px solid #CCC; width:900px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Level Transaction  Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
  	<td><strong>Company</strong></td>
    <td>
    <select name="companyid" id="companyid" onChange="frmLvlTrk.submit();">
	<?php 
        $sqlquery="SELECT * FROM `tbtcompanya` where $company";
        $Rquery=sql_query($sqlquery);
        while($data=sql_fetch_array($Rquery)){ 
            $company=$data['companyid'].','.$data['companyname'];
            echo "<option value=\"$company\" selected> $company</option>";
        } 
    ?>
    </select><!--
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <strong>Level existing</strong>&nbsp;&nbsp;&nbsp;
    <select name="grpmenulista" id="grpmenulista" onChange="frmLvlTrk.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayleveltrka.php&action=accesslist';frmLvlTrk.submit();">
    <option value=""></option>
    <?php 

		$sqlquery="SELECT DISTINCT `leveltrk` FROM `tbpayleveltrka` ORDER BY `leveltrk` ASC";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){ 
			$ya=(strtolower($data["leveltrk"]) == strtolower($grpmenuaccessa))?"selected":"";
          	echo "<option value=\"".$data["leveltrk"]."\" $ya>  ".$data["leveltrk"]."</option>";
		}
	?>
    </select>-->
    </td>
  </tr>
  <tr>  	
    <td width="129" height="27"><strong>Level Transaction</strong></td>
    <td width="707">
    <input name="grpmenuaccessa" type="text" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
    </td>
  </tr>
  <tr>
    <td width="129" height="27" valign="top" style="padding-top:5px"><strong>Description</strong></td>
    <td width="707" style="padding-top:3px">
    <textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $strdesc; ?></textarea>
    </td>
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
              <td width="1%" height="25" align="center">No</td>
              <td width="20%" align="center">Salary Component</td>
              <td width="20%" align="center">Variable</td>
              <td width="1%" align="center">Y/N</td>
              <td width="1%" align="center">P</td>
              <td width="5%" align="center">In %</td>
              <td width="5%" align="center">In Amount</td>
              <td width="1%" align="center">Tax</td>
              <td width="1%" align="center">Th</td>
              <td width="1%" align="center">TD</td>
              <td width="1%" align="center">Disp</td>
            </tr>
<?php
	for ($i=1; $i<=$lastnumber; $i++){
		echo "
			<tr>
			  <td align=\"center\">$i</td>
			  <td align=\"left\"><input type=\"text\" name=\"desc".$i."\" id=\"desc".$i."\" value= \"$desc[$i]\" size=\"25\"></td>		
			  <td align=\"center\">
			  <select name=\"stmnt".$i."\">
			    <option value=\"\"></option>";
				
				for($j=1; $j<=count($statementid); $j++){
					$ya=(strtolower($statementid[$j]) == strtolower($stmnt[$i]))?"selected":"";
					echo "<option value=\"$statementid[$j]\" $ya> ".ucwords($statementnm[$j])."</option>";
				}
				
		 echo "
		      </select>
			  </td>
			  <td align=\"center\"><input type=\"checkbox\" name=\"yn".$i."\" ".$yn[$i]."></td> 
			  <td align=\"center\">
			  <select name=\"p".$i."\">";?>
              
              <?php
			  	$np = array(" ","T","-","+");
			  	for($x=1; $x<=count($np); $x++)
				{
					$ya=(strtolower($p[$i]) == strtolower($np[$x]))?"selected":"";
					echo "<option value=\"$np[$x]\"$ya> ".$np[$x]."</option>";
				}
              ?>
                <?php
				echo"
				
			  </select>
			  <!-- input type=\"text\" name=\"p".$i."\" id=\"p".$i."\" value=\"$p[$i]\" size=\"1\" style=\"text-align:center;\" onKeyPress=\"return pressKey(event)\" -->
			  </td>
			  <td align=\"left\">
			  <input type=\"text\" name=\"perc".$i."\" id=\"perc".$i."\" value=\"$perc[$i]\" size=\"3\" style=\"text-align:right;\" onKeyPress=\"return DecimalValue(event)\">
			  </td>
			  <td align=\"left\">
			  <input type=\"text\" name=\"amount".$i."\" id=\"amount".$i."\" value=\"$amount[$i]\" size=\"13\" style=\"text-align:right;\" onKeyPress=\"return NumberOnly(event)\">
			  </td>
			  <td align=\"center\"><input type=\"checkbox\" name=\"tax".$i."\" ".$tax[$i]."></td> 
			  <td align=\"center\"><input type=\"checkbox\" name=\"th".$i."\" ".$th[$i]."></td> 
			  <td align=\"center\"><input type=\"checkbox\" name=\"td".$i."\" ".$td[$i]."></td>
			  <td align=\"center\"><input type=\"checkbox\" name=\"disp".$i."\" ".$disp[$i]."></td> 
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
    <td colspan="2"><table width="366" border="1">
      <tr>
        <td width="274"><span style='color:#F00; font-weight:bold; line-height:18px;'>This Comment will be show in the salary slip</span> (max 200 digit)</td>
        </tr>
      <tr>
        <td><textarea name="descr_slip" cols="50" rows="4" id="descr_slip"><?php echo $descr_slip;?></textarea></td>
        </tr>
    </table>     
  </tr>
  <tr>
    <td colspan="2"><span style='color:#F00; font-weight:bold; line-height:18px;'>Th = Tax Annualized<br />Td = Tax Deduction</span>
    </td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:900px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
          <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
	      <?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
          	
          <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis;?>>
          <input type="button" name="cancel" class="button_delete" id="cancel" value="Cancel" onClick="document.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbpaylistleveltrka.php'">
          <input type="button" name="clear" class="button_other" value="Reload" onClick="document.location='<?php echo $_SERVER['PHP_SELF'];?>?menu=tbpayleveltrka.php'">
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
</form>
</body>
</html>
