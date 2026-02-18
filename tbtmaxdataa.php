<?php
	include "common/function/function.php";
	include "connhr_sec.php";
	include "function_file/function_crypt.php";
	include "function_file/function_cookies.php";
	
	if(strtolower(getMyCookies("keico_username")) != "author" || decrypt(getMyCookies("keico_password")) != "pthmsac@128"):
		header("location: main.php");
		exit();
	endif;
	
	if($_SERVER['REQUEST_METHOD'] == "POST"):
		$maxdata=intval($_POST["maxdata"]);
			
		  if($maxdata >= 500):
			  $file="common/bin/maxdata.dat";
			  
			  $data="KOlasdawJIJASDJlaksPKCA,Oaso232kn4932bbsdmczx1nfa84sdalfd0012Aqdlmsldmadcp2NI3Qo1044##1@**40394hdfnad-";
			  $data.=$maxdata;
			  $data.="-dsdkndkasdojeHASNDFSKFNOJipndas'P9213833U74BOWUSB12BDSK CWSIdmasdJMDMAOhdsa;ffnHIEIDNXIASDBQWIESAD-";
			  $data.="99yH3H877gb7sd9e3oh9G73H9h9hd9awe92h1877GD8SH9h93h493hda9h9HH43H9h8h8fdh38hBD8WER8H38Hndanda9h8hN8HD8";
			  
			  $fp=fopen($file, "w");
			  fwrite($fp, encrypt($data));
			  fclose($fp);
			  
			  $msg="Save success.";	
		  else:
			  $msg="Save fail, minimal data 500.";	
		endif;
	endif
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link ilo-full-src="image/images.ico" rel="SHORTCUT ICON" href="image/bullet.png" type="image/x-icon">
<title>HRIS Software</title>
<style type="text/css">
<!--
* {
	margin: 0;
	padding: 0;
	font-family: arial, tahoma, 'times';
	font-size: 11px;
	color: #137193;
}

body, form {
	width: 100%;
	height: 100%;
	background: url('images/BckMain.jpg') no-repeat;
	background-size: 100%;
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

#container_table #center{
	margin: 18px 0 0 22px;
	width:355px; 
	height:120px; 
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
	padding: 0 0 10px 0;
	text-align: center;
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
input[type="password"]{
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
<?php if(!empty($msg)) echo "<script>alert('{$msg}');</script>"; ?>
<form name="frmMax" method="post" runat="server" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
<table cellpadding="0" cellspacing="0" border="0" width="100%" height="100%">
  <tr>
  	<td align="center">
    <table id="container_table" cellpadding="0" cellspacing="0" border="0" width="400" height="220">
      <tr>
        <td valign="top">
    	<div id="top">
        	<div style="font-size: 18px; font-weight: bold; margin: 20px 0; text-align: center; color: #FFFFFF;">HRIS SYSTEM</div>
        </div>
        <div><hr style="width:350px; margin-left:25px;" /></div>
    	<div id="center">
            <div style="height: 13px;"></div>
            <div class="text">Maximum Data Employee</div>
            <div class="input"><input type="text" name="maxdata" id="maxdata" value="<?php echo $maxdata; ?>"  /></div>
            <div style="width: 89px; float: left; padding: 10px 0 0 39px">&nbsp;</div>
            <div class="submit"><input type="submit" name="save" id="save" style="border: none; background: url('images/btn_save.png') no-repeat; width: 75px; height: 27px;" onMouseOver="this.style.cursor='pointer'" value="" />&nbsp;&nbsp;<input type="button" name="exit" id="exit" style="border: none; background: url('images/btn_exit.png') no-repeat; width: 75px; height: 27px;" onClick="window.location='index.php'" onMouseOver="this.style.cursor='pointer'" /></div>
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