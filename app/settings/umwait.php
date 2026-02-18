<?php
	if(file_exists("um/finish.dat")){
		header("location:".$_SERVER["PHP_SELF"]."?menu=umfinish.php&action=".$_GET["action"]);
		exit;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta http-equiv="Refresh" content="3">
<title>Settings -> User Management</title>
<link rel="stylesheet" media="screen" type="text/css" href="style/style.css" />
</head>

<body>
<div id="wait" style="position:absolute; top:75px; left:0; color:#F00; text-align:center;width:100%;line-height:20px"><img src="image/wait.gif" width="64" height="64"><br /><br /><strong>Please Wait until process finish...</strong><br /><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=umfinish.php&action=<?php echo $_GET["action"];?>" style="color:#F00;font-weight:bold;" onMouseOver="this.style.color='#00F';this.style.textDecoration='none'" onMouseOut="this.style.color='#F00';this.style.textDecoration='underline'">cancel this process</a></div>
</body>
</html>