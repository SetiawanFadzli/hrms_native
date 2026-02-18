<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require "function_file/function_CekAccess.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");
	getSystem();
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbalistovertimea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Overtime Letter";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	$msgErr="";
	
	$fstatus=$_GET['ntf'];

	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order=strtolower($_GET["order"]);
		
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order=getMyCookies("order");
		$sort=getMyCookies("sort");
	}
	
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		header("location:".$uri."?menu=tbaovertimea.php");
	}else if($_GET["action"]=="edit"){
		// echo $_GET["id"];
		// exit;
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbaovertimea.php");
		// echo "<script>window.open('".$uri."?menu=tbaovertimea.php')</script>";
	}
	
	if($_POST["Delete"]){
		// echo "masuk sini";
		// exit;
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			$texta=$_POST['txtContent'];
			$pecahtext=explode(",",$texta);
			
			for($i=1;$i<=count($pecahtext);$i++){
				// echo "masuk sini";
		// exit;
				$pecahdettext=explode("^_^",$pecahtext[$i]);
				// $id=$_POST["noletter".$i];
				$id=$pecahdettext[0];
				
				// if($_POST["chk".$i] == "on"){					
					$mysql=sql_query("select * from `tbaovertimea` where `noletter`='$id'");
					$r=sql_fetch_array($mysql);
					// echo "dds".$id."<br/>";
					// exit;
					$hasil=sql_query("delete from `tbaovertimea` where `noletter`='$id'");
					
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["startdate"]);
						update_history_sum_daily($r["empid"], $year, $r["startdate"]);
					}else{
						$no++;
					}
				// }
			}
			// exit;
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){

		$fstatus=$_POST['fostatus'];
		setMyCookies("ovtstatus",$fstatus);
	}
	
	if($_POST["approve"] || $_POST["reject"]){
		
		// echo "masuk sini";
        // Updated by Rahim Pulungan (2015-10-06)
        // Dibutuhkan 2 user untuk mengapprove request
        // 1. Atasan karyawan; 2. Bagian Personalia/admin
		
		if($_POST['approve']){
			 $action="approved";
		}
		if($_POST['reject']){
			 $action="rejected";
		}
       
        $action2=$action == "rejected"? "reject": "approve";
		$s="SELECT * FROM `tbsecusernamea` WHERE `username`='$keico_username'";
		
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$acesemp=$d['grpcompaccessa'];
		$acesmen=$d['grpmenuaccessa'];		

        if($keico_username != "admin"){
            $authorized = 0;
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){//for admin user
				$authorized = 1;

				$username=$keico_username;
			}else{
				$userid=getMyCookies("keico_empid");
				$query="SELECT `firstname`, `midname`, `lastname` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
				$mysql=sql_query($query);
				$r=sql_fetch_array($mysql);
				
				if($r) $authorized = 1;

				$username=$userid;

				if($authorized == 0){
					$username=$keico_username;

					if ($fndmenu>0){
						if($arrmenuapp[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
					}else{
						$authorized=0;
					}
				}
			}
        } else {
            $authorized = 1;

            $username=$keico_username;
        }

        $fullname=getMyCookies("keico_name");

        if ($authorized == 1){
            $yes=0;
            $no=0;

            if($action == "approved"){
                $app="c";
                $napp="u";
                $st="accept";
            } else {
                $app="u";
                $napp="c";
                $st="reject";
            }
			
			
			
			$texta=$_POST['txtContent'];
			$pecahtext=explode(",",$texta);
			
			for($i=1;$i<=count($pecahtext);$i++){
				$pecahdettext=explode("^_^",$pecahtext[$i]);
            // for($i=1; $i <= intval(@$_POST["num"]); $i++){
				// echo "184 ->".$_POST["num"]."<br/>";
                $id=$pecahdettext[0];
                $id2=$pecahdettext[1];
				
				// echo "ID->".$id."<BR/>";
				// echo "Empid=>".$id2."<br/>";
				// exit;

                // if($_POST["chk".$i] == "on"){
                    $query = "SELECT * FROM `tbaovertimea` WHERE `noletter` = '$id' AND `empid`='$id2'";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql);
					$date=$r["startdate"];
					$success=false;
                    
					if($keico_username == "everyone" && $id2 != $username){
						
                        if($r["acc2"] == "" || ($r["approved2"] == "c" )) {
                            $query = "UPDATE `tbaovertimea` SET `approved2`='$app', `acc2`='" . $fullname . "',
                                    `date_acc2`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";
							$success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if($keico_username == "admin"){
						
                        if($r["acc"] == "" || ($r["approved"] == "c")) {
                            $query = "UPDATE `tbaovertimea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
                        if($r["acc"] == "" || ($r["approved"] == "c" )) {
                            $query = "UPDATE `tbaovertimea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else {
                        $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                  fail. You don't have access to $action2 this data.<br />";
                    }

                    sql_query("UPDATE `tbnotiinboxa` set `status`='$st', `username`='$username', `update`=NOW() where `empid`='$id2' and `tglpengajuan`='$date'");

					// echo $query;
					// exit;
					
                    $hasil=sql_query($query);

                    if ($hasil && $success) {
                        $yes++;
						
						$empid=$r["empid"];
									
									
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Notif ";
		
						$query="SELECT * FROM `tbnotihosta`";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$emailfrom = $r['emailfrom'];
						$host = $r['host'];
						$port = $r['port'];
						$password=decrypt($r['password']);
						$fromhost = $r['name'];
		
						$query="SELECT * FROM `tbtcompanya` WHERE CONCAT(`companyid`, ',', `companyname`)='" . $companyid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$companyname=strtoupper($r["companyname"]);
						$address=str_replace(",", "\r\n", $r["address1"]);
		
						$query="SELECT * FROM `tbempinfa` WHERE `empid`='" . $empid . "'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						
						$messages ="[KEICO HRMS INFORMATION] \r\n \r\n";
						$messages .="Notice   : Employee Overtime notification <br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Length     	: ".$during." Days<br/>";
						$messages .="Reason     	: ".$descr." <br/>";
						$messages .="Status     	: ".$action."<br/>";
						$messages .=$action." By     :  ".$fullname."<br/><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> "; 
						
						sendEmail2();

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.";
                        }
                    }
                // }

                $msg=ucfirst($action2) . " Process<br /> &nbsp; - Success : $yes<br /> &nbsp; - Fail : $no";
            }
        } else {
            $msg = "You don't have access to $action data..<br />";
        }
    }else{
		$tfind=getMyCookies("tfindtas");
	}
	
	function clearCOOKIES(){
		clearMyCookies("nolettercookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
	}
	
	function sendEmail2(){
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;global $fullname;
	
		$fromhost='emipersero.hrms';	
		
		$mail = new PHPMailer();
					
		$mail->IsSMTP();                                // Set mailer to use SMTP
		$mail->Host = $host;//ssl://smtp.gmail.com';                      // Specify main and backup server
		$mail->Port = $port;                              // Set the SMTP port
		$mail->SMTPAuth = true;                         // Enable SMTP authentication
		$mail->Username = $fromhost;                   // SMTP username
		$mail->Password = "xqqhnfzgerukimrz";                   // SMTP password
		$mail->SMTPSecure = 'ssl';                      // Enable encryption, 'ssl' also accepted
		$mail->From = $fromhost;
		$mail->FromName = $emailfrom;
		$mail->AddAddress($to, '');  // Add a recipient
		$mail->IsHTML(true);                             // Set email format to HTML

		$mail->Subject = 'KeicoHRMS Leave';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Leave';
		// $mail->AddAttachment($dir_fix.$fn, $empid);  

		if(!$mail->Send()) {
		   echo 'Message could not be sent :'.$to.'<br>';
		   echo 'Mailer Error: ' . $mail->ErrorInfo;
		   exit;
		}
		echo 'Message has been sent to :'.$to.'<br>';
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Overtime Letter</title>

    <?php echo $grabber; ?>
	
<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
	

    <script language="javascript">
		$(function() {
			$('#myTable').DataTable({
				initComplete: function () {
					// this.api().columns([0, 1, 9]).every( function () {
					this.api().columns().every( function () {
						var column = this;						
						var select = $('<select><option value=""></option></select>')
							.appendTo( $(column.footer()).empty() )
							.on( 'change', function () {
								var val = $.fn.dataTable.util.escapeRegex(
									$(this).val()
								);

								column
									.search( val ? '^'+val+'$' : '', true, false )
									.draw();
							});
						
						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});
			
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
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
		
		function inptotext(varCount) {
		// alert(varCount);
		var T = document.getElementById(varCount).value;
		var Chk = document.getElementById(varCount).checked;
		// alert(Chk);
		var OldText = $('#txtContent').val().trim();
		var CHK2 = OldText + "," + T

		if (Chk == true) {
			document.getElementById("txtContent").value = CHK2;
		} else {
			var rep = OldText.replace("," + T, "");
			document.getElementById("txtContent").value = rep;
		}
	}
    </script>
</head>

<body>
<p class="title_top_content">Overtime Letter List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistovertimea.php&action=change&page=1">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
Status : 
    <select name="fostatus" id="fostatus" onChange="myFRM.submit();">
    
        <?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            $arrStatusdisp=array(1=>"All","Pending","Accept","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatusdisp[$i]</option>";  
            }
        ?>
    </select>
	<?php
		if($_POST['datepicker']==""){
			$_POST['datepicker']=date("y-m")."-01";
		}
		if($_POST['datepicker2']==""){
			$_POST['datepicker2']=date("y-m-d");
		}
	?>
	&nbsp;
	&nbsp;
	&nbsp;
	&nbsp;
	&nbsp;
	&nbsp;
	Date : <input type="text" name="datepicker" id="datepicker" onChange="myFRM.submit();" value="<?php echo $_POST['datepicker'];?>"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top"> To <input onChange="myFRM.submit();" value="<?php echo $_POST['datepicker2'];?>" type="text" name="datepicker2" id="datepicker2"/><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
<br /><br /></div>
<?php 
	}
?>
<br/>
<table width="1200" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1200" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" class="display" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="50" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>LETTER NUMBER</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>EMPLOYEE ID</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>FULL NAME</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>DAY</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>Date</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>TYPE</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>IN HOUR</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>OUT HOUR</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>STATUS</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>DESCR. STATUS</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>SUBMIT DATE</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>JOB</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>CODE PROJECT</strong>
							</th>
							<th width="50" align="center" style="<?php echo $border1;?>">
								<strong>TYPE WORK</strong>
							</th>
						</tr>
					</thead>
					<tbody>
<?php
	
	$APPROVE=0;
	
  	// Pendifinisian variable pencarian	
	$FROM="`tbaovertimea` INNER JOIN `tbempinfa` ON `tbaovertimea`.`empid` = `tbempinfa`.`empid`";
	
	$WHERE="(`tbaovertimea`.`noletter` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
	$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or `tbaovertimea`.`startdate` like '%$tfind%' or ";
	$WHERE.="`tbaovertimea`.`typeot` like '%$tfind%' or `tbaovertimea`.`hour_in` like '%$tfind%' or `tbaovertimea`.`hour_out` ";
	$WHERE.="like '%$tfind%' or `tbaovertimea`.`empid` like '%$tfind%')";
	if($_GET['download']){
		$fstatus=getMyCookies("ovtstatus");
	}

    if (strtolower($fstatus) == "approval"){
        $WHERE.=" AND (`tbaovertimea`.`approved`='c' AND `tbaovertimea`.`approved2`='c') ";
    }else if (strtolower($fstatus) == "pending"){
		$WHERE.=" AND (((`tbaovertimea`.`approved`='' OR `tbaovertimea`.`approved` IS NULL) AND 
				(`tbaovertimea`.`approved2`='' OR `tbaovertimea`.`approved2` IS NULL)) OR 
				(`tbaovertimea`.`approved`='c' AND (`tbaovertimea`.`approved2`='' OR 
				`tbaovertimea`.`approved2` IS NULL)) OR ((`tbaovertimea`.`approved`='' OR 
				`tbaovertimea`.`approved` IS NULL) AND `tbaovertimea`.`approved2`='c'))";
    }else if (strtolower($fstatus) == "rejected"){
        $WHERE.=" AND (`tbaovertimea`.`approved`='u' OR `tbaovertimea`.`approved2`='u')";
    }
	
	if(strtolower($keico_username) != 'everyone'){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";	
		
		$APPROVE=1;
	} else {
        $userid=getMyCookies("keico_empid");

        $query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
        $mysql=sql_query($query);
        $r=sql_fetch_array($mysql);
        if($r) $APPROVE = 1;

        $WHERE.="AND (`tbempinfa`.`supervisor`='$userid' OR `tbempinfa`.`empid`='$userid')";
	}
	
	if($_POST['datepicker']<>"" && $_POST['datepicker2']<>""){
		$WHERE.=" AND (`tbaovertimea`.`startdate` BETWEEN '".$_POST['datepicker']."' AND '".$_POST['datepicker2']."')";
		setMyCookies("ovtdatefr",$_POST['datepicker']);
		setMyCookies("ovtdatetl",$_POST['datepicker2']);
		
	}
	if($_GET['download']){
		$WHERE.=" AND (`tbaovertimea`.`startdate` BETWEEN '".getMyCookies("ovtdatefr")."' AND '".getMyCookies('ovtdatetl')."')";
		
	}
	
	// echo "437 =>".$_POST['datepicker']."<br/>";
	// echo "438 =>".$_POST['datepicker2']."<br/>";
	
	if($order=="id") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`empid`";
	if($order=="name") $ORDER="`tbaovertimea`.`startdate` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbaovertimea`.`startdate`";
	if($order=="type") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`typeot`";
	if($order=="hour1") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`hour_in`";
	if($order=="hour2") $ORDER="`tbaovertimea`.`startdate` DESC, `tbaovertimea`.`hour_out`";
	
	if(!empty($ORDER)){ 
		
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		// echo "471";
		$ORDER=" ORDER BY `tbaovertimea`.`startdate` DESC";
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbaovertimea`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, DAYNAME(`tbaovertimea`.`startdate`) AS DAYNAME,`tbaovertimea`.`startdate`, 
			CASE WHEN `tbaovertimea`.`typeot` = 's' THEN 'Single' ELSE '' END AS `typeot`, `tbaovertimea`.`hour_in`, `tbaovertimea`.`hour_out`, 
			CASE WHEN `tbaovertimea`.`approved` = 'c' AND `tbaovertimea`.`approved2` = 'c' THEN 'Accept' 
			WHEN `tbaovertimea`.`approved` = 'u' OR `tbaovertimea`.`approved2` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, 
			CASE WHEN `tbaovertimea`.`approved` = 'c' AND (`tbaovertimea`.`approved2` = '' OR `tbaovertimea`.`approved2` IS NULL) THEN CONCAT('Approve By ', `tbaovertimea`.`acc`) 
			WHEN (`tbaovertimea`.`approved` = '' OR `tbaovertimea`.`approved` IS NULL) AND `tbaovertimea`.`approved2` = 'c' THEN CONCAT('Approve By ', `tbaovertimea`.`acc2`) WHEN `tbaovertimea`.`approved` = 'c' AND `tbaovertimea`.`approved2` = 'c' THEN 'Approve Complete' WHEN `tbaovertimea`.`approved` = 'u' THEN CONCAT('Reject By ', `tbaovertimea`.`acc`) WHEN `tbaovertimea`.`approved2` = 'u' THEN CONCAT('Reject By ', `tbaovertimea`.`acc2`) ELSE '' END AS `status2`, `tbaovertimea`.`tgl_input`, CASE WHEN `tbaovertimea`.`project` = '' THEN 'Corporate' ELSE 'Project' END AS `project`, (`tbaovertimea`.`project`) AS `code`, CASE WHEN `tbaovertimea`.`typeot_work`='1' THEN 'WFH' ELSE 'WFO' END AS `typeot_work` FROM ".$FROM." where ".$WHERE;
	
	$Q=sql_query($query);
						
	while($D=sql_fetch_array($Q)){
		$i++;
	?>
		<tr <?php echo $bgColor;?> id="tr_<?php echo $i;?>">
			<td style="<?php echo $padding.";".$border4;?>">
				
				<input type="checkbox" value="<?php echo $D['noletter'];?>^_^<?php echo $D['empid'];?>" name="chk<?php echo $i;?>" id="active_p(<?php echo $i;?>)" onClick="inptotext(this.id);"/>
				
				<a target="_blank" href="?menu=tbalistovertimea.php&action=edit&id=<?php echo $D['noletter'];?>">
					<img src="image/edit.gif" width="20">
				</a>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<input type="text" value="<?php echo $D['noletter'];?>" name="noletter<?php echo $i;?>" style="display:none"/>
				<input type="text" value="<?php echo $D['empid'];?>" name="empid<?php echo $i;?>" style="display:none"/>
				<?php echo $D['noletter'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['empid'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['fullname'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['DAYNAME'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['startdate'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['typeot'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['hour_in'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['hour_out'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['status'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['status2'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['tgl_input'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['project'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['code'];?>
			</td>
			<td width="50" align="center" style="<?php echo $border4;?>">
				<?php echo $D['typeot_work'];?>
			</td>
	<?PHP
	
	}
	?>
	</tbody>
		<textarea id="txtContent" name="txtContent" style="display:none">
						</textarea>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
		</td>
		</tr>
	</table>
<input type="hidden" name="type_app" value="<?php echo $type_app;?>"/>
	<input type="button" class="button_add" value="Add" name="btn_add" onClick="window.location='attendance.php?menu=tbalistovertimea.php&&action=add'">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_delete">
	<input type="submit" name="approve" id="approve" value="Approve" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_other">
	<input type="submit" name="reject" id="rejcet" value="Reject" onClick="window.location='<?php echo $uri; ?>?menu=tbalistovertimea.php'" class="button_other">
	
	<?php
	
	/*$listview=new listview();
	 //echo "486 =>".$query."<br/>";
	$listview->query($query);
	$listview->keylist("noletter");
	
	if(strtolower($keico_username)<>"admin"){
		$listview->keyapproval("status", "Accept, reject");
	}
	
	if($APPROVE == 1){
		$listview->actionlist(true, true, true, true, true);
	}else{
		$listview->actionlist(true, true, true);
	}
	// echo "501=>".$order."<br/>";
	// echo "502=>".$sort."<br/>";
	// $listview->sortlist($ORDER . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, employee id, full name, day,date, type, in hour, out hour, Status, descr. status, Submit Date, Job, Code Project, Type Work");
	$listview->print_list();*/

/*echo "<div style=\"color: red; line-height: 25px; font-weight: bold;\">Notice :
      <div style=\"padding-left: 25px; line-height: 20px;\"><i>The data will be displayed in alerts when
      status data is &quot;Pending&quot; and date on data in the range <br /> &nbsp; &nbsp; &bull;
      Current date - 14 days back <br /> &nbsp; &nbsp; &bull; Current date + 14 days ahead<br />
      <br />And the data will be rejected automatically when date on data equalls Current date - 14 days
      back or less.</i></div>
      </div>";*/


    if($msgErr != ""){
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
</html>