<?php			
	ini_set('memory_limit', '-1');
	set_time_limit(0);
	session_start();
	
	// Set script dan style kedalam parameter 
	
	if($_GET["ajax"] == 1){
		$SOURCE=$_SESSION["SOURCE"];
		$DEST=$_SESSION["DEST"];
		
		migrate_sql_to_mysql($SOURCE, $DEST);
		
		exit;
	}
	
	if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip'))
		ob_start("ob_gzhandler");
	else
		ob_start();
	
	
	include "common/function/function.php";
	$grabber=setScript();
	
	if($_POST["btnProcess"]){
		$HOST1=$_POST["hostname"];
		$HOST2=$_POST["hostname2"];
		$DB1=$_POST["typedb"];
		$DB2=$_POST["typedb2"];
		$USER1=$_POST["username"];
		$USER2=$_POST["username2"];
		$PASS1=$_POST["password"];
		$PASS2=$_POST["password2"];
		
		$SOURCE=array("host" => $HOST1, "user" => $USER1, "pass" => $PASS1, "db" => $DB1);
		$DEST=array("host" => $HOST2, "user" => $USER2, "pass" => $PASS2, "db" => $DB2);
		
		$_SESSION["MSG"]="";
		$_SESSION["SOURCE"]=$SOURCE;
		$_SESSION["DEST"]=$DEST;
		
		echo $grabber;
		echo "<div id=\"result\">Please Wait..</div>
			  <script>
				  window.setTimeout(\"getStatus()\", 3000);
				  
				  function getStatus(){
					  var name = 'MSG=';
					  var ca = document.cookie.split(';');
					  for(var i=0; i<ca.length; i++) {
						var c = ca[i];
						while (c.charAt(0)==' ') c = c.substring(1);
						if (c.indexOf(name) == 0) $('#result').html(c.substring(name.length,c.length));
					  }
					  
			      	  window.setTimeout(\"getStatus()\", 1000);
				  }
				  
				  $.ajax({
					 url: 'migrate.php?ajax=1',
					 cache: true,
					 type: 'get'
				  });
		      </script>";
		
		ob_flush();
		flush();
		
		exit;
	}
	
	function migrate_sql_to_mysql($SOURCE, $DEST){
		// ====================================================
		// Dibuat oleh Rahim Pulungan (bon)
		// 29-01-2015
		// ====================================================
				
		$hostname=$SOURCE["host"];
		$username=$SOURCE["user"];
		$psw=$SOURCE["pass"];
		$db=$SOURCE["db"];
		
		$hostname2=$DEST["host"];
		$username2=$DEST["user"];
		$psw2=$DEST["pass"];
		$db2=$DEST["db"];
		
		$link = mssql_connect($hostname, $username, $psw);
		mssql_select_db($db, $link);
		
		$link2 = mysql_connect($hostname2, $username2, $psw2);
		mysql_select_db("phpmyadmin", $link2);
		
		// DROP DATABASE
		$return="DROP DATABASE `" . $db2 . "`";
		$exe=mysql_query($return, $link2);
		if(mysql_error()) $MSG.=mysql_errno() . " : " . mysql_error() . "<br />";
		mysql_free_result();
		// END DROP DATABASE
		
		// CREATE DATABASE
		$return="CREATE DATABASE `" . $db2 . "`";
		$exe=mysql_query($return, $link2);
		if(mysql_error()) $MSG.=mysql_errno() . " : " . mysql_error() . "<br />";
		mysql_free_result($exe);
		// END CREATE DATABASE
		
		// USE DATABASE
		mysql_select_db($db2, $link2);
		// END CREATE DATABASE
		
		$query="SELECT * FROM information_schema.tables ORDER BY TABLE_NAME ASC";
		$sql=mssql_query($query, $link);
		while($r=mssql_fetch_array($sql)){
			$return="";
			
			setcookie("MSG", "Create Table " . $r["TABLE_NAME"] . " (Progress)", time()+60*60*24*30, "/");
			
			// CREATE SCRIPT CREATE TABLE
			$return= 'CREATE TABLE `' . $r["TABLE_NAME"] . '` (';
			
			$N=0;
			$COLUMNS=array();
			$query="SELECT *, COLUMNPROPERTY(object_id(TABLE_NAME), COLUMN_NAME, 'IsIdentity') AS [IS_IDENTITY] 
					FROM information_schema.columns WHERE TABLE_NAME = N'" . $r["TABLE_NAME"] . "'";
			$sql2=mssql_query($query, $link);
			while($r2=mssql_fetch_array($sql2)){
				if($N > 0) $return.=',';
				
				$COLUMNS[]=$r2["COLUMN_NAME"];
				
				// SET FIELD TABLE
				$TYPE=$r2["DATA_TYPE"];
				
				switch($TYPE){
					case "numeric": case "real": case "bigint":
						$TYPE="DOUBLE";
						break;
					case "nvarchar": case "char":
						$TYPE="VARCHAR";
						break;
				}
				
				$LENGTH=$r2["CHARACTER_MAXIMUM_LENGTH"];
				
				if($LENGTH == -1 && strtolower($TYPE) == "varchar") $TYPE="TEXT"; 
				
				$return.='`' . $r2["COLUMN_NAME"] . '` ' . strtoupper($TYPE);
				$return.=(strtolower($TYPE) == "varchar"? "(" . $r2["CHARACTER_MAXIMUM_LENGTH"] . ") ": " ");
				$return.=($r2["IS_NULLABLE"] == "NO"? "NOT NULL": "NULL");
				$return.=($r2["IS_IDENTITY"] == "1"? " AUTO_INCREMENT": "");
				
				$N++;
			}
			mssql_free_result($sql2);
			
			$N=0;
			$PRIMARY="";
			$query="SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS [tc] 
					JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE [ku] ON tc.CONSTRAINT_NAME 
					= ku.CONSTRAINT_NAME AND ku.table_name = '" . $r["TABLE_NAME"] . "'";
			$sql2=mssql_query($query, $link);
			while($r2=mssql_fetch_array($sql2)){
				if($N > 0) $PRIMARY.=', ';
				
				$PRIMARY.="`" . $r2["COLUMN_NAME"] . "`";
				
				$N++;
			}
			mssql_free_result($sql2);
			
			if($PRIMARY != ""){
				$return.=', PRIMARY KEY (' . $PRIMARY . ')';
			}
			
			$return.=')';			
			$exe=mysql_query($return, $link2);
			// END CREATE TABLE		
			
			$return="";
			
			setcookie("MSG", "Insert Table " . $r["TABLE_NAME"] . " (Progress)", time()+60*60*24*30, "/");
			
			// INSERT TABLE	
			$M=0;
			$query="SELECT * FROM [" . $r["TABLE_NAME"] . "]";
			$sql2=mssql_query($query, $link);
			while($r2=mssql_fetch_array($sql2)){		
				$FIELDS="";	$VALUES="";
				
				for($i=0; $i < count($COLUMNS); $i++){
					if($i > 0){ $FIELDS.=','; $VALUES.=','; }
					
					$FIELDS.="`" . $COLUMNS[$i] . "`";
					
					$VALUES.="'" . $r2[$COLUMNS[$i]] . "'";
				}
				
				$return="INSERT INTO `" . $r["TABLE_NAME"] . "` (" . $FIELDS . ") VALUES (" . $VALUES . ")";
				setcookie("MSG", "Query Table: " . $return . " (Progress)", time()+60*60*24*30, "/");				
				$exe=mysql_query($return, $link2);
				
				
				$FIELDS="";	$VALUES=""; $return="";
			}
			mssql_free_result($sql2);
			// END INSERT TABLE	
			
			setcookie("MSG", "Insert Table " . $r["TABLE_NAME"] . " (Finish)", time()+60*60*24*30, "/");
			
			$A++;
		}
		mssql_free_result($sql);
			
		echo $MSG;
		
		exit;
	}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Maintenance -> BackUp Database</title>
<?php echo $grabber; ?>
</head>

<body>
<p class="title_top_content">Migrate Database SQL To MySql</p>
<form name="frmBackUp" method="post" action="migrate.php">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Database SQL</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27"><strong>Database</strong></td>
        <td><input type="text" name="typedb" value="<?php echo $DB1; ?>" style="background:#FFFFFF;" /></td>
      </tr>
      <tr>
        <td height="27"><strong>Server</strong></td>
        <td><input name="hostname" type="text" id="hostname" size="35" value="<?php echo $HOST1;?>">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;127.0.01/SQLExpress&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>User Name</strong></td>
        <td width="713"><input name="username" type="text" id="username" size="30" value="<?php echo $USER1;?>">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;sa&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td height="27"><strong>Password</strong></td>
        <td><input type="password" name="password" id="password" value="<?php echo $PASS1;?>" autocomplete="yes"></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Database MySql</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td height="27"><strong>Database</strong></td>
        <td><input type="text" name="typedb2" value="<?php echo $DB2; ?>" style="background:#FFFFFF;" /></td>
      </tr>
      <tr>
        <td height="27"><strong>Server</strong></td>
        <td><input name="hostname2" type="text" id="hostname2" size="35" value="<?php echo $HOST2;?>">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;localhost&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>User Name</strong></td>
        <td width="713"><input name="username2" type="text" id="username2" size="30" value="<?php echo $USER2;?>">
&nbsp;&nbsp;&nbsp;<span style="color:#00F">Example : <strong>&lsquo;&lsquo;root&rsquo;&rsquo;</strong></span></td>
      </tr>
      <tr>
        <td height="27"><strong>Password</strong></td>
        <td><input type="password" name="password2" id="password2" value="<?php echo $PASS2;?>" autocomplete="yes"></td>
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
        <td class="asADS"><input name="btnProcess" type="submit" class="button_add" value="Process" /></td>
      </tr>
      <tr>
        <td height="5" class="asADS" scope="row"></td>
      </tr>
    </table>
  </div>
</div>
</body>
</html>

<?php
	ob_end_flush();
?>