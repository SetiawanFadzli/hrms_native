<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbaprcomplista.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Appraisal Competency Editor";
	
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
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbaprcomplista.php");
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
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcompstep1a.php';</script>";
	}else if($_GET["action"]=="edit"){
		setMyCookies("idcompatts", $_GET["id"]);
		setMyCookies("datefratts", $_GET["datefr"]);
		setMyCookies("datetlatts", $_GET["datetl"]);
		
		echo "<script language='javascript'>window.location='".$_SERVER["PHP_SELF"]."?menu=tbaprcompeditstep1a.php';</script>";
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
				$id=$_POST["idcomp".$i];
				$datefr=$_POST["datefr".$i];
				$datetl=$_POST["datetl".$i];
				
				if($_POST["chk".$i] == "on"){					
					$hasil=sql_query("delete from `tbaprcompa` where `idcomp`='".$id."' AND `datefr`='".$datefr."' AND `datetl`='".$datetl."'");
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
		clearMyCookies("idcompatts");
		clearMyCookies("datefratts");
		clearMyCookies("datetlatts");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Competency Editor -> List</title>
		<?php echo $grabber; ?>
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
		<style type="text/css">
			img{border:0;}
			.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
		</style>
	</head>
	<!--FORM===========================================================================================================================================--->
	<body>
		<p class="title_top_content">Competency Editor List</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>
		<form name="myFRM" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbaprcomplista.php">
			<?php
				// Pendifinisian variable pencarian
				$find=$_POST["tfind"];
				$query="select distinct(`tbaprcompa`.`idcomp`), `tbaprcomplista`.`namecomp`, `tbaprcomplista`.`descrcomp`, `tbaprcompa`.`assessment`, `tbaprcompa`.`datefr`, `tbaprcompa`.`datetl`, `tbaprcompa`.`empid` from `tbaprcompa` inner join `tbaprcomplista` on `tbaprcompa`.`idcomp`=`tbaprcomplista`.`idcomp`";
	
				if(strtolower(getMyCookies("keico_username"))<>"admin"){
					$emp=getMyCookies("keico_empid");
					$query.="WHERE `tbaprcompa`.`empid`='$emp'";
				}
				
				if($find<>""){
					$query.="where `tbaprcompa`.`idcomp` like '%$find%' or `tbaprcomplista`.`namecomp` like '%$find%' or `tbaprcomplista`.`descrcomp` like '%$find%' or `tbaprcompa`.`assessment` like '%$find%' or `tbaprcompa`.`datefr` like '%$find%' or `tbaprcompa`.`datetl` like '%$find%'";
				}
	
				// echo $query;
				$listview=new listview();
				$listview->query($query);
				$listview->keylist(array("id" => "idcomp", "datefr" => "datefr", "datetl" => "datetl"));
				$listview->actionlist(true, true, true);
				$listview->sortlist($order . " " . $sort);
				$listview->hiddenlist("0, 0, 0, 0, 0, 0 , 1");
				$listview->captionlist("id, competency name, description, assessment to, Starting Date, Ending Date");
				$listview->print_list(); 
			?>
		</form>
	</body>
</html>
<?php
//LAST EDITED 2015 MAY 27
//BY SHIROI QILIQ
//Custom EMI
?>