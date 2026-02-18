<?php 
	if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip'))
		ob_start("ob_gzhandler");
	else
		ob_start();
		
	session_start(); 
	
	include "common/function/function.php";
	include "function_file/function_CekAccess.php";
	include "function_file/function_getsys.php";
	include "function_file/function_leaveprocess.php";
	include "wdCalendar/wdCalendar/php/functions.php";
	include "function_file/function_crypt.php";
	require_once "Mail.php";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	getSystem();
	
	$sql="SELECT * FROM `tbsecusernamea` WHERE `username`='$username'";
	$result=sql_query($sql);
	$r=sql_fetch_array($result);
	$vwsly=$r['viewsalary'];
	if($r['grpmenuaccessa']!=""){
		$query="select * from `tbsecmenuaccessa` where `tbsecmenuaccessa`.`grpmenuaccessa`='";
		$query.=$r['grpmenuaccessa']."' and `tbsecmenuaccessa`.`statusmenu`='3sub' order by valuemenu ASC";
		$mysql=sql_query($query);
		$n=0;
		while($r=sql_fetch_array($mysql)){
			$n++;
			$arrmenu[$n]=strtolower($r['valuemenu']);
			$arrmenudel[$n]=strtolower($r['delete']);
			$arrmenuupd[$n]=strtolower($r['update']);
			$arrmenuread[$n]=strtolower($r['read']);
			$arrmenuwrt[$n]=strtolower($r['write']);
		}
		$_SESSION['arrmenu_'.$username]=$arrmenu;
		$_SESSION['arrmenudel_'.$username]=$arrmenudel;
		$_SESSION['arrmenuupd_'.$username]=$arrmenuupd;
		$_SESSION['arrmenuread_'.$username]=$arrmenuread;
		$_SESSION['arrmenuwrt_'.$username]=$arrmenuwrt;
	}
	
	$_SESSION['viewsalary_'.$username]=$vwsly;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
<!--
body {
	background-color: #FFF;
	background-image: url(images/BckMain.jpg);
	background-repeat: no-repeat;
}
.Arial {
	font-family: "Arial Black", Gadget, sans-serif;
}
.arial {
	font-family: "Arial Black", Gadget, sans-serif;
}
.small {
	font-size: 12px;
}
.arial {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 14px;
	color: #00F;
}
.courier {
	font-family: "Courier New", Courier, monospace;
}
.red {
	color: #F00;
}
.arial {
	font-family: Arial, Helvetica, sans-serif;
	color: #F00;
	font-weight: normal;
	font-size: 12px;
}
.arial {
	color: #00F;
	font-weight: bold;
}

#notification{
	font-family: Tahoma, "Trebuchet MS", Arial;
	font-size:12px;
	line-height:23px;
}

a:link,a:visited{
	text-decoration:none;
	color:#F00;
}
	
a:hover{
	color:#900;
}
	
.aview a:link,.aview a:visited{
	text-decoration:underline;
	font-weight:bold;
	color:#00F;
}
	
.aview a:hover{
	text-decoration:none;
	font-weight:bold;
	color:#009;
}
.arial1 {	font-family: "Arial Black", Gadget, sans-serif;
}
.arial1 {	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 14px;
	color: #00F;
}
.arial1 {	font-family: Arial, Helvetica, sans-serif;
	color: #F00;
	font-weight: normal;
	font-size: 12px;
}
.arial1 {	color: #00F;
	font-weight: bold;
}
-->
</style></head>

<body>
<table width="758" border="0">
  <tr>
    <th width="110" scope="row"><span class="courier"><img src="images/TRA.gif" width="96" height="96" /></span></th>
    <td width="107" class="courier" style="font-family: Arial, Helvetica, sans-serif; color: #00F; font-size: 12px; font-weight: bold;">&nbsp;</td>
    <td width="527" class="arial1">&nbsp;</td>
  </tr>
</table>
<table width="758" border="0">
  <tr>
    <th colspan="3" scope="row" height="15"></th>
  </tr>
  <tr>
    <th width="110" style="text-align:left" scope="row">&nbsp;</th>
    <td colspan="2"><span class="arial">You are in employee personal page..</span></td>
  </tr>
  <tr>
    <th width="110" style="text-align:left" scope="row">&nbsp;</th>
    <td colspan="2"><span class="arial">Please select menu in left panel if you want...</span></td>
  </tr>
  <tr>
    <th colspan="3" scope="row" height="15"></th>
  </tr>
  <tr>
    <th colspan="3" scope="row" valign="top" align="left">&nbsp;</th>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>