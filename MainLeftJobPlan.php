<?php
	session_start(); 
	include "common/function/function.php";
	include "function_file/function_pass.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";
	
	$keico_username=getMyCookies("keico_username");
	$modulename = "ORGANIZATION";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/javascript" src="stlib.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
<!--
	body {
	background: #BFE2FF;
	font-family: "Lucida Sans Unicode", "Lucida Grande", sans-serif;
}
-->
</style>
</head>

<body>
<?php
	if(getMyCookies("keico_username")==""){
		echo"<script type='text/javascript'>alert('Your session has been expired. Please login again!');parent.document.location.href='index.php?action=logout';</script>";
	}
?>
<?php
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));
	$sql="SELECT * FROM `tbsecusernamea` WHERE `username`='$username'";	
	$result=sql_query($sql);
	$r=sql_fetch_array($result);
	$thisuser=$r['grpmenuaccessa'];

	echo "<ul>";
	$query="SELECT DISTINCT(`mainmenu`) FROM `tbsecmenulista` WHERE `statusmenu`='2main' AND `modulename`='jobplanning'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)):
		$submenu.="<li class=\"current\"><a href=\"#\" id=\"0\">" . $r["mainmenu"] . "</a>";
		$query="SELECT DISTINCT(`submenu`), `valuemenu`, `countmenu` FROM `tbsecmenuaccessa` WHERE `read`='c' AND `modulename`='jobplanning' AND `mainmenu`='" . $r["mainmenu"] . "' 
				AND `grpmenuaccessa`='$thisuser' AND `submenu` <> '' ORDER BY `submenu` ASC";
		$sql=sql_query($query);
		$num=sql_num_rows($sql);
		if($num > 0) $submenu.="<ul>";
		while($data=sql_fetch_array($sql)):
			$submenu.="<li><a href=\"" . $data["valuemenu"] . "\" target=\"mainFrame\">" . $data["submenu"] . "</a></li>";
		endwhile;
		if($num > 0) $submenu.="</ul>";
		$submenu.="</li>";
	endwhile;
	echo $submenu."<ul>";
?>
<div id="contentcookies"></div>
</body>
</html>

