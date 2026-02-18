<?php
include_once 'common/function/function.php';
include_once 'lock.php';
//include 'function_file/function_gettables.php';

//include "function_file/function_getsys.php";
//getSystem();

$ua=getBrowser();
if(strtolower($ua["name"]) == "internet explorer" && intval($ua["version"]) < 9){
	$msg="Sorry, our browser not compatible for this application.\\nThis Application";
	$msg.=" support for Browser Internet Explorer 9 \\nand above.";
	echo "<script>alert('$msg');</script>";
	echo "<center><h1 style=\"font-size: 150px;\">403</h1><h4>".
		 str_replace("\\n", "<br />", $msg).
		 "</h4></center>";
	exit;
}

if(strtolower(getMyCookies("keico_username"))=="author"){

	echo "<script type='text/javascript'>parent.document.location.href='index.php';</script>";
}

$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys

//cek_Table();
//cek_Fields(); 
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link ilo-full-src="image/images.ico" rel="SHORTCUT ICON" href="image/bullet.png" type="image/x-icon">
<link rel="stylesheet" type="text/css" href="style/style.css" />
<title>HRIS Software</title>
<script src="common/script/jquery-1.8.16.min.js"></script>
<link rel="stylesheet" href="common/style/colorbox.css" />
<script src="common/script/jquery.colorbox-min.js"></script>

</head>
<frameset rows="115,*" cols="1366" frameborder="no" border="0" framespacing="0" id="parentFrame">
  <frame src="MainTop.php" name="topFrame" scrolling="no" noresize="noresize" id="topFrame" title="topFrame" />
	<frameset rows="*" cols="230, 1136" framespacing="0" frameborder="no" border="0" id="contentFrame">
		<frame  src="MainLeft.php" name="leftFrame" noresize="noresize" id="leftFrame" title="leftFrame"/>
		<frame src="MainFill.php" name="mainFrame" id="mainFrame" title="mainFrame"  />
		
	</frameset>
</frameset>

<noframes></noframes>

<BODY>
<div style="position:absolute; width:300px; height:300px; background-color:#000"></div>
</body>
</html>
