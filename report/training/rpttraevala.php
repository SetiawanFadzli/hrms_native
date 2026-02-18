<?php
	include "function_file/function_getsys.php";
	getSystem();
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	
	$username=getMyCookies("keico_username");
	$now=date('Y-m-d H:i:s');
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}elseif(isset($_POST['tfind2'])){	
		$findid=$_POST["tfind2"];
		$load="onLoad='showFind2();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if($_GET["action"]=="selected2"){
		$empid=$_GET["empid"];
		setMyCookies("empidtra", $empid);
		$trainingid=getMyCookies("trainingidtra");
	}else if($_GET["action"]=="selected"){
		$trainingid=$_GET["norequest"];
		setMyCookies("trainingidtra", $trainingid);
		if(strtolower($username)=="everyone"){
			$empid=getMyCookies("keico_empid");
		}else{
			$empid=getMyCookies("empidtra");
		}
	}else if($_POST["view"]){
		$trainingid=str_replace("*", "", $_POST["trainingid"]);
		$empid=str_replace("*", "", $_POST["empid"]);
		
		if(!empty($trainingid)){
			$WHERE="`trainingid`='$trainingid'";
		}
		
		if(!empty($empid)){
			if(empty($WHERE)){
				$WHERE="`attendee`='$empid'";
			}else{
				$WHERE.=" and `attendee`='$empid'";
			}
		}
		
		if(!empty($WHERE)){$WHERE=" where ".$WHERE;}
		
		setMyCookies("trainingidtra", $trainingid);
		setMyCookies("empidtra", $empid);
		setMyCookies("querytra", $WHERE);
		
		echo "<script language='javascript'>window.location='".$uri."?menu=rpttraevalarpt.php';</script>";
	}else if($_POST["clear"]){
		clearMyCookies("trainingidtra");
		clearMyCookies("empidtra");
		clearMyCookies("querytra");
		
		header("location:".$uri."?menu=rpttraevala.php");
	}else{
		$trainingid =getMyCookies("trainingidtra");
		$empid=getMyCookies("keico_empid");
	}
	
	$query="select * from `tbtrarequesta` where `norequest` = '$trainingid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$topic=$r['topic'];
	
	$query="select * from `tbempinfa` where `empid` = '$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$topic = ($trainingid != "*")?$topic:"*";
	$name = ($empid != "*")?$name:"*";
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Report Conclusion</title>
<?php echo $grabber?>
<script language="javascript">
function tanya(){
  if (document.getElementById("trainingid").value != ""){
    return true;
  }else{
	alert ("Training ID Is Empty");
	return false;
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
		document.getElementById("srcEMP2").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
}
	
function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
}
function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Conclusion Report</p>
<form action="<?php echo $uri;?>?menu=rpttraevala.php" method="post" name="frmEval">
<div id="container">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="113" height="27"><strong>Appraiser :</strong></td>
        <td width="723">&nbsp;</td>
      </tr>
      <tr>
        <td width="123" height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Request Number</strong></td>
        <td width="723">
        <input name="trainingid" type="text" id="trainingid"  value="<?php echo $trainingid;?>" size="22" readonly />
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        </td>
      </tr>
      <tr>
        <td width="113" height="27" valign="top" style="padding-top:5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Topic</strong></td>
        <td width="723" style="padding-top:3px;">
        <textarea name="topic" readonly id="topic" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width: 300px; height: 65px;"><?php echo $topic;?></textarea>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Attendee</strong></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>ID</strong></td>
        <td>
        <input name="empid" type="text" id="empid" value="<?php echo $empid;?>" size="22" readonly />
        <?php if (strtolower($username)<>"everyone"){?>		
			<input type="button" name="searchemp" id="search2" value="search" onClick="showFind2()">
		<?php } ?>
        </td>
      </tr>
      <tr>
        <td height="27">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" value="<?php echo $name;?>" size="34" readonly />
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
        <input type="submit" name="view" id="view" class="button_add" value="View" onClick="return tanya();" />
        <input type="submit" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rpttraevala.php'" />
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
<?php printListTra2("frmEval");?>
<?php printListEmp("frmEval",1,2);?>
</form>

</body>
</html>