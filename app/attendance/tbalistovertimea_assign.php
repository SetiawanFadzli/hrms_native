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
	$valuemenu="tbalistovertimea_assign.php";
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
	
	if($_POST["Add"]){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbaovertimea_assign.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		$norequest=$_GET["id"];
		echo "<script language='javascript'>window.location='{$uri}?menu=tbaovertimea_assign.php&action=edit&norequest=$norequest'</script>";
		// header("location:".$uri."?menu=tbaovertimea_assign.php");
	}else if($_POST["Delete"]){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=intval(@$_POST["num"]);$i++){
				$id=$_POST["noletter".$i];
				
				if($_POST["chk".$i] == "on"){
		
					$mysql=sql_query("select * from `tbaovertimea_assign` where `noletter`='$id'");
					$r=sql_fetch_array($mysql);
					$datepicker=$r['startdate'];
					$hour_in=$r['hour_in'];
					$hour_out=$r['hour_out'];
					$descr=$r['descr'];
					$hasil=sql_query("delete from `tbaovertimea_assign` where `noletter`='$id'");
					
					if ($hasil){ 
						$yes++;
						
						$empid=$r["empid"];
									
									
						$query="SELECT `email` FROM `tbempinfa` WHERE `empid`='$empid'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						$to=$r["email"];
						$subject="[KEICO HRMS] Overtime Assignment ";
		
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
						$messages .="Notice   : Employee Overtime Assignment notification Deleted<br/>";
						$messages .="Emp id   : ".$r['empid']." <br/>";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." <br/>";
						// $messages .="Submit Date     : ".date('Y-m-d H:i:s')." <br/>";
						$messages .="Overtime Date     	: ".$datepicker." <br/>";
						$messages .="Time Interval     	: ".$hour_in." - ".$hour_out."<br/>";
						$messages .="Reason     	: ".$descr." <br/>";
						$messages .="Status     	: Deleted (Canceled)<br/>";
						$messages .="<br/><br/><br/><br/>";
						$messages .="$companyname <br/>";
						$messages .="$address <br/>";
						$messages .="DISCLAIMER <br/>";
						$messages .="This email and any files transmitted with it are confidential and intended solely <br/>";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have <br/>";
						$messages .="received this email in error please notify the system manager. <br/> "; 
						
						sendEmail2();
						
						Log_User("Delete", $hal, $id);	
						
						
						list($year, $month, $day)=explode("-", $r["startdate"]);
						update_history_sum_daily($r["empid"], $year, $r["startdate"]);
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
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindtas", $_POST["tfind"]);
	}else if ($_GET["action"] == "change"){

		$fstatus=$_POST['fostatus'];
	}else if($_GET["action"] == "approved" || $_GET["action"] == "rejected"){
        // Updated by Rahim Pulungan (2015-10-06)
        // Dibutuhkan 2 user untuk mengapprove request
        // 1. Atasan karyawan; 2. Bagian Personalia/admin

        $action=$_GET["action"];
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

            for($i=1; $i <= intval(@$_POST["num"]); $i++){
                $id=$_POST["noletter".$i];
                $id2=$_POST["empid".$i];

                if($_POST["chk".$i] == "on"){
                    $query = "SELECT * FROM `tbaovertimea_assign` WHERE `noletter` = '$id' AND `empid`='$id2'";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql);
					$date=$r["startdate"];
					$success=false;
                    
					if($keico_username == "everyone" && $id2 != $username){
                        if($r["acc2"] == "" || ($r["approved2"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaovertimea_assign` SET `approved2`='$app', `acc2`='" . $fullname . "',
                                    `date_acc2`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";
							$success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if($keico_username == "admin"){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaovertimea_assign` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaovertimea_assign` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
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
                }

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
		$mail->Password = $password;                   // SMTP password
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
    <title>Attendance -> Overtime Assignment</title>

    <?php echo $grabber; ?>
	<link type="text/css" media="screen" rel="stylesheet" href="common/style/jquery.dataTables.min.css">
<link type="text/css" media="screen" rel="stylesheet" href="common/style/select2.min.css">
<script type="text/javascript" src="common/script/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="common/script/select2.full.min.js"></script>
    <script language="javascript">
		$(document).ready( function () {
				$('#myTable').DataTable({
					initComplete: function () {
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
			} );
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Overtime Assignment List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistovertimea_assign.php&action=change&page=1">


<table width="800" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td height="30" colspan="3">
				<table width="1000" border="0" align="left" cellpadding="0" cellspacing="0" id="myTable" >
					<thead>
						<tr bgcolor="#F3F3F3">
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>Action</strong>
							</th>
							<th width="44" height="30" align="center" style="<?php echo $border1;?>">
								<strong>No Request</strong>
							</th>
							<th width="174" align="center" style="<?php echo $border1;?>">
								<strong>Ditugaskan Oleh</strong>
							</th>
							<th width="181" align="center" style="<?php echo $border1;?>">
								<strong>Tanggal SPL</strong>
							</th>
							<th width="204" align="center" style="<?php echo $border1;?>">
								<strong>Tanggal Pengajuan</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Jumlah Karyawan</strong>
							</th>
							<th width="185" align="center" style="<?php echo $border1;?>">
								<strong>Download</strong>
							</th>
							
						</tr>
					</thead>
					<tbody>
					<?php
						
						$S="SELECT * FROM `tbaovertimea_assign`";
						// echo $S."<br/>";
						$Q=sql_query($S);
						$i=0;
						while($D=sql_fetch_array($Q)){
							$i++;
					?>
							<tr <?php echo $bgcolor;?> id="tr_<?php echo $i;?>">
								<td style="<?php echo $padding.";".$border4;?>">
									<input type="checkbox" name="chk<?php echo $i;?>"/>
									<a href="?menu=tbalistovertimea_assign.php&action=edit&id=<?php echo $D['noletter'];?>">
										<img src="image/edit.gif" width="20">
									</a>
								</td>
								<td  style="<?php echo $padding.';'.$border4;?>">
									<?php echo $D['noletter'];?>
									<input type="hidden" name="noletter<?php echo $i;?>" value="<?php echo $D['noletter'];?>"/>
								</td>
								<td width="174" align="center" style="<?php echo $border4;?>">
									<?php 
										$S2="SELECT * FROM `tbempinfa` WHERE `empid`='".$D['taskby']."'";
										$Q2=sql_query($S2);
										$D2=sql_fetch_array($Q2);
										echo $D2['firstname']." ".$D2['midname']." ".$D2['lastname'];
									?>
								</td>
								<td width="181" align="center" style="<?php echo $border1;?>">
									<?php echo date("d-M-Y",strtotime($D['spldate']));?>
								</td>
								<td width="204" align="center" style="<?php echo $border1;?>">
									
										<?php echo date("d-M-Y",strtotime($D['startdate']));?>
									
								</td>
								<td width="185" align="center" style="<?php echo $border1;?>">
									<?php
										$ex_count_emp=explode(",",$D['empid']);
										echo count($ex_count_emp);
									?>
								</td>
								
								<td width="185" align="center" style="<?php echo $border1;?>">
										<a href="?menu=tbalistovertimea_assignrpt.php&idnoletter=<?php echo $D['noletter'];?>">Download</a>
								</td>
							</tr>
					<?php
						}
					?>
					</tbody>
					<input type="hidden" name="num" value="<?php echo $i;?>"/>
					<input type="hidden" name="count" value="<?php echo $i;?>"/>
				</table>
			</td>
		</tr>
	</table>
	<input type="submit" name="Add" id="Add" value="Add" onClick="window.location='<?php echo $uri; ?>?menu=tbtrarequesta.php'" class="button_Add">	
	<input type="submit" name="Delete" id="Delete" value="Delete" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_delete">

</form>
</body>
</html>