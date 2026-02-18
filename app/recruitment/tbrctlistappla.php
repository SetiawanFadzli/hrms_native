<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	//$valuemenu="tbrctlistappla.php";
	
	$valuemenu="tbrctlistappra.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Job Vacancy";
	
	
	
	
	if($arrmenuread[$fndmenu]!="c"){
	echo $arrmenu;
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbrctlistappla.php");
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
		
		echo "<script language='javascript'>window.location='tbrctinfappra.php'</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("recruitidcookies", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='tbrctinfappra.php'</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i=1;$i<=20;$i++){
				$id=$_POST["empid".$i];
				
				if($_POST["chk".$i] == "on"){
					$hasil=sql_query("delete from `tbrctpersinfa` where `empid`='$id'");
					if ($hasil){ 
						$yes++;						
						$hasil=sql_query("delete from `tbrctpersinfa` where `empid`='$id'");
						if (!$hasil){ 
							Log_User("Delete", $hal, $id);	
						}else{
							Log_User("Delete", "Job Vacancy", $id);	
						}
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp; &nbsp; -&nbsp; Delete $yes records success..<br />&nbsp; &nbsp; -&nbsp; Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	$tfind=(intval(getMyCookies("requestidrct")) == "")?$tfind:getMyCookies("requestidrct");
	//echo $tfind;

	function clearCOOKIES(){
		clearMyCookies("empidrct");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> Master Applicant</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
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

function clickIMG(linkdirect){
	window.location=linkdirect;
}

function checkall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = true;
	}
}

function uncheckall(){
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		document.getElementById("chk"+i).checked = false;
	}
}

function cekSelected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	for (i=1;i<=j;i++){
		if(document.getElementById("chk"+i).checked == true){
			h=1;
			break;
		}
	}
	
	if(h==0){
		alert ("No Records selected for delete..");
	}else{
		if(confirm("Are your sure for delete selected records..?!")){
			document.forms["frmRCT"].action='tbrctlistappla.php?action=delete'; 
			document.forms["frmRCT"].submit();
		}
	}
}
</script>
</head>

<body>
<p class="title_top_content">Appropriate Applicant For Job Vacancy</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="frmRCT" method="post" action="tbrctlistappla.php?page=1">
<table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?><a href="javascript:void();" onClick="clickIMG('tbrctlistappla.php?action=add');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Applicant" title="Add Applicant">&nbsp;&nbsp;ADD APPLICANT</a><?php } ?><br /><br />
<table width="900" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td height="25" align="center" style="font-size:9px" colspan="2"><strong>Setting</strong></td>
    <td width="100" height="25" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistappla.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Recruit ID</strong>
	<?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    <td width="130" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistappla.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="140" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistappla.php?order=position'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Position</strong>
	<?php 
		if($order=="position") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="166" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistappla.php?order=title'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Title</strong>
	<?php 
		if($order=="title") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    <td width="100" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistappla.php?order=requestid'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Request ID</strong>
	<?php 
		if($order=="requestid") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div></td>
    </tr>
  <?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	// Pendifinisian variable pencarian	
	$FROM="`tbrctpersinfa`";	
	$WHERE="(`tbrctpersinfa`.`empid` like '%$tfind%' or CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) 
			like '%$tfind%' or `tbrctpersinfa`.`positionid` like '%$tfind%' or `tbrctpersinfa`.`requestid` 
			like '%$tfind%' or `tbrctpersinfa`.`titleid` like '%$tfind%') and (`flags`='' or `flags`='0')";
			
	if($order=="id") $ORDER="`empid`";
	if($order=="name") $ORDER="`fullname`";
	if($order=="position") $ORDER="`positionid`";
	if($order=="title") $ORDER="`titleid`";
	if($order=="request") $ORDER="`requestid`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}	
	// akhir pendifinisian
	
  	$query="select *, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) As `fullname` from ". $FROM . 
		   " where " . $WHERE . $ORDER;
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$inccolor+=1; 

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
			
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
			
			$requestid=$r['requestid'];
			
			$positions=@explode(",", $r['positionid']);
			
			$positionid=$positions[1];
			
			if(strtolower($positionid) == "director" || strtolower($positionid) == "head division" || strtolower($positionid) == "head department"){
				$titleid="===All Branch===";
			}else{
				$titleid=$r['titleid'];	
			}
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td width="65" height="30" align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
  <td width="65" height="30" align="center" style="padding:0"><?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbrctlistappla.php?action=edit&id=<?php echo $r['empid'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Applicant" title="Edit Applicant"></a><?php }?></td>
    <td height="30" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly value="<?php echo $r['empid'];?>" style="background:#FFF; font-size:9px; width:100%"></td>
    <td style="padding:0"><input name="name" type="text" id="name" readonly value="<?php echo $name;?>" style="background:#FFF; font-size:9px; width:100%"></td>
    <td style="padding:0"><input name="positionid" type="text" id="positionid" readonly value="<?php echo $positionid;?>" style="background:#FFF;font-size:9px; width:100%"></td>
    <td style="padding:0"><input name="titleid" type="text" id="titleid" readonly value="<?php echo $titleid;?>" style="background:#FFF; width:100%; font-size:9px;<?php if($titleid == "===All Branch===") echo "text-align:center"?>"></td>
    <td style="padding:0"><input name="reqid" type="text" id="reqid" readonly value="<?php echo $requestid;?>" style="background:#FFF; width:100%;font-size:9px;"></td>
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
<br />
<?php if ($arrmenudel[$fndmenu]=="c"){?><a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="20" align="left" alt="Delete Applicant" title="Delete Applicant">&nbsp;&nbsp;DELETE APPLICANT</a><?php }?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
</div>
<?php	
	$Rcount=sql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>