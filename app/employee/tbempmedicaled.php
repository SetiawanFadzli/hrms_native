<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$valuemenu="tbemplistmedical.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Employee Medical Check Up";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistmedical.php"); exit;}

	
		
	if($_POST["save"] ){
		$empid=$_POST['empid'];
		$year=$_POST['year'];
		$based=$_POST['based'];
		$tanggal=$_POST['tanggal'];
		$result=$_POST['result'];
		$desc=$_POST["desc"];
		$imagedir=$_POST['imagedir'];
		
		save();
		
		
	}else{		
	  	$empid=$_GET['emp'];
	  	$tanggal=$_GET["tgl"];
	  	$year=$_GET["thn"];
		
				
			$sqlquery="SELECT * FROM `tbempmedicalcheck` WHERE `empid`='$empid' AND `datet`='$tanggal'";
			$sqlquery.=" AND `year`='$year'";
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){
				$based=$data['based'];
				$desc=$data['desc'];
				$result=$data['result'];
			}
		
	}
	
		
	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $based;global $year;global $tanggal;
		global $desc;global $result;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $imagedir;
	  
	  	
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
	  
		$file_content="";
		$filesave=", ";
	  
		if (!empty($file_name)){
			if($file_type=="image/jpeg"){
				$fp = fopen($tmp_name, 'r');
				$file_content = fread($fp, $file_size);
				$file_content = mysql_real_escape_string($file_content);
				$filesave=", `imagedir`='$file_content', ";
				fclose($fp);
			}
		}
	  
		
	  	$query_cek="SELECT * FROM `tbempmedicalcheck` WHERE `empid`='$empid' AND `datet`='$tanggal' AND 
		`year`='$year'";
		$dpt_cek=sql_query($query_cek);
		$ono_cek=sql_fetch_array($dpt_cek);
	
		if($ono_cek){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				$sqlquery="UPDATE `tbempmedicalcheck` SET `updated`='$now', `username`='$keico_username',";
				$sqlquery.="`result`='$result' ".$filesave." `desc`='$desc' where  `empid`='$empid' AND `datet`='$tanggal' AND 
		`year`='$year'";
				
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
				$sqlquery="INSERT INTO `tbempmedicalcheck` (`empid`, `based`,  `year`, ";
				$sqlquery.="`datet`, `desc`, `result`, `imagedir`, `updated`, `username`)";
				$sqlquery.=" VALUES ('$empid','$based', '$year', '$tanggal', '$desc',";
				$sqlquery.=" '$result', '$file_content','$now', '$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		//echo $sqlquery;			
		$hasil=sql_query($sqlquery);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid." | ".$tanggal." | ".$year);
				}else{
					Log_User("Update", $hal, $empid." | ".$tanggal." | ".$year);
				}
				
	
				$msg="Save process success..";
				echo "<script language='javascript'>alert('Save process success..')window.location='tbemplistmedical.php'; </script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
		
		
	}
  
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		$division=$divisions[1];
		$department=$departments[1];
		$title=$titles[1];
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}
	
	
?>
<html>
<head>
<title>Employee -> Contracts</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
	
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("empid").value;
		var b=document.getElementById("year").value;
		var c=document.getElementById("tanggal").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
		
		
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Medical Check Up</div>
<form name="frmTable" action="<?php echo $uri;?>?menu=tbempmedicaled.php&action=change" method="POST"  enctype="multipart/form-data">
  <div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123"><strong>Emp ID</strong></td>
        <td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
        <td width="161"><strong>Immediate Supervisor</strong></td>
        <td><input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Full Name</strong></td>
        <td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
        <td scope="row"><strong>Place Of Job</strong></td>
        <td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Company</strong></td>
        <td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/></td>
        <td><strong>Job Description</strong></td>
        <td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
      </tr>
      <tr>
        <td scope="row"><strong>Position</strong></td>
        <td width="270"><input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td scope="row"><strong>Division</strong></td>
        <td><input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="22"><strong>Department</strong></td>
        <td width="270"><input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td scope="row"><strong>Title</strong></td>
        <td width="270"><input name="title" type="text" value="<?php echo $title; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
</div>
  <div style="clear:both; height:10px;"></div>
  <span style="left:679px; position:absolute; top: 353px;">
  <table width="120" border="1" cellspacing="0" cellpadding="0">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC; text-align:center"><strong>MCU Result Image</strong></td>
    </tr>
    <tr>
      <td style="padding:0" align="center" height="135"><img src="function_file/function_setimage.php?action=medical&id=<?php echo $empid;?>&tanggal=<?php echo $tanggal;?>&tahun=<?php echo $year;?>" alt="Images Medical Check Up"  title="Images Medical Check Up" width="175" height="200" style="border:#CCC 1px solid" longdesc="image/default.jpg" /></td>
    </tr>
  </table>
  </span>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="3" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong><?php echo $inf;?>  Medical Check Up Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="3"></td>
      </tr>
      
      <tr>
        <td valign="top"><strong>Based</strong></td>
        <td>
          <input type="text" name="based" id="based" value="<?php echo $based;?>" readonly>
        </td>
      </tr>
      <tr>
        <td valign="top"><strong>Year</strong></td>
        <td>
          <input type="text" name="year" id="year" value="<?php echo $year;?>" readonly size="6">
        </td>
      </tr>
      <tr>
        <td valign="top"><strong>Date</strong></td>
        <td>
          <input type="text" name="tanggal" id="tanggal" value="<?php echo $tanggal;?>" readonly >
        </td>
      </tr>
      <tr>
        <td valign="top"><strong>Description</strong></td>
        <td>
          <textarea name="desc" cols="30" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $desc; ?></textarea>
        </td>
      </tr>
       <tr>
        <td valign="top"><strong>Result Descr</strong></td>
        <td>
          <textarea name="result" cols="30" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $result; ?></textarea>
        </td>
      </tr>
       <tr>
        <td valign="top">&nbsp;&nbsp;<strong>Image</strong></td>
        <td>
           <input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000">
          <input class="textbox" type="file" name="image" size="20"></td>
        </td>
      </tr>
      <tr>
        <td height="5" colspan="3"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="button" name="cancel" value="Cancel" onClick="window.location='tbemplistmedical.php'" class="button_delete">
      <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
      <span style="color:#F00000;font-weight:bold"><br /><br />
      &nbsp;&nbsp;&nbsp;* = Require</span>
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