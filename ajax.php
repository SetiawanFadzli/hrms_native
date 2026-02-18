<?php
	include "common/function/function.php";
	include "function_file/function_pass.php";
	
	if($_GET["ajax"] == 1){
		if($_GET["menu"] == "leavepermit"){		
			list($id, $name)=explode(",", $_GET["id"]);
			
			$query="SELECT `reduceleave` FROM `tbtleavea` WHERE `leaveid`='$id'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			echo $r["reduceleave"];
			exit;
		} else if($_GET["menu"] == "maxleavepermit"){		
			list($id, $name)=explode(",", $_GET["id"]);
			
			$query="SELECT `maxdays` FROM `tbtleavea` WHERE `leaveid`='$id'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			echo $r["maxdays"];
			exit;
		}
	}