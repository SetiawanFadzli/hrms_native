<?php
	include "function_file/function_getsys.php";
	require_once "function_file/function_paging.php";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	getSystem();		
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$now=date('Y-m-d');
	$QUERY="";
	if ($_POST["view"]){	
		$opt1=$_POST["opttypea"];	
		$opt2=$_POST["optsta"];	
		$id_job=$_POST['id_job'];
		setMyCookies("opt1", $opt1);
		setMyCookies("opt2", $opt2);
		setMyCookies("id_job", $id_job);
		
		header("location:recruitment_graphic.php?menu=graphrctstaapplica.php&opt1=$opt1&opt2=$opt2&id_job=$id_job");
		exit;	
	}
	
	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Statistic Applicant</title>
<?php echo $grabber; ?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcREQ").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showDefault2(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcREQ").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="hidden";		
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind2(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcREQ").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcREQ").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id='content' <?php echo $load;?>>
<p class="title_top_content">Statistic Applicant</p>
<form name="frmRCT" method="post" action="<?php echo $uri;?>?menu=rptrctstaaplica.php">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="849" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="3" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="3"></td>
      </tr>
      <tr>
        <td width="208" height="27"><strong>Please Select Job Vacancy below:</strong></td>
        <td width="285"><strong>Please Select Type of Applicant Status below:</strong></td>
        <td width="336"><strong>Please Select Type of Statistic Information below:</strong></td>
      </tr>
      <tr>
        <td height="27" valign="middle"><select name="id_job" id="id_job">
        <?php
			$query="select * from `tbrctjobsvacancya` where (`end_date`>='$now') AND `company_rq`='$companyids'";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				list($kode,$nama)=explode(",",$r['division']);
				$comp=$nama;
				$requestid=$r['requestid'];
				$vacancy_name=$r['request_name'];
			    echo "<option value='$requestid'>$vacancy_name</option>";  
			}
		?>
        </select></td>
        <td><span style="padding:0">
          <input name="opttypea" type="radio" id="opttypea" value="1" checked>
        </span>All</td>
        <td><span style="padding:0">
          <input name="optsta" type="radio" id="opttypea2" value="1" checked>
        </span>Position&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="padding:0">
        <input name="optsta" type="radio" id="opttypea6" value="5">
        </span>Age</td>
      </tr>
      <tr>
        <td height="27" valign="middle">&nbsp;</td>
        <td><span style="padding:0">
          <input name="opttypea" type="radio" id="opttyper" value="2">
        </span>Reject</td>
        <td><span style="padding:0">
          <input name="optsta" type="radio" id="opttypea3" value="2">
        </span>Experience</td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td><span style="padding:0">
          <input name="opttypea" type="radio" id="opttypep" value="3">
        </span>Pending</td>
        <td><span style="padding:0">
          <input name="optsta" type="radio" id="opttypea4" value="3">
        </span>Education</td>
      </tr>
      <tr>
        <td height="27">&nbsp;</td>
        <td>&nbsp;</td>
        <td><span style="padding:0">
          <input name="optsta" type="radio" id="opttypea5" value="4">
        </span>Gender</td>
      </tr>
      <tr>
        <td height="5" colspan="3"></td>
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
        <input type="submit" name="view" id="view" class="button_add" value="Submit" onClick="showWait();" /></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printList("frmRCT");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>