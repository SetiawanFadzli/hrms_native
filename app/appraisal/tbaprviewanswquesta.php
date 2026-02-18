<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbaprviewanswquesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Answer Questionnaire";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		exit;
	}
	
	if(strtolower($_GET["action"])=="selectuser"){
		$empid=$_GET["empid"];
		$query="select * from `tbempinfa` where `empid` = '$empid'";
		$mysql=@mysql_query($query);
		$r=@mysql_fetch_array($mysql);
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	}else{
		$empid="";
		$name="";
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> View Answer Questionnaire</title>
<link href="style/style.css" media="screen" rel="stylesheet" type="text/css" />
<script language="javascript" src="js/event_keypress.js"></script>
<script language="javascript">
	function textChange(){
		var frm=document.forms["frmAprsl"];	
		var empid=frm.empid.value.replace(" ","");
		var selectid = document.getElementById("listanswer");
		var dataSource="tbaprlistanswquesta.php?empid=" + empid;
		var XMLHttpRequestObject = false;
			
		if (window.XMLHttpRequest) {
			XMLHttpRequestObject = new XMLHttpRequest();
		} else if (window.ActiveXObject) {
			XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
		}
			
		if(XMLHttpRequestObject) {
			XMLHttpRequestObject.open("GET", dataSource);
			XMLHttpRequestObject.onreadystatechange = function()
			{
				if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
					selectid.innerHTML=XMLHttpRequestObject.responseText;
				}
			}
			XMLHttpRequestObject.send(null);
		}
	}
	
	function focusMy(){
		var empid=document.getElementById('empid');
		empid.focus();	
	}

	function gotoLink(varLink){		
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if(parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";	
		}else{
			IDBG.style.background="#FFFFFF";	
		}
	}
</script>
</head>

<body onLoad="focusMy();">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Answer Questionnaire</span></p>
<form name="frmAprsl" action="tbaprviewanswquesta.php" method="post">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Appraisal Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Employee ID</strong></td>
        <td width="723"><input type="text" name="empid" id="empid" value="<?php echo $empid;?>" onFocus="textChange()" readonly style="background:#FFF"/>
        <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=tbaprviewanswquesta.php'"/></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Name</strong></td>
        <td width="723"><input type="text" name="name" value="<?php echo $name; ?>" readonly size="32" style="background:#FFF"/></td>
      </tr>
      <tr>
        <td height="40">&nbsp;</td>
        <td><input type="submit" name="clear" id="clear" value="   clear   "></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <br />
</form>
<div id='listanswer'></div>
  <br /><br />
</body>
</html>