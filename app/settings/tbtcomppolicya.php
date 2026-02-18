<?php
	include "function_file/function_getsys.php";
	
	getSystem();
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$valuemenu="tbtlistcomppolicya.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Organization Company Policy";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistcomppolicya.php");exit();}
	
	$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
	$Rquery=sql_query($sqlquery);
	$data=sql_fetch_array($Rquery);
	$grpmenuaccessa=$data['grpmenuaccessa'];
	$grpcompaccessa=$data['grpcompaccessa'];
	$viewnotcomplete= $data['viewnotcomplete'];
	$viewallemployee= $data['viewallemployee'];
	
	$icompany=0; $idivision=0; $idept=0; $ititle=0; $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); $title='';
	$sqlquery="SELECT * FROM `tbseccompaccessa` WHERE `grpcompaccessa`='$grpcompaccessa'";

	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){
		if ($data['active']=='c'){
			if ($data['sectionstatus']=="company") {
				$icompany++; 
				$ArrComp[$icompany]=$data['sectionname'];
			} else if ($data['sectionstatus']=="division") {
				$idivision++; 
				$ArrDiv[$idivision]=$data['sectionname'];
			} else if ($data['sectionstatus']=="dept") {
				$idept++;
				$ArrDept[$idept]=$data['sectionname'];
			} 
		}
	} 
			 
	if($_POST["save"] || $_GET['action']=='change') {
		$no=$_POST['no'];
		$policyname=$_POST['policyname'];
		$content=$_POST['content'];
		$company=$_POST['company'];
		$organization=$_POST['organization'];
		$about=$_POST['about'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		if($_POST['save']){
			save();
		}
	}else{
		$no = getMyCookies("policynoatts");
		$sqlquery="SELECT * FROM `tbtcomppolicya` WHERE `policyno`='$no'";
		
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$policyname=$data['policyname'];
		$content=$data['content'];
		$company=$data['company'];
		$organization=$data['organization'];
		$about=$data['about'];	 
		$datepicker=$data['datefr'];
		$datepicker2=$data['datetl'];
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $no;global $policyname;global $content;
		global $company;global $organization;global $about;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $keyname;global $num;global $datepicker;
		global $datepicker2;
	
		if (getMyCookies("policynoatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("policynoatts");
				if(strtolower($keyid) != strtolower($policyno)) {
					cekID($policyno);
					if($num > 0) {
						echo "<script language='javascript'>alert('Policy No has used by another Company Policy in list..');</script>";
						$msg="Save process fail.. Policy No has used by another Company Policy in list..";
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
				cekID($policyno);
				if($num > 0) {
					echo "<script language='javascript'>alert('Policy No has used by another Company Policy in list..');</script>";
					$msg="Save process fail.. Policy No has used by another Company Policy in list..";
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
					Log_User("Add", $hal, $policyno);
				}else{
					Log_User("Update", $hal, getMyCookies("policynoatts")." => ".$policyno);		
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistcomppolicya.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $no;global $policyname;global $content;
		global $company;global $organization;global $about;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $keyname;global $datepicker;
		global $datepicker2;
		
		$query="INSERT INTO `tbtcomppolicya` (`policyno`, `policyname`, `content`, `company`, `organization`, ";
		$query.="`about`, `datefr`, `datetl`, `updated`, `username`) VALUES ('$no', '$policyname', '$content', '$company', ";
		$query.="'$organization', '$about', '$datepicker', '$datepicker2', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtcomppolicya` where `policyno` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtcomppolicya` where `policyno` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + 1, date("d"), date("Y")));
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Company Policy</title>
<?php echo $grabber; ?>
<script language="javascript">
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
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate(varID, varID2);
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
	}
	
	function tanyasave(){		
		var frm=document.forms["frmATTS"];
		var a=frm.no.value;
		var b=frm.policyname.value;
		var c=frm.content.value;
		var d=frm.company.value;
		var e=frm.organization.value;
		//var f=frm.about.value;
		
		if(a.replace(" ", "")==""||b.replace(" ", "")==""||c.replace(" ", "")==""||d.replace(" ", "")==""||e.replace(" ", "")==""){
			alert("Required is empty..");
			return false;
		}else{
			return cekDate("datepicker", "datepicker2");	
		}
	}
</script>
<script src="ckeditor/ckeditor.js"></script>
</head>

<body>
<p class="title_top_content">Company Policy Setting</p>
<form method="POST" name="frmATTS" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtcomppolicya.php&action=change">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Company Policy Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27"><strong>Policy Number</strong></td>
        <td>
		<?php
		if(isset($_GET['action'])){
			if($_GET['action']=="edit"){
				$readon="readonly='readonly'";
			}else{
				$readon="";
			}
		}
		?>
        <input <?php echo $readon;?> name="no" type="text" id="no" size="34" value="<?php echo $no;?>">
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Policy Name</strong></td>
        <td width="713">
        <select name="policyname">
        <option value=""> ===Select One=== </option>
		<?php
			$query="select DISTINCT(`modulename`) from `tbsecmenulista` order by `modulename` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$polname=ucfirst(strtolower($r['modulename']));
				$ya=(strtolower($polname)==strtolower($policyname))?"selected":"";					
				echo "<option value=\"$polname\" $ya> $polname</option>";
			}
		?>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:5px"><strong>Policy Content</strong></td>
        <td style="padding-top:3px">
        <textarea name="content" id="content" cols="25" rows="3"><?php echo $content;?></textarea>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Company</strong></td>
        <td>
        <select name="company" onChange="frmATTS.submit();">
        <option value=""> ===Select One=== </option>
        <?php
			$pecah_company=explode(",",$companyids);
			$id_company=$pecah_company[0];
			$query="select * from `tbtcompanya` where `companyid`='$id_company' order by `companyid` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$compName=$r['companyname'];
				$comp=$r['companyid'].",".$r['companyname'];
				$comp_name=$r['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($comp)==strtolower($company))?"selected":"";					
					echo "<option value=\"$comp\" $ya>$comp_name</option>";
				}
			}
		?>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Organization</strong></td>
        <td>
        <select name="organization">
        <option value=""> ===Select One=== </option>
        <?php
			$query="select * from `tbtdivisiona` where `branchfrid`='$company' order by `divisionid` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$divName=$r['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$selects=@explode(", ", $organization);
					if(empty($selects[1])) $select=$selects[0]; else $select=$selects[1];
					
					$mydiv=$r['divisionid'].",".$r['divisionname'];
					$mydiv_name=$r['divisionname'];
					$div=$r['divisionid'];
					
					$query="select * from `tbtdepta` where `branchfrid`='$mydiv' and `companyid`='$company' order by `deptid` asc";
					$mysql2=sql_query($query);
					$num=sql_num_rows($mysql2);
					
					if($num==0){
						$ya=(strtolower($div)==strtolower($select))?"selected":"";
						
						echo "<option label=\"$mydiv' value=\"$div\" $ya>$mydiv_name</option>";
					}else{
						echo "<optgroup label=\"$mydiv\">";
						
						while($r2=sql_fetch_array($mysql2)){
							$deptName=$r2['deptname'];
							$ono=array_search($deptName,$ArrDept);
							if($ono){
								$mydept=$r2['deptid'].",".$r2['deptname'];
								$mydept_name=$r2['deptname'];
								$dept=$r2['deptid'];
								$ya=(strtolower($dept)==strtolower($select))?"selected":"";
								
								echo "<option label=\"$mydept\" value=\"$div, $dept\" $ya>$mydept_name</option>";
							}
						}
						
						echo "</optgroup>";
					}
				}
			}
		?>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td style="padding-top:3px">
        <textarea name="about" id="about" cols="25" rows="3"><?php echo $about;?></textarea>
		 <script>
			CKEDITOR.replace('about');
			</script>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Effective Date</strong></td>
        <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> 
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top"></td>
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
            <input type="submit" name="save" class="button_add" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="  reload  ">
            <input type="button" name="cancel" class="button_delete" value="  cancel  " onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistcomppolicya.php'">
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