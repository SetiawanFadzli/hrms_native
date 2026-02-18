<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";		
	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistdivsetting.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Division ID Setting";

	if($arrmenuread[$fndmenu]!="c"){ header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistdivsetting.php"); exit;}
	
	if($_POST['save'] || $_GET['action']=='change'){
		$companyid=$_POST['companyid'];
		$companyid2=$_POST['companyid2'];
		$type=$_POST['type'];
		$type2=$_POST['type2'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$date2=$_POST['date2'];
		$date3=$_POST['date3'];
		$based=$_POST['based'];
		$desc=$_POST['desc'];
		if($_POST['save']){
			save();
			
		}
		
	}else {
		$companyid2=$_GET['company'];
		$type2=$_GET['type'];
		$date2=$_GET['datefr'];
		$date3=$_GET['datetl'];
		
		
		$query="select * from `tbtdivisionidsetting` where `companyid`='$companyid2' and `type`='$type2' and `datefr`='$date2' and `datetl`='$date3'";
		
		$proses=sql_query($query);
		$ketemu=sql_fetch_array($proses);
		if($ketemu){
			$companyid=$ketemu['companyid'];
			$type=$ketemu['type'];
			$datepicker=$ketemu['datefr'];
			$datepicker2=$ketemu['datetl'];
			$based=$ketemu['based'];
			$desc=$ketemu['desc'];
		}
		
	}
	function save(){
		global $fndmenu;global $arrmenuread;global $arrmenuwrt;global $arrmenuupd;global $hal; global $type;global $type2;global $date;
		global $date2;global $date3;global $datepicker;global $datepicker2;global $desc;global $now;global $keico_username;global $based;
		global $companyid;global $companyid2;
		
		if((!empty($type2) || !empty($date2) || !empty($date3) || !empty($companyid2))&&($_GET['company']<>"")){
			
			if(strtolower($arrmenuupd[$fndmenu])=='c'){
				$akses=1;	
			}else {
				$akses=0;
			}
			
			if($akses==1){
				$query_proses="update `tbtdivisionidsetting` set `companyid`='$companyid', `type`='$type', `datefr`='$datepicker' ,`datetl` ='$datepicker2',
				 `based`='$based' ,`desc`='$desc',";
				$query_proses.=" `updated`='$now', `username`='$keico_username' where `companyid`='$companyid2' and `type`='$type2' and `datefr`='$date2' and 
				`datetl`='$date3'  ";
			}else {
				echo "<script language=\"javascript\">alert('You Dont Have Right to Update Data........')</script>";
			}
			
		}else {
			if(strtolower($arrmenuwrt[$fndmenu])=='c'){
				$akses=1;
			}else {
				$akses=0;
			}
			
			if($akses==1){
				$query_cek=" select * from `tbtdivisionidsetting` where `companyid`='$companyid' and ('$datepicker' between `datefr` and `datetl` )";
				$exec=sql_query($query_cek);
				$ono=sql_fetch_array($exec);
				if(!$ono){
					$query_proses="INSERT INTO  `tbtdivisionidsetting` (`companyid`,`type` ,`datefr`,`datetl`,`based`,`desc`, ";
					$query_proses.=" `updated`, `username` ) VALUES ('$companyid','$type','$datepicker','$datepicker2','$based','$desc',"; 
					$query_proses.=" '$now','$keico_username' ) ";
				}else {
					echo"<script language=\"javascript\">alert(' Data Already Exists Between ".$datepicker." and ".$datepicker2."....')</script> ";
				}
				
			}else {
				echo "<script language=\"javascript\">alert('You Dont Have Right to Insert Data........')</script>";
			}
		}
		
		$hasil=sql_query($query_proses);
		if($hasil){
			echo"<script language=\"javascript\">alert(' Save Process Success....');window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistdivsetting.php'</script> ";
		}else {
			echo"<script language=\"javascript\">alert('Save Process Fail.........')</script> ";
		}
	}
		
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));
	$ArrCompany=Cek_Access_Comp($keico_username);
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Organization -> Process Setting Division ID</title>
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
		return compareDate("datepicker", "datepicker2");
	}
	
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
	}
	function tanya(){
		var a=document.getElementById("type").value;
		var b=document.getElementById("companyid").value;
		if(a =="" || b==""){
			alert('Required Data Is Empty.......');
			return false;
		}
		return cekDate("datepicker","datepicker2");
	}
	
	function CekInput(){
			var a=document.getElementById('based').value;
			var b=document.getElementById('desc').value.replace(" ","");
			var c=b.length;
			
			if(a =="Auto Increment"){
				if(b ==""){
					alert('Cant Empty Format......');
					return false;
				}else {
					if(c > 4){
						alert('Maksimum Four (4) Character........');
						return false;
					}
				}
				
			}
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Division ID Setting</p>
<form name="frmEmpid" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtdivisionidsetting.php&action=change&company=<?php echo $_GET['company'];?>"  method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="800" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="2" colspan="4"></td>
      </tr>
     <tr>
        <td height="27"><strong>Companyid</strong></td>
        <td><select name="companyid" id="companyid">
          <?php
		  if(!empty($companyids)){
			  $comp=explode(",",$companyids);
 			  $query="select * from `tbtcompanya` where `companyname`='$comp[1]'";
 		  }else {
			  $query="select * from `tbtcompanya`"; 
		  }
		 
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			 $compName=$r['companyname'];
			$branch=$r['companyid'].",".$r['companyname'];
			$find=array_search($compName,$ArrCompany);
			if($find){
				
				$ya=($branch==$companyid)?"selected":"";
				echo "<option value='$branch' $ya>  $compName</option>"; 
			}
		  }
		?>
        </select><input type="hidden" name="companyid2" id="companyid2" value="<?php echo $companyid2;?>">
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
    
     <tr>
        <td width="103" height="27" valign="middle"><strong>Type</strong></td>
        <td  align="left">
        <select name="type" id="type" onChange="frmEmpid.submit();">
        <option value="" >== Select One ==</option>
        <?php 
			$ArrType=array(1=>"Auto","Manual");
			for($kr=1;$kr<=count($ArrType);$kr++){
				$ya=($ArrType[$kr]==$type)?"selected":"";
				echo"<option value=\"$ArrType[$kr]\" $ya>$ArrType[$kr]</option>";
			}
		?>
        </select><input type="hidden" name="type2" id="type2" value="<?php echo $type2;?>"><span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
       <tr>
        <td height="27"><strong>Valid Date</strong></td>
        <td   align="left">
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align='top'> 
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp; 
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align='top'>
        <span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="date2" id="date2" value="<?php echo $date2;?>"><input type="hidden" name="date3" id="date3" value="<?php echo $date3;?>">
        </td>
      </tr>
        <?php if(strtolower($type)=='auto'){?>    
      <tr>
        <td height="27"><strong>Based</strong></td>
        <td   align="left">
        <select name="based" id="based"  onChange="frmEmpid.submit();">
               <?php 
			$arrBase=array(1=>"Abbrevation","Auto Increment");
			for($k=1;$k<=count($arrBase);$k++){
				$ya=($arrBase[$k]==$based)?"selected":"";
				echo"<option value=\"$arrBase[$k]\" $ya>$arrBase[$k]</option>";
			}
			?>
        </select>
        </td>
      </tr>
     
      <tr>
      <td height="27"></td>
      <td>
      <span style="color:#F00000">&nbsp;&nbsp;&nbsp;Format</span>&nbsp;&nbsp;<input type="text" id="desc" name="desc" value="<?php echo $desc;?>" onKeyUp="return CekInput();"><span style="color:#F00000">&nbsp;&nbsp;&nbsp;example : xxxx (max 4 )</span>
      </td>
      </tr>
        
      <?php 
	  } ?>
	
     
      
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="800" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="save" class="button_add" id="save" value="  Process  " onClick="return tanya();" />
        <input type="submit" name="clear" class="button_other" id="clear" value="   clear   ">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div><br /><br /><br /><br /><br />
</body>
</html>