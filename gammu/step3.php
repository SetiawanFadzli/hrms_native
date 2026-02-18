<?php include "menu2.php"; ?>

<h2>STEP 3 - Create And Installing Database</h2>

<?php
  if ($_POST['submit']) 
  {
    $dbname = $_POST['db'];
	$dbuser = $_POST['username'];
	$dbpass = $_POST['password'];
	
	mysql_connect("localhost", $dbuser, $dbpass);
	$query = "DROP DATABASE IF EXISTS ".$dbname;
	$result = mysql_query($query);
	$query = "CREATE DATABASE ".$dbname;
	$result = mysql_query($query);
	
	if (!$result) {
    die('<b>Error: </b>' . mysql_error());
    }

    $handle = @fopen("mysql-table.sql", "r");
	$content = fread($handle, filesize("mysql-table.sql"));
	$split = explode(";", $content);
	
	mysql_select_db($dbname);
	
	for ($i=0; $i<=count($split)-1; $i++)
	{
	  mysql_query($split[$i]);
    }

	fclose($handle);
	echo "<p>Database <b>\"".$dbname."\"</b> has been created</p>";
  }
?> 

<p><strong>Warning !! All data will be erase or you can skip this to next step</strong>.</p>
<p>Enter connection configuration of MySQL!</p>

<form method="post" action="<?php $_SERVER['PHP_SELF']; ?>">
<table width="577">
 <tr><td>USERNAME</td><td>:</td><td><input type="text" name="username"></td></tr>
 <tr><td>PASSWORD</td><td>:</td><td><input type="password" name="password"></td></tr>
 <tr>
   <td>DATABASE NAME TO CREATING HR_SMSD DB</td><td>:</td><td><input name="db" type="text" value="hr_smsd" readonly="readonly"></td></tr>
 <tr><td></td><td></td><td><input type="button" name="Button" value="INSTALL"></td></tr>
</table>

</form>