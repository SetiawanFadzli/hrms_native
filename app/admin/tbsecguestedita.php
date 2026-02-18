<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	getSystem();
	
	$valuemenu="tbsecusrmgta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));	
	$hal="User Management";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c") {
		echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		exit;
	}
	
	$hal="Admin User Management";
	
	function Log_Change($change, $modul){
		global $keico_username;
		
		if(!is_dir("log")){
			$dircr=mkdir("log", 0700);
		}
		
		$dateact=date("Y-m-d");
		$timet=date("H:i:s");
		$nw=date("Ymd");
		
		$name_file="log/log_change".$nw.".txt";
		
		if(file_exists($name_file)){
			$fo=fopen($name_file,"r");
			$fr=fread($fo, filesize($name_file));
			fclose($fo);
			
			$fo=fopen($name_file,"w");
			$wrtline = $fr."\n".$keico_username.", ".$modul.", ".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}else{
			$fo=fopen($name_file,"w");
			$wrtline = $keico_username.", ".$modul.", ".$change;
			$fw=fwrite($fo, $wrtline);
			fclose($fo);
		}		
		
		/*$query="insert into `tbsecactivity` values ('$keico_username', '$dateact', '$timet', '$modul', '$activity', '$keyid')";
		sql_query($query);*/
	}
	
	if ($_POST["save"]){
		$usernames=explode(" ",getMyCookies("keico_name"));
		$username=$usernames[0];
		
		$userid=getMyCookies("keico_userid");
		$password=getMyCookies("keico_password");
		$empid=getMyCookies("keico_empid");
		$old=$_POST["old"];
		$new=$_POST["new"];
		$confirm=$_POST["confirm"];
		
		// echo decrypt("oJ2Y");
		/*echo $password."<br/>";
		echo $old."<br/>";
		echo "New =>".$new."<br/>";*/
		
		
		if($password!=$old){
			$msg="Password Old not valid.";
		}else if($new!=$confirm){
			$msg="Confirm Password Not Match.";
		}else if(strlen($new)<6){
			$msg="Minimum length Character Password is 6.";
		}else{
			$query="update `tbempinfa` set `passid`='".encrypt($new)."' where `empid` = '$empid'";
			$hasil=sql_query($query);
			
			if ($hasil){
				Log_Change("Update User Management -> ".getMyCookies("keico_username"), $hal);
				$msg="Update Password Success.";
				
				setMyCookies("keico_password", $new);
				// echo getMyCookies("keico_password");
			}else{
				$msg="Update Password Fail.";
			}
		}
		echo "<script>alert('".$msg."');</script>";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User - Edit Password</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">User -&gt; Edit Password</p>
<table width="800" border="0" cellspacing="2" cellpadding="2">
  <form name="frmGuest" method="post" action="<?php echo $uri; ?>?menu=tbsecguestedita.php">
  <tr>
    <td width="117" height="25" style="padding-right:0"><strong>User ID</strong></td>
    <td width="17" align="center" style="padding:0">:</td>
    <td width="646" style="padding-left:0"><u><strong><?php echo getMyCookies("keico_userid");?></strong></u></td>
  </tr>
  <tr>
    <td style="padding-right:0"><strong>Old Password</strong></td>
    <td align="center" style="padding:0">:</td>
    <td style="padding-left:0"><input type="password" name="old" id="old" value="<?php echo $old;?>"></td>
  </tr>
  <tr>
    <td style="padding-right:0"><strong>New Password</strong></td>
    <td align="center" style="padding:0">:</td>
    <td style="padding-left:0"><input type="password" name="new" id="new" value="<?php echo $new;?>"></td>
  </tr>
  <tr>
    <td style="padding-right:0"><strong>Confirm Password</strong></td>
    <td align="center" style="padding:0">:</td>
    <td style="padding-left:0"><input type="password" name="confirm" id="confirm" value="<?php echo $confirm;?>"></td>
  </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td>&nbsp;</td>
    <td><input type="submit" name="save" id="save" value="save" class="button_add"><?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;&nbsp;$msg";}?></td>
  </tr>
  </form>
</table>
<p>&nbsp;</p>
</body>
</html>