<?php
	if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip'))
		ob_start("ob_gzhandler");
	else
		ob_start();
		
	session_start();
	ini_set('memory_limit', '-1');
	
	include "common/function/function.php";
	
	refresh_cookies();
	
	$menu=$_GET["menu"];
	
	$params=explode("?", $menu);
	
	$uri="graphic/training/" . $params[0];	
			
	// Ambil nilai parameter menu dari URL
	$menu=strtolower(MenuSelected());
	
	// Set script dan style kedalam parameter 
	$grabber=setScript();
	
	@include($uri);
	
	ob_end_flush();