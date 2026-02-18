<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistloga.php"); exit;}
	
	if($_GET["action"]=="delete"){
		$form=strtolower($_GET["form"]);
		
		if($form=="career"){
			$a=$_GET["provider"]; $b=$_GET["date"]; $c=$_GET["oldposition"]; $d=$_GET["newposition"]; $e=$_GET["descr"];
			
			save_History('`hr_emp`.`tbempcareerh`','`hr_emp`.`tbempcareera`','empid',$id);
			$query="delete from `hr_emp`.`tbempcareera` where `empid`='$empid' and `provider`='$a' and `datec`='$b' and ";
			$query.="`oldpositionid`='$c' and `newpositionid`='$d' and `descr`='$e'";
			
			@mysql_query($query);
		}else if($form=="certificate"){
			$a=$_GET["certificate"]; $b=$_GET["year"]; $c=$_GET["descr"]; 
			
			save_History('`hr_emp`.`tbempcertificateh`','`hr_emp`.`tbempcertificatea`','empid',$id);
			$query="delete from `hr_emp`.`tbempcertificatea` where `empid`='$empid' and `certificate`='$a' and `yearfr`='$b' and ";
			$query.="`descr`='$c'";
			
			@mysql_query($query);
		}else if($form=="contract"){
			$a=$_GET["nocontract"]; $b=$_GET["project"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["date3"];
			
			save_History('`hr_emp`.`tbempappointltrh`','`hr_emp`.`tbempappointltra`','empid',$id);
			$query="delete from `hr_emp`.`tbempappointltra` where `empid`='$empid' and `nocontract`='$a' and `projectid`='$b' and ";
			$query.="`datet`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			@mysql_query($query);
		}else if($form=="education"){
			$a=$_GET["education"]; $b=$_GET["date1"]; $c=$_GET["date2"]; $d=$_GET["placee"]; $e=$_GET["school"];
			
			save_History('`hr_emp`.`tbempeducationh`','`hr_emp`.`tbempeducationa`','empid',$id);
			$query="delete from `hr_emp`.`tbempeducationa` where `empid`='$empid' and `eduid`='$a' and `datefr`='$b' and ";
			$query.="`datetl`='$c' and `placee`='$d' and `schooln`='$e'";
			
			@mysql_query($query);
		}else if($form=="experience"){
			$a=$_GET["company"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["lastposition"];
			
			save_History('`hr_emp`.`tbempexprhisth`','`hr_emp`.`tbempexprhista`','empid',$id);
			$query="delete from `hr_emp`.`tbempexprhista` where `empid`='$empid' and `company`='$a' and `address`='$b' and ";
			$query.="`datefr`='$c' and `datetl`='$d' and `lastposition`='$e'";
			
			@mysql_query($query);
		}else if($form=="family"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			save_History('`hr_emp`.`tbempfamilyh`','`hr_emp`.`tbempfamilya`','empid',$id);
			$query="delete from `hr_emp`.`tbempfamilya` where `empid`='$empid' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			@mysql_query($query);
		}else if($form=="emergency"){
			$a=$_GET["name"]; $b=$_GET["status"]; $c=$_GET["address"]; $d=$_GET["telp"];
			
			save_History('`hr_emp`.`tbempemergencyh`','`hr_emp`.`tbempemergencya`','empid',$id);
			$query="delete from `hr_emp`.`tbempemergencya` where `empid`='$empid' and `name_family`='$a' and `status_family`='$b' and ";
			$query.="`address`='$c' and `telpnum`='$d'";
			
			@mysql_query($query);
		}else if($form=="language"){
			$a=$_GET["lang"]; $b=$_GET["autorithy"]; $c=$_GET["passive"]; $d=$_GET["active"]; $e=$_GET["descr"];
			
			save_History('`hr_emp`.`tbemplanguageh`','`hr_emp`.`tbemplanguagea`','empid',$id);
			$query="delete from `hr_emp`.`tbemplanguagea` where `empid`='$empid' and `langid`='$a' and `authority`='$b' and ";
			$query.="`passiveval`='$c' and `activeval`='$d' and `descr`='$e'";
			
			@mysql_query($query);
		}else if($form=="mistake"){
			$a=$_GET["mistake"]; $b=$_GET["letter"]; $c=$_GET["date"]; $d=$_GET["descr"]; 
			
			save_History('`hr_emp`.`tbempmistakeah`','`hr_emp`.`tbempmistakea`','empid',$id);
			$query="delete from `hr_emp`.`tbempmistakea` where `empid`='$empid' and `warndescr`='$a' and `letterno`='$b' and ";
			$query.="`datem`='$c' and `descr`='$d'";
			
			@mysql_query($query);
		}else if($form=="mutation"){
			$a=$_GET["provider"]; $b=$_GET["date"]; $c=$_GET["oldposition"]; $d=$_GET["newposition"];
			
			save_History('`hr_emp`.`tbempmutationh`','`hr_emp`.`tbempmutationa`','empid',$id);
			$query="delete from `hr_emp`.`tbempmutationa` where `empid`='$empid' and `provider`='$a' and `datec`='$b' and ";
			$query.="`oldpositionid`='$c' and `newpositionid`='$d'";
			
			@mysql_query($query);
		}else if($form=="other"){
			$a=$_GET["about"]; $b=$_GET["date"]; $c=$_GET["descr"]; 
			
			save_History('`hr_emp`.`tbempotherh`','`hr_emp`.`tbempothera`','empid',$id);
			$query="delete from `hr_emp`.`tbempothera` where `empid`='$empid' and `about`='$a' and `dateo`='$b' and ";
			$query.="`descr`='$c'";
			
			@mysql_query($query);
		}else if($form=="sick"){
			$a=$_GET["sick"]; $b=$_GET["address"]; $c=$_GET["date1"]; $d=$_GET["date2"]; $e=$_GET["descr"];
			
			save_History('`hr_emp`.`tbempsicksh`','`hr_emp`.`tbempsicksa`','empid',$id);
			$query="delete from `hr_emp`.`tbempsicksa` where `empid`='$empid' and `sicks`='$a' and `address`='$b' and ";
			$query.="`startdate`='$c' and `enddate`='$d' and `descr`='$e'";
			
			@mysql_query($query);
		}else if($form=="skill"){
			$a=$_GET["skill"]; $b=$_GET["descr"]; 
			
			save_History('`hr_emp`.`tbempskillsh`','`hr_emp`.`tbempskillsa`','empid',$id);			
			$query="delete from `hr_emp`.`tbempskillsa` where `empid`='$empid' and `skills`='$a' and `descr`='$b'";
			
			@mysql_query($query);
		}else if($form=="test"){
			$a=$_GET["test"]; $b=$_GET["date"]; $c=$_GET["iq"]; $d=$_GET["technical"]; $e=$_GET["personality"]; $f=$_GET["characteristic"];
			
			save_History('`hr_emp`.`tbemprecrslth`','`hr_emp`.`tbemprecrslta`','empid',$id);	
			$query="delete from `hr_emp`.`tbemprecrslta` where `empid`='$empid' and `applayfor`='$a' and `daterecr`='$b' and ";
			$query.="`iqtest`='$c' and `technicaltest`='$d' and `personality`='$e' and `characteristic`='$f'";
			
			@mysql_query($query);
		}else if($form=="training"){
			$a=$_GET["topic"]; $b=$_GET["provider"]; $c=$_GET["address"]; $d=$_GET["date1"]; $e=$_GET["date2"];
			
			save_History('`hr_emp`.`tbemptrainingh`','`hr_emp`.`tbemptraininga`','empid',$id);	
			$query="delete from `hr_emp`.`tbemptraininga` where `empid`='$empid' and `topic`='$a' and `provider`='$b' and ";
			$query.="`address`='$c' and `datefr`='$d' and `datetl`='$e'";
			
			@mysql_query($query);
		}
	}
		
	$query="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid`='$empid'";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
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
<link type="text/css" rel="stylesheet" href="style/table.css" />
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
		
		if(varPage == 'family'){linkPage='tbempfamilya.php';}else if(varPage == 'addcontract'){linkPage='tbempappointltra.php?action=addcontract';}else if(varPage == 'editcontract'){linkPage='tbempappointltra.php?action=selectuser2';}else if(varPage == 'education'){linkPage='tbempeducationa.php';}else if(varPage == 'training'){linkPage='tbemptraininga.php';}else if(varPage == 'certificate'){linkPage='tbempcertificatea1.php';}else if(varPage == 'language'){linkPage='tbemplanguagea.php';}else if(varPage == 'skill'){linkPage='tbempskilla.php';}else if(varPage == 'career'){linkPage='tbempcareera.php';}else if(varPage == 'experience'){linkPage='tbempexprhista.php';}else if(varPage == 'mutation'){linkPage='tbempmutationa.php';}else if(varPage == 'sick'){linkPage='tbempsicka.php';}else if(varPage == 'mistake'){linkPage='tbempmistakea.php';}else if(varPage == 'test'){linkPage='tbemprslta.php';}else if(varPage == 'other'){linkPage='tbempothera.php';}else if(varPage == 'emergency'){linkPage='tbempemergencya.php';}else if(varPage == 'equipment'){linkPage='tbequipadda.php';}

		window.location=linkPage + "?" + varParam;
	}
	
	function deleteRCD(varParam, varPage){
		if(confirm("Are you sure want to delete this data ?!")){
			window.location='tbemplogcertificate1.php?action=delete&form=' + varPage + "&" + varParam;
		}
	}
	
	var stile = "top=150, left=250, width=800, height=800,scrollbars=1";
	
    function Popup(apri) {
		window.open(apri, "", stile);
    }
</script>
</head>

<body>
<form method="POST" name="frmTable" action="tbemplogcertificate1.php" style="width:100%">
    <div id="content2" style="background:#FFE" >
      <table width="100%" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Certificate Information</strong></td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
        <tr>
          <td><?php if(strtolower($arrmenuwrt[$fndmenu])=='c'){ ?>
            <a href="javascript:void();" onclick="gotoLink('','certificate')"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Employee" title="Add Employee" />&nbsp;&nbsp;<span style="vertical-align:middle; line-height:18px">ADD TRAINING CERTIFICATE</span></a><br />
            <?php }?>
            <br />
            <table width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="#CCCCCC">
              <tr bgcolor="#F3F3F3"></tr>
              <tr bgcolor="#F3F3F3">
                <td ><strong>Employee ID</strong></td>
                <td ><strong>Training</strong></td>
                <td >Date</td>
                <td ><strong>Provider</strong></td>
                <td ><strong>Place</strong></td>
                <td ><strong>Certificate</strong></td>
                <td ><strong>Valid Until</strong></td>
                <td ><strong>Description</strong></td>
                <?php if(strtolower($keico_username) !='everyone'){?>
                <td ><strong>Setting</strong></td>
                <?php }?>
              </tr>
              <?php
			  
			array($empid);
			$x=0;
		  	$query="Select * From `hr_emp`.`tbempcertificatea` order by `certificate` asc"; 
			$mysql=@mysql_query($query);
			while($r=@mysql_fetch_array($mysql)){
				$x++;
				$empid[$x]=$r['empid'];
		  	?>
              <tr>
                <td height="25" style="padding:0"><strong><input type="text" style="border:none; font-size:11px; text-align:center; background:none" name="empid<?php echo $x ?>" id="t1"<?php echo $empid;?> value="<?php echo $empid[$x];?>" /></strong></td>
                <td height="25" style="padding:0"><input type="text" style="border:none; font-size:11px; background:none" name="t1" id="t1" <?php echo $courses;?> value="<?php echo $r['topic'];?>" /></td>
                <td style="padding:0"><input type="text" style="border:none; width:10; font-size:11px; background:none" name="t1" id="t1" <?php echo $datefr;?> value="<?php echo date('d-M-y',strtotime($r['datefr'])). " - ".date('d-M-y',strtotime($r['datetl']));?>"/></td>
                <td height="25" style="padding:0"><input type="text" style="border:none; font-size:11px; background:none" name="t1" id="t1" <?php echo $provider;?> value="<?php echo $r['provider'];?>" /></td>
                <td height="25" style="padding:0"><input type="text" style="border:none; font-size:11px; background:none" name="t1" id="t1" <?php echo $place;?> value="<?php echo $r['place'];?>" /></td>
                <td width="18%" height="25" style="padding:0"><input type="text" style="border:none; font-size:11px; background:none" name="t1" id="t1" <?php echo $property2;?> value="<?php echo $r['certificate'];?>" /></td>
                <td width="12%" style="padding:0"><input type="text" style="border:none; font-size:11px; background:none" name="t2" id="t2" <?php echo $property2;?> value="<?php echo date("d F Y",strtotime($r['yearfr']));?>" /></td>
                <td width="38%" style="padding:0"><input type="text" style="border:none; font-size:11px; background:none" name="t3" id="t3" <?php echo $property2;?> value="<?php echo $r['descr'];?>" /></td>
                <?php if(strtolower($keico_username) !='everyone'){?>
                <td width="9%" align="center" style="padding:0"><?php if(strtolower($arrmenuupd[$fndmenu])=='c'){ ?>
                  <a href="javascript:void()" onclick="gotoLink('empid=<?php echo $r['empid'];?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onmouseover="this.cursor.style='pointer'"><img src="image/edit.gif" width="17" height="17" title="Edit Records" style="vertical-align:middle" /></a>
                  <?php }?>
                  &nbsp;
                  <?php if(strtolower($arrmenudel[$fndmenu])=='c'){ ?>
                  <a href="javascript:void()" onclick="deleteRCD('empid=<?php echo $empid;?>&certificate=<?php echo $r['certificate'];?>&year=<?php echo $r['yearfr'];?>&descr=<?php echo $r['descr'];?>', 'certificate')" onmouseover="this.cursor.style='pointer'"><img src="image/delete.gif" width="19" height="19" title="Delete Records" style="vertical-align:middle" /></a>
                  <?php }?></td>
                <?php }?>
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
  </div>
</form>
</body>
</html>