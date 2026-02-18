<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctlistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Applicant";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$empid=getMyCookies('empidrct');
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Applicant ID Not set...\\nPlease select Applicant ID first..');	
			  window.location='tbrctlistloga.php';
			  </script>";
		exit;
	}
	
	if($_GET["action"]=="delete"){
		$form=strtolower($_GET["form"]);
		
		if($form=="career"){
			$a=$_GET["provider"]; $b=$_GET["date"]; $c=$_GET["oldposition"]; $d=$_GET["newposition"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctcareera` where `empid`='$empid' and `provider`='$a' and `datec`='$b' and ";
			$query.="`oldpositionid`='$c' and `newpositionid`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="certificate"){
			$a=$_GET["certificate"]; $b=$_GET["year"]; $c=$_GET["descr"]; 
			
			$query="delete from `tbrctcertificatea` where `empid`='$empid' and `certificate`='$a' and `yearfr`='$b' and ";
			$query.="`descr`='$c'";
			
			sql_query($query);
		}else if($form=="contract"){
			$a=$_GET["nocontract"]; $b=$_GET["project"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["date3"];
			
			$query="delete from `tbrctappointltra` where `empid`='$empid' and `nocontract`='$a' and `projectid`='$b' and ";
			$query.="`datet`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			sql_query($query);
		}else if($form=="education"){
			$a=$_GET["education"]; $b=$_GET["date1"]; $c=$_GET["date2"]; $d=$_GET["placee"]; $e=$_GET["school"];
			
			$query="delete from `tbrcteducationa` where `empid`='$empid' and `eduid`='$a' and `datefr`='$b' and ";
			$query.="`datetl`='$c' and `placee`='$d' and `schooln`='$e'";
			
			sql_query($query);
		}else if($form=="experience"){
			$a=$_GET["company"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["lastposition"];
			
			$query="delete from `tbrctexprhista` where `empid`='$empid' and `company`='$a' and `address`='$b' and ";
			$query.="`datefr`='$c' and `datetl`='$d' and `lastposition`='$e'";
			
			sql_query($query);
		}else if($form=="family"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			$query="delete from `tbrctfamilya` where `empid`='$empid' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="language"){
			$a=$_GET["lang"]; $b=$_GET["autorithy"]; $c=$_GET["passive"]; $d=$_GET["active"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctlanguagea` where `empid`='$empid' and `langid`='$a' and `authority`='$b' and ";
			$query.="`passiveval`='$c' and `activeval`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="mistake"){
			$a=$_GET["mistake"]; $b=$_GET["letter"]; $c=$_GET["date"]; $d=$_GET["descr"]; 
			
			$query="delete from `tbrctmistakea` where `empid`='$empid' and `warndescr`='$a' and `letterno`='$b' and ";
			$query.="`datem`='$c' and `descr`='$d'";
			
			sql_query($query);
		}else if($form=="mutation"){
			$a=$_GET["provider"]; $b=$_GET["date"]; $c=$_GET["oldposition"]; $d=$_GET["newposition"];
			
			$query="delete from `tbrctmutationa` where `empid`='$empid' and `provider`='$a' and `datec`='$b' and ";
			$query.="`oldpositionid`='$c' and `newpositionid`='$d'";
			
			sql_query($query);
		}else if($form=="other"){
			$a=$_GET["about"]; $b=$_GET["date"]; $c=$_GET["descr"]; 
			
			$query="delete from `tbrctothera` where `empid`='$empid' and `about`='$a' and `dateo`='$b' and ";
			$query.="`descr`='$c'";
			
			sql_query($query);
		}else if($form=="sick"){
			$a=$_GET["sick"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["descr"];
			
			$query="delete from `tbrctsicksa` where `empid`='$empid' and `sicks`='$a' and `address`='$b' and ";
			$query.="`startdate`='$c' and `enddate`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="skill"){
			$a=$_GET["skill"]; $b=$_GET["descr"]; 
			
			$query="delete from `tbrctskillsa` where `empid`='$empid' and `skills`='$a' and `descr`='$b'";
			
			sql_query($query);
		}else if($form=="test"){
			$a=$_GET["test"]; $b=$_GET["date"]; $c=$_GET["iq"]; $d=$_GET["technical"]; $e=$_GET["personality"]; $f=$_GET["characteristic"];
			
			$query="delete from `tbrctrecrslta` where `empid`='$empid' and `applayfor`='$a' and `daterecr`='$b' and ";
			$query.="`iqtest`='$c' and `technicaltest`='$d' and `personality`='$e' and `characteristic`='$f'";
			
			sql_query($query);
		}else if($form=="training"){
			$a=$_GET["topic"]; $b=$_GET["provider"]; $c=$_GET["address"]; $d=$_GET["date1"]; $e=$_GET["date2"];
			
			$query="delete from `tbrcttraininga` where `empid`='$empid' and `topic`='$a' and `provider`='$b' and ";
			$query.="`address`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			sql_query($query);
		}
	}
		
	$query="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$positions=@explode(",", $r['positionid']);
		$titles=@explode(",", $r['titleid']);
		$position=$positions[1];
		$requestid=$r['requestid'];
		if(strtolower($position) == "director"){
			$division="===All Branch===";
			$department="===All Branch===";
			$title="===All Branch===";
		}else if(strtolower($position) == "head division"){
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
		$qualify=$r['qualify'];
	}	
	
	$property="style='background:#FFF' readonly='readonly'";
	$property2="style='width:100%; background:#FFF; font-size:9px' readonly='readonly'";
?>
<html>
<head>
<title>Recruitment -> All Log Applicant</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<style type="text/css">
img{border:0;}
a:link, a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">	
	function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'family'){linkPage='tbrctfamilya.php';}else if(varPage == 'contract'){linkPage='tbrctappointltra.php';}else if(varPage == 'education'){linkPage='tbrcteducationa.php';}else if(varPage == 'training'){linkPage='tbrcttraininga.php';}else if(varPage == 'certificate'){linkPage='tbrctcertificatea.php';}else if(varPage == 'language'){linkPage='tbrctlanguagea.php';}else if(varPage == 'skill'){linkPage='tbrctskilla.php';}else if(varPage == 'career'){linkPage='tbrctcareera.php';}else if(varPage == 'experience'){linkPage='tbrctexprhista.php';}else if(varPage == 'mutation'){linkPage='tbrctmutationa.php';}else if(varPage == 'sick'){linkPage='tbrctsicka.php';}else if(varPage == 'mistake'){linkPage='tbrctmistakea.php';}else if(varPage == 'test'){linkPage='tbrctrslta.php';}else if(varPage == 'other'){linkPage='tbrctothera.php';}
		
		window.location=linkPage + "?" + varParam;
	}
	
	function deleteRCD(varParam, varPage){
		if(confirm("Are you sure want to delete this data ?!")){
			window.location='recruitment.php?menu=tbrctlogcontainera.php&action=delete&form=' + varPage + "&" + varParam;
		}
	}
