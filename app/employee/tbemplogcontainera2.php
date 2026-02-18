<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistloga.php"); exit;}
	 $empid=$_GET['empid'];
	 if(empty($empid)){
		$empid=getMyCookies("empidcookies");
	 }
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='tbemplistloga.php';
			  </script>";
		exit;
	}
	
	if($_GET["action"]=="delete"){
		$form=strtolower($_GET["form"]);
		
		if($form=="career"){
			$a=$_GET["provider"]; $b=$_GET["date"]; $c=$_GET["oldposition"]; $d=$_GET["newposition"]; $e=$_GET["descr"];
			
			save_History('`tbempcareerh`','`tbempcareera`','empid',$id);
			$query="delete from `tbempcareera` where `empid`='$empid' and `provider`='$a' and `datec`='$b' and ";
			$query.="`oldpositionid`='$c' and `newpositionid`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="certificate"){
			$a=$_GET["certificate"]; $b=$_GET["year"]; $c=$_GET["descr"]; 
			
			save_History('`tbempcertificateh`','`tbempcertificatea`','empid',$id);
			$query="delete from `tbempcertificatea` where `empid`='$empid' and `certificate`='$a' and `yearfr`='$b' and ";
			$query.="`descr`='$c'";
			
			sql_query($query);
		}else if($form=="contract"){
			$a=$_GET["nocontract"]; $b=$_GET["project"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["date3"];
			
			save_History('`tbempappointltrh`','`tbempappointltra`','empid',$id);
			$query="delete from `tbempappointltra` where `empid`='$empid' and `nocontract`='$a' and `projectid`='$b' and ";
			$query.="`datet`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			sql_query($query);
		}else if($form=="education"){
			$a=$_GET["education"]; $b=$_GET["date1"]; $c=$_GET["date2"]; $d=$_GET["placee"]; $e=$_GET["school"];
			
			save_History('`tbempeducationh`','`tbempeducationa`','empid',$id);
			$query="delete from `tbempeducationa` where `empid`='$empid' and `eduid`='$a' and `datefr`='$b' and ";
			$query.="`datetl`='$c' and `placee`='$d' and `schooln`='$e'";
			
			sql_query($query);
		}else if($form=="experience"){
			$a=$_GET["company"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["lastposition"];
			
			save_History('`tbempexprhisth`','`tbempexprhista`','empid',$id);
			$query="delete from `tbempexprhista` where `empid`='$empid' and `company`='$a' and `address`='$b' and ";
			$query.="`datefr`='$c' and `datetl`='$d' and `lastposition`='$e'";
			
			sql_query($query);
		}else if($form=="family"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			save_History('`tbempfamilyh`','`tbempfamilya`','empid',$id);
			$query="delete from `tbempfamilya` where `empid`='$empid' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="emergency"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			save_History('`tbempemergencyh`','`tbempemergencya`','empid',$id);
			$query="delete from `tbempemergencya` where `empid`='$empid' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			sql_query($query);
		}else if($form=="language"){
			$a=$_GET["lang"]; $b=$_GET["autorithy"]; $c=$_GET["passive"]; $d=$_GET["active"]; $e=$_GET["descr"];
			
			save_History('`tbemplanguageh`','`tbemplanguagea`','empid',$id);
			$query="delete from `tbemplanguagea` where `empid`='$empid' and `langid`='$a' and `authority`='$b' and ";
			$query.="`passiveval`='$c' and `activeval`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="mistake"){
			$a=$_GET["mistake"]; $b=$_GET["letter"]; $c=$_GET["date"]; $d=$_GET["descr"]; 
			
			save_History('`tbempmistakeah`','`tbempmistakea`','empid',$id);
			$query="delete from `tbempmistakea` where `empid`='$empid' and `warndescr`='$a' and `letterno`='$b' and ";
			$query.="`datem`='$c' and `descr`='$d'";
			
			sql_query($query);
		}else if($form=="mutation"){
			$a=$_GET["provider"]; $b=$_GET["date"]; $c=$_GET["oldposition"]; $d=$_GET["newposition"];
			
			save_History('`tbempmutationh`','`tbempmutationa`','empid',$id);
			$query="delete from `tbempmutationa` where `empid`='$empid' and `provider`='$a' and `datec`='$b' and ";
			$query.="`oldpositionid`='$c' and `newpositionid`='$d'";
			
			sql_query($query);
		}else if($form=="other"){
			$a=$_GET["about"]; $b=$_GET["date"]; $c=$_GET["descr"]; 
			
			save_History('`tbempotherh`','`tbempothera`','empid',$id);
			$query="delete from `tbempothera` where `empid`='$empid' and `about`='$a' and `dateo`='$b' and ";
			$query.="`descr`='$c'";
			
			sql_query($query);
		}else if($form=="sick"){
			$a=$_GET["sick"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["descr"];
			
			save_History('`tbempsicksh`','`tbempsicksa`','empid',$id);
			$query="delete from `tbempsicksa` where `empid`='$empid' and `sicks`='$a' and `address`='$b' and ";
			$query.="`startdate`='$c' and `enddate`='$d' and `descr`='$e'";
			
			sql_query($query);
		}else if($form=="skill"){
			$a=$_GET["skill"]; $b=$_GET["descr"]; 
			
			save_History('`tbempskillsh`','`tbempskillsa`','empid',$id);			
			$query="delete from `tbempskillsa` where `empid`='$empid' and `skills`='$a' and `descr`='$b'";
			
			sql_query($query);
		}else if($form=="test"){
			$a=$_GET["test"]; $b=$_GET["date"]; $c=$_GET["iq"]; $d=$_GET["technical"]; $e=$_GET["personality"]; $f=$_GET["characteristic"];
			
			save_History('`tbemprecrslth`','`tbemprecrslta`','empid',$id);	
			$query="delete from `tbemprecrslta` where `empid`='$empid' and `applayfor`='$a' and `daterecr`='$b' and ";
			$query.="`iqtest`='$c' and `technicaltest`='$d' and `personality`='$e' and `characteristic`='$f'";
			
			sql_query($query);
		}else if($form=="training"){
			$a=$_GET["topic"]; $b=$_GET["provider"]; $c=$_GET["address"]; $d=$_GET["date1"]; $e=$_GET["date2"];
			
			save_History('`tbemptrainingh`','`tbemptraininga`','empid',$id);	
			$query="delete from `tbemptraininga` where `empid`='$empid' and `topic`='$a' and `provider`='$b' and ";
			$query.="`address`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			sql_query($query);
		}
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
<script src="js/jquery-1.8.16.min.js"></script>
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

<script src="js/jquery-1.7.2.min.js"></script>
<script>
$(document).ready(function() {
    $("#content div").hide(); // Initially hide all content
    $("#tabs li:first").attr("id","current"); // Activate first tab
    $("#content div:first").fadeIn(); // Show first tab content
    
    $('#tabs a').click(function(e) {
        e.preventDefault();
        if ($(this).closest("li").attr("id") == "current"){ //detection for current tab
         return       
        }
        else{             
        $("#content div").hide(); //Hide all content
        $("#tabs li").attr("id",""); //Reset id's
        $(this).parent().attr("id","current"); // Activate this
        $('#' + $(this).attr('name')).fadeIn(); // Show content for current tab
        }
    });
});
function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'family'){linkPage='tbempfamilya.php';}else if(varPage == 'addcontract'){linkPage='tbempappointltra.php?action=addcontract';}else if(varPage == 'editcontract'){linkPage='tbempappointltra.php?action=selectuser2';}else if(varPage == 'education'){linkPage='tbempeducationa.php';}else if(varPage == 'training'){linkPage='tbemptraininga.php';}else if(varPage == 'certificate'){linkPage='tbempcertificatea.php';}else if(varPage == 'language'){linkPage='tbemplanguagea.php';}else if(varPage == 'skill'){linkPage='tbempskilla.php';}else if(varPage == 'career'){linkPage='tbempcareera.php';}else if(varPage == 'experience'){linkPage='tbempexprhista.php';}else if(varPage == 'mutation'){linkPage='tbempmutationa.php';}else if(varPage == 'sick'){linkPage='tbempsicka.php';}else if(varPage == 'mistake'){linkPage='tbempmistakea.php';}else if(varPage == 'test'){linkPage='tbemprslta.php';}else if(varPage == 'other'){linkPage='tbempothera.php';}else if(varPage == 'emergency'){linkPage='tbempemergencya.php';}else if(varPage == 'equipment'){linkPage='tbequipadda.php';}

		window.location=linkPage + "?" + varParam;
	}
	
	function deleteRCD(varParam, varPage){
		if(confirm("Are you sure want to delete this data ?!")){
			window.location='tbemplogcontainera2.php?action=delete&form=' + varPage + "&" + varParam;
		}
	}
	
	var stile = "top=150, left=250, width=800, height=800,scrollbars=1";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
</script>
</head>

<body>
<p style="width:1000px; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">All Log Employee</span></p>
<form method="POST" name="frmTable" action="tbemplogcontainera2.php">
<ul id="tabs">
 	<li><a href="#" name="tab0">Personal Data</a></li>
    <li><a href="#" name="tab1">Family</a></li>
    <li><a href="#" name="tab2">Emergency</a></li>
    <li><a href="#" name="tab3">Education</a></li>
    <li><a href="#" name="tab4">Certificate</a></li> 
    <li><a href="#" name="tab5">Language</a></li>
    <li><a href="#" name="tab6">Training</a></li> 
    <li><a href="#" name="tab7">Skills</a></li>
	<li><a href="#" name="tab8">Sick</a></li>
</ul>
<div id="content1" > 
</div>

<ul id="tabs">
<li><a href="#" name="tab9">Test Result</a></li>
<li><a href="#" name="tab10">Experience</a></li>
<li><a href="#" name="tab11">Career</a></li>
<li><a href="#" name="tab12">Transfer</a></li>
<li><a href="#" name="tab13">Contract</a></li>
<li><a href="#" name="tab14">Mistake</a></li>
<li><a href="#" name="tab15">Equipment</a></li>
<li><a href="#" name="tab16">Other</a></li>
</ul>
<div id="content" > 
	<div id="tab0">
    	<table width="933" border="0" cellspacing="2" cellpadding="0">
            <tr>
              <td height="30" colspan="6" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Employee Information</strong></td>
            </tr>
            <tr>
              <td height="5" colspan="6"></td>
            </tr>
            <tr>
              <td width="161" align="left"><strong>Employee ID</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><a href="javascript:Popup('tbempinfa.php?empid=<?php echo $empid; ?>')"><?php echo $empid; ?></a></strong></td>
              <td width="162" align="left"><strong>Immediate Supervisor</strong></td>
               <td width="18" align="center"><strong>:</strong></td>
              <td align="left" width="323"><strong><?php echo $supervisor; ?></strong></td>
            </tr>
            <tr>
              <td width="161" align="left"><strong>Employee Name</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><?php echo $name; ?></strong></td>
              <td width="162" align="left"><strong>Place Of Job</strong></td>
               <td width="18" align="center"><strong>:</strong></td>
              <td align="left" width="323"><strong><?php echo $place; ?></strong></td>
            </tr>
            <tr>
              <td width="161" align="left"><strong>Company</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><?php echo $company; ?></strong></td>
              <td width="162" align="left"><strong>Job Description</strong></td>
               <td width="18" align="center"><strong>:</strong></td>
              <td align="left" width="323" rowspan="5" valign="top"><strong><?php echo $jobdesc; ?></strong></td>
            </tr>
             <tr>
              <td width="161" align="left"><strong>Position</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><?php echo $position; ?></strong></td>
              <td width="162" align="left"></td>
              <td width="18" align="center"></td>
            </tr>
            <tr>
              <td width="161" align="left"><strong>Division</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><?php echo $division; ?></strong></td>
              <td width="162" align="left"></td>
              <td width="18" align="center"></td>
            </tr>
            <tr>
              <td width="161" align="left"><strong>Department</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><?php echo $department; ?></strong></td>
              <td width="162" align="left"></td>
              <td width="18" align="center"></td>
            </tr>
            <tr>
              <td width="161" align="left"><strong>Title</strong></td>
              <td width="16" align="center"><strong>:</strong></td>
              <td width="252" align="left"><strong><?php echo $title; ?></strong></td>
              <td width="162" align="left"></td>
              <td width="18" align="center"></td>
            </tr>
            <tr>
              <td height="5" colspan="6"></td>
            </tr>
          </table>
    </div>
    <div id="tab1">
        <table width="873" border="0" cellspacing="2" cellpadding="2">
          <tr>
            <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Family Information</strong></td>
          </tr>
          <tr>
            <td height="5"></td>
          </tr>
          <tr>
            <td>
            <?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?><a href="javascript:void();" onClick="gotoLink('', 'family')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Family" title="Add Family">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD FAMILY</span></a><br /><?php }?>
              <br />
              <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
                <tr bgcolor="#F3F3F3">
                  <td width="18%" height="25"><strong>Name</strong></td>
                  <td width="12%"><strong>Status</strong></td>
                  <td width="38%"><strong>Address</strong></td>
                  <td width="23%"><strong>No. Telp</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
                  <td width="9%"><strong>Setting</strong></td><?php }?>
                </tr>
                <?php
                $query="Select * From `tbempfamilya` where `empid` = '$empid' order by `name_family` asc"; 
                $mysql=sql_query($query);
                while($r=sql_fetch_array($mysql)){
              ?>
                <tr>
                  <td height="25" style="padding:0"><input type="text" name="t8" id="t15" <?php echo $property2;?> value="<?php echo $r['name_family'];?>"></td>
                  <td style="padding:0"><input type="text" name="t8" id="t16" <?php echo $property2;?> value="<?php echo $r['status_family'];?>"></td>
                  <td style="padding:0"><input type="text" name="t8" id="t17" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
                  <td style="padding:0"><input type="text" name="t8" id="t18" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>"></td>
                    <?php if(strtolower($keico_username) !='everyone'){?>
                  <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
                  <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
                   &nbsp; <?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?><a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'family')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?></td><?php }?>
                </tr>
                <?php
                }
              ?>
              </table></td>
          </tr>
          <tr>
            <td height="5"></td>
          </tr>
        </table>
    </div>
    <div id="tab2">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Emergency Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'emergency')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EMERGENCY</span></a><br /><br /><?php }?>
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Name</strong></td>
            <td width="12%"><strong>Status</strong></td>
            <td width="38%"><strong>Address</strong></td>
            <td width="23%"><strong>No. Telp</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempemergencya` where `empid` = '$empid' order by `name_family` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['name_family'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['status_family'];?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['telpnum'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'emergency')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&name=<?php echo $r['name_family'];?>&status=<?php echo $r['status_family'];?>&address=<?php echo $r['address'];?>&telp=<?php echo $r['telpnum'];?>', 'emergency')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab3">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Education Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'education')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EDUCATION</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="10%" height="25"><strong>Education</strong></td>
            <td width="22%"><strong>Date</strong></td>
            <td width="28%"><strong>Place</strong></td>
            <td width="30%"><strong>Institute</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempeducationa` where `empid` = '$empid' order by `eduid` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$edu=@explode(",", $r['eduid']);
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $edu[0];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['placee'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['schooln'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&education=<?php echo $r['eduid'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&placee=<?php echo $r['placee'];?>&school=<?php echo $r['schooln'];?>', 'education')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php } ?>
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
  <div id="tab4">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Certificate Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'certificate')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD CERTIFICATE</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <tr bgcolor="#F3F3F3">
            <td width="28%" height="25"><strong>Certificate</strong></td>
            <td width="6%"><strong>Year</strong></td>
            <td width="56%"><strong>Description</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempcertificatea` where `empid` = '$empid' order by `certificate` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td width="18%" height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['certificate'];?>"></td>
            <td width="12%" style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['yearfr'];?>"></td>
            <td width="38%" style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%" align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab5">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Language Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'language')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD LANGUAGE</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Language</strong></td>
            <td width="12%"><strong>Authority</strong></td>
            <td width="8%"><strong>Passive</strong></td>
            <td width="8%"><strong>Active</strong></td>
            <td width="45%"><strong>Description</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbemplanguagea` where `empid` = '$empid' order by `langid` asc"; 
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
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&lang=<?php echo $r['langid'];?>&autorithy=<?php echo $r['authority'];?>&passive=<?php echo $r['passiveval'];?>&active=<?php echo $r['activeval'];?>&descr=<?php echo $r['descr'];?>', 'language')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab6">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Training Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'training')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TRAINING</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="23%" height="25"><strong>Topic</strong></td>
            <td width="21%"><strong>Provider</strong></td>
            <td width="26%"><strong>Address</strong></td>
            <td width="20%"><strong>Date</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbemptraininga` where `empid` = '$empid' order by `topic` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td width="18%" height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['topic'];?>"></td>
            <td width="12%" style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['provider'];?>"></td>
            <td width="38%" style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
            <td width="23%" style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%" align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&topic=<?php echo $r['topic'];?>&provider=<?php echo $r['provider'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>', 'training')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab7">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Skills Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'skill')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD SKILLS</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="21%" height="25"><strong>Skills</strong></td>
            <td width="70%"><strong>Description</strong></td>
              <?php if(strtolower($keico_username) !='everyone'){?><td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempskillsa` where `empid` = '$empid' order by `skills` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t5" id="t5" <?php echo $property2;?> value="<?php echo $r['skills'];?>"></td>
            <td style="padding:0"><input type="text" name="t5" id="t6" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&skill=<?php echo $r['skills'];?>&descr=<?php echo $r['descr'];?>', 'skill')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a> <?php }?>
            &nbsp; <?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&skill=<?php echo $r['skills'];?>&descr=<?php echo $r['descr'];?>', 'skill')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?></td><?php }?>
          </tr>
          <?php
			}
		  ?>
        </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div id="tab8">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Sick Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'sick');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD SICK</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Sicks</strong></td>
            <td width="30%"><strong>Address</strong></td>
            <td width="23%"><strong>Date</strong></td>
            <td width="20%"><strong>Description</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempsicksa` where `empid` = '$empid' order by `sicks` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['sicks'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['startdate']))." - ".date("d F Y", strtotime($r['enddate']));?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&sick=<?php echo $r['sicks'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['startdate'];?>&date2=<?php echo $r['enddate'];?>&descr=<?php echo $r['descr'];?>', 'sick')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&sick=<?php echo $r['sicks'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['startdate'];?>&date2=<?php echo $r['enddate'];?>&descr=<?php echo $r['descr'];?>', 'sick')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab9">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Test Result Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'test');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TEST RESULT</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="30%" height="25"><strong>Test</strong></td>
            <td width="21%"><strong>Date</strong></td>
            <td width="10%"><strong>IQ</strong></td>
            <td width="10%"><strong>Technical</strong></td>
            <td width="10%"><strong>Personality</strong></td>
            <td width="10%"><strong>Character</strong></td>  <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbemprecrslta` where `empid` = '$empid' order by `applayfor` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['applayfor'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y ", strtotime($r['daterecr']));?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['iqtest'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['technicaltest'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['personality'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['characteristic'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&test=<?php echo $r['applayfor'];?>&date=<?php echo $r['daterecr'];?>&iq=<?php echo $r['iqtest'];?>&technical=<?php echo $r['technicaltest'];?>&personality=<?php echo $r['personality'];?>&characteristic=<?php echo $r['characteristic'];?>', 'test')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&test=<?php echo $r['applayfor'];?>&date=<?php echo $r['daterecr'];?>&iq=<?php echo $r['iqtest'];?>&technical=<?php echo $r['technicaltest'];?>&personality=<?php echo $r['personality'];?>&characteristic=<?php echo $r['characteristic'];?>', 'test')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab10">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Work Experience Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'experience')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EXPERIENCE</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="23%" height="25"><strong>Company</strong></td>
            <td width="29%"><strong>Address</strong></td>
            <td width="22%"><strong>Date</strong></td>
            <td width="17%"><strong>Last Position</strong></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempexprhista` where `empid` = '$empid' order by `company` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['company'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['address'];?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['lastposition'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&company=<?php echo $r['company'];?>&address=<?php echo $r['address'];?>&date1=<?php echo $r['datefr'];?>&date2=<?php echo $r['datetl'];?>&lastposition=<?php echo $r['lastposition'];?>', 'experience')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab11">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Career Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'career')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD CAREER</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Provider</strong></td>
            <td width="18%"><strong>Date</strong></td>
            <td width="15%"><strong>Old Position</strong></td>
            <td width="15%"><strong>New Position</strong></td>
            <td width="25%"><strong>Description</strong></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempcareera` where `empid` = '$empid' order by `provider` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t6" id="t7" <?php echo $property2;?> value="<?php echo $r['provider'];?>"></td>
            <td style="padding:0"><input type="text" name="t6" id="t8" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datec']));?>"></td>
            <td style="padding:0"><input type="text" name="t6" id="t9" <?php echo $property2;?> value="<?php echo $r['oldpositionid'];?>"></td>
            <td style="padding:0"><input type="text" name="t6" id="t10" <?php echo $property2;?> value="<?php echo $r['newpositionid'];?>"></td>
            <td style="padding:0"><input type="text" name="t6" id="t10" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&provider=<?php echo $r['provider'];?>&date=<?php echo $r['datec'];?>&oldposition=<?php echo $r['oldpositionid'];?>&newposition=<?php echo $r['newpositionid'];?>&descr=<?php echo $r['descr'];?>', 'career')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
             &nbsp; <?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
             <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&provider=<?php echo $r['provider'];?>&date=<?php echo $r['datec'];?>&oldposition=<?php echo $r['oldpositionid'];?>&newposition=<?php echo $r['newpositionid'];?>&descr=<?php echo $r['descr'];?>', 'career')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
             </td><?php }?>
          </tr>
          <?php
			}
		  ?>
        </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div id="tab12">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Transfer Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'mutation')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Transfer" title="Add Transfer">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TRANSFER</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Provider</strong></td>
            <td width="18%"><strong>Date</strong></td>
            <td width="15%"><strong>Old Position</strong></td>
            <td width="15%"><strong>New Position</strong></td>
            <td width="25%"><strong>Description</strong></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempmutationa` where `empid` = '$empid' order by `provider` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['provider'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datec']));?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['oldpositionid'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['newpositionid'];?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&provider=<?php echo $r['provider'];?>&date=<?php echo $r['datec'];?>&oldposition=<?php echo $r['oldpositionid'];?>&newposition=<?php echo $r['newpositionid'];?>', 'mutation')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&provider=<?php echo $r['provider'];?>&date=<?php echo $r['datec'];?>&oldposition=<?php echo $r['oldpositionid'];?>&newposition=<?php echo $r['newpositionid'];?>', 'mutation')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php } ?>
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
  <div id="tab13">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Contract Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'addcontract')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD CONTRACT</span></a><br /><?php }?>
          <br />
          <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
            <tr bgcolor="#F3F3F3">
              <td width="18%" height="25"><strong>No Contract</strong></td>
              <td width="16%"><strong>Position</strong></td>
              <td width="23%"><strong>Date Contract</strong></td>
              <td width="34%"><strong>Date Valid</strong></td>
                <?php if(strtolower($keico_username) !='everyone'){?>
              <td width="9%"><strong>Setting</strong></td><?php }?>
            </tr>
            <?php
		  	$query="Select * From `tbempappointltra` where `empid` = '$empid' order by `nocontract` desc"; 
			$mysql=sql_query($query);
			$num=sql_num_rows($mysql);
			while($r=sql_fetch_array($mysql)){
				if ($r['flags']=='1'){					
					$property3="style=visibility:hidden;vertical-align:middle  readonly='readonly'";
				}else{
					$property3="style=visibility:visible;vertical-align:middle ";
				}
		  ?>
            <tr>
              <td height="25" style="padding:0"><input type="text" name="t7" id="t11" <?php echo $property2;?> value="<?php echo $r['nocontract'];?>"></td>
              <td style="padding:0"><input type="text" name="t7" id="t12" <?php echo $property2;?> value="<?php echo $r['titleid'];?>"></td>
              <td style="padding:0"><input type="text" name="t7" id="t13" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datet']));?>"></td>
              <td style="padding:0"><input type="text" name="t7" id="t14" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datefr']))." - ".date("d F Y", strtotime($r['datetl']));?>"></td>
                <?php if(strtolower($keico_username) !='everyone'){?>
              <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
              <a href="javascript:void()" onClick="gotoLink('?action=selectuser2&empid=<?php echo $empid;?>&nocontract=<?php echo $r['nocontract'];?>&project=<?php echo $r['projectid'];?>&date1=<?php echo $r['datet'];?>&date2=<?php echo $r['datefr'];?>&date3=<?php echo $r['datetl'];?>', 'editcontract')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" <?php echo $property3; ?> title="Edit Records" style="vertical-align:middle"></a>
              <?php }?> &nbsp; <?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
              <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&nocontract=<?php echo $r['nocontract'];?>&project=<?php echo $r['projectid'];?>&date1=<?php echo $r['datet'];?>&date2=<?php echo $r['datefr'];?>&date3=<?php echo $r['datetl'];?>', 'contract')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" <?php echo $property3; ?>  title="Delete Records" style="vertical-align:middle" ></a><?php }?>
              </td><?php }?>
            </tr>
            <?php
			}
		  ?>
          </table></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
  <div id="tab14">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Mistake Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'mistake');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD MISTAKE</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="28%" height="25"><strong>Mistakes</strong></td>
            <td width="15%"><strong>No Letter</strong></td>
            <td width="18%"><strong>Date</strong></td>
            <td width="30%"><strong>Description</strong></td>
              <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php }?>
          </tr>
          <?php
		  	$query="Select * From `tbempmistakea` where `empid` = '$empid' order by `warndescr` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['warndescr'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo $r['letterno'];?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['datem']));?>"></td>
            <td style="padding:0"><input type="text" name="t4" id="t4" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
             <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="gotoLink('empid=<?php echo $empid;?>&mistake=<?php echo $r['warndescr'];?>&letter=<?php echo $r['letterno'];?>&date=<?php echo $r['datem'];?>&descr=<?php echo $r['descr'];?>', 'mistake')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&mistake=<?php echo $r['warndescr'];?>&letter=<?php echo $r['letterno'];?>&date=<?php echo $r['datem'];?>&descr=<?php echo $r['descr'];?>', 'mistake')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php }?>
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
  <div id="tab16">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Others Information</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'other');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD OTHERS</span></a><br /><?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="30%" height="25"><strong>About</strong></td>
            <td width="21%"><strong>Date</strong></td>
            <td width="40%"><strong>Description</strong></td>
             <?php if(strtolower($keico_username) !='everyone'){?>
            <td width="9%"><strong>Setting</strong></td><?php } ?>
          </tr>
          <?php
		  	$query="Select * From `tbempothera` where `empid` = '$empid' order by `about` asc"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input type="text" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['about'];?>"></td>
            <td style="padding:0"><input type="text" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y", strtotime($r['dateo']));?>"></td>
            <td style="padding:0"><input type="text" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>"></td>
            <?php if(strtolower($keico_username) !='everyone'){?>
            <td align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
            <a href="javascript:void(), 'other'" onClick="gotoLink('empid=<?php echo $empid;?>&about=<?php echo $r['about'];?>&date=<?php echo $r['dateo'];?>&descr=<?php echo $r['descr'];?>', 'other')" onMouseOver="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle"></a><?php }?>
            &nbsp;<?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
            <a href="javascript:void()" onClick="deleteRCD('empid=<?php echo $empid;?>&about=<?php echo $r['about'];?>&date=<?php echo $r['dateo'];?>&descr=<?php echo $r['descr'];?>', 'other')" onMouseOver="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle"></a><?php }?>
            </td><?php } ?>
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
  <div id="tab15">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>List of Given Equipment</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td>
        <?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
        <a href="javascript:void();" onClick="gotoLink('', 'equipment')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee">&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD EQUIPMENT</span></a><br /> <?php }?>
        <br />
        <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
          <tr bgcolor="#F3F3F3">
            <td width="18%" height="25"><strong>Tool ID</strong></td>
            <td width="21%"><strong>Tool Name</strong></td>
            <td width="26%"><strong>Category</strong></td>
            <td width="27%">Ownership</td>
          </tr>
          <?php
		  	$query="SELECT * FROM `tbequipempneed` WHERE `empid`='$empid'"; 
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
		  ?>
          <tr>
            <td height="25" style="padding:0"><input name="t1" type="text" id="t1"  value="<?php echo $r['toolid'];?>" size="15" readonly></td>
            <td style="padding:0"><input name="t2" type="text" id="t2"  value="<?php echo $r['toolname'];?>" size="25" readonly></td>
            <td style="padding:0"><input name="t3" type="text" id="t3"  value="<?php echo $r['category'];?>" size="45" readonly></td>
            <td style="padding:0"><input name="t4" type="text" id="t4"  value="<?php echo $r['ownership'];?>" size="45" readonly></td>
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
</div>
 <div style="clear:both; height:10px;"></div>
  <div id="isi" style="border:1px solid #CCC; width:940px; overflow:hidden">
  
  <table width="850" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
    <tr>
      <td class="asADS"><input type="submit" name="reload" class="button_other" value="Reload">
        <input type="button" name="back" class="button_delete" value="Back to list" onClick="window.location='tbemplistloga.php'"></td>
    </tr>
    <tr>
      <th height="5" class="asADS" scope="row"></th>
    </tr>
  </table>
  </div>
</form>
</body>
</html>