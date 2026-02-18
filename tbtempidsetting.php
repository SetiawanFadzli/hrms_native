<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	//require "function_file/function_getcutoff.php";	
	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistempsetting.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee ID Setting";

	if($arrmenuread[$fndmenu]!="c"){ header("location:tbtlistempsetting.php"); exit;}
	
	if($_POST['save'] || $_GET['action']=='change'){
		$type=$_POST['type'];
		$type2=$_POST['type2'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$date2=$_POST['date2'];
		$date3=$_POST['date3'];
		$based=$_POST['based'];
		$companyid=$_POST['companyid'];
		$companyid2=$_POST['companyid2'];
		for($k=1;$k<=10;$k++){
			$desc[$k]=$_POST['desc'.$k];
			$real[$k]=$_POST['real'.$k];
		}
		
		if($_POST['save']){
			save();
			
		}
		
	}else {
		$type2=$_GET['type'];
		$date2=$_GET['datefr'];
		$date3=$_GET['datetl'];
		$companyid2=$_GET['companyid'];
		
		$query="select * from `hr_atts`.`tbtempidsetting` where `type`='$type2' and datefr='$date2' and datetl='$date3' and 
		companyid='$companyid2' ";
		$proses=@mysql_query($query);
		$ketemu=@mysql_fetch_array($proses);
		if($ketemu){
			$type=$ketemu['type'];
			$datepicker=$ketemu['datefr'];
			$datepicker2=$ketemu['datetl'];
			$based=$ketemu['based'];
			$companyid=$ketemu['companyid'];
			for($l=1;$l<=10;$l++){
				$desc[$l]=$ketemu['desc'.$l];
				$real[$l]=$ketemu['real'.$l];
			}
			
		}
		
	}
	function save(){
		global $fndmenu;global $arrmenuread;global $arrmenuwrt;global $arrmenuupd;global $hal; global $type;global $type2;global $date;
		global $date2;global $date3;global $datepicker;global $datepicker2;global $desc;global $real;global $num;global $now;
		global $keico_username;global $based;global $companyid;global $companyid2;
		
		if(!empty($type2) || !empty($date2) || !empty($date3) || !empty($companyid2)){
			if(strtolower($arrmenuupd[$fndmenu])=='c'){
				$akses=1;	
			}else {
				$akses=0;
			}
			
			if($akses==1){
				$query_proses="update `hr_atts`.`tbtempidsetting` set `type`='$type', `datefr`='$datepicker' ,`datetl` ='$datepicker2',
				 `based`='$based' ,`companyid`='$companyid',";
				for($j=1;$j<=10;$j++){
					$query_proses.= " `desc".$j."`= ' ".$desc[$j]."' , `real".$j."` = '".$real[$j]."', ";	
				}
				$query_proses.=" `updated`='$now', `username`='$keico_username' where `type`='$type2' and `datefr`='$date2' and 
				`datetl`='$date3' and companyid='$companyid2' ";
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
				$query_cek=" select * from `hr_atts`.`tbtempidsetting` where '$datepicker' between `datefr` and `datetl` and `companyid`='$companyid' limit 1";
				$exec=@mysql_query($query_cek);
				$ono=@mysql_fetch_array($exec);
				if(!$ono){
					$query_proses="INSERT INTO  `hr_atts`.`tbtempidsetting` (`type` ,`datefr`,`datetl`,`based`, `companyid`,";
					for($j=1;$j<=10;$j++){
						$query_proses.= " `desc".$j."` , `real".$j."` , ";	
					}
					$query_proses.=" `updated`, `username` ) VALUES ('$type','$datepicker','$datepicker2','$based','$companyid',"; 
					for($k=1;$k<=10;$k++){
						$query_proses.= " '".$desc[$k]."' , ' ".$real[$k]."' , ";	
					}
					$query_proses.=" '$now','$keico_username' ) ";
				}else {
					echo"<script language=\"javascript\">alert(' Data Companyid Already Exists Between ".$datepicker." and ".$datepicker2."....')</script> ";
				}
				
			}else {
				echo "<script language=\"javascript\">alert('You Dont Have Right to Insert Data........')</script>";
			}
		}
		//echo $query_proses."</br>";
		$hasil=@mysql_query($query_proses);
		if($hasil){
			echo"<script language=\"javascript\">alert(' Save Process Success....');window.location='tbtlistempsetting.php'</script> ";
		}else {
			echo"<script language=\"javascript\">alert('Save Process Fail.........')</script> ";
		}
	}
		
//var_dump($desc);	
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Process Setting Employee ID</title>
<link href="style/style.css" media="screen" rel="stylesheet" type="text/css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/event_keypress.js"></script>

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
			alert('Select Setting Type and Company First.......');
			return false;
		}
		return cekDate("datepicker","datepicker2");
	}
	
	function CekInput(){
		for(i=1;i<=10;i++){
			var a=document.getElementById('desc'+i).value.replace(" ","");
			var b=document.getElementById('real'+i).value.replace(" ","");
			var c=b.length;
			
			if(a !=""){
				if(b !=""){
					if (a=='Year'){
						if(c > 4){
							alert ('Maksimum  Four (4) Character.....');
							return false;
						}
					}else if (a=='Month'){
						if(c > 2){
							alert ('Maksimum Two (2) Character.....');
							return false;
						}
					}else if (a=='Day'){
						if(c > 2){
							alert ('Maksimum Two (2) Character.....');
							return false;
						}
					}else if (a=='Separator'){
						if (c > 1){
							alert ('Fill One Character Only.....');
							return false;
						}
					}
					
				}else {
					alert(' Cant Empty Value If You Choose One.....');
					return false;
				}
			}
			
		}
	}
	
	
