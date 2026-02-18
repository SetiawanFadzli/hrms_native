<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	if(strtolower($_GET["action"]) == "selectuser"){
		$empid=$_GET["empid"];
	}else if($_POST["search"]){
		$from_month=$_POST["from_month"];	
		$from_years=$_POST["from_years"];	
		$positionid=$_POST["positionid"];	
		$titleid=$_POST["titleid"];	
		$datefr=$from_years."-".$from_month;
						
		setMyCookies("periodeaprrct", $datefr);
		setMyCookies("positionaprrct", $positionid);
		setMyCookies("titleaprrct", $titleid);
		
		header("location:tblstempinfa.php?callphp=".$uri."__menu=rptaprcorea.php");
	}else if($_POST["process"]){
		$empid=str_replace("*", "", $_POST["empid"]);
		$from_month=$_POST["from_month"];	
		$from_years=$_POST["from_years"];	
		$positionid=$_POST["positionid"];	
		$titleid=$_POST["titleid"];	
		$datefr=$from_years."-".$from_month;
		
		if(!empty($empid)){
			$WHERE=" and `appraiserid` = '$empid'";
		}
		
		if(!empty($titleid)){
			$WHERE.=" and `titleid` = '$titleid'";
		}
		
		if(!empty($positionid)){
			$WHERE.=" and `positionid` = '$positionid'";
		}
		
		$query="select * from `tbaprcoreanswa` where `yearfr` = '$datefr'".$WHERE." order by `appraiserid` asc";
				
		setMyCookies("empidaprrct", $empid);
		setMyCookies("periodeaprrct", $datefr);
		setMyCookies("positionaprrct", $positionid);
		setMyCookies("titleaprrct", $titleid);
		setMyCookies("queryaprrct", $query);
		
		header("location:".$uri."?menu=rptaprcorearpt.php");
	}else if($_POST["clear"]){
		$empid="";$from_month="";$from_years="";$positionid="";$titleid="";
		
		clearMyCookies("empidaprrct");
		clearMyCookies("periodeaprrct");
		clearMyCookies("positionaprrct");
		clearMyCookies("titleaprrct");
		clearMyCookies("queryaprrct");
	}else{	
		$from_month=(empty($_POST['from_month']))?substr($_COOKIE["periodeaprrct"], 5, 2):$_POST['from_month'];
		$from_years=(empty($_POST['from_years']))?substr($_COOKIE["periodeaprrct"], 0, 4):$_POST['from_years'];		
		$positionid=(empty($_POST['positionid']))?$_COOKIE['positionaprrct']:$_POST['positionid'];
		$titleid=(empty($_POST['titleid']))?$_COOKIE['titleaprrct']:$_POST['titleid'];
	}
	
	$from_month=(empty($from_month))?date("m"):$from_month;
	$from_years=(empty($from_years))?date("Y"):$from_years;
	
	$query="select * from `tbempinfa` where `tbempinfa`.`empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	$name=$r['firstname'];
	if($r['midname']!=""){$name.=" ".$r['midname'];}
	if($r['lastname']!=""){$name.=" ".$r['lastname'];}
	
	if(empty($empid)){ $empid="*"; $name="*";}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Performance Appraisal Report</title>
<?php echo $grabber;?>
</head>

<body>
<p class="title_top_content">Performance Appraisal Report</p>
<form name="frmAPR" method="post" action="<?php echo $uri; ?>?menu=rptaprcorea.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Appraiser :</strong></td>
        <td width="723">&nbsp;</td>
      </tr>
      <tr>
        <td width="113" height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Employee ID</strong></td>
        <td width="723">
        <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly="readonly" style="background:#FFF"/>
        <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=rptaprcorea.php'"/>
        </td>
      </tr>
      <tr>
        <td width="113" height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Name</strong></td>
        <td width="723">
        <input type="text" name="name" value="<?php echo $name; ?>" readonly="readonly" size="32" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Position</strong></td>
        <td>
        <select name="positionid" id="positionid">
        <option value=""> *</option>
        <?php 
			$position=array(1 => "Director", "Head Division", "Head Department", "Head Sub Department", 
						"Supervisor" ,"Staff");
			for($i=1;$i<=count($position);$i++){
				echo "<option value='".$position[$i]."' $ya> ".$position[$i]."</option>";
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Title</strong></td>
        <td>
        <select name="titleid" id="titleid">
        <option value=""> *</option>
        <?php
			$mysql=sql_query("select * from `tbttitlea`");
			while($r=sql_fetch_array($mysql)){
				$vartitle=$r['titleid'].",".$r['titlename'];
				if($vartitle==$titleid){$ya="selected";}else{$ya="";}
				echo "<option value=\"$vartitle\" $ya> ".$vartitle."</option>";
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Periode</strong></td>
        <td>
        <span style="padding-top:5px">
        <select name="from_month" id="from_month" onChange="frmAPR.submit()">
        <?php
			for($i=1;$i<=12;$i++){
				$ya=($i==$from_month+0)?"selected":"";
				$month=(strlen($i)==1)?"0".$i:$i;
				$nmmonth=date("F", mktime(0, 0, 0, $i, 1, $from_years));
				echo "<option value=\"$month\" $ya> $nmmonth</option>";
			}
		?>
        </select>
        <select name="from_years" id="from_years" onChange="frmAPR.submit()">
        <?php
			for($i=1990;$i<=date("Y");$i++){
				$ya=($i==$from_years)?"selected":"";
				echo "<option value='$i' $ya> $i</option>";
			}
		?>
        </select>
        </span>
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
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear">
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