<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$empid=str_replace("*","",$_POST["empid"]);

	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$page=1;
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$date_pph21pay=getMyCookies("date_pph21pay");
		
		$from_month=substr($date_pph21pay,5,2);
		$from_years=substr($date_pph21pay,0,4);
	}
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if($_POST["view"]){
		$empid=str_replace("*","",($_POST['empid']));
		$deptid=str_replace("*","",($_POST['deptid']));
		$titleid=str_replace("*","",($_POST['titleid']));	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];	
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("empidpay", $empid);
		setMyCookies("monthpay", $from_month);
		setMyCookies("yearspay", $from_years);
		
		$url="empid=$empid&name=$name&dept=$deptid&title=$titleid&from_month=$from_month&from_years=$from_years&download=no";
		
		header("location:".$uri."?menu=rptpaypph21arpt.php?$url");
		exit;
	}else if($_POST["download"]){
		$empid=str_replace("*","",($_POST['empid']));
		$deptid=str_replace("*","",($_POST['deptid']));
		$titleid=str_replace("*","",($_POST['titleid']));	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];	
		
		setMyCookies("empidpay", $empid);
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("monthpay", $from_month);
		setMyCookies("yearspay", $from_years);
		
		$url="empid=$empid&name=$name&dept=$deptid&title=$titleid&from_month=$from_month&from_years=$from_years&download=yes";
		
		header("location:".$uri."?menu=rptpaypph21arpt.php?$url");
		exit;
	}else if($_POST["clear"]){
		$empid="";$name="";$deptid="";$titleid="";$from_month=date("m");$from_years=date("Y");
		
		clearMyCookies("empidpay");
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("date_pph21pay");
		clearMyCookies("monthpay");
		clearMyCookies("yearspay");
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	
	if($from_month==0){$from_month=date("m")+0;}
	if($from_years==0){$from_years=date("Y");}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process PPH21</title>
<?php echo $grabber;?>
<script language="javascript">
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">PPH21 Report</p>
<form name="frmPayroll" runat="server" method="post" action="<?php echo $uri; ?>?menu=rptpaypph21a.php">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="123" height="27"><strong>Employee ID</strong></td>
          <td width="713">
          <input name="empid" type="text" value="<?php echo $empid; ?>" size="25" readonly="readonly" style="background:#FFF"/>
          <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" />
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Name</strong></td>
          <td>
          <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
        <tr>
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
          <select name="deptid" id="deptid">
          <option value="">*</option>
          <?php
			$mysql=@mysql_query("select `hr_atts`.`tbtdepta`.`deptid`, `hr_atts`.`tbtdepta`.`deptname` from `hr_atts`.`tbtdepta`");
			while($r=@mysql_fetch_array($mysql)){
				$vardept=$r['deptid'].",".$r['deptname'];
				if(strtolower($vardept) == strtolower($deptid)){$ya="selected";}else{$ya="";}
                echo "<option value=\"$vardept\" $ya> $vardept</option>";
			}
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Title</strong></td>
          <td>
          <select name="titleid" id="titleid">
          <option value="">*</option>
          <?php
			$mysql=@mysql_query("select * from `hr_atts`.`tbttitlea`");
			while($r=@mysql_fetch_array($mysql)){
				$vartitle=$r['titleid'].",".$r['titlename'];
				if($vartitle==$titleid){$ya="selected";}else{$ya="";}
                echo "<option value=\"$vartitle\" $ya> $vartitle</option>";
			}
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Date</strong></td>
          <td>
          <select class="textbox" name="from_month">
          <?php
			for($i=1;$i<=12;$i++){
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
                echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		  ?>
          </select class="textbox">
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
          <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
          <input type="submit" name="download" id="download" class="button_delete" value="Download Excel Files" />
          <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpaypph21a.php';">
          </td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
      </table>
    </div>
</div>
<?php printListEmp("frmPayroll");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>