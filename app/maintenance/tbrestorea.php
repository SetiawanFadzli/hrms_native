<?php
	ob_start();
	include "function_file/function_getsys.php";
	getSystem();
	ini_set('memory_limit', '-1');	
	set_time_limit(0);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($_POST["btnProcess"]){
		$msg="";
		$message="";
		$errmsg="";
		$DBTYPE=$_POST["typedb"];
		$host=$_POST["hostname"];
		$userDB=$_POST["username"];
		$passDB=$_POST["password"];
		$tipe_file=$_FILES['file']['type'];
		$lokasifile=$_FILES['file']['tmp_name'];
		$namafile=$_FILES['file']['name'];
		if ($host==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Host Name can't be empty.<br />";}
		if ($userDB==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;User Name can't be empty.<br />";}
		if ($namafile==""){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;File Name can't be empty.<br />";}
		
		$db=sql_connect($host, $userDB, $passDB);
		if (!$db){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Can't connect to server database.<br />";}
		
		if ($msg==""){
			//$nameDB=array("hr_atts","hr_noti");//,"hr_pay","hr_rct","hr_sec","hr_tas","hr_aprsl","hr_equip","hr_hist","hr_rpt","hr_smsd","hr_tra","hr_emp");
			$conn=sql_connect($host,$userDB,$passDB);
			if (!$conn){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Unable to connect to server.<br />";}
			//$rs=sql_select_db($nameDB,$conn);
			//if (!$rs){$msg.="&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;Unable to connect to the database.<br />";}
			if ($msg!=""){$msg.="<br />Check your HOST Name, User Name, Password !!";}
		}
		if ($msg==""){
			$errmsg="";
			move_uploaded_file($lokasifile,$namafile);
			restore_tables($host,$userDB,$passDB,"hr_hrms",$namafile);	
			@unlink($namafile);
			$message="<br /><span style='color:#FF0000'>Recovery Database Success.</span>";
			if(!empty($errmsg)):
				$message.=" <span style='color:#FF0000'>With errors.</span><br /><br />";
				$message.="<textarea style=\"width: 500px; height: 150px;\">" . $errmsg . "</textarea>";
			endif;
		}else{			
			$message="<br /><span style='color:#FF0000'>There was an error in the Recovery Database, error result :<br />$msg</span>";
		}
	}
	
	function restore_tables($host,$user,$pass,$dbname,$dir){
		global $errmsg;
		
		if(strtolower($GLOBALS["DBTYPE"]) == "sql server")
			$conn=mssql_connect($host,$user,$pass);
		else
			$conn=mysql_connect($host,$user,$pass);
		 
		$templine = '';
		$lines = file($dir);
		foreach ($lines as $line){
			if (substr($line, 0, 2) == '--' || $line == '')
				continue;
		 
			$templine .= $line;
			if (substr(trim($line), -1, 1) == ';'){
				if(strtolower($GLOBALS["DBTYPE"]) == "sql server")
					$result=mssql_query($templine);
				else
					$result=mysql_query($templine);
					
				if(!$result):
					$message.="Fail execution query:\n";
					$message.="{$templine}\n";
					
					if(strtolower($GLOBALS["DBTYPE"]) == "sql server")
						$message.=mssql_get_last_message() . "\n\n";
					else
						$message.=mysql_error() . "\n\n";
				endif;
				$templine = '';
			}
		}
	}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Maintenance -> Restore Database</title>
<?php echo $grabber; ?>
<style type="text/css">
<!--
body{
	font-family:Tahoma, "Trebuchet MS", Arial;
	font-size:12px;
}

file{
	font-family:Tahoma, "Trebuchet MS", Arial;
	font-size:12px;
}
-->
</style>

</head>

<body onLoad="textChange();">
<p class="title_top_content">Recovery Data</p>
<form action="<?php echo $uri;?>?menu=tbrestorea.php" method="post" enctype="multipart/form-data" name="frmRestore" runat="server">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Recovery Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27"><strong>Database</strong></td>
        <td><!--<select name="typedb" id="typedb"><option value="mysql"<?php if(strtolower($DBTYPE) != "sql server") echo " selected"; ?>>MySql</option><option value="sql server"<?php if(strtolower($DBTYPE) == "sql server") echo " selected"; ?>>SQL Server</option></select>--><input type="text" name="typedb" value="<?php echo $DBTYPE; ?>" style="background:#FFFFFF;" readonly /></td>
      </tr>
      <tr>
        <td height="27"><strong>Host Name</strong></td>
        <td><input name="hostname" type="text" id="hostname" size="35" value="<?php echo $host;?>" onChange="textChange();">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;localhost&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>User Name</strong></td>
        <td width="713"><input name="username" type="text" id="username" size="30" value="<?php echo $userDB;?>" onChange="textChange();">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;root&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td height="27"><strong>Password</strong></td>
        <td><input type="password" name="password" id="password" value="<?php echo $passDB;?>" onChange="textChange();" autocomplete="yes"></td>
      </tr>
      <tr>
        <td height="27"><strong>File Name</strong></td>
        <td><input type="file" name="file" id="file">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;*.sql&rsquo;&rsquo;</strong></span></td>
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
<?php echo $message;?><br /><br />
<div style="font-weight:bold;font-size:12px;color:#F00;">Warning!, Existing data will be lost using data Recovery.<br /><br /></div>
</div>
<div id="wait" style="position:fixed; display: none; top:0; left:0; color:#F00; text-align:center; height:100%; width:100%;"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong></div>
</form>
</body>
</html>