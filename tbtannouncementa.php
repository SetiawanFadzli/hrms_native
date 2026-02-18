<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistannouncementa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Organization Announcement";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbtlistannouncementa.php");exit();}
				 
	if($_POST["save"]) {
		$no=$_POST['no'];
		if(empty($no)) $no="AN".date("YmdHis");
		$announcement=$_POST['announcement'];
		$subject=$_POST['subject'];
		$company=$_POST['company'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		
		save();
	}else{
		$no=getMyCookies("announcementnoatts");
		$sqlquery="SELECT * FROM `hr_atts`.`tbtannouncementa` WHERE `announcementno`='$no'";
		$Rquery=@mysql_query($sqlquery);
		$data=@mysql_fetch_array($Rquery);
		$announcement=$data['announcement'];
		$subject=$data['subject'];
		$company=$data['company'];
		$datepicker=$data['datetr'];
		$datepicker2=$data['datetl'];
	} 
	
	function save() {
		global $keico_username;global $now;global $msg;global $no;global $announcement;global $subject;
		global $company;global $datepicker;global $datepicker2;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $keyname;global $num;
	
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

	  	$hasil=@mysql_query($query);
	  	if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $no);
				}else{
					Log_User("Update", $hal, getMyCookies("announcementnoatts")." => ".$no);		
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='tbtlistannouncementa.php';</script>";
			}
	  	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $no;global $announcement;global $subject;
		global $company;global $datepicker;global $datepicker2;global $fndmenu;global $arrmenuupd;
		global $arrmenuwrt;global $hal;global $query;global $keyname;
		
		$query="INSERT INTO `hr_atts`.`tbtannouncementa` (`announcementno`, `announcement`, `subject`, `company`, `datefr`, ";
		$query.="`datetl`, `updated`, `username`) VALUES ('$no', '$announcement', '$subject', '$company', ";
		$query.="'$datepicker', '$datepicker2', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `hr_atts`.`tbtannouncementa` where `announcementno` = '$id'";
		@mysql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `hr_atts`.`tbtannouncementa` where `announcementno` = '$id'";
		$mysql=@mysql_query($Rquery);
		$num=@mysql_num_rows($mysql);
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m") + 1, date("d"), date("Y")));
?> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Announcement</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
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
		var a=frm.announcement.value;
		var b=frm.subject.value;
		var c=frm.company.value;
		
		if(a.replace(" ", "")==""||b.replace(" ", "")==""||c.replace(" ", "")==""){
			alert("Require is empty..");
			return false;
		}else{
			return cekDate("datepicker", "datepicker2");	
		}
	}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Announcement</span></p>
<form method="POST" name="frmATTS" action="tbtannouncementa.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Announcement Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27"><strong>Announcement</strong></td>
        <td>
        <input name="no" type="hidden" id="no" size="34" value="<?php echo $no;?>">
        <input name="announcement" type="text" id="announcement" size="34" value="<?php echo $announcement;?>">
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td width="123" height="27" valign="top" style="padding-top:5px"><strong>Subject</strong></td>
        <td width="713" style="padding-top:3px">
        <textarea name="subject" cols="24" rows="3" id="subject"><?php echo $subject;?></textarea>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Company</strong></td>
        <td>
        <select name="company">
        <option value=""> ===Select One=== </option>
        <?php
			$query="select * from `hr_atts`.`tbtcompanya` order by `companyid` asc";
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$comp=$r['companyid'].",".$r['companyname'];
				$ya=(strtolower($comp)==strtolower($company))?"selected":"";					
				echo "<option value=\"$comp\" $ya> $comp</option>";
			}
		?>
        </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Efective Date</strong></td>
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
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" value="  reload  ">
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbtlistannouncementa.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Require</span>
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