<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistannouncementa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Organization Announcement";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$comp1=$companyids;
	
	if($arrmenuread[$fndmenu]!="c"){
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbtlistannouncementa.php");
		exit();
	}
				 
	if($_POST["save"]) {
		$no=$_POST['no'];
		
		if(empty($no)){
			$no="AN".date("YmdHis");
		}
		
		$publish_to="";
		if($_POST['publish_to'][0]<>""){
			$publish_to.=$_POST['publish_to'][0];
		}
		
		if($_POST['publish_to'][1]<>""){
			if(!empty($publish_to))$publish_to.="^_^";
			$publish_to.=$_POST['publish_to'][1];
		}
		
		if($_POST['publish_to'][2]<>""){
			if(!empty($publish_to))$publish_to.="^_^";
			$publish_to.=$_POST['publish_to'][2];
		}
		
		
		$announcement=$_POST['announcement'];
		$subject=$_POST['subject'];
		$company=$_POST['company'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		
		
		
		save();
	
	}elseif($_GET['action']=="change"){
		$announcement=$_POST['announcement'];
		$subject=$_POST['subject'];
		$divisionid=$_POST['divisionid'];
	}else{
		$no=getMyCookies("announcementnoatts");
		$sqlquery="SELECT * FROM `tbtannouncementa` WHERE `announcementno`='$no'";
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$announcement=$data['announcement'];
		$subject=$data['subject'];
		$company=$data['company'];
		$datepicker=$data['datetr'];
		$datepicker2=$data['datetl'];
		$divisionid=$data['divisionid'];
		$depti=$data['deptid'];
		$publishTo=$data['publish_to'];
		$e_publishTo=explode("^_^",$publishTo);
		foreach($e_publishTo as $key => $value){
			if($value=="guest")$publishToGuest=1;
			if($value=="all_employee")$publishToEmp=1;
			if($value=="admin")$publishToAdmin=1;
		}
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $no;global $announcement;global $subject;
		global $company;global $datepicker;global $datepicker2;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $keyname;global $num; global $publish_to; global $divisionid ;global $deptid;
	
		if (getMyCookies("announcementnoatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("announcementnoatts");
				if(strtolower($keyid) != strtolower($no)) {
					cekID($no);
					if($num > 0) {
						echo "<script language='javascript'>alert('Anouncement has used by another Annountcement in list..');</script>";
						$msg="Save process fail.. Anouncement has used by another Annountcement in list..";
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
				
				cekID($no);
				
				if($num > 0) {
					echo "<script language='javascript'>alert('Anouncement has used by another Annountcement in list..');</script>";
					$msg="Save process fail.. Anouncement has used by another Annountcement in list..";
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
	  	if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $no);
				}else{
					Log_User("Update", $hal, getMyCookies("announcementnoatts")." => ".$no);		
				}
				echo "<script language='javascript'>alert('Save process success..'); window.location='". $_SERVER["PHP_SELF"] ."?menu=tbtlistannouncementa.php';</script>";
			}
	  	}else{
			if(empty($msg)){
				$msg="Save process fail.."; 
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $no;global $announcement;global $subject;
		global $company;global $datepicker;global $datepicker2;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $keyname;global $publish_to; global $divisionid; global $deptid;
		
		$query="INSERT INTO `tbtannouncementa` (`announcementno`, `announcement`, `subject`, `company`, `datefr`, ";
		$query.="`datetl`, `publish_to`, `divisionid`, `deptid`, `updated`, `username`) VALUES ('$no', '$announcement', '$subject', '$company', ";
		$query.="'$datepicker', '$datepicker2', '$publish_to', '$divisionid', '$deptid', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtannouncementa` where `announcementno` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtannouncementa` where `announcementno` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
	
	if(empty($datepicker)){
		$datepicker=date("Y-m-d");
	}
	
	if(empty($datepicker2)){
		$datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + 1, date("d"), date("Y")));
	}
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	$companyid=$companyids;
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Announcement</title>
<?php echo $grabber; ?>
<script src="tinymce/tinymce.min.js"></script>
<script type="text/javascript">
tinymce.init({
    selector: "textarea"
 });
</script>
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
		/*var frm=document.forms["frmATTS"];
		var a=frm.announcement.value;
		var b=frm.subject.value;
		var c=frm.company.value;
		
		if(a.replace(" ", "")==""||b.replace(" ", "")==""||c.replace(" ", "")==""){
			alert("Require is empty..");
			return false;
		}else{
			return cekDate("datepicker", "datepicker2");	
		}*/
	}
</script>
</head>

<body>
<p class="title_top_content">Announcement</p>
<form method="POST" name="frmATTS" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtannouncementa.php&action=change">
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" colspan="2" class="title_in_box1">Announcement Information</td>
			</tr>
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
			<tr>
				<td height="27"><strong>Title</strong></td>
				<td>
					<input name="no" type="hidden" id="no" size="34" value="<?php echo $no;?>">
					<input name="announcement" type="text" id="announcement" size="34" value="<?php echo $announcement;?>">
					<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td width="123" height="27" valign="top" style="padding-top:5px">
					<strong>Note</strong>
				</td>
				<td width="713" style="padding-top:3px">
					<textarea name="subject" cols="24" rows="3" id="subject"><?php echo $subject;?></textarea>
					<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			<tr>
				<td height="27">
					<strong>Company</strong>
				</td>
				<td>
					<select name="company">
						<option value="<?php echo $companyids;?>"><?php echo $companyids;?></option>
					</select>
					<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
				</td>
			</tr>
			 <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmATTS.submit();">
		
        <option value="" >*</option>
        <?php 
			
			$sqlquery="SELECT `branchfrid`, `divisionname`, `divisionid` FROM `tbtdivisiona` where `branchfrid`='$companyid' ORDER BY `divisionid` * 1 ASC";
			$sqlquery2="SELECT [branchfrid], [divisionname], [divisionid] FROM [hr_atts].[dbo].[tbtdivisiona] where [branchfrid]='$companyid' ORDER BY [divisionid] * 1 ASC";
			
			$Rquery=sql_query($sqlquery,$sqlquery2);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ono=array_search($divName,$ArrDiv);
				if($ono){
					$ya=($divs == $divisionid)?"selected":"";
					echo "<option value='$divs' $ya> $divs</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
	  <tr>
<td height="27" scope="row"><strong>Department</strong></td>
        <td><select name="deptid" id="deptid">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT `companyid`, `deptid`, `deptname` FROM `tbtdepta` where `companyid`='$companyid' and `branchfrid`='$divisionid'";
			$sqlquery2="SELECT [companyid], [deptid], [deptname] FROM [hr_atts].[dbo].[tbtdepta] where [companyid]='$companyid' and [branchfrid]='$divisionid'";
			$Rquery=sql_query($sqlquery,$sqlquery2);
			while($data=sql_fetch_array($Rquery)){ 
				$deptidName=$data['deptname'];
				$deptids=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptidName,$ArrDept);
				if($ono){
					$ya=(strtolower($deptids) == strtolower($deptid))?"selected":"";
					echo "<option value='$deptids' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
        </select></td>
		</tr>
			<tr>
				<td height="27"><strong>Efective Date</strong></td>
				<td>
					<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> 
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
				</td>
			</tr>
			<tr>
				<td height="27"><strong>Publish To </strong></td>
				
				<td>
				
					<input type="checkbox" name="publish_to[0]" value="admin" <?php if($publishToAdmin<>""){ echo "checked='checked'";}?>/>&nbsp; Admin
					&nbsp;&nbsp;&nbsp;
					<input type="checkbox" name="publish_to[1]" value="all_employee" <?php if($publishToEmp<>""){ echo "checked='checked'";}?>/>&nbsp; All Employee
					&nbsp;&nbsp;&nbsp;
					<input type="checkbox" name="publish_to[2]" value="guest" <?php if($publishToGuest<>""){ echo "checked='checked'";}?>/>&nbsp; Guest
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
			  <th height="5" class="asADS" scope="row"></th>
			</tr>
			<tr>
				<td class="asADS">
					<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
					<input type="submit" name="reload" class="button_other" value="Reload">
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistannouncementa.php'">
					<?php 
					if(!empty($msg)){
						echo "&nbsp;&nbsp;&nbsp;$msg";
					}
					?>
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
</form>
</body>
</html>