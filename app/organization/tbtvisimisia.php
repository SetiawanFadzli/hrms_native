<?php
  	include "function_file/function_getsys.php";
  	getSystem();
	
	$valuemenu="tbtlistvisimisia.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Organization Visi Misi";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistvisimisia.php");exit();}

  	$now=date("Y-m-d");
	$companyid=getMyCookies("companyidatts");

	$valuemenu="tbtlistvisimisia.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Visi Misi";
		
	if(empty($companyid)){
		echo "<script language='javascript'>
			  alert('Company ID Not set...\\nPlease select Company ID first..');	
			  window.location='{$uri}?menu=tbtlistvisimisia.php';
			  </script>";
		exit;
	}
  
  	if ($_POST["save"]){ 
		$visi=$_POST["visi"];  
		$misi=$_POST["misi"];  
		$companyid=$_POST["companyid"];  
		$companyname=$_POST["companyname"];  
		save();
  	}else{
		
		$query="select * from `tbtcompanya` where `companyid`='$companyid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$companyname=$r["companyname"];  
		$branchfrs=@explode(",", $r["branchfr"]);  
		$branchfrids=@explode(",", $r["branchfrid"]); 
		$levelses=@explode(",", $r["levels"]); 
		$branchfr=$branchfrs[1];  
		$branchfrid=$branchfrids[1]; 
		$levels=$levelses[1]; 
		
		$query="select * from `tbtvisimisia` where `companyid`='".$companyid.",".$companyname."'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$visi=$r["visi"];  
		$misi=$r["misi"]; 
	}
  
  	function save(){
		global $companyid;global $companyname;global $visi;global $misi;global $now;global $keico_username;
		global $msg;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $query;global $num; global $uri;
		
		if ($fndmenu>0){
			if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$keyid=$companyid.",".$companyname;
			deleteROW($keyid);
			insertROW();				
			$aktif=1;
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
		}
	
		$hasil=sql_query($query);
		if ($hasil){ 
			if(empty($msg)){
				Log_User("Add/Update", $hal, $companyid);
			
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistvisimisia.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
  	}
	
	function insertROW(){
		global $companyid;global $companyname;global $visi;global $misi;global $now;global $keico_username;
		global $msg;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $query;
		
		$query="insert into `tbtvisimisia` (`companyid`, `visi`, `misi`, `updated`, `username`) Values ";
		$query.="('".$companyid.",".$companyname."', '$visi', '$misi', '$now', '$keico_username')";	
	}
	
	function deleteROW($id){
		$query="delete from `tbtvisimisia` where `companyid` = '$id'";
		
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtvisimisia` where `companyid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
  
  	$property="style='background:#FFF' readonly='readonly'"; 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Vision Mission</title>
<?php echo $grabber; ?>
<script src="ckeditor/ckeditor.js"></script>

<script language="javascript" type="text/javascript">
	function tanyaSave(){
  		if (confirm("Are you sure want to save this data.")){
	  		return true;
  		}else{
	 		 return false;
  		}
	}
</script>
</head>

<body>
<p class="title_top_content">Vision &amp; Mission</p>
<form name="frmVisi" action="<?php echo $uri; ?>?menu=tbtvisimisia.php" method="post">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
                <tr>
                  <td height="30" colspan="4" class="title_in_box2">Company Information</td>
                </tr>
                <tr>
                  <td height="5" colspan="4"></td>
                </tr>
                <tr>
                  <td width="154" height="25"><strong>Company ID</strong></td>
                  <td width="281" ><input name="companyid" type="text" id="companyid" size="35" value="<?php echo $companyid;?>" <?php echo $property;?>></td>
                  <td width="163"><strong>Branch Fr ID</strong></td>
                  <td width="226"><input name="branch2" type="text" id="branch2" size="35" value="<?php echo $branchfrid;?>" <?php echo $property;?>></td>
                </tr>
                <tr>
                  <td height="25"><strong>Company Name</strong></td>
                  <td><input name="companyname" type="text" id="companyname" size="35" value="<?php echo $companyname;?>" <?php echo $property;?>></td>
                  <td><strong>Company Level</strong></td>
                  <td><input name="level" type="text" id="level" size="35" value="<?php echo $levels;?>" <?php echo $property;?>></td>
                </tr>
                <tr>
                  <td height="25"><strong>Branch</strong></td>
                  <td><input name="branch" type="text" id="branch" size="35" value="<?php echo $branchfr;?>" <?php echo $property;?>></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td height="15" colspan="4"></td>
                </tr>
                <tr>
                  <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Vision</td>
                    </tr>
                    <tr>
                      <td height="27"><textarea name="visi" id="visi" cols="55" rows="5" style="width:100%"><?php echo $visi;?></textarea></td>
						<script>
							CKEDITOR.replace('visi');
						</script>
                    </tr>
                  </table>
                  </td>
                </tr>
                <tr>
                  <td height="5" colspan="4"></td>
                </tr>
                <tr>
                  <td colspan="4"> <table width="100%" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
                    <tr>
                      <td bgcolor="#F3F3F3" height="30" class="title_in_box2">Mission</td>
                    </tr>
                    <tr>
                      <td height="27" class="asADS"><textarea name="misi" id="misi" cols="55" rows="5" style="width:100%"><?php echo $misi;?></textarea></td>
						<script>
							CKEDITOR.replace('misi');
						</script>
					</tr>
                  </table>
                  </td>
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
            <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add">
            <input type="submit" name="reload" value="Reload" class="button_other">
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistvisimisia.php'" class="button_delete">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br /></span>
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