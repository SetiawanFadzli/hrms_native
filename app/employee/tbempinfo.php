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
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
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
			window.location='tbempInfo.php?action=delete&form=' + varPage + "&" + varParam;
		}
	}
	
	var stile = "top=150, left=250, width=800, height=800,scrollbars=1";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
</script>
</head>

<body>

<form method="POST" name="frmTable" action="tbempInfo.php">

<div id="content" > 
	
    	<table width="933" border="0" cellspacing="2" cellpadding="0">
            <tr>
              <td height="30" colspan="6" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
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
 
</form>
</body>
</html>