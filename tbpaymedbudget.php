<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";	
	include "function_file/function_paging.php";
	include "report/fpdf16/fpdf.php";
	getSystem();
	
	$valuemenu="tbpaymedbudget.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Adjust Medical Budgeting";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}

	
	if ($_GET['select']=='selectempid') {
		$empid = $_GET['empid'];
	}else if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$year=$_POST["year"];
		$budget=$_POST["budget"];
		$descr=$_POST['descr'];
		$page=1;
	}else if ($_GET['action']=='selectuser'){	
		$empid = $_GET['empid'];
	}else if ($_POST['adjust']){	
		$empid =$_POST['empid'];	
		$year=$_POST['year'];
		$budget = $_POST['budget'];
		$descr=$_POST['descr'];
		
		if(strtolower($arrmenuwrt[$fndmenu])=='c'){
			$Autorize=1;
		}else {
			$Autorize=0;
		}
		
		if($Autorize==1){
			@mysql_query("delete from `hr_pay`.`tbpaymedbudget` where `empid`='$empid' and `year`='$year'");
			$QRY_Update="insert into `hr_pay`.`tbpaymedbudget` (`empid`,`year`,`value`,`descr`,`updated`,`username`)  
			values ('$empid','$year','".encrypt($budget)."','$descr','$now','$keico_username')";
			$hasil=@mysql_query($QRY_Update);
			if($hasil){
				echo"<script language=\"javascript\">alert('Save Process Success................');</script>";
				Log_User(" Insert ", $hal, $empid." | ".$year);
			}else {
				echo"<script language=\"javascript\">alert('Save Process Fail.................');</script>";
			}
			
		}else {
			echo"<script language=\"javascript\">alert('You Dont Have Right To Insert Data.................');</script>";
		}
	}
	
	
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	

	if(empty($year))$year=date("Y");
	
?>
<html>
<head>
<title>Attendance -> Summary Leave Report</title>
<link href="style/style.css" type="text/css" media="screen" rel="stylesheet" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "drop" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "drop" );
	});
	
	function cekDate(varID, varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M= el.value.match(re);
		var M2= el2.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate("datepicker", "datepicker2");
	}
	function tanya(){
		var a=document.getElementById("empid").value.replace(" ","");
		var b=document.getElementById("year").value.replace(" ","");
		var c=document.getElementById("budget").value.replace(" ","");
		
		if(a=="" || b=="" || c==""){
			alert('Require Data Is Empty.................');
			return false;
		}
	}
	function compareDate(varID, varID2){
		if(document.getElementById(varID).value > document.getElementById(varID2).value){
			alert('Cek date from and date until..'); 
			return false;
		}
		
		return showWait();
	}
	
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
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
</script>
<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Medical Budgeting Adjustment</span></p>
<form method="POST" action="tbpaymedbudget.php" name="frmTAS">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filtering Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
		<?php
			if(strtolower($keico_username) != "everyone"){
		?>
        <input name="empid" type="text" style="background:#FFF" value="<?php echo $empid; ?>" readonly="readonly">
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
        <?php
			}else{
		?>
        <input name="empid" type="text" value="<?php echo $empid; ?>" readonly="readonly" style="background:#FFF">
        <?php
			}
		?>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Year</strong></td>
        <td>
        <input type="text" name="year" id="year" value="<?php echo $year;?>" readonly size="10">
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Medical Budget</strong></td>
        <td>
        <input type="text" name="budget" id="budget" value="<?php echo $budget;?>" onKeyPress="return NumberOnly(event);">
        </td>
      </tr>
        <tr>
        <td height="27" valign="top"><strong>Description</strong></td>
        <td>
       <textarea name="descr" id="descr" cols="25" rows="2"><?php echo $descr;?></textarea>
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
        <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="adjust" id="adjust" value="&nbsp;&nbsp;Adjust Medical&nbsp;&nbsp;" onClick="return tanya();" />
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
<?php printListEmp("frmTAS");?>
</form>
<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
<br /><br /><br /><br /><br /><br /><br /><br />
</body>
</head>