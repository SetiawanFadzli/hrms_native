<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();
	
	CREATETABLE();
	
	//$valuemenu="tbtlistskilla.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Skill";
	
	/*if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}*/

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookieS("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		setMyCookies("pagetitle", $valuemenu);
		
		//header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistskilla.php");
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
	
	if($_POST["import"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
	
		$yes=0;
		$no=0;
		
		$path=$_FILES['files']['tmp_name'];
		$type=$_FILES['files']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		$FILES=explode(".", $path);
		$EXTENSION=strtolower($FILES[count($FILES)]);
		
		// echo "70 =>".$path."<br/>";
		// echo "71 =>".$type."<br/>";
		// exit;
	
		if (!empty($path) && $type=="application/vnd.ms-excel"){
			$arr=array();
			$n=0;
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				$kodenegara=$value[0];
				// $namanegara=formatDate($value[2]);
				$namanegara=str_replace("'",".",$value[1]);
				$now=date("Y-m-d");
				$keico_username=getMyCookies('keico_username');
				
				$query="DELETE FROM `tbtnegara` WHERE `kodenegara` = '$kodenegara' AND `namanegara`='$namanegara'"; 
				sql_query($query);
				
				sql_query("INSERT INTO `tbtnegara` (`kodenegara`, `namanegara`) VALUES ('$kodenegara', '$namanegara')");
			}
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
			echo $msg;
		} 
	}
	
	if($_POST["import2"]){
		require 'common/function/PHPExcel.php';
		require_once 'common/function/PHPExcel/IOFactory.php';
	
		$yes=0;
		$no=0;
		
		$path=$_FILES['files2']['tmp_name'];
		$type=$_FILES['files2']['type'];
		$date=date("Y-m-d");
		$user=str_replace(" ", "", trim(getMyCookies('keico_username')));
		$company=getMyCookies("companyselect_" . $user);
		
		$FILES=explode(".", $path);
		$EXTENSION=strtolower($FILES[count($FILES)]);
		
		// echo "70 =>".$path."<br/>";
		// echo "71 =>".$type."<br/>";
		// exit;
	
		if (!empty($path) && $type=="application/vnd.ms-excel"){
			$arr=array();
			$n=0;
			
			// Reader excell 
			$objPHPExcel = PHPExcel_IOFactory::load($path);
			$objWorksheet = $objPHPExcel->getActiveSheet();
			$worksheetTitle     = $objWorksheet->getTitle();
			$highestRow         = $objWorksheet->getHighestRow();
			$highestColumn      = $objWorksheet->getHighestColumn();
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;
			// Reader Excell End
			
			for ($i=2; $i<=$highestRow; $i++){
				$value=array();
				
				for ($col = 0; $col < $highestColumnIndex; $col++) {
				   $cell = $objWorksheet->getCellByColumnAndRow($col, $i);
				   $value[] = $cell->getValue();
				}
				$empid=$value[0];
				$kodenegara=$value[2];
				$S="select * from `tbemppersinfa` WHERE `empid`='$empid'";
				$Q=sql_query($S);
				$D=sql_fetch_array($Q);
				
				if($D){
					sql_query("UPDATE `tbemppersinfa` SET `negara`='$kodenegara' WHERE `empid`='$empid'");
				}else{
					sql_query("INSERT INTO `tbemppersinfa` (`empid`,`negara`) VALUES ('$empid','$kodenegara')");
				}
			}
			$msg="<br /><span style='color:#ff0000'>&nbsp;&nbsp;<b>Import File has been process..</b><br />";
			echo $msg;
		} 
	}
		
	if($_GET["action"]=="add"){	
		clearCOOKIES();
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtnegaraa.php';</script>";
	}else if($_GET["action"]=="edit"){
		// setMyCookies("id", $_GET["id"]);
		$id=$_GET['id'];
		// echo "masuk";
		// exit;
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbtnegaraa.php&&id=".$id."';</script>";
	}else if($_GET["action"]=="delete"){
		clearCOOKIES();
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		$authorized=1;
		if ($authorized==1){
			$yes=0;$no=0;
			
			for($i = 1; $i <= intval($_POST["num"]); $i++){
				$id=$_POST["id".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbtnegara` where `id`='$id'");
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
		clearMyCookies("skillidatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Settings -&gt; Nation</title>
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
<p class="title_top_content">Nation List</p>
<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistnegaraa.php&page=1" enctype="multipart/form-data">
<?php
	if($_POST['download']){
		header("location:common/bin/m_negara_20220606.xls");
	}
	if($_POST['download2']){
		
		header("location:app/settings/expbenefitbik.php");
	}
  	// Pendifinisian variable pencarian	
	$FROM="`tbtnegara`";	
	$WHERE="`tbtnegara`.`kodenegara` like '%$tfind%' or `tbtnegara`.`namanegara` like '%$tfind%' ";
	
	if($order=="id") $ORDER="`tbtskilla`.`skillid`";
	if($order=="name") $ORDER="`tbtskilla`.`descr`";
	if($order=="grade") $ORDER="`tbtskilla`.`grade`";
	if(!empty($ORDER)){ 
		$ORDER=" ORDER BY ".$ORDER." ".$sort;
	}else{
		$ORDER=" ORDER BY `grade` ASC";
	}
	// akhir pendifinisian
	
  
	$query="SELECT `id`, `kodenegara`, `namanegara` FROM ".$FROM." WHERE ".$WHERE;
	// echo $query;
	$listview=new listview();
	$listview->query($query);
	$listview->keylist("id");
	$listview->actionlist(true, true, true);
	$listview->sortlist($order . " " . $sort);
	$listview->captionlist("id, Nation Code, Nation Name");
	$listview->print_list();

if($msg != ""){
?>
<style>
.close{
	position: absolute; 
	top: 18px; 
	left: 95%; 
	border-radius: 50%; 
	-moz-border-radius: 50%; 
	-webkit-border-radius: 50%; 
	-khtml-border-radius: 50%; 
	border: 1px solid #e3e3e3;
	padding: 2px 7px 3px; 
	font-size: 16px; 
	font-family: arial; 
	background: #e5e5e5; 
	color: #fff;	
}

.close:hover{
	background: #c3c3c3; 
	color: #fff;	
	cursor: pointer;
}

.boxErr{
	resize: none; width: 97%; height: 77%; overflow: auto; border: 1px solid #c0c0c0; padding: 10px; color: #000;
}

.boxMark{
	display: block; 
	opacity: 0.75; 
	height: 100%; 
	width: 100%; 
	position: absolute; 
	top: 0; 
	left: 0; 
	background: #fff;
}

.boxDialog{
	display: block; 
	height: 350px; 
	width: 700px; 
	position: absolute; 
	top: 50px; 
	left: 20%; 
	background: #fff; 
	border: 2px double #e3e3e3; 
	box-shadow: 7px 7px 4px #888888;
	-moz-box-shadow: 7px 7px 4px #888888;
	-webkit-box-shadow: 7px 7px 4px #888888;
	-khtml-box-shadow: 7px 7px 4px #888888;
	border-radius: 10px; 
	-moz-border-radius: 10px; 
	-webkit-border-radius: 10px; 
	-khtml-border-radius: 10px; 
	padding: 5px 20px;
}
</style>
<div class="boxMark"></div>
<div class="boxDialog">
	<p style="font-size: 16px; font-family: helvetica; color: red;">Error List : </p>
    <div class="boxErr"><?php echo $msgErr; ?></div>
    <div class="close" style="">x</div>
</div>


<script>
$(document).ready(function(e) {
    $(".close, .boxMark").click(function(){
		closeMeDialog();
	});
});

function closeMeDialog(){
	$(".boxMark").fadeOut("slow");
	$(".boxDialog").fadeOut("slow");
}
</script>
<?php } ?>



			<table width="91%" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC;">
				<tr>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Import Manual Input From MS. Excel</strong>
					</td>
					<td height="30" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>&nbsp;&nbsp;	&nbsp;	Control Information</strong>
					</td>
				</tr>
				<tr > 
					<td width="30%" height="60" valign="center">
						<input style="width:550px" type="file" name="files" id="files" >
					</td>					
					<td width="30%" height="60" valign="center">
						<input type="submit" name="import" id="import" class="button_add" value="import" />
						<input type="submit" name="download" id="download" class="button_delete" value="Download Example Format" />
						<?php if(!empty($msgErr)){echo "<br />&nbsp;&nbsp;&nbsp;$msgErr";}?>
					</td>
					</tr>
			</table>
			
</form>
</body>
</html>

<?php
function CREATETABLE(){
	sql_query("CREATE TABLE `tbtnegara` (
    `id` int NOT NULL AUTO_INCREMENT,
     `kodenegara` varchar(255),
    `namanegara` varchar(255),PRIMARY KEY (`id`)
)ENGINE = MYISAM;");
	
	sql_query("ALTER TABLE `tbemppersinfa`
ADD `negara` varchar(255);");
	
	sql_query("ALTER TABLE `tbemppersinfa`
ADD `provinsi` varchar(255);");
	
	sql_query("ALTER TABLE `tbemppersinfa`
ADD `kotakab` varchar(255);");
	
	sql_query("ALTER TABLE `tbemppersinfa`
ADD `provinsi2` varchar(255);");
	
	sql_query("ALTER TABLE `tbemppersinfa`
ADD `kotakab2` varchar(255);");
	
	sql_query("ALTER TABLE `tbemptraininga`
ADD `mode` varchar(255);");

}
?>