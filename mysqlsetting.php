<?php	
	
	$sqlmysetting = 1;
	include "function_file/function_sys.php";
	getSystem();
	
	if($_SERVER['REQUEST_METHOD']=="POST"){
		$server=$_POST["server"]; $user=$_POST["user"]; $pass1=$_POST["pass1"]; $pass2=$_POST["pass2"];
		$DBTYPE=$_POST["typedb"]; $DB=$_POST["db"];
		$myFile = "syshrms.dat";
		
		if(!file_exists($myFile)){
			$fh = fopen($myFile, 'w');
			fwrite($fh, "localhost^=^root");
			fclose($fh);
		}
		
		$descriptionmy="ASDKPda020j9dja9j3d38*&Hjdae&^@3hdfan;sad0k2l10)@#28n(`0293-dsada9=";
		
		if($pass1 != $pass2){
			echo "<script language='javascript'>alert('Confirm is not the same as password..!!');</script>";
		}else{
			if(strtolower($DBTYPE) == "sql server")
				$koneksi=@mssql_connect($server, $user, $pass1);
			else
				$koneksi=@mysql_connect($server, $user, $pass1);
				
			if(!$koneksi){echo "<script language='javascript'>alert('Connection to the server error..!!');</script>"; $err=1;}
			
			if($err != 1){
				$fh = fopen($myFile, 'w');
				fwrite($fh, $server."^=^".$user."^=^".$pass1."^=^".$DBTYPE."^=^".$DB."^=^".$descriptionmy);
				fclose($fh);
				echo "<script language='javascript'>alert('Test success, database connect..!!'); window.location='index.php';</script>";
			}
		}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MySQL Security For Connector HRMS</title>
<style type="text/css">
<!--
* {
	margin: 0;
	padding: 0;
	font-family: arial, tahoma, 'times';
	font-size: 11px;
	color: #137193;
}
span{
	color:#fff;	
	font-size: 18px;
}
body, form {
	width: 100%;
	height: 100%;
	background: url('images/BckMain.jpg') no-repeat;
	background-size: 100%;
}

.home a:link, .home a:visited{
	color: #137193;
	text-decoration: none;
}

.home a:hover{
	color: #C60;
	text-decoration: none;
}

#container_table{
	background-color:#116B8D;
	border-radius:10px 10px 10px 10px;
}

#container_table hr{
	background: #FFFFFF;
	height: 2px;	
	border: 1px solid #FFFFFF;
}

#container_table #center .home{
	float: left;
	font-size: 14px;
	padding: 10px 11px 0 39px;
}

#container_table #center{
	margin: 18px 0 10px 22px;
	width: 355px; 
	height: 430px; 
	background-color:#DBEAF9;
  vertical-align: middle;
  -webkit-border-radius: 4px;
     -moz-border-radius: 4px;
          border-radius: 4px;
  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
     -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
          box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
}

#container_table #center .text{
	width: 100%;
	padding: 0 0 10px 40px;
	text-align: left;
	font-size: 12px;
	font-weight: bold;
}

#container_table #center .input{
	width: 100%;
	text-align: center;
	font-size: 12px;
	font-weight: bold;
}

#container_table #center .submit{
	float: left;
	text-align: right;
	width: 188px;
	font-size: 14px;
	padding: 2px 0 0 0;
}

input[type="text"],
input[type="password"],
select{
  background-color: #ffffff;
  border: 1px solid #cccccc;
  display: inline-block;
  height: 28px;
  width: 280px;
  padding: 4px 6px;
  margin-bottom: 10px;
  font-size: 14px;
  line-height: 20px;
  color: #555555;
  vertical-align: middle;
  -webkit-border-radius: 4px;
     -moz-border-radius: 4px;
          border-radius: 4px;
  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
     -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
          box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
  -webkit-transition: border linear 0.2s, box-shadow linear 0.2s;
     -moz-transition: border linear 0.2s, box-shadow linear 0.2s;
       -o-transition: border linear 0.2s, box-shadow linear 0.2s;
          transition: border linear 0.2s, box-shadow linear 0.2s;
}

input[type="text"]:focus,
input[type="password"]:focus{
  border-color: rgba(82, 168, 236, 0.8);
  outline: 0;
  outline: thin dotted \9;
  /* IE6-9 */

  -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
     -moz-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
          box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 8px rgba(82, 168, 236, 0.6);
}
-->
</style>
</head>

<body>
<form action="mysqlsetting.php" method="post" name="frmSEC">
<table cellpadding="0" cellspacing="0" border="0" width="100%" height="100%">
  <tr>
  	<td align="center">
    <table id="container_table" cellpadding="0" cellspacing="0" border="0" width="400" height="500">
      <tr>
        <td valign="top">
    	<div id="top">
        	<div style="font-size: 18px; letter-spacing: 2px; font-weight: bold; margin: 20px 0; text-align: center;"><span>SETTING DATABASE SERVER</span></div>
        </div>
        <div><hr style="width:350px; margin-left:25px;" /></div>
    	<div id="center">
            <div style="height: 13px;"></div>
            <div class="text">DATABASE</div>
            <div class="input"><select name="typedb" id="typedb"><option value="mysql"<?php if(strtolower($DBTYPE) != "sql server") echo " selected"; ?>>MySql</option><option value="sql server"<?php if(strtolower($DBTYPE) == "sql server") echo " selected"; ?>>SQL Server</option></select></div>
            <div class="text">SERVER</div>
            <div class="input"><input type="text" name="server" id="server" value="<?php echo $server; ?>"  /></div>
            <div class="text">USER NAME</div>
            <div class="input"><input type="text" name="user" id="user" value="<?php echo $user; ?>"  /></div>
            <div class="text">PASSWORD</div>
            <div class="input"><input type="password" name="pass1" id="pass1" value="<?php echo $pass1; ?>" autocomplete="off" /></div>
            <div class="text">CONFIRM</div>
            <div class="input"><input type="password" name="pass2" id="pass2" value="<?php echo $pass2; ?>" autocomplete="off"   /></div>
            <div class="text">DATABASE</div>
            <div class="input"><input type="TEXT" name="db" id="db" value="<?php echo $db; ?>" autocomplete="off" /></div>
            <div class="home"><a href="index.php">BACK TO HOME</a></div>
            <div class="submit"><input type="submit" name="save" id="save" style="border: none; background: url('images/btn_save.png') no-repeat; width: 75px; height: 27px;" onMouseOver="this.style.cursor='pointer'" value="" /></div>
            <div style="clear: both;"></div>
        </div>
        <div id="imgwait" style="display: none; position: absolute; top: 38%; left: 6%; width: 353px; background: #FFFFFF; text-align: center; padding-top: 27px; height: 91px;"><img src="image/wait.gif" /></div>
        </td>
      </tr>
    </table>
    </td>
  </tr>
</table>
</form>
</body>
</html>