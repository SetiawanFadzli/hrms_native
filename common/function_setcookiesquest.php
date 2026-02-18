<?php
	include "function_cookies.php";
	
	$noquest=$_GET["noanswer"];
	$answerquest=$_GET["answerquest"];
	$valuequest=$_GET["valuequest"];
	setMyCookies("answer".$noquest, $answerquest);
	setMyCookies("value".$noquest, $valuequest);
?>