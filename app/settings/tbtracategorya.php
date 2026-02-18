<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$valuemenu="tbtralistcategorya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Category";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtralistcategorya.php");exit();}
	
	$query="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' AND `activestatus`='active'";
	$mysql=sql_query($query);
	$row=sql_fetch_array($mysql);
	$user=$row["grpcompaccessa"];
	$query="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$user' AND `active`='c' ORDER BY `sectionstatus` ASC";
	$mysql=sql_query($query);
	
	while($row=sql_fetch_array($mysql)){
		if(strtolower($row["sectionstatus"]) == strtolower($sectionstatus)){
			$n=0;
			$sectionstatus=$row["sectionstatus"];
		}		
		$n++;
		$ORG=strtolower($row["sectionstatus"]);
		$idORG=$row["sectionid"].",".$row["sectionname"];
		$arrORG[$ORG][$n]=$idORG;
	}

			 
	if($_POST["save"] || $_GET["action"]=="change") {
		$categoryid=$_POST['categoryid'];
		$organization=$_POST['companyid'];
		$categoryname=$_POST['categoryname'];
		$descr=$_POST['descr'];
		$companyid=$_POST['companyid'];
		$positionid=$_POST['positionid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		$empid=$_POST['empid'];
		$name=$_POST['name'];
		$titleid=$_POST['titleid'];
		
		if ($_POST["save"]){
			save();
		}
	}else{
		$categoryid = getMyCookies('categoryidtralist');
		$sqlquery="SELECT * FROM `tbtracategorya` WHERE `categoryid`='$categoryid'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$organization=$data['organization'];
		$categoryname=$data['categoryname'];
		$descr=$data['descr'];
		$positionid=$data['positionid'];
		$divisionid=$data['divisionid'];
		$deptid=$data['deptid'];
		$empid=$data['empid'];
		$titleid=$data['titleid'];		 
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $categoryid;global $categoryname;global $descr;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $organization;
	
		$keyid=$_COOKIE["categoryidtra"];				
		if (!empty($_COOKIE["categoryidtra"])){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){				
				if(strtolower($keyid) != strtolower($categoryid)) {
					cekID($categoryid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Category ID has used by another category in list..');</script>";
						$msg="Save process fail.. Category ID has used by another category in list..";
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
				cekID($categoryid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Category ID has used by another category in list..');</script>";
					$msg="Save process fail.. Category ID has used by another category in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
	  	//convert_query($query);
	  	$hasil=sql_query($query);
	  	if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $categoryid);
				}else{
					Log_User("Update", $hal, $_COOKIE["categoryidtra"]." => ".$categoryid);		
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtralistcategorya.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $categoryid;global $categoryname;global $descr;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $organization;
		global $companyid;global $positionid;global $divisionid;global $deptid;global $empid;global $titleid;

		$query="INSERT INTO `tbtracategorya` (`organization`, `categoryid`, `categoryname`, `descr`, `updated`, `username`";
		$query.=",`companyid`,`positionid`,`divisionid`,`deptid`,`titleid`,`empid`)";
		$query.="VALUES ('$organization', '$categoryid', '$categoryname', '$descr', '$now', '$keico_username'";
		$query.=",'$companyid','$positionid','$divisionid','$deptid','$titleid','$empid')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtracategorya` where `categoryid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtracategorya` where `categoryid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -> Training Category</title>
<?php echo $grabber; ?>
<script type='text/javascript'>
	function tanyasave(){
  		var a=document.getElementById("categoryid").value.replace(" ","");
  		var b=document.getElementById("categoryname").value.replace(" ","");
  		
		if(a=="" || b==""){
			if(a==""){
				document.getElementById("categoryid").setAttribute("style","border-color:#ff0000");
			}else{	
				document.getElementById("categoryid").setAttribute("style","1px solid #CCC");
			}
			if(b==""){
				document.getElementById("categoryname").setAttribute("style","border-color:#ff0000");
			}else{	
				document.getElementById("categoryname").setAttribute("style","1px solid #CCC");
			}
			alert ("Required data is empty...");
			return false;
		}
		
		return cekDate("datepicker", "datepicker2");
	}
</script>
</head>

<body>
<p class="title_top_content">Training Category</p>
<form method="POST" name="frmTRA" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtracategorya.php&action=change">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Category ID</strong></td>
        <td width="713">
			<input name="categoryid" type="text" id="categoryid" size="34" value="<?php echo $categoryid;?> ">
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
         </td>
      </tr>
      <tr>
        <td height="27"><strong>Category Name</strong></td>
        <td>
			<input name="categoryname" type="text" id="categoryname" size="34" value="<?php echo $categoryname;?>">
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
		</td>
      </tr>
      <tr>
        <td valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:3px">
        <textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>

  </div>
  <div style="clear:both; height:10px;"></div>
<table width="850" border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
          <tr>
            <td height="30" colspan="4" class="title_in_box2">Used to</td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
          <tr>
            <td width="138" height="27"><strong>Company</strong></td>
            <td width="307" style="padding:0">
				<input type="text" value="<?php echo $companyids;?>" readonly size="39"/>
			</td>
            <td width="122" height="27"><strong>Department</strong></td>
            <td width="281" style="padding:0"><?php
				$positions=@explode(",", $positionid);
				$posid=$positions[0];
				
				if(strtolower($keico_username)!="everyone"){

			?>
              <select name="deptid" id="deptid" onChange="frmTRA.submit();">
                <?php 
				//if(strtolower($posid) != "director" && strtolower($posid) != "general manager" ){
				$sqlquery="SELECT * FROM `tbtpositiona` WHERE `positionid`='$posid' LIMIT 1";
				$Rquery=sql_query($sqlquery);
				while($data=sql_fetch_array($Rquery)){
					$levelpos=$data['grade'];
				}
				
				if($levelpos<=5){
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid'";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$dept=$data['deptid'].','.$data['deptname'];
						//$fnd=@array_search($dept, $arrORG["dept"]);
						//if (!empty($fnd)){
							$ya=(strtolower($dept)== strtolower($deptid))?"selected":"";
							echo "<option value=\"$dept\" $ya> $dept</option>";
						//}
					} 
				}else if(trim($posid)==""){
					echo "<option value=\"\"></option>";
				}else{
					echo "<option value=\"\"> All Branch</option>";
				}
			?>
              </select>
              <?php
				}else{
					if($levelpos>5){
						echo "<input type=\"text\" name=\"deptid2\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
						echo "<input type=\"hidden\" name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}else{
						echo "<input name=\"deptid\" value=\"$deptid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}
				}
			?></td>
          </tr>
          <tr>
            <td height="27"><strong>Position</strong></td>
            <td style="padding:0"><?php								
				if(strtolower($keico_username)!="everyone"){
			?>
              <select name="positionid" id="positionid" onChange="frmTRA.submit();">
                <option value=""></option>
                <?php 		

//***************************************************************************************
				$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
				$Rquery=sql_query($sqlquery);
				$n=0;
				while($data=sql_fetch_array($Rquery)){
					$n++;
					$arrPos[$n]=$data['positionid'].",".$data['descr'];
				}
//***************************************************************************************

				for($i=1;$i<=count($arrPos);$i++){ 
					$pos=$arrPos[$i];
					$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
					echo "<option value=\"$pos\" $ya> $pos</option>";
				} 
			?>
              </select>
              <?php
				}else{
					echo "<input type=\"text\" name=\"positionid\" value=\"$positionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
				}
			?></td>
            <td height="27"><strong>Title</strong></td>
            <td style="padding:0"><?php
				$positions=@explode(",", $positionid);
				$posid=$positions[0];
				if(strtolower($keico_username)!="everyone"){
			?>
              <select name="titleid" id="titleid">
                <?php 	
				//if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || 
				//	strtolower($posid) == "manager" || trim($posid) != ""){
				if($levelpos>5){

					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbttitlea` where `positionid` = '$positionid' order by `titleid` asc";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$title=$data['titleid'].','.$data['titlename'];
						//$fnd=@array_search($title, $arrORG["title"]);
						//if (!empty($fnd)){
							$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
							echo "<option value=\"$title\" $ya> $title</option>";
						//}
					} 				
				}else if($levelpos<=5){
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' order by `titleid` asc";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$title=$data['titleid'].','.$data['titlename'];
						//$fnd=@array_search($title, $arrORG["title"]);
						//if (!empty($fnd)){
							$ya=(strtolower($title) == strtolower($titleid))?"selected":"";
							echo "<option value=\"$title\" $ya> $title</option>";
						//}
					} 
				}else if(trim($posid)==""){
					echo "<option value=\"\"></option>";
				}else{
					echo "<option value=\"\"> All Branch</option>";
				}
			?>
              </select>
              <?php
				}else{
					//if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || 
					//strtolower($posid) == "manager" || trim($posid) != ""){
					if($levelpos>5){
						echo "<input type=\"text\" name=\"titleid2\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
						echo "<input type=\"hidden\" name=\"titleid\" value=\"$titleid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}else{
						echo "<input type=\"text\" name=\"titleid\" value=\"$titleid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}
				}
			?></td>
          </tr>
          <tr>
            <td height="27"><strong>Division</strong></td>
            <td style="padding:0"><?php
				$positions=@explode(",", $positionid);
				$posid=$positions[0];
				
				if(strtolower($keico_username)!="everyone"){
			?>
              <select name="divisionid" id="divisionid" onChange="frmTRA.submit();">
                <?php 				
				//if(strtolower($posid) == "director" || strtolower($posid) == "general manager"){
				if($levelpos>5){
					echo "<option value=\"\"> All Branch</option>";
				}else{
					echo "<option value=\"\"></option>";
					$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
					$Rquery=sql_query($sqlquery);

					while($data=sql_fetch_array($Rquery)){ 
						$div=$data['divisionid'].','.$data['divisionname'];
						//$fnd=@array_search($div, $arrORG["division"]);
						//if (!empty($fnd)){
							$ya=(strtolower($div)== strtolower($divisionid))?"selected":"";
							echo "<option value=\"$div\" $ya> $div</option>";
						//}
					}
				}
			?>
              </select>
              <?php
				}else{
				//if(strtolower($posid) == "director" || strtolower($posid) == "general manager" || 
				//	strtolower($posid) == "manager" || trim($posid) != ""){
				if($levelpos>5){
						echo "<input type=\"text\" name=\"divisionid\" value=\"All Branch\" size=\"34\" style=\"background:#FFF;\" readonly />";
						echo "<input type=\"hidden\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}else{
						echo "<input type=\"text\" name=\"divisionid\" value=\"$divisionid\" size=\"34\" style=\"background:#FFF;\" readonly />";
					}
				}
			?></td>
            <td height="27"><strong>Emp ID</strong></td>
            <td height="27"><input name="empid" type="text" id="empid" onKeyPress="return EmailValue(event)" value="<?php echo $empid; ?>" size="34" maxlength="42"/></td>
          </tr>
          <tr>
            <td height="27">&nbsp;</td>
            <td style="padding:0">&nbsp;</td>
            <td height="27"><strong>Name</strong></td>
            <td height="27"><input name="name" type="text" id="name" onKeyPress="return EmailValue(event)" value="<?php echo $name; ?>" size="34" maxlength="42"/></td>
          </tr>
          <tr>
            <td height="5" colspan="4"></td>
          </tr>
        </table>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtralistcategorya.php'">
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