</script>	
</head>

<body>
<p class="title_top_content">All Log Applicant</p>
<form method="POST" name="frmTable" action="recruitment.php?menu=tbrctlogcontainera.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="149" height="27"><strong>Recruit ID</strong></td>
        <td width="250"><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="34" <?php echo $property;?>/></td>
        <td width="180"><strong>Request ID</strong></td>
        <td width="245"><input name="requestid" type="text" value="<?php echo $requestid; ?>" size="34" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Full Name</strong></td>
        <td width="250"><input name="fullname" type="text" value="<?php echo $name; ?>" size="34" <?php echo $property;?>/></td>
        <td scope="row"><strong>Qualification</strong></td>
        <td rowspan="3" valign="top"><textarea name="qualify" cols="28" rows="4" <?php echo $property;?>><?php echo $qualify; ?></textarea></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Position</strong></td>
        <td width="250"><input name="position" type="text" value="<?php echo $position; ?>" size="34" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Title</strong></td>
        <td width="250"><input name="title" type="text" value="<?php echo $title; ?>" size="34" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Education Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="gotoLink('', 'education')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Applicant" title="Add Applicant">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EDUCATION</span></a><br />
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="10%" height="25"><strong>Education</strong></td>
            <td width="22%"><strong>Date</strong></td>
            <td width="28%"><strong>Place</strong></td>
            <td width="30%"><strong>Institute</strong></td>
            <td width="9%"><strong>Setting</strong></td>
          </tr>
          <?php
		  	$query="Select * From `tbrcteducationa` where `empid` = '$empid' order by `eduid` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$edu=@explode(",", $r['eduid']);
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $edu[0];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['placee'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['schooln'];?>"></td>
            <td align="center" style="padding:0">
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
            &nbsp;
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
            </td>
          </tr>
          <?php
			}
		  ?>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Training Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="gotoLink('', 'training')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Applicant" title="Add Applicant">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TRAINING</span></a><br />
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="23%" height="25"><strong>Topic</strong></td>
            <td width="21%"><strong>Provider</strong></td>
            <td width="26%"><strong>Address</strong></td>
            <td width="20%"><strong>Date</strong></td>
            <td width="9%"><strong>Setting</strong></td>
          </tr>
          <?php
		  	$query="Select * From `tbrcttraininga` where `empid` = '$empid' order by `topic` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td width="18%" height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['topic'];?>"></td>
            <td width="12%" style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['provider'];?>"></td>
            <td width="38%" style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
            <td width="23%" style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
            <td width="9%" align="center" style="padding:0">
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
            &nbsp;
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
            </td>
          </tr>
          <?php
			}
		  ?>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto"></div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Language Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="gotoLink('', 'language')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Applicant" title="Add Applicant">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD LANGUAGE</span></a><br />
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Language</strong></td>
            <td width="12%"><strong>Authority</strong></td>
            <td width="8%"><strong>Passive</strong></td>
            <td width="8%"><strong>Active</strong></td>
            <td width="45%"><strong>Description</strong></td>
            <td width="9%"><strong>Setting</strong></td>
          </tr>
          <?php
		  	$query="Select * From `tbrctlanguagea` where `empid` = '$empid' order by `langid` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$langs=@explode(",", $r['langid']);
				$authoritys=@explode(",", $r['authority']);
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $langs[1];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $authoritys[1];?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['passiveval'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['activeval'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
            <td align="center" style="padding:0">
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
            &nbsp;
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
            </td>
          </tr>
          <?php
			}
		  ?>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2">Work Experience Information</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <a href="javascript:void();" onClick="gotoLink('', 'experience')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Applicant" title="Add Applicant">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EXPERIENCE</span></a><br />
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="23%" height="25"><strong>Company</strong></td>
            <td width="29%"><strong>Address</strong></td>
            <td width="22%"><strong>Date</strong></td>
            <td width="17%"><strong>Last Position</strong></td>
            <td width="9%"><strong>Setting</strong></td>
          </tr>
          <?php
		  	$query="Select * From `tbrctexprhista` where `empid` = '$empid' order by `company` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['company'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['lastposition'];?>"></td>
            <td align="center" style="padding:0">
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a>
            &nbsp;
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a>
            </td>
          </tr>
          <?php
			}
		  ?>
        </table>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box2">Control Form</td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS"><input type="submit" name="reload" class="button_other" value="Reload">
        <input type="button" name="back" class="button_delete" value="Back to List" onClick="window.location='recruitment.php?menu=tbrctlistloga.php'"></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</form>
<br /><br />
</body>
</html>