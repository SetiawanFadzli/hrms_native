<?php
	include "function_file/function_getsys.php";
	getSystem();

	$datefr_detail=getMyCookies("datefr_apr");
	$from_years=substr($datefr_detail,0,4);

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
  	$empid=(empty($_GET['empid']))?"*":$_GET['empid'];
	$mysql=sql_query("select `firstname`, `midname`, `lastname` from `tbempinfa` where `empid`='$empid'");
	$r=sql_fetch_array($mysql);
	$name=$r["firstname"];
	if($r["midname"]!=""){$name.=" ".$r["midname"];}
	if($r["lastname"]!=""){$name.=" ".$r["lastname"];}
	
	if(empty($empid) || $empid=="*") $name="*";
	
	if (empty($from_years)){$from_years=date("Y")+0;}	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Report Employee</title>
<?php echo $grabber;?>
</head>

<body>
<p class="title_top_content">Report Employee</p>
<form name="frmSlip" action="<?php echo $uri;?>?menu=rptapremparpt.php" runat="server" method="post">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Employee ID</strong></td>
        <td width="723">
        <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly="readonly" style="background:#FFF"/>
        <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=rptaprempa.php'"/>
        </td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Name</strong></td>
        <td width="723">
        <input type="text" name="name" value="<?php echo $name; ?>" readonly="readonly" size="32" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Department</strong></td>
        <td width="723">
        <select name="dept" id="dept">
        <option value=""> *</option>
        <?php
			$mysql=sql_query("select `tbtdepta`.`deptid`, `tbtdepta`.`deptname` from `tbtdepta`");
			while($r=sql_fetch_array($mysql)){
				$vardept=$r['deptid'].",".$r['deptname'];
				if(strtolower($vardept)==strtolower($dept)){$ya="selected";}else{$ya="";}
				echo "<option value=\"$vardept\" $ya> $vardept</option>";
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Title</strong></td>
        <td width="723">
        <select name="empstid" id="empstid">
        <option value=""> *</option>
        <?php
			$mysql=sql_query("select * from `tbttitlea`");
			while($r=sql_fetch_array($mysql)){
				$titles=$r['titleid'].",".$r['titlename'];
				if(strtolower($titles)==strtolower($titleid)) $ya="selected"; else $ya="";
				echo "<option value=\"$titles\" $ya> $titles</option>";
			}
        ?>
        </select>
        </td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Year</strong></td>
        <td width="723">
        <select class="textbox" name="from_years">
        <?php
			for($i=1995;$i<=date("Y");$i++){
				if($i==$from_years){$ya="selected";}else{$ya="";}
				echo "<option value=\"$i\" $ya> $i</option>";
			}
		?>
        </select class="textbox">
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
        <td height="30" class="title_in_box2">Control And Information Form</td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="process" id="process" class="button_add" value="Process">
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear" onClick="frmSlip.action='<?php echo $uri; ?>?menu=<?php echo $uri; ?>?menu=rptaprempa.php';document.frmSlip.submit();">
        <span style="color:#F00000;font-weight:bold"><br /><br />
        &nbsp;&nbsp;&nbsp;* = Require
        </span>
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