</script>
</head>

<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Employee ID Settings</span></p>
<form name="frmEmpid" action="tbtempidsetting.php?action=change"  method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="986" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filtering Report</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="103" height="27" valign="middle"><strong>Companyid</strong></td>
        <td colspan="3" align="left">
        <select name="companyid" id="companyid">
        <option value="" >== Select One ==</option>
        <?php 
			$query_comp="select * from `hr_atts`.`tbtcompanya` order by companyid asc ";
			$exec_comp=@mysql_query($query_comp);
			while($data=@mysql_fetch_array($exec_comp)){
				$company=$data['companyid'].",".$data['companyname'];
				$ya=($company==$companyid)?"selected":"";
				echo"<option value=\"$company\" $ya>$data[companyname]</option>";
			}
		?>
        </select><input type="hidden" name="companyid2" id="companyid2" value="<?php echo $companyid2;?>"><span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        </td>
      </tr>
    
     <tr>
        <td width="103" height="27" valign="middle"><strong>Type</strong></td>
        <td colspan="3" align="left">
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
        <td  colspan="3" align="left">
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
        <td  colspan="3" align="left">
        <select name="based" id="based">
               <?php 
			$arrBase=array(1=>"Hiredate","Inputdate");
			for($k=1;$k<=count($arrBase);$k++){
				$ya=($arrBase[$k]==$based)?"selected":"";
				echo"<option value=\"$arrBase[$k]\" $ya>$arrBase[$k]</option>";
			}
			?>
        </select>
        </td>
      </tr>
      
      <tr>
      <td colspan="3" height="15"></td>
      <td width="521" rowspan="10" align="left" valign="top"> <p><span style="color:#F00000"></span>Example : Format : A-9901-0001</p>
        <p> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;A-year(2 digit) Month (2 digit)- Ordinary Number (4 digit)</p>
          <p>Cara Pengisian : 1. Choose Fixed Character And Fill With A</p>
          <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2. Choose Separator And Fill With -</p>
          <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3. Choose Year And Fill With YY (Maksimal 4 character)</p>
            <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4. Choose Month And Fill With MM (Maksimal 2 character)</p>
              <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;5. Choose Separator And Fill With -</p>
                <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;6. Choose Number And Fill With  XXXX </p></td>
      </tr>
       <tr>
      <td colspan="3" height="27"><strong>Employee ID Setting </strong></td>
      </tr>
      <?php for ($n=1;$n<=10;$n++){
		   
			
		  ?>
    
       <tr>
        <td height="27" align="right" style="padding:1px"><?php echo $n;?></td>
        <td width="163"><select name="desc<?php echo $n;?>" id="desc<?php echo $n;?>" >
        <option value="">== Select One ==</option>
        <?php 
		 $ArrKet=array(1=>"Fixed Character","Year","Month","Day","Number","Separator");
		for($m=1;$m<=count($ArrKet);$m++){
			$ya=($ArrKet[$m]==trim($desc[$n]))?"selected":"";
			echo "<option value=\"$ArrKet[$m]\" $ya>$ArrKet[$m]</option>";
		}
		?>
       </select> </td>
       <td width="151">
       		<input type="text" name="real<?php echo $n;?>" id="real<?php echo $n;?>" value="<?php echo $real[$n];?>" onKeyUp="return CekInput();">
       </td>
       
      </tr>
        
       <?php } ?>
	<!-- <tr>
	  <td colspan="3" height="27">
	  <input type="hidden" name="num" id="num" value="<?php echo $n;?>"> 
	  </td>
	  </tr>;!-->
	 <?php   } ?>
     
      
      <tr>
        <td height="5" colspan="3"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="985" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="save" id="save" value="  Process  " onClick="return tanya();" />
        <input type="submit" name="clear" id="clear" value="   clear   ">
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