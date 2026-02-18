<?php
	include "function_file/function_getsys.php";
	getSystem();
	$valuemenu="tbtlistgrdivisiona.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Organization Division";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){header("location:{$uri}?menu=tbtlistgrdivisiona.php");exit();}
	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$sqlquery_sql_server="SELECT TOP 1 * FROM [dbo].[tbsecusernamea] WHERE [username]='$keico_username'";
	$Rquery=sql_query($sqlquery,$sqlquery_sql);
	while($data=sql_fetch_array($Rquery)){
		$grpmenuaccessa=$data['grpmenuaccessa'];
		$grpcompaccessa=$data['grpcompaccessa'];
		$viewnotcomplete= $data['viewnotcomplete'];
		$viewallemployee= $data['viewallemployee'];
	}
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $company=''; $division=''; $dept=''; $title='';
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";
	$Rquery=sql_query($sqlquery);
	$ArrCompany=array();
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrCompany[$icompany]=$data['sectionname'];
			} 
		}
	}	 
	if($_POST["save"]) {
		$grdivisionname=$_POST['grdivisionname'];
		$branch=$_POST['branch'];
		$grdivisionid=$_POST['grdivisionid'];
		$keyname=$_POST['keyname'];
		
		
		/*if(empty($grdivisionid2)){
			$sekarang=date("Y-m-d");
			// $query_cek="select * from tbtdivisionidsetting where `companyid`='$branchfrid' and ('$sekarang' between `datefr` and `datetl`) order by datefr desc limit 1 ";
			
			// $exec=sql_query($query_cek);
			// $ada=sql_fetch_array($exec);
			if($ada){
				if(strtolower($ada['type'])=='auto'){
					if(strtolower($ada['based'])=='auto increment'){
						$length=strlen(trim($ada['desc']));
						$query_num="select count(grdivisionid) as total, max(substring(grdivisionid,1,".$length.")) as maksimum from `tbtgrdivisiona` where `branch`='$branch' ";

						$proses=sql_query($query_num);
						$ono=sql_fetch_array($proses);
						
						if($ono['total'] > 0){
							$nil=intval($ono['maksimum'])+1;
						}else {
							$nil=1;
						}
						$grdivisionid=sprintf("%0".$length."d",$nil);
						
					}else {
						$nil=trim(ucwords($grdivisionname));
						
						$ketemu=strstr($nil," ");
						if($ketemu)$div=explode(" ",$nil);
						if(!empty($div)){
							$grdivisionid="";
							for($z=0;$z<count($div);$z++){
								if(!empty($div[$z])){
									$grdivisionid.=substr($div[$z],0,1);
								}
							}
						}else {
							$grdivisionid=substr($nil,0,1);
						}
						
					}
				}else {
					$grdivisionid=$_POST['grdivisionid'];					
				}
			}else {
				$grdivisionid=$_POST['grdivisionid'];
				
			}
		}else {
			$grdivisionid=$_POST['grdivisionid'];
			
		}*/
		$rpthide="1, No";
		if($_POST['save']){
			save();
		}
	}else{
		$grdivisionid = getMyCookies("grdivisionidatts");
		$sqlquery="SELECT * FROM `tbtgrdivisiona` WHERE `grdivisionid`='$grdivisionid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$grdivisionid=$data['grdivisionid'];
			$grdivisionname=$data['grdivisionname'];
			$keyname=$data['grdivisionname'];
			$branchfrid=$data['branch'];
			// $rpthide=$data['rpthide'];	
		}			 
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $grdivisionid;global $grdivisionname;global $levels;
		global $rpthide;global $branch;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;global $keyname;global $num; global $uri;
	
		if (getMyCookies("grdivisionidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("grdivisionidatts");
				if(strtolower($keyid) != strtolower($grdivisionid)) {
					cekID($grdivisionid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Division ID has used by another group division in list..');</script>";
						$msg="Save process fail.. Group Division ID has used by another group division in list..";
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
				cekID($grdivisionid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Group Division ID has used by another group division in list..');</script>";
					$msg="Save process fail.. Group Division ID has used by another group division in list..";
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
					Log_User("Add", $hal, $grdivisionid);
				}else{
					Log_User("Update", $hal, getMyCookies("grdivisionidatts")." => ".$grdivisionid);				
			
					
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='{$uri}?menu=tbtlistgrdivisiona.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $grdivisionid;global $grdivisionname; global $levels;
		global $rpthide;global $branch; global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $query;
		
		$query="INSERT INTO `tbtgrdivisiona` (`grdivisionid`, `grdivisionname`, `branch`, `updated`, ";
		$query.="`username`) VALUES ('$grdivisionid', '$grdivisionname', '$branch', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtgrdivisiona` where `grdivisionid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtgrdivisiona` where `grdivisionid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	$skr=date("Y-m-d");
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
?> 
<html>
<head>
<title>Tabel -> Group Division</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("divisionid").value;	
		var b=document.getElementById("divisionname").value;		
		var c=document.getElementById("branchfrid").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ){
			alert ("Required data is empty...");
			return false;
		}		
	}
</script>
</head>

<body>
<p class="title_top_content">Group Division</p>
<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbtgrdivisiona.php&action=change">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Group Division Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Group Division ID</strong></td>
        <td width="786"><input type="text" name="grdivisionid" id="grdivisionid" value="<?php echo $grdivisionid; ?>" <?php echo $read;?>/>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Group Division Name</strong></td>
        <td><input name="grdivisionname" id="grdivisionname" type="text" value="<?php echo $grdivisionname; ?>" size="40" />
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
          <input type="hidden" name="keyname" value="<?php echo $keyname;?>"></td>
      </tr>
      <tr>
        <td height="27"><strong>Branch</strong></td>
        <td><select name="branch" id="branch">
        <option value="">== Select One ==</option>
          <?php
		 
			  $query="select * from `tbtpositiona` WHERE `grade` >='7'"; 
		
	
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			 $compName=$r['descr'];
			$branch=$r['positionid'].",".$r['descr'];
			$branch_name=$r['descr'];
			
				
				$ya=($branch==$branchfrid)?"selected":"";
				echo "<option value='$branch' $ya>$branch_name</option>"; 
			
		  }
		?>
        </select><input type="hidden" name="grdivisionid2" id="grdivisionid2" value="<?php echo $grdivisionid2;?>">
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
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
            <input type="submit" name="save" value="Save" onClick="return tanyasave()" class="button_add" >
            <input type="submit" name="reload" value="Reload" class="button_other">
            <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbtlistgrdivisiona.php'" class="button_delete">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>
