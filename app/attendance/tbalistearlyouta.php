<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	require_once "Mail.php";
	require ("common/function/phpmailer/class.phpmailer.php");
	require_once ("common/function/phpmailer/PHPMailerAutoload.php");

	$cookemp = getMyCookies("keico_empid")."ada";
	$cookusername = getMyCookies("keico_username");
	
	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	$valuemenu="tbalistearlyouta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Early Out Permit";
	//cekGrade();	
	$fstatus=$_GET['ntf'];
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msgErr="";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	/*if ((getMyCookies("pagetitle") != $valuemenu) and ($fstatus=='') and ($_GET["action"]<>'') ){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbalistearlyouta.php");
		exit;
	}*/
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
		
		header("location:".$uri."?menu=tbaearlyouta.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		
		header("location:".$uri."?menu=tbaearlyouta.php");
	}else if($_GET["action"]=="delete"){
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
					$mysql=sql_query("select * from `tbaoutpermita` where `noletter`='$id'");
					$r=sql_fetch_array($mysql);			
					$hasil=sql_query("delete from `tbaoutpermita` where `noletter`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
						
						list($year, $month, $day)=explode("-", $r["datet"]);
						update_history_sum_daily($r["empid"], $year, $r["datet"]);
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
		$fstatus=$_POST['fstatus'];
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
			
			if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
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
                    $query = "SELECT * FROM `tbaoutpermita` WHERE `noletter` = '$id' AND `empid`='$id2'";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql);

                    $date=$r["datet"];

                    $success=false;
                    if($keico_username == "everyone" && $id2 != $username){
                        if($r["acc2"] == "" || ($r["approved2"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaoutpermita` SET `approved2`='$app', `acc2`='" . $fullname . "',
                                    `date_acc2`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if($keico_username == "admin"){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaoutpermita` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }//
					
                    } else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            /*$query = "UPDATE `tbaoutpermita` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";*/
							$query = "UPDATE `tbaoutpermita` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW(), `approved2`='$app', `acc2`='".$fullname."', `date_acc2`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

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
						$subject="[KEICO HRMS] Early Out Notif ";
		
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
						$messages .="Notice   : Employee Early Out notification \r\n \r\n";
						$messages .="Emp id   : ".$r['empid']." \r\n \r\n";
						$messages .="Name     : ".trim(trim($r['firstname']." ".$r['midname'])." ".$r['lastname'])." \r\n \r\n";
						$messages .="Submit Date     : ".date('Y-m-d H:i:s')." \r\n \r\n";
						$messages .="Early Out Date     	: ".$datepicker." \r\n \r\n";
						$messages .="Length     	: ".$during." Days \r\n \r\n";
						$messages .="Reason     	: ".$descr." \r\n \r\n";
						$messages .="Status     	: ".$action." \r\n \r\n";
						$messages .=$action." By     :  ".$fullname." \r\n \r\n";
						$messages .="$companyname\r\n \r\n";
						$messages .="$address \r\n \r\n";
						$messages .="DISCLAIMER \r\n \r\n";
						$messages .="This email and any files transmitted with it are confidential and intended solely \r\n \r\n";
						$messages .="for the use of the individual or entity to whom they are addressed. If you have \r\n \r\n";
						$messages .="received this email in error please notify the system manager. \r\n \r\n "; 
									
						// sendEmail2();
						sendEmail();

                        Log_User("Update", $hal, $id);
                    } else {
                        $no++;

                        if($success){
                            if($msgErr != "") $msgErr.="<br />";

                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\" fail. Query fail, contact your administrator.<br />";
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
		clearMyCookies("tfindtas");
	}
	
	function sendemail() {
		global $keico_username; global $fromhost; global $subject; global $messages; global $to;
		global $emailfrom; global $password; global $host; global $port;
		
        $from = $emailfrom;
        $body = $messages;
		
        $username = $emailfrom;  //<> give errors
        $password = $password;
		
		// echo "234 =>".$emailfrom."<br/>";
		// echo "235 =>".$password."<br/>";
		// echo "236 =>".$to."<br/>";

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

		$mail->Subject = 'KeicoHRMS Early Out';
		$mail->Body    = $messages;
		$mail->AltBody = 'KeicoHRMS Early Out';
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
    <title>Attendance -> Early Out Permit</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Early Out Permit List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistearlyouta.php&action=change&page=1">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?>
<div class="quest">
Status : 
    <select name="fstatus" id="fstatus" onChange="myFRM.submit();">
    
        <?php
            $arrStatus=array(1=>"All","Pending","Approval","Rejected");
            for ($i=1;$i<=count($arrStatus);$i++){				
                $ya=($arrStatus[$i]==$fstatus)?"selected":"";
                echo "<option value='$arrStatus[$i]' $ya> $arrStatus[$i]</option>";  
            }
        ?>
    </select>
</div>
<br />
<?php 
	}
	
	$APPROVE=0;
	
  	if (strtolower(getMyCookies("keico_username"))<>"everyone"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
	}
	
	// Pendifinisian variable pencarian	
	$FROM="`tbaoutpermita` INNER JOIN `tbempinfa` ON `tbaoutpermita`.`empid` = `tbempinfa`.`empid`";	
	
	$WHERE="(`tbaoutpermita`.`noletter` like '%$tfind%' or `tbaoutpermita`.`empid` like '%$tfind%' or RTRIM(CONCAT(RTRIM(CONCAT(`tbempinfa`.`firstname`, ' ', ";
	$WHERE.="`tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) like '%$tfind%' or ";
	$WHERE.="`tbaoutpermita`.`datet` like '%$tfind%' or `tbaoutpermita`.`during` like '%$tfind%')";
	
	if (strtolower($fstatus) == "approval"){
		$WHERE.=" AND (`tbaoutpermita`.`approved`='c' AND `tbaoutpermita`.`approved2`='c') ";
	}else if (strtolower($fstatus) == "pending"){
		$WHERE.=" AND (((`tbaoutpermita`.`approved`='' OR `tbaoutpermita`.`approved` IS NULL) AND 
				(`tbaoutpermita`.`approved2`='' OR `tbaoutpermita`.`approved2` IS NULL)) OR 
				(`tbaoutpermita`.`approved`='c' AND (`tbaoutpermita`.`approved2`='' OR 
				`tbaoutpermita`.`approved2` IS NULL)) OR ((`tbaoutpermita`.`approved`='' OR 
				`tbaoutpermita`.`approved` IS NULL) AND `tbaoutpermita`.`approved2`='c'))";
	}else if (strtolower($fstatus) == "rejected"){
		$WHERE.=" AND (`tbaoutpermita`.`approved`='u' OR `tbaoutpermita`.`approved2`='u')";
	}
	
	if(strtolower($keico_username) != "everyone"){
		if(!empty($WHERE))$WHERE.=" AND ";
		$WHERE.=" (((".$company.") AND (".$division.") AND (".$dept.") AND (".$title.") AND (".$pos."))) ";	
		
		$APPROVE=1;
	}else{
        $userid=getMyCookies("keico_empid");

        $query="SELECT `empid` FROM `tbempinfa` WHERE `supervisor` = '$userid'";
        $mysql=sql_query($query);
        $r=sql_fetch_array($mysql);
        if($r) $APPROVE = 1;

        $WHERE.="AND (`tbempinfa`.`supervisor`='$userid' OR `tbempinfa`.`empid`='$userid')";
	}
	
	if($order=="id") $ORDER="`tbaoutpermita`.`datet` DESC, `tbaoutpermita`.`empid`";
	if($order=="name") $ORDER="`tbaoutpermita`.`datet` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbaoutpermita`.`datet`";
	if($order=="during") $ORDER="`tbaoutpermita`.`datet` DESC, `tbaoutpermita`.`during`";
	
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbaoutpermita`.`empid` ASC, `tbaoutpermita`.`datet` DESC";
	}
	
    $query="SELECT `tbaoutpermita`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, `tbaoutpermita`.`datet`, `tbaoutpermita`.`during`, CASE WHEN `tbaoutpermita`.`approved` = 'c' AND `tbaoutpermita`.`approved2` = 'c' THEN 'Accept' WHEN `tbaoutpermita`.`approved` = 'u' OR `tbaoutpermita`.`approved2` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, 
		CASE WHEN `tbaoutpermita`.`approved` = 'c' AND (`tbaoutpermita`.`approved2` = '' OR `tbaoutpermita`.`approved2` IS NULL) THEN CONCAT('Approve By ', `tbaoutpermita`.`acc`) WHEN 
		(`tbaoutpermita`.`approved` = '' OR `tbaoutpermita`.`approved` IS NULL) AND `tbaoutpermita`.`approved2` = 'c' THEN CONCAT('Approve By ', `tbaoutpermita`.`acc2`) WHEN `tbaoutpermita`.`approved` = 'c' AND `tbaoutpermita`.`approved2` = 'c' THEN 'Approve Complete' WHEN `tbaoutpermita`.`approved` = 'u' THEN CONCAT('Reject By ', `tbaoutpermita`.`acc`) WHEN `tbaoutpermita`.`approved2` = 'u' THEN CONCAT('Reject By ', `tbaoutpermita`.`acc2`) ELSE '' END AS `status2`, `tbaoutpermita`.`tgl_input`, `tbaoutpermita`.`acc`, `tbaoutpermita`.`date_acc`, `tbaoutpermita`.`acc2`, `tbaoutpermita`.`date_acc2` FROM ".$FROM." WHERE ".$WHERE;

	$listview=new listview();
	$listview->query($query);
	$listview->keylist("noletter");
	
	if(strtolower($keico_username)<>"admin"){
		$listview->keyapproval("status", "Accept, reject");
		
	}
	
	if(strtolower(substr($keico_username,0,5))=="admin"){
		$listview->keyapproval("status", "Accept");
		
	}
	
	if($APPROVE == 1)
		$listview->actionlist(true, true, true, true, true);
	else
		$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, Employee Id, Full Name, Date, Time Out, Status, Descr. Status, Submit Date, Approval 1, Date Acc 1, Approval 2, Date Acc 2");
	$listview->print_list();
	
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
        resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px;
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