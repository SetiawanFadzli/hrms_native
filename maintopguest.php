<?php
//include('lock.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<script src="function_file/jquery-latest.js" type="text/javascript" language="javascript" ></script>
<script type="text/javascript">
//mendeklarasikan variabel
var pijaronline;
var rfunc;
cek=1;
ss=0;  
ns=0;
  
window.setTimeout("delayTitle()",2500)

//membuat fungsi
function waktu() {
   pijaronline = setTimeout( "waktu()", 1000 );
   waktuku = new Date();
   
   var dayarray = new Array("Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"); 
   var montharray = new Array("January","February","March","April","May","Juni","July","August","September","October","November","December"); 
   // Mengambil Nilai Waktu
   hari=waktuku.getDay();
   tgl=waktuku.getDate();
   bln=waktuku.getMonth();
   thn=waktuku.getFullYear() 
   
   jam   = waktuku.getHours();
   menit = waktuku.getMinutes();
   detik = waktuku.getSeconds();
   
   // Mengatur format waktu
   if (jam < 10)   jam   = "0" + jam;
   if (menit < 10) menit = "0" + menit;
   if (detik < 10) detik = "0" + detik;
   
   // Mengatur variabel isi/content
   document.getElementById("multazam").innerHTML = dayarray[hari]+" | "+montharray[bln]+" "+tgl+","+thn+" | "+jam+":"+menit+":"+detik; 
   }
   
   function fi(){
  	$("div").filter("#welcome").fadeIn("slow");
	}
	  
	function fo(){
		$("div").filter("#welcome").fadeOut("slow");
	}
   
   function delayTitle(){
	   	ss=ss+1;
		if (ss==2 && cek==0){
			cek=1;
			rfunc=fi();
			ss=0;		
			ns=ns+1;
			if (ns==1){
				document.getElementById("welcome").innerHTML="WELCOME&nbsp;&nbsp;&nbsp;";
			}else if(ns==2){			
				document.getElementById("welcome").innerHTML="<?php echo strtoupper(getMyCookies("keico_username")); ?>&nbsp;&nbsp;&nbsp;";
			}else if(ns==3){			
				document.getElementById("welcome").innerHTML="Welcome : <?php echo ucfirst(getMyCookies("keico_username")); ?>&nbsp;&nbsp;&nbsp;";
				ns=0;
			}
		}else if (ss==5 && cek==1){
			cek=0;
			rfunc=fo();
			ss=0;
		}
	
		setTimeout("delayTitle()",2500);
   }
</script>

<style type="text/css">
<!--
body {
	background-image: url(images/BckTop1.jpg);
	background-repeat: no-repeat;
	font-family: "Lucida Sans Unicode", "Lucida Grande", sans-serif;
}
.x-small {
	font-family:Verdana, Geneva, sans-serif;
	font-size:11px;
	font-weight:600;
}
.x-small a:link, .x-small a:visited{
	text-decoration:none;
	color:#00F;
}
.x-small a:hover{
	text-decoration:none;
	color:#F00;
}
.left {
	text-align: right;
}
.a {
	font-size: 10px;
}
.a {
	font-size: 14px;
}
#welcome{
	width:250px;
	text-align:right;
	font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;
	font-size:13px;
	font-weight:bold;
	float:right;
	padding-right:5px;
}
-->
</style>
</head>

<body onload="waktu();delayTitle();">
<table align="center">
		<tr><td width="250" align="center">
		<strong><span style="color:#000;font-family:'MS Serif', 'New York', serif;font-size:11px" id="multazam"></span></strong>
		</td></tr>
</table>  

<table width="1247" border="0">
  <tr>
    <td width="96">&nbsp;</td>
    <td width="96">&nbsp;</td>
    <td width="22">&nbsp;</td>
    <td width="608">&nbsp;</td>
    <td width="179" align="right"><span class="x-small" style="text-align:right"><a href="index.php" target="_top">Logout</a></span>&nbsp;&nbsp;</td>
    
    <td width="220" align="center" class="x-small">&nbsp;</td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td colspan="2"><div id='welcome'>Welcome : <?php echo ucfirst(getMyCookies("keico_username")); ?>&nbsp;&nbsp;&nbsp;</div>&nbsp;&nbsp;&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="52" colspan="3">&nbsp;</td>    
    <td colspan="2">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
