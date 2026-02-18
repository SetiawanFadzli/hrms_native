<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	getSystem();
	
	$valuemenu="tbtralistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Request";
	$username=getMyCookies("keico_username");
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	if($_GET["action"]=="add"){	
		clearMyCookies("form");
		setMyCookies("form", "request");
		
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtrarequesta.php'</script>";
	}elseif ($_GET["action"]=="edit"){
		clearMyCookies("form");
		setMyCookies("form", "request");
		$norequest=$_GET["id"];
		echo "<script language='javascript'>window.location='{$uri}?menu=tbtrarequesta.php&action=edit&norequest=$norequest'</script>";
	}
	if($_GET["action"]=="delete"){
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){			
			$hasil=@mysql_query("delete from `hr_tra`.`tbtrarequesta` where `norequest`='".$_GET["norequest"]."'");
  
  			if ($hasil){ 
				Log_User("Delete", $hal, $_GET["norequest"]);
				$msg="Delete process success";
			}else{
				$msg="Delete process fail";
			}
		}else{
			$msg="You don't have access to delete data..";
		}
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Request Training List</title>
<?php echo $grabber; ?>
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>
<script language="javascript">
function changeBG(varID, eventMouse){
	if (eventMouse == 1){
		window.document.getElementById(varID).style.background="#F5F5F5";
	}else{
		window.document.getElementById(varID).style.background="#FFFFFF";	
	}
}

function deleteID(IDInterview){
	if (confirm('Are you sure you want delete this schedule ?!')){
		window.location="<?php echo $uri; ?>?menu=tbtralistrequesta.php&action=delete&norequest=" + IDInterview;
	}
}

function clickIMG(linkdirect){
	window.location=linkdirect;
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Request Training List</span></p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="frmTRA" method="post" action="<?php echo $uri; ?>?menu=tbtralistrequesta.php">
<table width="876" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<a href="javascript:void();" onClick="clickIMG('<?php echo $uri; ?>?menu=tbtralistrequesta.php&action=add');">
<img src="image/add.gif" width="18" height="18" align="left" alt="Add Questionnaire" title="Add Questionnaire">&nbsp;&nbsp;ADD REQUEST</a><br />
<br />
<table width="908" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td width="119" height="25" align="center"><strong>Request By</strong></td>
    <td width="148" align="center"><strong>Date</strong></td>
    <td width="179" align="center"><strong>Topic</strong></td>
    <td width="185" align="center"><strong>Location</strong></td>
    <td width="112" align="center"><strong>Count Attendee</strong></td>
    <td width="113" align="center"><strong>Setting</strong></td>
  </tr>
  <?php
  	$Rlimit=$_REQUEST["limits"];
	if(empty($Rlimit)) $Rlimit=15;
	
	$page=@$_GET['page'];
	if (empty($page)){
	  $position=1;
	  $page=1;
	}else{
	  $position=($page * $Rlimit)-$Rlimit+1;
	}
	
  	$n=0;
	
	// Pendifinisian variable pencarian
	$find=$_POST["tfind"];
	/* edit : 20 Maret 2013
	$WHERE="`norequest` like '%$find%' or `empid` like '%$find%' or `name` like '%$find%' or ";
	$WHERE.="`companyid` like '%$find%' or `divisionid` like '%$find%' or `deptid` like '%$find%' ";
	$WHERE.="or `titleid` like '%$find%' or `positionid` like '%$find%' or `datefr` like '%$find%' or ";
	$WHERE.="`datetl` like '%$find%' or `topic` like '%$find%' or `typetra` like '%find%' or ";
	$WHERE.="`location` like '%$find%' or `attendee` like '%$find%' or `names` like '%$find%'";
	$WHERE.=" and (`approved`='0' or `approved`='')";
	// akhir pendifinisian
	echo $WHERE;
	
  	$query="select * from `hr_tra`.`tbtrarequesta` where ".$WHERE." order by `norequest` DESC";
	echo "-------".$query;exit;
	edit : 20 Maret 2013 */
	
	$compn = explode(',',$companyids);
	$WHERE.="`companyid` = '$compn[1]'";
	$WHERE.=" and (`approved`='0' or `approved`='')";
	
	$query="select * from `hr_tra`.`tbtrarequesta` where ".$WHERE." order by `norequest` DESC";
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$inccolor+=1; $modcolor=$inccolor%2;

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{	
			$n++;
			
			if ($r['approved']=='0' || $r['approved']==''){
				$approved="PENDING";
			}else{
				$approved="APPROVED";
			}
			
			if(empty($r['norequest'])){
				$ttl=0;
			}else{
				$lists=@explode(",", $r['attendee']);
				$ttl=count($lists);
			}
			
			$query="select * from `hr_emp`.`tbempinfa` where `empid`='".$r['empid']."' LIMIT 1";
			$exe=@mysql_query($query);
			$row=@mysql_fetch_array($exe);
			
			$name=$row['firstname'];
			$name.=(!empty($row['midname']))?" ".$row['midname']:"";
			$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
    <td height="30"><input name="idquest" type="text" id="idquest" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF; font-size:10px; border:none; width:100%; border:0;"></td>
    <td><input name="deptid" type="text" id="deptid" readonly="readonly" value="<?php echo $r['datefr']."&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;".$r['datetl'];?>" style="background:#FFF; font-size:10px; border:none; width:100%;"></td>
    <td><input name="titleid" type="text" id="titleid" readonly="readonly" value="<?php echo $r['topic'];?>" style="background:#FFF; font-size:10px; border:none; width:100%;"></td>
    <td><input name="assessment" type="text" id="assessment" readonly="readonly" value="<?php echo $r['location'];?>" style="background:#FFF; font-size:10px; border:none; width:100%;"></td>
    <td><input name="validdate" type="text" id="validdate" readonly="readonly" value="<?php echo $ttl;?>" style="background:#FFF; text-align:center; font-size:10px; border:none; width:100%;"></td>
    
    
    <td width="113" align="center"><div style="float:left;width:25px;text-align:center;"><a href="javascript:void();" class="linkquest" onClick="clickIMG('report/rpttrarequestarpt.php?norequest=<?php echo $r['norequest'];?>')";><img src="image/print.gif" width="18" height="18" align="center" alt="Print Questionnaire" title="   Print   "></a></div><div style="float:left;width:25px;text-align:center;"><a href="javascript:void();" class="linkquest" onClick="clickIMG('<?php echo $uri; ?>?menu=tbtralistrequesta.php&action=edit&norequest=<?php echo $r['norequest'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Questionnaire" title="   Edit   "></a></div><div style="float:left;width:25px;text-align:center;"><a href="javascript:void();" class="linkquest" onClick="deleteID('<?php echo $r['norequest'];?>');"><img src="image/delete.gif" width="18" height="18" align="center" alt="Delete Questionnaire" title="   Remove   "></a></div></td>
  </tr>
  <?php
		}
	}
  ?>
</table>
<p>
<?php
	$Rcount=@mysql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?>
</p>
</div>
</form>
</body>
</html>