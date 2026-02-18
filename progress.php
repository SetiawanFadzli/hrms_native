<?php
	session_start();
	
	$progress=$_SESSION["progress"];
	$count=$_SESSION["count"];
	
	if($progress!="" && $count!=""):
		if(trim($progress) == trim($count)):		
			$_SESSION["progress"]="";
			$_SESSION["count"]="";			
			echo "100% complete";
		else:
			echo $_SESSION["progress"] . " TO " . $_SESSION["count"];
			sleep(1);
		endif;
	else:
		echo "";
	endif;