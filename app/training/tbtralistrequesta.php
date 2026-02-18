<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require "function_file/function_CekAccess.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	getSystem();
	
	$valuemenu="tbtralistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Request";
	$username=getMyCookies("keico_username");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
			<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
			You don't have access this page..<br />Please contact your administrator, if you want to access this page..
			</div>";
		exit();
	}
	
	if($_GET["action"]=="add"){	
		clearMyCookies("form");
		setMyCookies("form", "request");
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtrarequesta.php'</script>";
	}elseif ($_GET["action"]=="edit"){
		clearMyCookies("form");
		setMyCookies("form", "request");
		$norequest=$_GET["id"];
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtrarequesta.php&action=edit&norequest=$norequest'</script>";
	}else if($_GET["action"] == "approved"){
		// Updated by Rahim Pulungan (2015-04-07)
		// Dibutuhkan 2 user untuk mengapprove request
		// 1. Atasan karyawan; 2. Bagian Personalia/admin
		
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];	
							
		if($keico_username != "admin"){
			$authorized = 0;
			
			if((strtolower($acesemp)=="admin") && (strtolower($acesmen)=="admin")){//for admin user
				$authorized = 1;

				$username=$keico_username;
			}else{
				$userid=getMyCookies("keico_empid");
				$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
						a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '7' OR (a.`positionid`='SS,Senior Staff' 
						AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
						'$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				if($r) $authorized = 1;
				
				$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
				
				if($authorized == 0){
					$ACCESS=getAccess();
					
					if(strtolower($ACCESS["useraccess"]) == "admin"){ 
						$authorized = 1;
						$username = $ACCESS["fullname"];
					}
				}
			}
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized == 1){
			$yes=0;
			$no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["norequest".$i];	
				if($_POST["chk".$i] == "on"){
					
					 $select = "SELECT * FROM `tbtrarequesta` WHERE `norequest` = '$id' AND (`approvedby` = '$username' OR `acc2` = '$username')";
					
					 $cek = sql_query($select);
					 $num = sql_num_rows($cek);
					
					 if($num == 0){	
						$select = "SELECT * FROM `tbtrarequesta` WHERE `norequest` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek);
						
						
						if($r["approvedby"] == ""){
							 $query="UPDATE `tbtrarequesta` SET `approved`='c', `approvedby`='".$username."', 
									 `approveddate`='$now' WHERE `norequest`='$id'";
						} else {
							$query="UPDATE `tbtrarequesta` SET `approved2`='c', `acc2`='".$username."', `date_acc2`='$now' 
									 WHERE `norequest`='$id'";
						}
						
						
						$hasil=sql_query($query);
					
						if ($hasil){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						 } else {
							 $no++;	
						 }
					} else {
						$no++;	
					}
				}
				
				$msg="Approve Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to approve data..";	
		}
	}else if($_GET["action"]=="rejected"){
		if($keico_username != "admin"){
			$authorized = 0;
			
			$userid=getMyCookies("keico_empid");
			$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
					a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '7' OR (a.`positionid`='SS,Senior Staff' 
					AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
					'$userid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			if($r) $authorized = 1;
			
			$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
		} else {
			$authorized = 1;
			$username=$keico_username;
		}
		
		if ($authorized==1){
			$yes=0;
			$no=0;
			
			for($i=1; $i <= intval(@$_POST["num"]); $i++){
				$id=$_POST["norequest".$i];	
				
				if($_POST["chk".$i] == "on"){
					$select = "SELECT * FROM `tbtrarequesta` WHERE `norequest` = '$id' AND (`approvedby` = '$username' OR `acc2` = '$username')";
					$cek = sql_query($select);
					$num = sql_num_rows($cek);
					
					if($num == 0){
						
						$select = "SELECT * FROM `tbtrarequesta` WHERE `norequest` = '$id'";
						$cek = sql_query($select);
						$r = sql_fetch_array($cek);
						
						if($r["acc"] == ""){
							$query="UPDATE `tbtrarequesta` SET `approved`='u', `approvedby`='".$username."', 
									`approveddate`='$now' WHERE `norequest`='$id'";
						} else {
							$query="UPDATE `tbtrarequesta` SET `approved2`='u', `acc2`='".$username."', `date_acc2`='$now' 
									WHERE `norequest`='$id'";
						}
						
						$hasil=sql_query($query);
					
						if ($hasil || $query != ""){ 
							$yes++;						
							
							Log_User("Update", $hal, $id);	
						} else {
							$no++;	
						}
					} else {
						$no++;	
					}
				}
				
				$msg="Reject Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";	
			}
		} else {
			$msg="You don't have access to reject data..";	
		}
	}
	
	if($_GET["action"]=="delete"){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["norequest".$i];
				
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbtrarequesta` where `norequest`='".$id."'");
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Training -> Request Training List</title>
		<?php echo $grabber; ?>
		<style type="text/css">
			img{border:0;}
			.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
		</style>
		<script language="javascript">
			function changeBG(varID, eventMouse){
				if (eventMouse == 1){
					window.document.getElementById(varID).style.background="#F5F5F5";
				}else{
					window.document.getElementById(varID).style.background="#FFFFFF";	
				}
			}

			function clickIMG(linkdirect){
				window.location=linkdirect;
			}
		</script>
	</head>
	<!--FORM===============================================================================================================================================-->
	<body>
		<p class="title_top_content">Training Request List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbtralistrequesta.php">
			<?php
				$n=0;
				$find=$_POST["tfind"];	
				$compn = explode(',',$companyids);
				// $WHERE="(";
				$WHERE.="((`tbtrarequesta`.`companyid` = '$compn[1]')";
				//$WHERE.=" and (`tbtrarequesta`.`approved`='0' or `tbtrarequesta`.`approved`='')";
				
				
				// $WHERE.=")";
				if(!empty($find)){
					$WHERE.=" and (`tbtrarequesta`.`norequest` like '%$find%')";
				}
				
				if(strtolower($keico_username) != 'everyone'){
					$APPROVE=1;
				}else {
				
					$userid=getMyCookies("keico_empid");
					
					$WHERE.="AND ((`tbempinfa`.`supervisor`='$userid') OR (`tbtrarequesta`.`empid` LIKE '%$userid%'))";
					
					$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
							a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE b.`grade` >= '7' AND a.`empid` = 
							'$userid'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					if($r) $APPROVE = 1;
				
					/*$query="SELECT `empid` FROM `tbempinfa` WHERE `positionid`='SS,Senior Staff' AND `deptid`='SP,Staf Personalia' AND 
							`divisionid`='DPU,Divisi Personalia dan Umum'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						if(strtolower($r["empid"]) == strtolower($userid)){
							$APPROVE=1;
							$WH="";
							
							break;	
						}
					}	
					
					$WHERE.=$WH;
					//echo $WHERE;*/
				}
				
				// echo $WHERE."<BR/><BR/>";
				if(getMyCookies("keico_username")<>"admin"){
					$usempid=getMyCookies("keico_empid");
					$WHERE.=" or (`tbtrarequesta`.`empid` like '%$usempid%')";
				}
				$WHERE.=")";
				
				if(isset($_GET['ntf'])){
					if($_GET['ntf']=="pending"){
						$WHERE.=" AND (`tbtrarequesta`.`approved`='' or `tbtrarequesta`.`approved` is null or `tbtrarequesta`.`approved2`='' or `tbtrarequesta`.`approved2` is null)";
					}
				}
				
				$query="select `tbtrarequesta`.`norequest`, `tbtrarequesta`.`empid`, `tbtrarequesta`.`datefr`, `tbtrarequesta`.`datetl`, `tbtrarequesta`.`topic`, `tbtrarequesta`.`location`, CASE WHEN `tbtrarequesta`.`approved` = 'c' AND `tbtrarequesta`.`approved2` = 'c' THEN 'Accept' WHEN `tbtrarequesta`.`approved` = 'u' OR `tbtrarequesta`.`approved2` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, CASE WHEN `tbtrarequesta`.`approved` = 'c' AND `tbtrarequesta`.`approved2` IS NULL THEN CONCAT('Approve By ', `tbtrarequesta`.`approvedby`) WHEN `tbtrarequesta`.`approved` IS NULL AND `tbtrarequesta`.`approved2` = 'c' THEN CONCAT('Approve By ', `tbtrarequesta`.`acc2`) WHEN `tbtrarequesta`.`approved` = 'c' AND `tbtrarequesta`.`approved2` = 'c' THEN 'Approve Complete' WHEN `tbtrarequesta`.`approved` = 'u' THEN CONCAT('Reject By ', `tbtrarequesta`.`approvedby`) WHEN `tbtrarequesta`.`approved2` = 'u' THEN CONCAT('Reject By ', `tbtrarequesta`.`acc2`) ELSE '' END AS `status2` from `tbtrarequesta` INNER JOIN `tbempinfa` ON `tbtrarequesta`.`empid` = `tbempinfa`.`empid` where ".$WHERE." ";
				 // echo $query;
				$listview=new listview();
				$listview->query($query);
				$listview->keylist("norequest");
				$listview->keyapproval("status", "Accept, Reject");
	
				if($APPROVE == 1)
					$listview->actionlist(true, true, true, true, true);
				else
					$listview->actionlist(true, true, true);
					
				//$listview->actionlist(true, true, true);
				$listview->sortlist($order . " " . $sort);
				$listview->captionlist("Request Number, Emp. Id, Starting Date, Ending Date, topic, Location, status, descr. status");
				$listview->print_list();
				
				echo "<div style=\"color: red; line-height: 25px; font-weight: bold;\">Notice :
		  <div style=\"padding-left: 25px; line-height: 20px;\"><i>Grade position employee must be >= 7 to access approval feature</i></div>
		  </div>";

				
if($msg != ""){
?>
<style>
.close{
	position: absolute; 
	top: 18px; 
	left: 95%; 
	border-radius: 50%; 
	-moz-border-radius: 50%; 
	-webkit-border-radius: 50%; 
	-khtml-border-radius: 50%; 
	border: 1px solid #e3e3e3;
	padding: 2px 7px 3px; 
	font-size: 16px; 
	font-family: arial; 
	background: #e5e5e5; 
	color: #fff;	
}

.close:hover{
	background: #c3c3c3; 
	color: #fff;	
	cursor: pointer;
}

.boxErr{
	resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
}

.boxMark{
	display: block; 
	opacity: 0.75; 
	height: 100%; 
	width: 100%; 
	position: absolute; 
	top: 0; 
	left: 0; 
	background: #fff;
}

.boxDialog{
	display: block; 
	height: 350px; 
	width: 700px; 
	position: absolute; 
	top: 50px; 
	left: 20%; 
	background: #fff; 
	border: 2px double #e3e3e3; 
	box-shadow: 7px 7px 4px #888888;
	-moz-box-shadow: 7px 7px 4px #888888;
	-webkit-box-shadow: 7px 7px 4px #888888;
	-khtml-box-shadow: 7px 7px 4px #888888;
	border-radius: 10px; 
	-moz-border-radius: 10px; 
	-webkit-border-radius: 10px; 
	-khtml-border-radius: 10px; 
	padding: 5px 20px;
}
</style>
<div class="boxMark"></div>
<div class="boxDialog">
	<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
    <div class="boxErr"><?php echo $msgErr; ?></div>
    <div class="close" style="">x</div>
</div>
<script>
$(document).ready(function(e) {
    $(".close, .boxMark").click(function(){
		closeMeDialog();
	});
});

function closeMeDialog(){
	$(".boxMark").fadeOut("slow");
	$(".boxDialog").fadeOut("slow");
}
</script>
<?php } ?>
		</form>
	</body>
	<!--END FORM============================================================================================================================================================-->
</html>