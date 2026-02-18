<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php"); exit;}
	 $empid=$_GET['empid'];
	 if(empty($empid)){
		$empid=getMyCookies("empidcookies");
	 }
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='". $_SERVER["PHP_SELF"] ."?menu=tbemplistloga.php';
			  </script>";
		exit;
	}
	
	
		
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		if(strtolower($position) == "director" || strtolower($position) == "general manager" || strtolower($position) == "manager representatif"){
			$division="===All Branch===";
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "manager"){
			$division=$divisions[1];
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "head department"){
			$division=$divisions[1];
			$department=$departments[1];
			$title="===All Branch===";
		}else{
			$division=$divisions[1];
			$department=$departments[1];
			$title=$titles[1];
		}
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}	
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
a:link, a:visited{text-decoration:none; color:#C33; line-height:18px;}
#tabs{
  overflow: hidden;
  width: 1000px;
  margin: 0;
  padding: 0;
  list-style: none;
}

#tabs li{
  float: left;
  margin: 0 .5em 0 0;
}

#tabs a{
  position: relative;
  background: #ddd;
  background-image: linear-gradient(to bottom, #fff, #ddd);  
  padding: .3em 1.5em;
  float: left;
  text-decoration: none;
  color: #444;
  text-shadow: 0 1px 0 rgba(255,255,255,.8);
  border-radius: 5px 0 0 0;
  box-shadow: 0 2px 2px rgba(0,0,0,.4);
}

#tabs a:hover,
#tabs a:hover::after,
#tabs a:focus,
#tabs a:focus::after{
  background: #fff;
}

#tabs a:focus{
  outline: 0;
}

#tabs a::after{
  content:'';
  position:absolute;
  z-index: 1;
  top: 0;
  right: -.5em;  
  bottom: 0;
  width: 1em;
  background: #ddd;
  background-image: linear-gradient(to bottom, #fff, #ddd);  
  box-shadow: 2px 2px 2px rgba(0,0,0,.4);
  transform: skew(10deg);
  border-radius: 0 5px 0 0;  
}

#tabs #current a,
#tabs #current a::after{
  background: #fff;
  z-index: 3;
}

#content
{
	background: #fff;
	padding: 2em;
	height: 300px;
	width:940px;
	position: relative;
	z-index: 2;
	border-radius: 0 5px 5px 5px;
	box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
	background-color: #FFFFFF;
}

#content1
{
	background: #fff;
	height: 10px;
	width:1000px;
	position: relative;
	z-index: 2;
	border-radius: 0 0 0 0;
	box-shadow: 0 -2px 3px -2px rgba(192, 192, 192, .5);
	background-color:#FFF;
}
#isi
{
	background: #fff;
	padding: 2em;
	height: 50px;
	width:600px;
	position: relative;
	z-index: 2;
	border-radius: 0 5px 5px 5px;
	box-shadow: 0 -2px 3px -2px rgba(0, 0, 0, .5);
	background-color:  #FFFFFF;
}
</style>

<script>
	
	var stile = "top=150, left=250, width=800, height=800,scrollbars=1";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
	function changeBGC(){
		document.bgColor='#FFFFFF';
	}
	
</script>
</head>

<body>

<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Log Employee :<strong><?php echo "  ". $empid."  =>>>  ".$name;?></div>
<ul id="tabs" style="margin-top:20px;">
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogfamily.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Family</a></li>
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogemergency.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Emergency</a></li>
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogeducation.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Education</a></li>
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogcertificate.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Certificate</a></li>
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemploglanguage.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Language</a></li>
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogtraining.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Training</a></li> 
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogskill.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Skills</a></li>
	<!--<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogsick.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Sick</a></li>-->
    <li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogresult.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Test Result</a></li>
	
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogdiklatpenjenjangan.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Diklat Penjenjangan</a></li>
    <!--<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogcertificate.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Certificate</a></li>-->
</ul>
<div id="content1"> 
</div>

<ul id="tabs">
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogexperience.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Experience</a></li>
<!--<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogcareer.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Career</a></li>-->
<!--<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogmutation.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Transfer</a></li>-->
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogcontract.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Contract</a></li>
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogmistake.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Mistake</a></li>
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogequipment.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Equipment</a></li>
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogother.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Other</a></li>
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogmedsos.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Media Sosial</a></li>
<li><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplogdiklatinst.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Diklat Instansi</a></li>
<li id="personal"><a href="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemppersinfa.php&empid=<?php echo $empid;?>"  target="main" onclick="javascript:changeBGC()">Master Personal</a></li>
</ul>

</body>
</html>