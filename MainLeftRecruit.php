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
<script type="text/javascript" src="common/script/unicorn.js"></script>
<script type="text/javascript" src="common/script/jquery.min.js"></script>
<link rel="stylesheet" href="common/style/bootstrap.css"/>
<link rel="stylesheet" href="common/style/styles_side_menu.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style>
	body {
		background-color:#0A384A;
	}
</style>
</head>

<body>
<?php
	if(getMyCookies("keico_username")==""){
		echo"<script type='text/javascript'>alert('Your session has been expired. Please login again!');parent.document.location.href='index.php?action=logout';</script>";
	}
?>
	<div id="wrapper_side_menu">
<?php
	$username=str_replace(" ", "", trim(getMyCookies('keico_username')));
	if($username!="guest"){
	$sql="SELECT `grpmenuaccessa` FROM `tbsecusernamea` WHERE `username`='$username'";	
	$sql2="SELECT [grpmenuaccessa] FROM [dbo].[tbsecusernamea] WHERE [username]='$username'";
	$result=sql_query($sql, $sql2);
	$r=sql_fetch_array($result);
	if(empty($r['grpmenuaccessa'])) $thisuser=trim(getMyCookies('keico_username')); else $thisuser=$r['grpmenuaccessa'];
	}else{
		$thisuser="guest";
	}

	echo "<ul class='menu'>";
	$query="SELECT DISTINCT(`mainmenu`) FROM `tbsecmenulista` WHERE `statusmenu`='2main' AND `modulename`='recruitment'";
	$query2="SELECT DISTINCT([mainmenu]) FROM [dbo].[tbsecmenulista] WHERE [statusmenu]='2main' AND [modulename]='recruitment'";
	$mysql=sql_query($query, $query2);
	while($r=sql_fetch_array($mysql)):
		$query="SELECT DISTINCT(`submenu`), `valuemenu`, `countmenu` FROM `tbsecmenuaccessa` WHERE 
				`read`='c' AND `modulename`='recruitment' AND `mainmenu`='" . $r["mainmenu"] . "' 
				AND `grpmenuaccessa`='$thisuser' AND `submenu` <> '' ORDER BY `countmenu` ASC";
		$query2="SELECT DISTINCT([submenu]), [valuemenu], [countmenu] FROM [dbo].[tbsecmenuaccessa] WHERE 
				[read]='c' AND [modulename]='recruitment' AND [mainmenu]='" . $r["mainmenu"] . "' 
				AND [grpmenuaccessa]='$thisuser' AND [submenu] <> '' ORDER BY [countmenu] ASC";
		
		$sql=sql_query($query, $query2);
		$num=sql_num_rows($sql);	
		
		if($num > 0)
			$submenu.="<li class=\"current\"><a href=\"#\" id=\"0\">" . $r["mainmenu"] . "</a><ul>";
			
		while($data=sql_fetch_array($sql)):
			$submenu.="<li><a href=\"" . $data["valuemenu"] . "\" target=\"mainFrame\">" . $data["submenu"] . "</a></li>";
		endwhile;
		if($num > 0) $submenu.="</ul>";
		$submenu.="</li>";
	endwhile;
	echo $submenu."<ul>";
?>
	</div>
<div id="contentcookies"></div>

<script type="text/javascript">
	$(function() {
	    var menu_ul = $('.menu > li > ul'),
	           menu_a  = $('.menu > li > a');
	     		
	  // menu_ul.hide();
	   
	   
	
	    menu_a.click(function(e) {
	        e.preventDefault();
			
			if($(this).attr('id') == 0){
				$(this).removeClass('active');
	            $(this).next().stop(true,true).slideUp('normal');
				$(this).attr('id', 1);
			}else{
				 $(this).addClass('active').next().stop(true,true).slideDown('normal');
				 $(this).attr('id', 0);
			}	       
			
	    });
	
	});
</script>	
</body>
<script>parent.frames["top"].document.getElementById("contentFrame").cols="230, *";</script>
</html>

