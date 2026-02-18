<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbtlistcutoffa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Cut Off";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$company=Cek_Access_ListComp("`tbtcompanya`.`companyname`",getMyCookies('keico_username')); //get nama company
	
	$now=date("Y-m-d");
	if ($_POST["save"]){
		$groupid=$_POST["groupid"];
		$startcut1=$_POST["startcut1"];
		$endcut1=$_POST["endcut1"];
		$startcut2=$_POST["startcut2"];
		$endcut2=$_POST["endcut2"];
		$startcut3=$_POST["startcut3"];
		$endcut3=$_POST["endcut3"];
		$companyid=$_POST["companyid"];
		
		if (getMyCookies("groupidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("groupidatts");
				if(strtolower($keyid) != strtolower($groupid)) {
					cekID($groupid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Group ID has used by another group cut off in list..');</script>";
						$msg="Save process fail.. Group ID has used by another group cut off in list..";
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
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($groupid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Group ID has used by another group cut off in list..');</script>";
					$msg="Save process fail.. Group ID has used by another group cut off in list..";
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
					Log_User("Add", $hal, $bankid);
				}else{
					Log_User("Update", $hal, getMyCookies("groupidatts")." => ".$bankid);
				}
				
				echo "<script language='javascript'>
						alert('Save process success..'); 
					  	window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistcutoffa.php';
					  </script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}else{	
		$groupid=getMyCookies('groupidatts');
		$query="SELECT * FROM `tbtcutoffa` where `groupid`='$groupid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		$startcut1=$r["start1_daily"];
		$endcut1=$r["end1_daily"];
		
		$startcut2=$r["start2_daily"];
		$endcut2=$r["end2_daily"];
		
		$startcut3=$r["start_monthly"];
		$endcut3=$r["end_monthly"];
	}
	
	function insertROW(){
		global $keico_username; global $now; global $startcut3; global $endcut3; global $startcut1; global $endcut1;
		global $startcut2; global $endcut2; global $companyid; global $groupid; global $query;
		
		$query="INSERT INTO `tbtcutoffa` (`groupid`, `start_monthly`, `end_monthly`, `start1_daily`, `end1_daily`, 
				`start2_daily`, `end2_daily`, `updated`, `username`, `companyid`, `enabledmonthly`, `enableddaily`) 
				VALUES ('$groupid', '$startcut3', '$endcut3', '$startcut1', '$endcut1', '$startcut2', '$endcut2', '$now', 
				'$keico_username', '$companyid', 'c', 'c')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtcutoffa` where `groupid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtcutoffa` where `groupid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	$startcut1=(empty($startcut1))?"26":$startcut1;
	$endcut1=(empty($endcut1))?"10":$endcut1;
	$startcut2=(empty($startcut2))?"11":$startcut2;
	$endcut2=(empty($endcut2))?"25":$endcut2;
	$startcut3=(empty($startcut3))?"26":$startcut3;
	$endcut3=(empty($endcut3))?"25":$endcut3;
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Cut Off</title>
<?php echo $grabber; ?>
</head>

<body id="content">
<p class="title_top_content">Cut Off</p>
<form name="frmATTS" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtcutoffa.php&page=1">
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">  	
    <tr>
      <td height="30" colspan="4" class="title_in_box2">Cut Off Information</td>
    </tr>
    <tr>
      <td height="5" width="135"><strong>Group ID</strong></td>
	  <?php
	  if(isset($_GET['action'])){
		if($_GET['action']=="edit"){
			$readon="readonly='readonly'";
		}else{
			$readon="";
		}
	  }
	  ?>
      <td colspan="3">
     	<input <?php echo $readon;?> type="text" name="groupid" id="groupid" value="<?php echo $groupid; ?>" size="35" />
      </td>
    </tr>
    <tr>
      <td height="5" width="135"><strong>Company</strong></td>
      <td colspan="3">
      <select name="companyid" id="companyid" onChange="frmATTS.submit();">
            <?php 
				$sqlquery="SELECT * FROM `tbtcompanya` where $company";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){ 
					$company=$data['companyid'].','.$data['companyname'];
					$compName=$data['companyname'];
					echo "<option value=\"$company\" selected>$compName</option>";
				} 
			?>
            </select><br /><br />
      </td>
    </tr>
    <tr>
    	<td colspan="4" height="10"></td>
    </tr>
    <tr>
      <td colspan="3" height="30" width="350" valign="top">
      <strong>Daily</strong><br /><br />
      <table width="225" border="0" cellspacing="0" cellpadding="0" style="margin-left: 20px; margin-right: 255px;">
        <tr bgcolor="#F9F9F9">
          <td width="27" height="30" align="center" style="border:1px solid #CCCCCC; border-right:0;">&nbsp;</td>
          <td width="106" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>Start</strong></td>
          <td width="117" align="center" style="border:1px solid #CCCCCC;"><strong>End</strong></td>
        </tr>
        <tr>
          <td height="30" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><strong>1</strong></td>
          <td height="40" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">
          <select name="startcut1">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $startcut1)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
          <td height="40" align="center" style="border:1px solid #CCCCCC; border-top:0;">
          <select name="endcut1">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $endcut1)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td height="30" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><strong>2</strong></td>
          <td height="40" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">
          <select name="startcut2">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $startcut2)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
          <td align="center" style="border:1px solid #CCCCCC; border-top:0;">
          <select name="endcut2">
          <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $endcut2)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
		  ?>
          </select>
          </td>
        </tr>
      </table></td>
      <td valign="top" style="line-height:25px; color:#F00; font-weight:bold;">Default Value :
        <table border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td height="20" style="color:#F00; font-weight:bold; padding:0 0 0 20px;">1.</td>
            <td style="color:#F00; font-weight:bold;">Start -&gt; 26</td>
          </tr>
          <tr>
            <td height="20" style="color:#F00; font-weight:bold; padding:0 0 0 20px;">&nbsp;</td>
            <td style="color:#F00; font-weight:bold;">End -&gt; 10</td>
          </tr>
          <tr>
            <td height="20" align="right" style="color:#F00; font-weight:bold; padding:0 0 0 20px;">2.</td>
            <td style="color:#F00; font-weight:bold;">Start -&gt; 11</td>
          </tr>
          <tr>
            <td height="20" style="color:#F00; font-weight:bold; padding:0 0 0 20px;">&nbsp;</td>
            <td style="color:#F00; font-weight:bold;">End -&gt; 25</td>
          </tr>
        </table></td>
    </tr>
    <tr>
    	<td colspan="4" height="10"></td>
    </tr>
    <tr>
      <td height="30" colspan="3" valign="top"><strong>Monthly</strong><br />
        <br />
        <table width="225" border="0" cellspacing="0" cellpadding="0" style="margin-left: 20px;">
          <tr bgcolor="#F9F9F9">
            <td width="27" height="30" align="center" style="border:1px solid #CCCCCC; border-right:0;">&nbsp;</td>
            <td width="106" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>Start</strong></td>
            <td width="117" align="center" style="border:1px solid #CCCCCC;"><strong>End</strong></td>
          </tr>
          <tr>
            <td height="30" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><strong>1</strong></td>
            <td height="40" align="center" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">
            <select name="startcut3">
            <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $startcut3)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			?>
            </select>
            </td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;">
            <select name="endcut3">
            <?php
		  	for($i=1; $i <= 31; $i++){
				$ya=($i == $endcut3)?"selected":"";
				$no=(strlen($i) == 1)?"0".$i:$i;
				echo "<option value=\"$i\" $ya> $no&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</optioon>";
			}
			?>
            </select>
            </td>
          </tr>
        </table></td>
      <td valign="top" style="line-height:25px; color:#F00; font-weight:bold;">Default Value :
        <table border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td height="20" align="right" style="color:#F00; font-weight:bold; padding:0 0 0 20px;">1.</td>
            <td style="color:#F00; font-weight:bold;">Start -&gt; 26</td>
          </tr>
          <tr>
            <td height="20" style="color:#F00; font-weight:bold; padding:0 0 0 20px;">&nbsp;</td>
            <td style="color:#F00; font-weight:bold;">End -&gt; 25</td>
          </tr>
        </table></td>
    </tr>
    <tr>
      <td colspan="4" height="5"></td>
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
      <td class="asADS">
      <input name="save" type="submit" class="button_add" value="Save Setting" onClick="return tanyaSave()">
      <input name="reload" type="submit" class="button_other" value="Reload">
      <?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?></td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
  </div>
</form>
</body>
</html>