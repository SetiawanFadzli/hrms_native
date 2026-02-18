<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	
	
	$datepicker=$_POST['datepicker'];
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	
  	$datenow=str_replace("-", "", $datepicker);
  	if(empty($datenow)){$datenow=date("Ymd");}
  	$nmfile="log/log_".$datenow.".txt";
	
	if($_POST["delete"]){
		@unlink($nmfile);	
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Security - Report User Activity</title>
<?php echo $grabber;?>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd',
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
</script>
</head>

<body>
<p class="title_top_content">User Activities</p>
<table width="700" border="0" cellpadding="0" cellspacing="0">
<form name="frmAct" id="frmAct" action="<?php echo $uri;?>?menu=rptsecactivitya.php" method="post">
  <tr>
    <td width="90"><strong>Date Log</strong></td>
    <td width="610">
    <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
    </td>
  </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td>
    <input type="submit" name="view" id="view" class="button_add" value="View" onClick="return cekDate('datepicker');">
    <?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
    <input type="submit" name="delete" id="delete" class="button_other" value="Delete"<?php echo $dis; ?>>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</form>
</table>

<br />
<table width="800" border="1" cellpadding="2" cellspacing="2" style="border-collapse: collapse;">
  <tr bgcolor="#f3f3f3">
    <td height="30" colspan="6" align="center"><strong>List Activity User</strong></td>
  </tr>
  <tr bgcolor="#f3f3f3">
    <td width="86" height="25" align="center"><strong>User Name</strong></td>
    <td width="71" align="center"><strong>Date</strong></td>
    <td width="65" align="center"><strong>Time</strong></td>
    <td width="284" align="center"><strong>Pages</strong></td>
    <td width="79" align="center"><strong>Activity</strong></td>
    <td width="175" align="center"><strong>Key ID</strong></td>
  </tr>
  <?php
	if(file_exists($nmfile)){
		$fop=fopen($nmfile,"r");
		$fre=fread($fop, filesize($nmfile));
		fclose($fop);
		
		$fre=explode("\n",$fre);
		for ($i=0;$i<count($fre);$i++){
			$fwr=explode(",",$fre[$i]);
			$usr=trim($fwr[0]);
			$usr=($usr == "")? "&nbsp;": $usr;
			$dt=trim($fwr[1]);
			$dt=($dt == "")? "&nbsp;": $dt;
			$tm=trim($fwr[2]);
			$tm=($tm == "")? "&nbsp;": $tm;
			$pg=trim($fwr[3]);
			$pg=($pg == "")? "&nbsp;": $pg;
			$acv=trim($fwr[4]);
			$acv=($acv == "")? "&nbsp;": $acv;
			$kid=trim($fwr[5]);
			$kid=($kid == "")? "&nbsp;": $kid;
  ?>
  <tr>
    <td height="25"><?php echo $usr;?></td>
    <td><?php echo $dt;?></td>
    <td><?php echo $tm;?></td>
    <td><?php echo $pg;?></td>
    <td><?php echo $acv;?></td>
    <td><?php echo $kid;?></td>
  </tr>
  <?php
		}
	}
  ?>
</table>
<br /><br />
</body>
</html>