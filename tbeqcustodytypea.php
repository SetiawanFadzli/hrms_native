<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbeqcustodytype.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbtlisttitlea.php");exit();}
		
	
	$icompany=0; $idivision=0; $idept=0;  $ArrComp=array(); $ArrDiv=array(); $ArrDept=array(); 
			 
	if($_POST["save"] || $_GET['action'] =='change'){
		$id = $_POST['id'];
		$name = $_POST['name'];
		$descr = $_POST['descr'];
		//echo $id." ".$name." ".$descr;exit;
		save();

	}else{
		$id = $_GET['id'];
		$name = $_GET['name'];
		$descr = $_GET['descr'];
		//echo $id." ".$name." ".$descr;exit;
			
	}
	
	
	function save() {
		global $descr; global $id;global $name;
		
		$query="select * from `hr_equip`.`tbeqcustodytype` where `custodyname` = '$name'";
		$hasil=@mysql_query($query);
		$ada = @mysql_fetch_array($hasil);
		
		if($ada > 0 ){
			$sqlquery="update `hr_equip`.`tbeqcustodytype` set `id` = '".$id."', `custodyname` = '".$name."', `Desc` = '".$descr."' where `custodyname` = '$name'";
		}else{
			$sqlquery="INSERT INTO `hr_equip`.`tbeqcustodytype` (`id`, `custodyname`, `Desc`) VALUES('$id', '$name', '$descr')";	
		}
		$sqlhasil=@mysql_query($sqlquery);
		//echo $query;exit;
	  	//$hasil=@mysql_query($query);
	  	if ($sqlhasil)  { 
				echo "<script language='javascript'>alert('Save process success..'); window.location='tbeqcustodytype.php';</script>";
	 	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}// End function save() {
	


	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
?>
<html>
<head>
<title>Tabel -> Title</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
<script language="javascript" src="js/event_keypress.js"></script>
<script type = "text/javascript" language="javascript">	
	function tanyadel(){
		var frm=document.forms["frmTable"];
		var titleid=frm.titleid.value.replace(" ","");
		if (titleid!=""){
			if(confirm("Do yo want delete data ?")){
				return true;
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	function tanyasave(){
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("id").value;	
		var b=document.getElementById("name").value;		
		var c=document.getElementById("descr").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
</head>
<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">CUSTODY TYPE</span></p>
<form method="POST" name="frmTable" action="tbeqcustodytypea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Title Of Structure Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <!--<tr>
        <td height="27">Position</td>
        <td><span style="vertical-align:top;color:#F00000">            
        <select name="positionid" id="positionid" onChange="frmTable.submit();">
            <option value=""></option>
            <?php 	
//***************************************************************************************
				$sqlquery="SELECT * FROM `hr_atts`.`tbtpositiona` ORDER BY `grade` desc";
				$Rquery=@mysql_query($sqlquery);
				$n=0;
				while($data=@mysql_fetch_array($Rquery)){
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
&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>!-->
        <tr>
        <td width="126" height="27"><strong>Title ID</strong></td>
        <td width="786"><span style="vertical-align:top;color:#F00000">
        
	    <input name="id" id="id" type="text" value="<?php echo $id;?>" size="8">

        &nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Title Name</strong></td>
        <td><span style="vertical-align:top;color:#F00000">
          <input name="name" id="name" type="text" value="<?php echo $name;?>" size="55">
        &nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27">Descr</td>
        <td><textarea name="descr" id="descr" cols="45" rows="5"><?php echo $descr;?></textarea></td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
</div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden"></div>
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
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbeqcustodytype.php'">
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
