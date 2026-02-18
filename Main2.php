<?php
include 'common/function/function.php';
include 'lock.php';
include 'function_file/function_gettables.php';
//include "function_file/function_getsys.php";
//getSystem();
$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
cek_Table();
cek_Fields(); 
//echo "tes".$companyids;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Frameset//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-frameset.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link ilo-full-src="image/images.ico" rel="SHORTCUT ICON" href="image/bullet.png" type="image/x-icon">
<title>HRIS Software</title>
</head>
<frameset rows="105,*" cols="*" frameborder="no" border="0" framespacing="0" id="mainFrame">
  <frame src="MainTop.php" name="topFrame" scrolling="No" noresize="noresize" id="topFrame" title="topFrame" />

  	<frameset rows="*" cols="230,*" framespacing="0" frameborder="no" border="0" id="contentFrame">
    <frame  src="MainLeft.php" name="leftFrame" noresize="noresize" id="leftFrame" title="leftFrame"/>
    <frame src="MainFill.php" name="mainFrame" id="mainFrame" title="mainFrame"  />
  
<noframes><BODY>
</body></noframes>
</html>
