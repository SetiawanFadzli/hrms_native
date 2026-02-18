<?php
/**
 * Edit : Rahim Pulungan
 * Date : 09 Oct 2015
 */

	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";

	getSystem();

    $companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));

	$valuemenu="tbpaylistjobalwa.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$module="Payroll";
	$menu="Position Allowance";

    $myurls=explode("/", $_SERVER["PHP_SELF"]);
    $uris=explode("?", $myurls[count($myurls) - 1]);
    $uri=$uris[0];
	
	if(strtolower($arrmenuread[$fndmenu]) != "c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if ($_POST["save"]){
        $grpmenuaccessa=$_POST['grpmenuaccessa'];
        $start_date=$_POST['start_date'];
        $end_date=$_POST['end_date'];
        $fixamount=str_replace(",", "", $_POST['fixamount']);
        $strdesc=$_POST['strdesc'];

        save();
	} else {
		if(isset($_GET['id'])){
			$id=$_GET['id'];
			$query="select * from `tbpayjobalwa` where `jobgroup`='$id'";
		}else{
			 $id=getMyCookies("jobgroup");
			$id2=getMyCookies("datefr");
			$id3=getMyCookies("datetl");
			$query="select * from `tbpayjobalwa` where `jobgroup`='$id' and `datefr`='$id2' and `datetl`='$id3'";
		}
       

       
        $mysql=sql_query($query);
        $r=sql_fetch_array($mysql);

        $grpmenuaccessa=$r['jobgroup'];
        $start_date=$r['datefr'];
        $end_date=$r['datetl'];
        $strdesc=$r['strdesc'];
        $fixamount=number_format(floatval(decrypt($r['fixamount'])), 0, ".", ",");
	}
	
	if ($_POST["save"]){}

	function save(){
        // Variable form
        global $grpmenuaccessa;
        global $strdesc;
        global $start_date;
        global $end_date;
        global $fixamount;
        global $companyids;

        // Variable system, don't erase
        global $now;
        global $msg;
        global $keico_username;
        global $fndmenu;
        global $arrmenuupd;
        global $arrmenuwrt;
        global $module;
        global $menu;
        global $uri;
        global $valuemenu;

        $id=getMyCookies("jobgroup");
        $id2=getMyCookies("datefr");
        $id3=getMyCookies("datetl");
		
		

        // if(($id != $grpmenuaccessa || $id == "") && ($id2 != $start_date || $id2 == "") && ($id3 != $end_date || $id3 == "")){
        // if(($id == "")){
		
            $sqlquery="SELECT * FROM `tbpayjobalwa` WHERE `jobgroup`='$grpmenuaccessa' and `datefr`='$start_date' and `datetl`='$end_date'
                          AND `companyid`='$companyids'";
			// echo $sqlquery;
			// exit;
            $mysql=sql_query($sqlquery);
            $r=sql_fetch_array($mysql);
            if(!$r) {
                // if ($id == "" && $id2 == "" && $id3 == "") {
                // if ($id == "") {
                    if ($fndmenu > 0)
                        if ($arrmenuwrt[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery = "insert into `tbpayjobalwa` (`jobgroup`, `datefr`, `datetl`, `companyid`, `strdesc`, `fixamount`, `updated`,
                                    `username`) values ('$grpmenuaccessa', '$start_date',  '$end_date', '$companyids', '$strdesc', '" .
                                    encrypt($fixamount) . "', NOW(), '$keico_username')";
                        $aktif = 0;
                    } else $msg = "You don't have access to write data..";
               /* } else {
                    if ($fndmenu > 0)
                        if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
                    else $authorized = 0;

                    if ($authorized == 1) {
                        $sqlquery="update `tbpayjobalwa` set `jobgroup`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date',
                                  `strdesc`='$strdesc', `fixamount`='" . encrypt($fixamount) . "', `updated`=NOW(), `username`='$keico_username'
                                  where `jobgroup`='$id' AND `datefr`='$id2' AND `datetl`='$id3' AND `companyid`='$companyids'";

                        $aktif = 1;
                    } else $msg = "You don't have access to update data..";
                }*/
            } else{
				
					$sqlquery="update `tbpayjobalwa` set `jobgroup`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date',
                          `strdesc`='$strdesc', `fixamount`='" . encrypt($fixamount) . "', `updated`=NOW(), `username`='$keico_username'
                          where `jobgroup`='$id' AND `datefr`='$id2' AND `datetl`='$id3' AND `companyid`='$companyids'";

					$aktif=1;
				
			}
		/*}else{
            if ($fndmenu > 0)
                if ($arrmenuupd[$fndmenu] == "c") $authorized = 1; else $authorized = 0;
            else $authorized = 0;
	
			if ($authorized==1){
                $sqlquery="update `tbpayjobalwa` set `jobgroup`='$grpmenuaccessa', `datefr`='$start_date', `datetl`='$end_date',
                          `strdesc`='$strdesc', `fixamount`='" . encrypt($fixamount) . "', `updated`=NOW(), `username`='$keico_username'
                          where `jobgroup`='$id' AND `datefr`='$id2' AND `datetl`='$id3' AND `companyid`='$companyids'";

				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
			}
		}*/

        if ($msg == "") {
            $hasil = sql_query($sqlquery);
            if ($hasil) {
                if ($aktif == 0)  Log_User($module, $menu, $keico_username, "Add", $grpmenuaccessa);
                else Log_User($module, $menu, $keico_username, "Update", $grpmenuaccessa);

                if($aktif == 1) {
                    $query="UPDATE `tbempinfa` SET `payjobid`='$grpmenuaccessa' WHERE `payjobid`='$id'";
                    sql_query($query);
                }

                $msg = "Save process success..";

                echo "<script language=\"javascript\">alert('$msg'); window.location='$uri?menu=$valuemenu';</script>";
            } else $msg = "Save process fail..";
        }

        $fixamount=number_format(floatval($fixamount), 0, ".", ",");
	}

$start_date=$start_date == ""? date("Y-m") . "-01": $start_date;
$end_date=$end_date == ""? date("Y-m-d", mktime(0, 0, 0, date("m"), cal_days_in_month($CAL_GREGORIAN, date("m"), date("Y")), date("Y"))): $end_date;
?>
<html>
<head>
<title>Payroll -> Position Allowance</title>
<?php echo $grabber; ?>
<script language="javascript">
    $(function() {
        $( "#datepicker" ).datepicker({
            changeYear:true,
            changeMonth:true,
            dateFormat: 'yy-mm-dd'
        });

        $( "#datepicker2" ).datepicker({
            changeYear:true,
            changeMonth:true,
            dateFormat: 'yy-mm-dd'
        });

        $( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
        $( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
    });

function URLSubmit(){
	document.frmTrans.action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayattda.php&action=changelist';
	document.frmTrans.submit();
}

function saveClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want to save data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		alert('Required is empty..');
		return false;
	}
}

function deleteClick(){
	var group=document.getElementById('grpmenuaccessa').value;
	
	if (group.replace(" ","") != ""){
		if(confirm("Do yo want delete data ?")){
			return true;
		}else{
			return false;
		}
	}else{
		return false;
	}
}
</script>
</head>

<body>
<p class="title_top_content">Title Allowance</p>
<form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbpayjobalwa.php" name="frmTrans">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Title Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113"><strong>Group Name</strong></td>
        <td width="723">
        <input name="grpmenuaccessa" type="text" id="grpmenuaccessa" onKeyPress="return NotSpace(event)" value="<?php echo $grpmenuaccessa; ?>" size="34"/>
        </td>
      </tr>
      <tr>
        <td width="113" valign="top" style="padding-top:5px"><strong>Description</strong></td>
        <td width="723" style="padding-top:3px"><textarea name="strdesc" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)" style="padding: 3px 8px;"><?php echo $strdesc; ?></textarea></td>
      </tr>
        <tr>
            <td><strong>Date</strong></td>
            <td>
                <input type="text" name="start_date" id="datepicker" value="<?php echo $start_date;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="text" name="end_date" id="datepicker2" value="<?php echo $end_date;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
            </td>
        </tr>
        <tr>
            <td><strong>Amount</strong></td>
            <td>
                <input name='fixamount' type='text' onKeyPress="return CurrencyValue(event)" maxlength='11' value="<?php echo $fixamount;?>">
            </td>
        </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
            <td height="30" class="title_in_box2"></td>
        </tr>
        <tr>
            <td height="5"></td>
        </tr>
        <tr>
            <td class="asADS">
                <input type="submit" name="save" class="button_add" value="Save" <?php echo $dis; ?> onClick="return saveClick();">
                <input type="reset" name="clear" class="button_other" value="Clear">
                <input type="button" name="cancel" value="Cancel" onClick="window.location='<?php echo $uri; ?>?menu=<?php echo $valuemenu; ?>'" class="button_delete">
                <?php if(!empty($msg)) echo str_repeat("&nbsp;", 3) . $msg; ?>
                <?php echo "<span style=\"color:#F00000;font-weight: bold;\"><br /><br />" . str_repeat("&nbsp;", 3) . "* = Required</span>"; ?>
            </td>
        </tr>
        <tr>
            <td height="5"></td>
        </tr>
    </table>
  </div>
</form>
</body>
</html>