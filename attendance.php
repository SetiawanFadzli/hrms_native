<?php
	ob_start();		
	session_start();
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	include "common/function/function.php";
	
	refresh_cookies();
	
	$menu=$_GET["menu"];
	
	$params=explode("?", $menu);
	
	$uri="app/attendance/" . $params[0];	
			
	// Ambil nilai parameter menu dari URL
	$menu=strtolower(MenuSelected());
	
	// Set script dan style kedalam parameter 
	$grabber=setScript();
	
	@include($uri);
	
	ob_end_flush();