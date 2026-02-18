<?php
	include "function_file/function_getsys.php";

	getSystem();
	
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================

	$valuemenu="tbalistotherleavea.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Attendance Other Leave";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$msgErr="";
	
	$keico_empid=getMyCookies("keico_empid");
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
		
		header("location:".$uri."?menu=tbaotherleavea.php");
	}else if($_GET["action"]=="edit"){
		setMyCookies("nolettercookies", $_GET["id"]);
		setMyCookies("empidtas", $_GET["empid"]);
		
		header("location:".$uri."?menu=tbaotherleavea.php");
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
				$empid=$_POST["empid".$i];
				
				if($_POST["chk".$i] == "on"){	
					//cek data sebelumnya
					$hasil=sql_query("delete from `tbaotherleavea` where `noletter`='$id' AND `empid`='$empid'");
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
			// if((strtolower($acesemp)=="admin") && (strtolower($acesmen)=="admin")){//for admin user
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
                    $query = "SELECT * FROM `tbaotherleavea` WHERE `noletter` = '$id' AND `empid`='$id2'";
                    $mysql = sql_query($query);
                    $num = sql_num_rows($mysql);
                    $r = sql_fetch_array($mysql);

                    $date=$r["datefr"];

                    $success=false;
                    if($keico_username == "everyone" && $id2 != $username){
                        if($r["acc2"] == "" || ($r["approved2"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaotherleavea` SET `approved2`='$app', `acc2`='" . $fullname . "',
                                    `date_acc2`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
                    } else if($keico_username == "admin"){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaotherleavea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
                                    `date_acc`=NOW() WHERE `noletter`='$id' AND `empid`='$id2'";

                            $success=true;
                        } else {
                            $msgErr.=ucfirst($action2) . " id \"<strong><span style=\"color: red;\">$id</span></strong>\"
                                      fail. You already $action2 this data.<br />";
                        }
					} else if((strtolower($acesemp)=="admin") && ((strtolower($acesmen)=="admin") || (strtolower($acesmen)=="admin2"))){
                    // } else if((strtolower($acesemp)=="admin") && (strtolower($acesmen)=="admin")){
                        if($r["acc"] == "" || ($r["approved"] == "c" && $action == "rejected")) {
                            $query = "UPDATE `tbaotherleavea` SET `approved`='$app', `notapproved`='$napp', `acc`='" . $fullname . "',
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
		clearMyCookies("empidtas");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindtas");
	}	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance -> Other Leave List</title>

    <?php echo $grabber; ?>

    <script language="javascript">
        function clickIMG(linkdirect){
            window.location=linkdirect;
        }
    </script>
</head>

<body>
<p class="title_top_content">Other Leave List</p>

<form name="myFRM" method="post" action="<?php echo $uri; ?>?menu=tbalistleavepermita.php&action=change&page=1">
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
	
  	if (strtolower(getMyCookies("keico_username")) != "everyone"){
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`", $keico_username);
		$division=Cek_Access_ListDiv("`tbempinfa`.`divisionid`", $keico_username);
		$dept=Cek_Access_ListDept("`tbempinfa`.`deptid`", $keico_username);
		$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`", $keico_username);
		$pos=Cek_Access_ListPos("`tbempinfa`.`positionid`");
		
	}
	// Pendifinisian variable pencarian	
	$FROM="`tbaotherleavea` INNER JOIN `tbempinfa` ON `tbaotherleavea`.`empid` = `tbempinfa`.`empid`";	
	$WHERE="(`tbaotherleavea`.`noletter` like '%$tfind%' or `tbaotherleavea`.`empid` like '%$tfind%' or `tbempinfa`.`firstname` ";
	$WHERE.="like '%$tfind%' or `tbempinfa`.`midname` like '%$tfind%' or `tbempinfa`.`lastname` like '%$tfind%' or ";
	$WHERE.="`tbaotherleavea`.`datefr` like '%$tfind%' OR `tbaotherleavea`.`datetl` like '%$tfind%')";

    if (strtolower($fstatus) == "approval"){
        $WHERE.=" AND (`tbaotherleavea`.`approved`='c' AND `tbaotherleavea`.`approved2`='c') ";
    }else if (strtolower($fstatus) == "pending"){
        $WHERE.=" AND (((`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` IS NULL) AND (`tbaotherleavea`.`approved2`=''
                    OR `tbaotherleavea`.`approved2` IS NULL)) OR (`tbaotherleavea`.`approved`='c' AND (`tbaotherleavea`.`approved2`=''
                    OR `tbaotherleavea`.`approved2` IS NULL)) OR ((`tbaotherleavea`.`approved`='' OR `tbaotherleavea`.`approved` IS NULL)
                    AND `tbaotherleavea`.`approved2`='c'))";
    }else if (strtolower($fstatus) == "rejected"){
        $WHERE.=" AND (`tbaotherleavea`.`approved`='u' OR `tbaotherleavea`.`approved2`='u')";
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
	
	if($order=="id") $ORDER="`tbaotherleavea`.`datefr` DESC, `tbaotherleavea`.`empid`";
	if($order=="name") $ORDER="`tbaotherleavea`.`datefr` DESC, `tbempinfa`.`firstname`";
	if($order=="date") $ORDER="`tbaotherleavea`.`datefr`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `tbaotherleavea`.`empid` ASC, `tbaotherleavea`.`datefr` DESC";
	}
	// akhir pendifinisian
	
  	$query="SELECT `tbaotherleavea`.`noletter`, `tbempinfa`.`empid`, CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`, ' ', `tbempinfa`.`lastname`) AS fullname, CONCAT(`tbaotherleavea`.`datefr`, ' to ', `tbaotherleavea`.`datetl`) AS `datet`, CASE WHEN `tbaotherleavea`.`approved` = 'c' AND `tbaotherleavea`.`approved2` = 'c' THEN 'Accept' WHEN `tbaotherleavea`.`approved` = 'u' OR `tbaotherleavea`.`approved2` = 'u' THEN 'Reject' ELSE 'Pending' END AS `status`, CASE WHEN `tbaotherleavea`.`approved` = 'c' AND `tbaotherleavea`.`approved2` = '' THEN CONCAT('Approve By ', `tbaotherleavea`.`acc`) WHEN `tbaotherleavea`.`approved` = '' AND `tbaotherleavea`.`approved2` = 'c' THEN CONCAT('Approve By ', `tbaotherleavea`.`acc2`) WHEN `tbaotherleavea`.`approved` = 'c' AND `tbaotherleavea`.`approved2` = 'c' THEN 'Approve Complete' WHEN `tbaotherleavea`.`approved` = 'u' THEN CONCAT('Reject By ', `tbaotherleavea`.`acc`) WHEN `tbaotherleavea`.`approved2` = 'u' THEN CONCAT('Reject By ', `tbaotherleavea`.`acc2`) ELSE '' END AS `status2` FROM ".$FROM." WHERE ".$WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist(array("id" => "noletter", "empid" => "empid"));
	
	if(strtolower($keico_username)<>"admin"){
		$listview->keyapproval("status", "Accept, reject");
	}
	
	if($APPROVE == 1)
		$listview->actionlist(true, true, true, true, true);
	else
		$listview->actionlist(true, true, true);
		
	$listview->sortlist($order . " " . $sort);
	$listview->hiddenlist("0, 0, 0, 0, 0, 0, 0");
	$listview->captionlist("Letter Number, Employee id, Full name, date, Descr, Status, Descr. Status");
	$listview->print_list();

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