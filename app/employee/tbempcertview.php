<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();

	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Certificate Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistloga.php"); exit;}
		
	$empid=$_GET['id'];
	$certificate=$_GET['certificate'];
	$yearfr=$_GET['tahun'];
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>
<title>Employee -> Log Certificate Employee</title>
<link media="screen" type="text/css" rel="stylesheet" href="style/style.css" />
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script src="js/event_keypress.js"></script>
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
		var a=document.getElementById("certificates").value;
		
		if(a.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
	}
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Certificate Log
</div>
<form action="tbempcertview.php" method="post" name="frmTable" enctype="multipart/form-data">
 <div style="border:1px solid #CCC; width:100%; overflow:auto">
  <table width="100%" border="1" cellspacing="0" cellpadding="0">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC; text-align:center"><strong>Certificate</strong></td>
    </tr>
    <tr>
      <td style="padding:0" align="center"><img src="function_file/function_setimage.php?action=certificate&id=<?php echo $empid;?>&certificate=<?php echo $certificate;?>&tahun=<?php echo $yearfr;?>" alt="Images Certificate"  title="Images Certificate" width="100%" height="100%" style="border:#CCC 1px solid" longdesc="image/default.jpg" /></td>
    </tr>
  </table>

  </div>
</form>
</body>
</html>