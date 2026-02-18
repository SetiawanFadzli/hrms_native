<?php
	include "common/function/function.php";
	include "function_file/function_pass.php";
	include "function_file/function_cookies.php";
	
	$keico_username=getMyCookies("keico_username");
	$modulename = "TABLE";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<script type="text/javascript" src="stlib.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style type="text/css">
	body {
	background-image: url(images/BckLeft.jpg);
	background-repeat: repeat;
}
-->
</style>
</head>

<body>
<?php
	if(getMyCookies("keico_username")==""){
		echo"<script type='text/javascript'>alert('Your session has been expired. Please login again!');parent.document.location.href='index.php?action=logout';</script>";
	}
?>
<?php
$sqlquery="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username' LIMIT 1";
$Rquery=sql_query($sqlquery);
$data=sql_fetch_array($Rquery);
if ($data){
	$cek=1;
	$grpmenuaccessa = $data["grpmenuaccessa"];
}else{
	if (getMyCookies("keico_username")=="everyone"){$cek=1;}
	$grpmenuaccessa = "everyone";
}

if ($cek==1){
	$i=0;
	$main=1;
	$subsqlquery="SELECT * FROM `tbsecmenuaccessa` WHERE `grpmenuaccessa` = '$grpmenuaccessa' ";
	$subsqlquery.="AND `modulename`='$modulename' ORDER BY `mainmenu`, `countmenu` ASC";
	$subRquery=sql_query($subsqlquery);
	while($subdata=sql_fetch_array($subRquery)){
		$i++;
		if (($subdata["statusmenu"]=="2main") && ($main==1)) {
			$main++;
?>
<a href="http://www.dhtml-menu-builder.com"  style="display:none;visibility:hidden;">Javascript DHTML Tree Menu Powered by dhtml-menu-builder.com</a>
<script type="text/javascript">
<!--
stBM(290,"tree40cc",[0,"","","blank.gif",0,"left","auto","auto",1,0,-1,-1,-1,"none",0,"#5b80cc","transparent","","repeat-y",1,"simple_f.gif","simple_uf.gif",9,9,0,"","","","",0,1,3,1,"center",0,0,0,"","","","",""]);
stBS("p0",[0,1,"",-2,"",-2,50,25,3]);
stIT("p0i0",["          <?php echo $subdata["mainmenu"]; ?>","","_self","","","","",1,26,"bold 8pt 'Arial'","#000000","none","transparent","XPbanner1.gif","no-repeat","bold 8pt 'Arial'","#3399FF","none","transparent","XPbanner1a.gif","no-repeat","bold 8pt 'Arial'","#000000","none","transparent","XPbanner1.gif","no-repeat","bold 8pt 'Arial'","#3399FF","none","transparent","XPbanner1a.gif","no-repeat",1,0,"left","middle",235,28,"XParrow1a.gif","XParrow2a.gif","XParrow1.gif","XParrow2.gif",20,22,1]);
stBS("p1",[,,"progid:DXImageTransform.Microsoft.Wipe(GradientSize=1.0,wipeStyle=1,motion=forward,enabled=0,Duration=0.20)",5,"progid:DXImageTransform.Microsoft.Wipe(GradientSize=1.0,wipeStyle=1,motion=reverse,enabled=0,Duration=0.20)",4,90],"p0");

<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if (($subdata["statusmenu"]=="2main") && ($main==2)) {
				$main++;
?>
stES();
stIT("p0i1",["            <?php echo $subdata["mainmenu"]; ?>",,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,,0,0,"","","","",0,0,0],"p0i0");
stBS("p2",[,0,,,,,,-1],"p0");

<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if (($subdata["statusmenu"]=="2main") && ($main==3)) {
				$main++;
?>
stES();
stIT("p0i2",["           <?php echo $subdata["mainmenu"]; ?>"],"p0i1");
stBS("p3",[],"p2");

<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if (($subdata["statusmenu"]=="2main") && ($main==4)) {
				$main++;
?>
stES();
stIT("p0i3",["           <?php echo $subdata["mainmenu"]; ?>"],"p0i1");
stBS("p4",[],"p2");

//============================================
<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if (($subdata["statusmenu"]=="2main") && ($main==5)) {
				$main++;
?>
stES();
stIT("p0i3",["           <?php echo $subdata["mainmenu"]; ?>"],"p0i1");
stBS("p4",[],"p2");
//============================================

//============================================
<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if (($subdata["statusmenu"]=="2main") && ($main==6)) {
				$main++;
?>
stES();
stIT("p0i3",["           <?php echo $subdata["mainmenu"]; ?>"],"p0i1");
stBS("p4",[],"p2");
//============================================

//============================================
<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if (($subdata["statusmenu"]=="2main") && ($main==7)) {
				$main++;
?>
stES();
stIT("p0i3",["           <?php echo $subdata["mainmenu"]; ?>"],"p0i1");
stBS("p4",[],"p2");
//============================================

<?php
			} //end if ($subdata["statusmenu"]=="1module")
			else if ($subdata["statusmenu"]=="3sub") {
?>
stIT("p1i0",["<?php echo $subdata["submenu"]; ?>","<?php echo $subdata["valuemenu"]; ?>","mainFrame",,,"people_f.gif","people_f.gif",20,20,"8pt 'Arial'","#FFFFFF",,,"XPline.gif","repeat-y","8pt 'Arial'","#000000",,,"XPline.gif","repeat-y","8pt 'Arial'",,,,"XPline.gif","repeat-y","8pt 'Arial'","#000000","underline",,"XPline.gif","repeat-y",,,,,0,0,"","","","",0,0,0],"p0i0");
<?php
			} 
	} //end while($subdata=sql_fetch_array($subRquery))
	} //end while($data=sql_fetch_array($Rquery))
?>
stES();
stES();
stEM();
//-->
</script>
<div id="contentcookies"></div>
</body>
</html>

