<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbtlistpointhire.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Bank";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:tbtlistpointhire.php");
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
		echo "<script language='javascript'>window.location='tbtpointhire.php';</script>";
	}else if($_GET["action"]=="edit"){
		$NOMER=$_GET["id"];
		
		echo "<script language='javascript'>window.location='tbtpointhire.php?nomer=$NOMER';</script>";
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
				$id=$_POST["noletter".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=@mysql_query("delete from `hr_atts`.`tbtpointhire` where `noletter`='$id'");
					if ($hasil){ 
						$yes++;						
						Log_User("Delete", $hal, $id);	
					}else{
						$no++;
					}
				}
			}
			
			$page=1;
			$msg="&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $yes records success..<br />&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Delete $no records fail..";
		}else{
			$msg="You don't have access to delete data..";	
		}		
	}else if($_POST["go"]){
		$tfind=$_POST["tfind"];
		$order="";
		$sort="";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		getMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	function clearCOOKIES(){
		clearMyCookies("bankidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Table -> Point Of Hire</title>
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
			document.forms["frmATTS"].action='tbtlistpointhire.php?action=delete'; 
			document.forms["frmATTS"].submit();
		}
	}
}
</script>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;">Point Of Hire</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="frmATTS" method="post" action="tbtlistpointhire.php?page=1">
<table width="75%" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td align="right" style="padding:0"><strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input name="tfind" type="text" value="<?php echo $tfind;?>"><input name="go" type="submit" value="  GO  "></td>
    </tr>
</table>
<div class="quest">
<?php if ($arrmenuwrt[$fndmenu]=="c"){?><a href="javascript:void();" onClick="clickIMG('tbtlistpointhire.php?action=add');"><img src="image/add.gif" width="18" height="18" align="left" alt="Add Point Of Hire" title="Add Point Of Hire">&nbsp;&nbsp;ADD POINT OF HIRE</a><?php } ?><br /><br />
<table width="75%" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F9F9F9">
    <td height="25" align="center" style="font-size:9px" colspan="2"><strong>Setting</strong></td>
    <td height="25" align="center" style="font-size:9px"><div onClick="window.location='tbtlistpointhire.php?order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Point Of Hire</strong>
	<?php 
		if($order=="name") {
			$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
			if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
			$show.="' height='7' width='10' /></span>";
			echo $show;
		}
	?></div>
	</td>
    </tr>
  <?php
  	$Rlimit=15;
	
	$position=($page * $Rlimit)-$Rlimit+1;
	
  	$n=0;
	
	// Pendifinisian variable pencarian	
	$FROM="`hr_atts`.`tbtpointhire`";	
	$WHERE="`tbtpointhire`.`name` like '%$tfind%' ";
	if($order=="name") $ORDER="`tbtpointhire`.`name`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `name` ASC";
	}
	// akhir pendifinisian
	
  	$query="select * from ".$FROM." where ".$WHERE.$ORDER;
	$mysql=@mysql_query($query);
	while($r=@mysql_fetch_array($mysql)){
		$inccolor+=1; 

	  	if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  	{			
			$n++;
  ?>
  <tr onMouseOver="changeBG('bg<?php echo $n;?>', '1')" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>">
  <td width="75" height="30" align="center" style="padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>"></td>
  <td width="75" height="30" align="center" style="padding:0"><?php if ($arrmenuupd[$fndmenu]=="c"){?><a href="javascript:void();" class="linkquest" onClick="clickIMG('tbtlistpointhire.php?action=edit&id=<?php echo $r['noletter'];?>');"><img src="image/edit.gif" width="18" height="18" align="center" alt="Edit Point Of Hire" title="Edit Point Of Hire"></a><?php } ?></td>
    <td height="30" style="padding:0"><input name="name<?php echo $n;?>" type="text" id="name<?php echo $n;?>" readonly="readonly" value="<?php echo $r['name'];?>" style="background:#FFF; font-size:9px; width:100%; text-align:center;"></td>
   <input name="noletter<?php echo $n;?>" type="hidden" id="noletter<?php echo $n;?>"value="<?php echo $r['noletter'];?>" style="background:#FFF; font-size:9px; width:100%">
    </tr>
  <?php
		}
	}
  ?>
</table><input name="num" id="num" type="hidden" value="<?php echo $n;?>">
<br />
<?php if ($arrmenudel[$fndmenu]=="c"){?><a href="javascript:void();" onClick="cekSelected();"><img src="image/delete.gif" width="20" height="20" align="left" alt="Delete Point Of Hire" title="Delete Point Of Hire">&nbsp;&nbsp;DELETE POINT OF HIRE</a><?php }?>;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="checkall();">Check All</a>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="javascript:void();" onClick="uncheckall();">UnCheck All</a>
</div>
<?php	
	$Rcount=@mysql_num_rows($mysql);
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?><br />
</form>
</body>
</html>