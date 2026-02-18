<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbtlistcodea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Code";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:tbtlistcodea.php");exit();}
			 
	if($_POST["save"]){
		$code=$_POST['code'];
		$codename=$_POST['codename'];
		$branchfrid=$_POST['branchfrid'];
		save();
	}else{
		$titleid = getMyCookies("titleidatts");
		$sqlquery="SELECT * FROM `hr_atts`.`tbtcodea` WHERE `code`='$code'";
		$Rquery=@mysql_query($sqlquery);
		while($data=@mysql_fetch_array($Rquery)){
			$codename=$data['name_code'];
			$branchfrid=$data['branchfrid'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $code;global $codename;global $branchfrid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;
	
		if (getMyCookies("codeidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("codeidatts");
				if(strtolower($keyid) != strtolower($code)) {
					cekID($code);
					if($num > 0) {
						echo "<script language='javascript'>alert('Code has used by another Code in list..');</script>";
						$msg="Save process fail.. Code has used by another Code in list..";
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
				cekID($code);
				if($num > 0) {
					echo "<script language='javascript'>alert('Code has used by another Code in list..');</script>";
					$msg="Save process fail.. Code has used by another Code in list..";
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
					Log_User("Add", $hal, $titleid);
				}else{
					Log_User("Update", $hal, getMyCookies("codeidatts")." => ".$code);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='tbtlistcodea.php';</script>";
			}
	 	}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $code;global $codename;global $branchfrid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $query;
		
		$query="INSERT INTO `hr_atts`.`tbtcodea` (`code`, `name_code`, `branchfrid`, `updated`, `username`) VALUES ";
		$query.="('$code', '$codename', '$branchfrid', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `hr_atts`.`tbtcodea` where `code` = '$id'";
		@mysql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `hr_atts`.`tbtcodea` where `code` = '$id'";
		$mysql=@mysql_query($Rquery);
		$num=@mysql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Tabel -> Code</title>
<link type="text/css" href="style/style.css" media="screen" rel="stylesheet" />
<script language="javascript" src="js/event_keypress.js"></script>
<script type = "text/javascript" language="javascript">	
	function tanyadel(){
		var frm=document.forms["frmTable"];
		var code=frm.code.value.replace(" ","");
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
		var a=document.getElementById("code").value;	
		var b=document.getElementById("codename").value;		
		var c=document.getElementById("branchfrid").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" ){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
</head>
<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Title</span></p>
<form method="POST" name="frmTable" action="tbtcodea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Title Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Code</strong></td>
        <td width="786"><input type="text" name="code" id="code" value="<?php echo $code; ?>"/>
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Code Name</strong></td>
        <td><input name="codename" id="codename" type="text" value="<?php echo $codename; ?>" size="40">
          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Branch From</strong></td>
        <td><select name="branchfrid" id="branchfrid">
          <option value=""></option>
          <?php 
		  $query="select * from `hr_atts`.`tbtdepta` order by `deptid` asc";
		  $mysql=@mysql_query($query);
		  while($r=@mysql_fetch_array($mysql)){
			$branch=$r['deptid'].",".$r['deptname'];
			$ya=($branch==$branchfrid)?"selected":"";
		    echo "<option value='$branch' $ya> $branch</option>";  
		  }
		?>
        </select>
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
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" value="   save   " onClick="return tanyasave()">
            <input type="submit" name="reload" value="  reload  ">
            <input type="button" name="cancel" value="  cancel  " onClick="window.location='tbtlistcodea.php'">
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
