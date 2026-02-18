<?php
	include "function_file/function_getsys.php";
	require_once "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if($_GET['action']=="change"){
		$empid=str_replace("*","",$_POST["empid"]);
		$companyid=str_replace("*","",$_POST["companyid"]);
		$divisionid = str_replace("*","",$_POST["divisionid"]);
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		

		setMyCookies("empidrec", $empid);
		setMyCookies("companyidrec", $companyid);
		setMyCookies("divisionidrec", $divisionid);
		setMyCookies("deptidrec", $deptid);
		setMyCookies("titleidrec", $titleid);
	}

	$QUERY="";
	if ($_POST["view"]){
		createCOOKIE();
		header("location:".$uri."?menu=rptrctrequestarpt.php");
		exit;
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
		$page=1;
		
	}else if(strtolower($_GET["action"]) == "findemp2"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind2();'";
		$page=1;		
	}else if(strtolower($_GET["action"]) == "selected"){
		
		//echo $divisionid;exit;
		$requestid=$_GET["requestid"];	
		$empid=$_GET["empid"];	
		if(empty($empid)) $empid=$_POST["empid"];
		if(empty($requestid)) $requestid=$_POST["requestid"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		setMyCookies("requestid",$requestid);
		//echo "empid=".$empid."<br>div=".$divisionid."<br>dept=".$deptid;
	}else if(strtolower($_GET["action"]) == "selected2"){
		
		//echo $divisionid;exit;
		$requestid=getMyCookies("requestid");
		$empid=$_GET["empid"];	
		if(empty($empid)) $empid=$_POST["empid"];
		if(empty($requestid)) $requestid=$_POST["requestid"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
		//echo "empid=".$empid."<br>div=".$divisionid."<br>dept=".$deptid;
	}
	
	if (empty($empid) || $empid == "*"){ $empid="*"; $name="*";}
	if (empty($requestid) || $requestid == "*")  $requestid="*"; 
			
	function createCOOKIE(){
		global $empid;
		global $requestid;
		global $companyid;
		global $divisionid;
		global $deptid;	
		global $titleid;
		global $QUERY;	
			
		$empid=str_replace("*", "", $_POST["empid"]);
		$requestid=str_replace("*", "", $_POST["requestid"]);
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$titleid=$_POST["titleid"];
//echo "1".$empid."<br>2".$requestid."<br>3".$companyid."<br>4".$divisionid."<br>5".$deptid."<br>6".$titleid."<br>7".$QUERY;exit;
		if(!empty($empid)){
			$QUERY="`empid` = '$empid'";	
		}
		
		if(!empty($requestid)){
			if (!empty($QUERY)){
				$QUERY.=" and `requestid` = '$requestid'";
			}else{
				$QUERY="`requestid` = '$requestid'";	
			}
		}
		
		if(!empty($companyid)){
			if (!empty($QUERY)){
				$QUERY.=" and `companyid` = '$companyid'";
			}else{
				$QUERY="`companyid` = '$companyid'";	
			}
		}
		
		if(!empty($divisionid)){ 
			if (!empty($QUERY)){
				$QUERY.=" and `divisionid` = '$divisionid'";
			}else{
				$QUERY="`divisionid` = '$divisionid'";	
			}
		}
		
		if(!empty($deptid)){
			if (!empty($QUERY)){
				$QUERY.=" and `deptid` = '$deptid'";
			}else{
				$QUERY="`deptid` = '$deptid'";	
			}
		}
		
		if(!empty($titleid)){
			if (!empty($QUERY)){
				$QUERY.=" and `titleid` = '$titleid'";
			}else{
				$QUERY="`titleid` = '$titleid'";	
			}
		}
		//echo $QUERY;
		if (!empty($QUERY)) $QUERY = " WHERE ".$QUERY;
		
		setMyCookies("empidrct", $empid);
		setMyCookies("requestidrct", $requestid);
		setMyCookies("companyidrct", $companyid);
		setMyCookies("divisionidrct", $divisionid);
		setMyCookies("deptidrct", $deptid);
		setMyCookies("titleidrct", $titleid);
		setMyCookies("queryrct", $QUERY);		
		//echo "1".$empid."<br>2".$requestid."<br>3".$companyid."<br>4".$divisionid."<br>5".$deptid."<br>6".$titleid."<br>7".$QUERY;exit;
	}
	
	function destroyCOOKIE(){
		clearMyCookies("empidrct");
		clearMyCookies("requestidrct");
		clearMyCookies("companyidrct");
		clearMyCookies("divisionidrct");
		clearMyCookies("deptidrct");
		clearMyCookies("titleidrct");
		clearMyCookies("queryrct");
	}
	
	if(strtolower($keico_username)=='everyone')$empid=getMyCookies("keico_empid");
	
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			$companyid=$r['companyid'];
			$divisionid=$r['divisionid'];
			$deptid=$r['deptid'];
			$titleid=$r['titleid'];
		}
			//echo "div".$divisionid;
	}
	
	//echo $companyid." div ".$divisionid;
	//echo $companyids;exit;
	if (!empty($companyids)){$companyid=$companyids;}
	//echo "tes1".$divisionid;
		
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Request Recruitment Report</title>
<?php echo $grabber; ?>
<script language="javascript">
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="none";
	}
	
	function showDefault2(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		document.getElementById("srcEMP2").style.display="none";		
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind2(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("srcEMP2").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
	}
</script>
</head>

<body id='content' <?php echo $load;?>>
<p class="title_top_content">Request Recruitment Report</p>
<form name="frmRCT" method="post" action="<?php echo $uri;?>?menu=rptrctrequesta.php&action=change">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Request ID</strong></td>
        <td width="713">
        <input type="text" name="requestid" id="requestid" value="<?php echo $requestid;?>" style="background:#FFF"/>
        <input type="button" name="searchreq" id="search" value="search" onClick="showFind();"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Employee ID</strong></td>
        <td>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Name</strong></td>
        <td><input name="name" type="text" id="name" size="35" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF"></td>
      </tr>
      <tr>
        <td width="243" height="27" valign="middle"><strong>Company</strong></td>
        <td width="593">
       <select name="companyid" id="companyid" onChange="frmRCT.submit();">
        <?php 
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
			$sqlquery="SELECT * FROM `tbtcompanya` where `companyid`='$comp[$i]'";
			}else{
			$sqlquery="SELECT * FROM `tbtcompanya";

			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> ".$data['companyname']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>";
				}
			}
		?>
        </select>
        
        </td>
      </tr> 
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmRCT.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
					echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmRCT.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
					
				}
			} 
		?>
        </select>
        </td>
      </tr>
      <!--<tr>
        <td height="27"><strong>Title</strong></td>
        <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `companyid`='$companyid' and `division`='$divisionid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titleName=$data['titlename'];
				$ada=array_search($titleName,$ArrTitle);
				if($ada){
					$titles=$data['titleid'].','.$data['titlename'];
					$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
					echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
				}
			} 
		?>
            </select>
          </td>
      </tr>-->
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="frmRCT.action='<?php echo $uri;?>?menu=rptrctrequesta.php';frmRCT.submit();">
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListReqPlan("frmRCT");?>
<?php printListEMP("frmRCT",1);?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>