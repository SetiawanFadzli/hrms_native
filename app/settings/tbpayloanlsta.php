<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbpaylistloanlsta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Payroll Loan List";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbpaylistloanlsta.php"); exit;}
	
	if ($_POST["save"]){
		$loanname=$_POST['loanname'];
		$loangrp=$_POST['loangrp'];
		$descr=$_POST['descr'];
		$glacc=$_POST['glacc'];
		
		save();
	}else{
		$loanname = str_replace("__", "&", getMyCookies("loannamepay"));
		$sqlquery="SELECT * FROM `tbpayloanlsta` WHERE loantype='$loanname'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$loangrp=$data['loangrp'];
		$descr=$data['descr'];
		$glacc=$data['glacc'];
	}

	function save(){
		global $msg;global $loanname;global $loangrp;global $descr;global $glacc;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $query;global $num;global $keico_username;global $now;
		
		if (getMyCookies("loannamepay")!=""){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$keyid=str_replace("__", "&", getMyCookies("loannamepay"));
				if(strtolower($keyid) != strtolower($loanname)) {
					cekID($loanname);
					if($num > 0) {
						echo "<script language='javascript'>alert('Loan Name has used by another loan in list..');</script>";
						$msg="Save process fail.. Loan Name has used by another loan in list..";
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
				cekID($loanname);
				if($num > 0) {
					echo "<script language='javascript'>alert('Loan Name has used by another loan in list..');</script>";
					$msg="Save process fail.. Loan Name has used by another loan in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			} 
		}
	
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $loanname);
				}else{
					Log_User("Update", $hal, getMyCookies("loannamepay")." => ".$loanname);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbpaylistloanlsta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}

	function insertROW(){
		global $msg;global $loanname;global $loangrp;global $descr;global $glacc;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $query;global $num;global $keico_username;global $now;
		
		$query="INSERT INTO `tbpayloanlsta` (`loantype`,`loangrp`,`descr`,`glacc`, `username`, `updated`) VALUES ";
		$query.="('$loanname', '$loangrp', '$descr', '$glacc', '$keico_username', '$now')";
	}
	
	function deleteROW($id){
		$query="delete from `tbpayloanlsta` where `loantype` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbpayloanlsta` where `loantype` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Benefit -> Loan Table List</title>
<?php echo $grabber; ?>
<script language="javascript">
	function tanyasave(){
		var IDLoan=document.getElementById("loanname").value.replace(" ","");
		
		if (IDLoan==""){
			alert ("Required is empty..");
			return false;
		}else{
			if (confirm("Do yo want to save data ?")){
				return true;	
			}else{
				return false;
			}
		}
	}
</script>
</head>

<body>
<p class="title_top_content">Loan Table</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayloanlsta.php" name="frmPayroll">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" colspan="2" class="title_in_box1">Loan Table Information</td>
    </tr>
    <tr>
      <td height="5" colspan="2"></td>
    </tr>
    <tr>
      <td width="123" height="27"><strong>Loan Name</strong></td>
      <td width="713">
      <input name="loanname" type="text" id="loanname" value="<?php echo $loanname; ?>" size="34"/>
      <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
      </td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>Group</strong></td>
      <td>
      <select class="textbox" name="loangrp" id="loangrp">
      <?php 
	  	$arrLoan=array(1=>"Company", "Koperasi", "Insurance");
		for($i=1;$i <= 3; $i++){
			$lstloan=$arrLoan[$i];
			$ya=(strtolower($loangrp) == strtolower($lstloan))?"selected":"";
      		echo "<option value=\"$lstloan\" $ya> $lstloan</option>";
		}
	  ?>
      </select class="textbox">
      </td>
    </tr>
    <tr>
      <td height="27" valign="top" scope="row" style="padding-top:5px;"><strong>Description</strong></td>
      <td style="padding-top:3px;"><textarea name="descr" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
    </tr>
    <tr>
      <td height="27" scope="row"><strong>GL Account</strong></td>
      <td><input name="glacc" type="text" id="glacc" value="<?php echo $glacc; ?>" size="34"/></td>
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
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>    
      <td class="asADS">
        <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
        <input type="submit" name="reload" class="button_other" value="Reload">
        <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpaylistloanlsta.php'">
        <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
        <span style="color:#F00000;font-weight:bold"><br /><br />
          &nbsp;&nbsp;&nbsp;* = Required
          </span>
        </td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</div>
</form>
</body>
</html>