<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	require_once "Mail.php";
	
	getSystem();
	
	$valuemenu="tbalistotherleavea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Other Leave";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));
	
	$BROWS=1;
	$ACCESS=0;
	$username=$keico_username;	
	
	if(strtolower($keico_username) == "everyone"){		
		$ACCESS=getAccess();
		if(strtolower($ACCESS["useraccess"]) == "admin"){ 
			$username = $ACCESS["fullname"];
		} else {
			$BROWS=0;
			
			$empid=getMyCookies("keico_empid");
			
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '9' AND a.`empid` = '$empid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r) $APPROVED = 1; else $APPROVED = 0;
		}
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	
	$SQL="select `tbsecusernamea`.`grpcompaccessa` from `tbsecusernamea` inner join `tbseccompaccessa` "; //cek apakah bisa approved atau ngga
	$SQL.="on `tbsecusernamea`.`grpcompaccessa` = `tbseccompaccessa`.`grpcompaccessa` where ";
	$SQL.="`tbsecusernamea`.`username` = '$keico_username'";
	
	$mysql=sql_query($SQL);
	$r=sql_fetch_array($mysql);
	$useraccess=$r['grpcompaccessa'];

	if(getMyCookies("nolettercookies") != ""){
		$noletter=getMyCookies("nolettercookies");
		$keyid=getMyCookies("empidtas");
	}else{
		$noletter=substr(date("YmdHis") . str_replace(".", "", substr(microtime(true), 6)), 0, 15);
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if(strtolower($_GET["action"])=="selected" ){
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$descr=$_POST['descr'];
	}elseif($_POST["save"]){
		$empid=$_POST['empid'];
		$datepicker=$_POST['datepicker'];
		$datepicker2=$_POST['datepicker2'];
		$descr=$_POST['descr'];
		
		save();
	}else{
		$noletter=getMyCookies("nolettercookies");
		$empid=getMyCookies("empidtas");
		$query="SELECT * FROM `tbaotherleavea` WHERE `noletter`='$noletter' AND `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$datepicker=$r['datefr'];
			$datepicke2r=$r['datefrl'];
			$descr=$r['descr'];
		}
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";

	function save() {
		global $msg;global $empid;global $datepicker;global $datepicker2;global $keyid;
		global $letter;global $descr;global $updated;global $username;global $keico_username;global $now;
		global $approved;global $company;global $division;global $dept;global $title;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal;global $useraccess;global $noletter;
		global $approved; global $uri; global $username; global $APPROVED; global $companyid;
		global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
	
		if(getMyCookies("nolettercookies") != ""){ 
			if ($fndmenu > 0){
				if($arrmenuupd[$fndmenu] == "c"){			
					$query="SELECT * FROM `tbaotherleavea` WHERE `noletter`='" . getMyCookies("nolettercookies") . "' AND `empid`='" . getMyCookies("empidtas") . "'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);	
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
					
			if ($authorized == 1){	
				if($APPROVED == 1){
					$UPD=", `approved`='c', `acc`='$username', `date_acc`='$now', `approved2`='', `acc2`=''";	
				}
				
				$sqlquery="UPDATE `tbaotherleavea` SET `datefr`='$datepicker', `datetl`='$datepicker2', `descr`='$descr', 
						  `updated`=NOW(), `username`='$keico_username', `empid`='$empid'{$UPD}"; 	
				
				$sqlquery.="WHERE `noletter` ='$noletter' AND `empid` ='$keyid'"; 
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
					
			if ($authorized==1){
				$query="SELECT * FROM `tbaotherleavea` WHERE `empid`='$empid' AND  `noletter`='" . getMyCookies("nolettercookies") . "'";
				$mysql=sql_query($query);
				$num=sql_num_rows($mysql);
				
				if(empty($num)){		
					if($APPROVED == 1){
						$INS1=", `approved`, `acc`, `date_acc`";	
						$INS2=", 'c', '$username', '$now'";	
					}
					
					$sqlquery="INSERT INTO `tbaotherleavea`(`noletter`, `empid`, `datefr`, `datetl`, 
							  `descr`, `updated`, `username`{$INS1}) VALUES ('$noletter', '$empid', '$datepicker', 
							  '$datepicker2', '$descr', NOW(), '$keico_username'{$INS2})";
				}else{
					$msg="Save process fail.. Data leave with Employee ID and date selected has been used..";	
					
					echo "<script language='javascript'>
							alert('Save process fail.. Data leave with Employee ID and date selected has been used..');
						  </script>";
				}
				
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($sqlquery);   		
		
		if ($hasil){
			if(empty($msg)){				
				if($aktif==0){
					Log_User("Add", $hal, $empid);
					
					$query="SELECT `email` FROM `tbempinfa` WHERE `empid`=(SELECT `supervisor` FROM `tbempinfa` WHERE `empid`='$empid')";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					// $to=$r["email"];
					// $subject="[KEICO HRMS] Overtime Notif";
					
					// $query="SELECT * FROM `tbnotihosta`";
					// $mysql=sql_query($query);
					// $r=sql_fetch_array($mysql);
					// $emailfrom = $r['emailfrom'];
					// $host = $r['host'];
					// $port = $r['port'];
					// $password=decrypt($r['password']);
					// $fromhost = $r['name'];
					
					// $query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
					// $mysql=sql_query($query);
					// $r=sql_fetch_array($mysql);
					// $companyname=strtoupper($r["companyname"]);
					// $address=str_replace(",", "\r\n", $r["address1"]);
					
					// $query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
					// $mysql=sql_query($query);
					// $r=sql_fetch_array($mysql);
					
					// $messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
					// $messages .="Notice   : Employee Other Leave notification \r\n";
					// $messages .="Emp id   : ".$r['empid']." \r\n";
					// $messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." \r\n";
					// $messages .="Date     : ".$datepicker." To ".$datepicker2." \r\n \r\n \r\n \r\n";
					// $messages .="$companyname \r\n";
					// $messages .="$address \r\n \r\n";
					// $messages .="DISCLAIMER \r\n";
					// $messages .="This email and any files transmitted with it are confidential and intended solely \r\n";
					// $messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n";
					// $messages .="received this email in error please notify the system manager. \r\n ";  
							
					// send_email();
					
				}else{
					Log_User("Update", $hal, $empid." | ".$datepicker);
				}
				save_inbox($empid,$datepicker,"-",$now,$keico_username,'other leave',0,0,$now,$keico_username,"waiting to approve",$noletter);
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbalistotherleavea.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}   
	}
	
	function send_email() {
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
        $from = $emailfrom;
        $body = $messages;
	
        //$host = "ssl://smtp.gmail.com";
        //$port = "465";
        $username = $emailfrom;  //<> give errors
        $password = $password;

        $headers = array ('From' => $from,
          'To' => $to,
          'Subject' => $subject);
        $smtp = Mail::factory('smtp',
          array ('host' => $host,
            'port' => $port,
            'auth' => true,
            'username' => $username,
            'password' => $password));
		
        $mail = $smtp->send($to, $headers, $body);

        if (PEAR::isError($mail)) {
			echo "<script>alert('Email not sending!');</script>";
        } else {
			//echo "<script>alert('Message successfully sent!');</script>";
        }
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
?>
<html>
<head>
    <title>Attendance -> Leave Permit</title>
    <?php echo $grabber; ?>
    <script language="javascript">
        $(function() {
            $( "#datepicker" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
			
            $( "#datepicker2" ).datepicker({ 
                changeYear:true,                        
                changeMonth:true,
                dateFormat: 'yy-mm-dd'
            });
            
            $( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
        });
        
        function cekDate(varID, varID2){
            var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
            var el= document.getElementById(varID);
            var M= el.value.match(re);
            var el2= document.getElementById(varID2);
            var M2= el.value.match(re);
            if(!M){alert('Date From not valid..'); return false;} 
            if(!M2){alert('Date Until not valid..'); return false;} 
        }
        
        function gotoLocation(varLink){
            window.location=varLink;	
        }
        
        function changeBG(varID, varEvent){
            var IDBG=document.getElementById(varID);
            
            if (parseInt(varEvent)==1){
                IDBG.style.background="#F5F5F5";
            }else{
                IDBG.style.background="#FFFFFF";
            }
        }
        
        function tanyasave(){
            var id=document.getElementById("empid").value.replace(" ", "");
            var descr=document.getElementById("descr").value.replace(" ", "");
            
            if (id!="" && descr!=""){
                if(confirm("are you sure want save this data ?!")){
                    return cekDate("datepicker", "datepicker2");
                }else{
                    alert('Required is empty..');
                    return false;
                }
            }else{
                alert('Required is empty..');
                return false;
            }
        }
        
        function showDefault(){
            document.getElementById("container").style.visibility="visible";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
        }
        
        function showFind(){
            document.getElementById("container").style.visibility="hidden";	
            document.getElementById("srcEMP").style.visibility="visible";	
            var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
            var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
        }
    </script>
</head>
    
<body <?php echo $load;?>>
<p class="title_top_content">Other Leave</p>
<form method="POST" action="<?php echo $uri; ?>?menu=tbaotherleavea.php" name="frmTAS">
<div id="container">
<div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td height="30" colspan="2" class="title_in_box1">Leave Information</td>
  </tr>
  <tr>
    <td height="5" colspan="2"></td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Employee ID</strong></td>
    <td width="700" ><span style="color:#F00000">
    <?php
    	if($BROWS == 1){
    ?>
    	<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
		<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
    <?php
        }else{
    ?>
    	<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
    <?php
        }
    ?>
    <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span>
    </td>
  </tr>
  <tr>
    <td height="25"><strong>Full Name</strong></td>
    <td>
    	<input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF">
    </td>
  </tr>
  <tr>
    <td width="136" height="25"><strong>Date From</strong></td>
    <td>
        <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"></td>
  </tr>
  <tr>
    <td height="25"><strong>Date To</strong></td>
    <td>
        <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
        <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
    </td>
  </tr>
<tr>
  <td height="25" style="padding-top: 5px; padding-bottom: 5px; vertical-align: top;"><strong>Description</strong></td>
  <td><textarea id="descr" name="descr" style="width: 300px; height: 100px;" id="descr" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
    <span style="color:#F00000; vertical-align:top;">&nbsp;&nbsp;&nbsp;*</span></td>
</tr>
<tr>
  <td height="5"></td>
  <td></td>
</tr>
</table>
</div>
<div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" class="title_in_box2"></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
    <?php
		$query="SELECT `approved`, `approved2` FROM `tbaotherleavea` WHERE `noletter`='$noletter' AND `empid`='$keyid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r["approved"] == "c" && $r["approved2"] == "c"){
		} else {
	?>
    <input type="submit" name="save" value="Save" onClick="return tanyasave();" class="button_add">  
    <?php 
		}
	?>
<input type="reset" name="reload" value="Reload" class="button_other">
<input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=tbalistotherleavea.php'" class="button_delete">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
&nbsp;&nbsp;&nbsp;* = Required
</span>
</td>
</tr>
<tr>
<td height="5"></td>
</tr>
</table>
</div>
</div>
<?php printListEmp("frmTAS");?>
</form>
</body>
</html>
