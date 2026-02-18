<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbrctlistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="All Log Employee";
	
	if($arrmenuread[$fndmenu]!="c"){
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
		
		header("location:recruitment.php?menu=tbrctlistloga.php");
	}
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setcookie("pagecookies", $page, time()+60*60*24*100, "/");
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
		
	if($_GET["action"]=="edit"){
		setMyCookies("empidrct", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='recruitment.php?menu=tbrctlogcontainera.php'</script>";
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
		$page=(intval($page) == 0)?1:$page;
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Recruitment -> All Log Applicant</title>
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

function clickIMG(linkdirect){
	window.location=linkdirect;
}
</script>
</head>

<body>
<p class="title_top_content">All Log Applicant</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="frmEMP" method="post" action="recruitment.php?menu=tbrctlistloga.php&page=1">
<table width="900" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<br /><br />
<table width="900" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td width="50" height="25" align="center" style="font-size:9px"><strong>Setting</strong></td>
    <td width="100" height="25" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistloga.php?order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Recruit ID</strong>
      <?php 
		if($order=="id") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
    </div></td>
    <td width="170" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistloga.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
      <?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
    </div></td>
    <td width="150" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistloga.php?order=position'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Position</strong>
      <?php 
		if($order=="position") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
    </div></td>
    <td width="180" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistloga.php?order=title'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Title</strong>
      <?php 
		if($order=="title") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
    </div></td>
    <td width="100" align="center" style="font-size:9px"><div onClick="window.location='tbrctlistloga.php?order=requestid'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Request ID</strong>
      <?php 
		if($order=="requestid") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?>
    </div></td>
  </tr>
  <?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	// Pendifinisian variable pencarian	
	$FROM="`tbrctpersinfa`";	
	$WHERE="(`tbrctpersinfa`.`empid` like '%$tfind%' or CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) like '%$tfind%' ";
	$WHERE.=" or `tbrctpersinfa`.`positionid` like '%$tfind%' or `tbrctpersinfa`.`requestid` like '%$tfind%' or ";
	$WHERE.="`tbrctpersinfa`.`titleid` like '%$tfind%') and (`flags`='' or `flags`='0')";
	if($order=="id") $ORDER="`empid`";
	if($order=="name") $ORDER="`fullname`";
	if($order=="position") $ORDER="`positionid`";
	if($order=="title") $ORDER="`titleid`";
	if($order=="request") $ORDER="`requestid`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}	
	// akhir pendifinisian
	
  	$query="select *, CONCAT(`firstname`, ' ', `midname`, ' ', `lastname`) As `fullname` from ".$FROM." where ".$WHERE.$ORDER;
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
    <td width="50" height="30" align="center" style="padding:0"><?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbrctlistloga.php?action=edit&id=<?php echo $r['empid'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Applicant" title="Edit Applicant"></a><?php }?></td>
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
</table>
<input name="num" id="num" type="hidden" value="<?php echo $n;?>">
<br />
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