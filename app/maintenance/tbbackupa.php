<?php 
	session_start();
	include "function_file/function_getsys.php";
	require_once("common/function/phpmssqldump.class.php");
	getSystem();
	set_time_limit(0);
	ini_set('memory_limit', '-1');
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_POST["btnProcess"]){
		$DBTYPE=$_POST["typedb"];
		$message=$_POST["message"];
		$host=$_POST["hostname"];
		$userDB=$_POST["username"];
		$passDB=$_POST["password"];
	
		if ($host==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Host Name can't be empty.<br />";}
		if ($user==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;User Name can't be empty.<br />";}
		
		$db=sql_connect($host, $userDB, $passDB);
		if (!$db){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Can't connect to server database.<br />";}
		
		if ($msg==""){
			$nameDB="hr_hrms";
			$count=count($nameDB);
			$sqlvalue="";
			
			//for ($i=0;$i<$count;$i++){				
				$rs=sql_select_db($nameDB[$i], $db);
				if($rs){
					if(strtolower($DBTYPE) == "sql server"):
						$use = "---------------------------------------------------------------------------\r\n";
						$use.="-- Use database :: {$nameDB[$i]}\r\n";
						$use.="---------------------------------------------------------------------------\r\n";
						$use.="USE [".$nameDB[$i]."];\r\n\r\n";
						$MSSQLDump = new phpMSSQLDump($db, $nameDB[$i]);
						$MSSQLDump->dumpSQL();
						$sqlvalue.=$use . $MSSQLDump->resultsSQL;
					else:
						$use = "USE `".$nameDB[$i]."`;\n";
						$sqlvalue.= $use.backup_tables_mysql($host, $user, $pass, $nameDB[$i])."\n";
					endif;
				}
			//}			
			
			$filename='db-backup-HR'.date("YmdHis").'.sql';
			$fw=fopen($filename,'w');
			$fh=fwrite($fw, $sqlvalue);
			fclose($fw);
				  
			header("Content-Disposition: attachment; filename=$filename");
			header("Content-type: application/download");
			$handle = fopen($filename,'r');
			$content = fread($handle, strlen($sqlvalue));
			fclose($handle);
			
			echo $content;
			unlink($filename);
			
			setcookie("bakprocess", 1, time() * 3600, "/");
			
			exit;
		}else{			
			$message="<br /><span style='color:#FF0000'>There was an error in the Backup database, error result :<br />$msg</span>";
		}
	}
	
	/* backup the db OR just a table */	
	function backup_tables_mysql($hostname,$username,$psw,$name,$tables = '*'){
		$link = sql_connect($hostname,$username,$psw);
		sql_select_db($name, $link);
				  
		if($tables == '*'){
			$tables = array();
			$result = sql_query('SHOW TABLES');
			while($row = sql_fetch_array($result)){
				$tables[] = $row[0];
			}
		}else{
			$tables = is_array($tables) ? $tables : explode(',',$tables);
		}
				  
		foreach($tables as $table){
			$result = sql_query('SELECT * FROM '.$table);
			$num_fields = sql_num_fields($result);
					
			$return.= 'DROP TABLE '.$table.';';
			$row2 = sql_fetch_array(sql_query('SHOW CREATE TABLE '.$table));
			$return.= "\n\n".$row2[1].";\n\n";
					
			for ($i = 0; $i < $num_fields; $i++){
				while($row = sql_fetch_array($result)){
					$return.= 'INSERT INTO '.$table.' VALUES(';
					for($j=0; $j<$num_fields; $j++){
						$row[$j] = addslashes($row[$j]);
						$row[$j] = ereg_replace("\n","\\n",$row[$j]);
						if (isset($row[$j])) { $return.= '"'.$row[$j].'"' ; } else { $return.= '""'; }
						if ($j<($num_fields-1)) { $return.= ','; }
					}
					$return.= ");\n";
				}
			}
			$return.="\n\n\n";
		}
			
		return $return;
	}		
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Maintenance -> BackUp Database</title>
<?php echo $grabber; ?>
<style type="text/css">
body{
	font-family:Tahoma, "Trebuchet MS", Arial;
	font-size:12px;
}

input{
	font-family:Tahoma, "Trebuchet MS", Arial;
	font-size:12px;
}
</style>

<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		wait.background="#FFF";
		container.display="none";
		
		timerBak();
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("wait").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function timerBak(){
		if(getCookie("bakprocess") == "1"){
			showDefault();		
			
			eraseCookie("bakprocess");
		} else {
			setTimeout("timerBak()", 1000);
		}
	}
	
	function getCookie(name) {
		var nameEQ = name + "=";
		var ca = document.cookie.split(';');
		for(var i=0;i < ca.length;i++) {
			var c = ca[i];
			while (c.charAt(0)==' ') c = c.substring(1,c.length);
			if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
		}
		return null;
	}
	
	function setCookie(name,value,days) {
		if (days) {
			var date = new Date();
			date.setTime(date.getTime()+(days*24*60*60*1000));
			var expires = "; expires="+date.toGMTString();
		}
		else var expires = "";
		document.cookie = name+"="+value+expires+"; path=/";
	}
	
	function eraseCookie(name) {
		setCookie(name, "", -1);
	}
	
	eraseCookie("bakprocess");
</script>
</head>

<body onLoad="<?php echo $load; ?>">
<p class="title_top_content">BackUp Data</p>
<form name="frmBackUp" method="post" action="<?php echo $uri;?>?menu=tbbackupa.php">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">BackUp Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27"><strong>Database</strong></td>
        <td><!--<select name="typedb" id="typedb"><option value="mysql"<?php if(strtolower($DBTYPE) != "sql server") echo " selected"; ?>>MySql</option><option value="sql server"<?php if(strtolower($DBTYPE) == "sql server") echo " selected"; ?>>SQL Server</option></select>--><input type="text" name="typedb" value="<?php echo $DBTYPE; ?>" style="background:#FFFFFF;" readonly /></td>
      </tr>
      <tr>
        <td height="27"><strong>Server</strong></td>
        <td><input name="hostname" type="text" id="hostname" size="35" value="<?php echo $host;?>">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;localhost&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>User Name</strong></td>
        <td width="713"><input name="username" type="text" id="username" size="30" value="<?php echo $userDB;?>">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;root&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td height="27"><strong>Password</strong></td>
        <td><input type="password" name="password" id="password" value="<?php echo $passDB;?>" autocomplete="yes"></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"><strong>Control Information</strong></td>
      </tr>
      <tr>
        <td height="5" class="asADS" scope="row"></td>
      </tr>
      <tr>
        <td class="asADS"><input name="btnProcess" type="submit" class="button_add" value="Process" onClick="showWait();" /></td>
      </tr>
      <tr>
        <td height="5" class="asADS" scope="row"></td>
      </tr>
    </table>
  </div>
</div>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</form>
<?php 
	echo $message;
?>
</body>
</html>
