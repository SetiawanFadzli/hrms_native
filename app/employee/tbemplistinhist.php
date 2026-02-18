<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
	getSystem();
	
	$valuemenu="tbemplistinhist.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="My Inbox History";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	/*if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/
	
	/*if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbempinfa.php");
		exit;
	}*/
	
	$arrcriteria[0]="all";
	$arrcriteria[1]="Out Permit";
	$arrcriteria[2]="Late Permit";
	$arrcriteria[3]="Leave Permit";
	$arrcriteria[4]="Overtime";
	
	
	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("pagetitle", $valuemenu);
		
		header("location:". $_SERVER["PHP_SELF"] ."?menu=tbemplistinhist.php");
		exit;
	}
	
	if(intval($_GET["page"])>0){
		$page=$_GET["page"];
		setMyCookies("pagecookies", $page);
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
		setMyCookies("empidcookies", $_GET["id"]);
		if ($criteria=="attendance"){
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempinfa.php'</script>";
		}else{
			echo "<script language='javascript'>window.location='". $_SERVER["PHP_SELF"] ."?menu=tbempsalarya.php'</script>";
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
		$page=(intval($page) == 0)?1:$page;
	}
	
	if($_POST) $reset=0; else $reset=1;	
	
	$criteria=$_POST['criteria'];
	$opt=$_POST['opt'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Employee -> Employee Personal List</title>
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
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">My Inbox History List</div>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbemplistinhist.php&action=change">
<div class="quest">
	<strong>Request For </strong> &nbsp;&nbsp; : &nbsp;<span style="padding:0">
	<select name="criteria" id="criteria" onChange="myFRM.submit();">
		<option value="" <?php if($criteria==""){ echo "selected='selected'";}?>>All</option>
		<option value="Late Permit" <?php if($criteria=="Late Permit"){ echo "selected='selected'";}?>>Late Permit</option>
		<option value="Out Permit" <?php if($criteria=="Out Permit"){ echo "selected='selected'";}?>>Early Out Permit</option>
		<option value="Leave Permit" <?php if($criteria=="Leave Permit"){ echo "selected='selected'";}?>>Leave Permit</option>
		<option value="Overtime" <?php if($criteria=="Overtime"){ echo "selected='selected'";}?>>Overtime</option>
    </select>
    <br /><br />
	<strong>Status </strong>  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;: &nbsp;<span style="padding:0">
	<input type="radio" name="opt" value="0" checked> All &nbsp; &nbsp;
    <input type="radio" name="opt" value="1" <?php echo ($opt == 1)? "checked": "";?>> Pending &nbsp; &nbsp;	
    <input type="radio" name="opt" value="2" <?php echo ($opt == 2)? "checked": "";?>> Accept &nbsp; &nbsp;
    <input type="radio" name="opt" value="3" <?php echo ($opt == 3)? "checked": "";?>> Reject
</span></div>
<?php
  	$comp= explode(",",$companyids);
	$i=1;
	
	if (!empty($companyids)){
		$company="`tbempinfa`.`companyid` = '$companyids'";
	}else{
		$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
	}
	
	
	
	$ur=getMyCookies("keico_empid");
	
	$query="SELECT a.`empid`, CONCAT(a.`firstname`, ' ', a.`midname`, ' ', a.`lastname`) AS `fullname`, 'LATE PERMIT' AS 
			`reqfrom`, b.`datet`, (CASE WHEN b.`approved`='' THEN 'Pending' Else 'Approved' END) AS `status`, (CASE WHEN 
			b.`acc`='everyone' THEN '' END) AS `acc`, '$keico_username' AS `username` FROM `tbalatepermita` b INNER JOIN 
			`tbempinfa` a ON b.`empid`=a.`empid` UNION ";
			
	$query.="SELECT a.`empid`, CONCAT(a.`firstname`, ' ', a.`midname`, ' ', a.`lastname`) AS `fullname`, 'OUT PERMIT' AS 
			`reqfrom`, b.`datet`, (CASE WHEN b.`approved`='' THEN 'Pending' Else 'Approved' END) AS `status`, (CASE WHEN 
			b.`acc`='everyone' THEN '' END) AS `acc`, '$keico_username' AS `username` FROM `tbaoutpermita` b INNER JOIN 
			`tbempinfa` a ON a.`empid`=b.`empid` UNION ";
			
	$query.="SELECT a.`empid`, CONCAT(a.`firstname`, ' ', a.`midname`, ' ', a.`lastname`) AS `fullname`, 'OUT PERMIT' AS 
			`reqfrom`, b.`datet`, (CASE WHEN b.`approved`='' THEN 'Pending' Else 'Approved' END) AS `status`, (CASE WHEN 
			b.`acc`='everyone' THEN '' END) AS `acc`, '$keico_username' AS `username` FROM `tbaleavea` b INNER JOIN 
			`tbempinfa` a ON a.`empid`=b.`empid` UNION ";
			
	$query.="SELECT a.`empid`, CONCAT(a.`firstname`, ' ', a.`midname`, ' ', a.`lastname`) AS `fullname`, 'OUT PERMIT' AS 
			`reqfrom`, b.`startdate`, (CASE WHEN b.`approved`='' THEN 'Pending' Else 'Approved' END) AS `status`, (CASE WHEN 
			b.`acc`='everyone' THEN '' END) AS `acc`, '$keico_username' AS `username` FROM `tbaovertimea` b INNER JOIN 
			`tbempinfa` a ON a.`empid`=b.`empid`";
	
	$query2="SELECT [tbalatepermita].[empid],([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname] + ' ' + [tbempinfa].[lastname]) 
			AS [fullname], 'LATE PERMIT' AS [reqfrom], [tbalatepermita].[datet] AS [date], (CASE WHEN [tbalatepermita].[approved]='' 
			THEN 'Pending' Else 'Approved' END) AS [status], (CASE WHEN [tbalatepermita].[acc]='everyone' THEN '' END) AS [acc], 
			'$keico_username' AS [username] FROM [dbo].[tbalatepermita] INNER JOIN [dbo].[tbempinfa] ON [tbalatepermita].[empid]=
			[tbempinfa].[empid] UNION ";
			
	$query2.="SELECT [tbaoutpermita].[empid], ([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname] + ' ' + [tbempinfa].[lastname]) 
			AS [fullname], 'OUT PERMIT' AS [reqfrom], [tbaoutpermita].[datet] AS [date], (CASE WHEN [tbaoutpermita].[approved]='' 
			THEN 'Pending' Else 'Approved' END) AS [status], (CASE WHEN [tbaoutpermita].[acc]='everyone' THEN '' END) AS [acc], 
			'$keico_username' AS [username] FROM [dbo].[tbaoutpermita] INNER JOIN [dbo].[tbempinfa] ON [tbaoutpermita].[empid]=
			[tbempinfa].[empid] UNION ";
			
	$query2.="SELECT [tbaleavea].[empid], ([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname] + ' ' + [tbempinfa].[lastname]) 
			AS [fullname], 'LEAVE PERMIT' AS [reqfrom], [tbaleavea].[datet] AS [date], (CASE WHEN [tbaleavea].[approved]='' THEN 
			'Pending' Else 'Approved' END) AS [status], (CASE WHEN [tbaleavea].[acc]='everyone' THEN '' END) AS [acc], 
			'$keico_username' AS [username] FROM [dbo].[tbaleavea] INNER JOIN [dbo].[tbempinfa] ON [tbaleavea].[empid]=
			[tbempinfa].[empid] UNION ";
			
	$query2.="SELECT [tbaovertimea].[empid], ([tbempinfa].[firstname] + ' ' + [tbempinfa].[midname] + ' ' + [tbempinfa].[lastname]) 
			AS [fullname], 'OVERTIME' AS [reqfrom], [tbaovertimea].[startdate] AS [date], (CASE WHEN [tbaovertimea].[approved]='' 
			THEN 'Pending' Else 'Approved' END) AS [status], (CASE WHEN [tbaovertimea].[acc]='everyone' THEN '' END) AS [acc], 
			'$keico_username' AS [username] FROM [dbo].[tbaovertimea] INNER JOIN [dbo].[tbempinfa] ON [tbaovertimea].[empid]=
			[tbempinfa].[empid]";
	
	$WHERE=" WHERE `username`='$keico_username' AND ((`empid` like '%$tfind%') OR (`fullname` like '%$tfind%'))";
	
	
	if($criteria != "") $WHERE.=" AND `reqfrom`='$criteria'";
	
	$WHERE2=" WHERE [username]='$keico_username' AND (([empid] like '%$tfind%') OR ([fullname] like '%$tfind%'))";
	if($criteria != "") $WHERE2.=" AND [reqfrom]='$criteria'";
	if($opt > 0){
		$arr=array(1 => "Pending", "Approved", "Reject");
		$WHERE.=" AND `status`='".$arr[$opt]."'";
		$WHERE2.=" AND [status]='".$arr[$opt]."'";
	}
	
	if($reset == 1){
		$sql="DELETE FROM `tbemphistinbox` WHERE `username`='$keico_username'";
		sql_query($sql);
		
		$query="INSERT INTO `tbemphistinbox` (`empid`, `fullname`, `reqfrom`, `date`, `status`, `acc`, `username`) {$query}";
		$query2="INSERT INTO [tbemphistinbox] ([empid], [fullname], [reqfrom], [date], [status], [acc], [username]) {$query2}";
		
		sql_query($query, $query2);
	}
	
	$order="`date` DESC, `empid` ASC";
	$order2="[date] DESC, [empid] ASC";
	
	$query="SELECT `empid`, `fullname`, `reqfrom`, `date`, `status`, `acc` FROM `tbemphistinbox`" . $WHERE;
	
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("empid");
	$listview->actionlist(false, true, false);
	$listview->sortlist($order, $order2);
	$listview->modelist(1);
	
	$listview->captionlist("Employee id, Full Name, Request, Date, Status, Approve By");
	$listview->print_list();
?>
</form>
</body>
</html>