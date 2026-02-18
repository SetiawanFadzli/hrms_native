<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$trainingid=$_GET["trainingid"];
	if(!empty($trainingid)){
		$query="select * from `tbtraplana` where `training_id`='$trainingid'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		if($r){
			$training=$r['training_title'];	
		}
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Actual & Attendance Report</title>
<?php echo $grabber;?>
<script language="javascript">
function tanya(){
  if (document.getElementById("trainingid").value != ""){
    return true;
  }else{
	alert ("Training ID Is Empty");
	return false;
  }
}
</script>
</head>

<body>
<p class="title_top_content">Training Actual & Attendance Report</p>
<form action="<?php echo $uri;?>?menu=rpttraactualarpt.php" method="post" name="frmActual">
<div id="container">
<table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="121" height="25"><strong>Training ID</strong></td>
    <td width="708">
    <input name="trainingid" type="text" id="trainingid" readonly="readonly" value="<?php echo $trainingid;?>" />
    <input type="button" name="search" id="search" value="search" onclick="window.location='tblsttraininga.php?action=search&schedule=actual&targetlink=<?php echo $uri;?>__menu=rpttraactuala.php'" />
    </td>
  </tr>
  <tr>
    <td height="25" valign="top"><strong>Training Title</strong></td>
    <td>
    <textarea name="training" cols="25" rows="3" readonly="readonly" id="training"><?php echo $training;?></textarea>
    </td>
  </tr>
  <tr>
    <td height="35">&nbsp;</td>
    <td>
    <input type="submit" name="process" id="process" value="process" onclick="return tanya();" />
    <input type="button" name="clear" id="clear" value="clear" onclick="window.location='<?php echo $uri;?>?menu=rpttraactuala.php'" />
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</div>
</form>
</body>
</html>