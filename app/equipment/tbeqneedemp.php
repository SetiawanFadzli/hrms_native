<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require ("function_file/function_crypt.php");	
	getSystem();
	
	$valuemenu="tbeqlistneedemp.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Training Evaluation";
	
	$username=getMyCookies("keico_username");
	$now=date('Y-m-d H:i:s');
	$nomor = getMyCookies("nomor");
	$empid = getMyCookies("empid");
	$nama = getMyCookies("nama");
	$custodyid = getMyCookies("custodyid");
	$needemp = getMyCookies("asset");
	$datepicker = getMyCookies("date");
	$dateretur = getMyCookies("datereturn");
	$in = getMyCookies("in");
	$out = getMyCookies("out");
	$returs = getMyCookies("return");

	clearCookies();
//	echo explode("/", $needemp);
	if(!empty($needemp)){
		$count =  count(explode("/", $needemp));	
	}else{
		$count=intval($_POST["count"]);	
	}
	$descr = explode("/", $needemp);
	$datereturn = explode("/", $dateretur);
	$amountin = explode("/", $in);
	$amountout = explode("/", $out);
	$return = explode("/", $returs);
	
	for($a=0;$a<=$count;$a++){
		$descr[$a];
		$datereturn[$a];
		$amountin[$a];
		$amountout[$a];
				
		if($return[$a]=='c'){
			$checked[$a] = "checked";
		}else{
			$checked[$a] = "";
		}
		
		if($return[$a]=='c'){
			$dat[$a]="";
			$readonly[$a] = "";
			$checked[$a] = "checked";
		}else{
			$dat[$a] = "a";
			$readonly[$a] = "readonly";
			$checked[$a] = "";
		}					
		
	}
	
	//echo $nomor." ".$empid." ".$nama." ".$custodyid." ".$needemp."<br>";
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$nomor = $_POST['nomor'];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		
		$nomor = $_POST['nomor'];
		$page=1;
	}
	if(!empty($empid)){
		$query="select * from `tbempinfa` where `empid`='$empid'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$name=$r['firstname'];
			$name.=(!empty($r['midname']))?" ".$r['midname']:"";
			$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		}
	}
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	if($_POST["save"] || $_GET["action"] == "change" || $_GET["changes"]=="1"){
		//$count=intval($_POST["count"]);
		$purn=$_POST['purn'];
		$nomor = $_POST['nomor'];
		$empid = $_POST['empid'];
		$name = $_POST['name'];
		$custodyid = $_POST['custodyid'];
		$datepicker = $_POST['datepicker'];
//		echo $datepicker;
		if ($_POST['save']){
			$nomor = $_POST['nomor'];
			
			//echo $nomor;exit;
			//cari kode training
			$n=0;
			for($i=0;$i<$purn;$i++){
				$descr[$i]=$_POST["descr".$i];
				$datereturn[$i]=$_POST["datepicker".$i];
				$amountout[$i]=$_POST["amountout".$i];
				$amountin[$i]=$_POST["amountin".$i];
				$return[$i]=$_POST["return".$i];
				
				if($return[$i]=='on'){
					$retur[$i]="c";
				}else{
					$retur[$i]="u";	
				}
			}

			$description= "";
			$amountins= "";
			$amountouts= "";
			$return= "";
			$datereturns= "";
			for($d=0;$d<$purn;$d++){
				if(!empty($description))$description.="/";
				$description.=$descr[$d];
				
				if(!empty($amountins))$amountins.="/";
					if(!empty($amountin[$d])){
						$amountins.=$amountin[$d];
					}else{
						$amountins.="-";	
					}

				if(!empty($amountouts))$amountouts.="/";
					if(!empty($amountout[$d])){
						$amountouts.=$amountout[$d];
					}else{
						$amountouts.="-";	
					}
				
				if(!empty($datereturns))$datereturns.="/";
					if(!empty($datereturn[$d])){
						$datereturns.=$datereturn[$d];
					}else{
						$datereturns.="-";	
					}
					

				if(!empty($return))$return.="/";
					$return.=$retur[$d];


			}
				
			

				if(!empty($description)){
					$queryCek = "select * from `tbeqneedemp` where `no` = '$nomor'";
					$cek = sql_query($queryCek);
					$ada = sql_fetch_array($cek);
					if($ada > 0){
						$query = "UPDATE `tbeqneedemp` SET `no` = '$nomor', `empid` = '$empid', `custodyid` = '$custodyid', `needemp` = '$description', `date` = 
						'$datepicker', `username` = '$username', `datereturn` = '$datereturns', `out` = '$amountouts', `in` = '$amountins', `return` = '$return' where `no` = 
						'$nomor'";			
					}else{
						$query="insert into `tbeqneedemp` (`no`, `empid`, `custodyid`, `needemp`, `date`, 
						`username`, `datereturn`, `out` ,`in`, `return`)values ('".$nomor."','".$empid."','".$custodyid."','".$description."','$datepicker','$username',
						'".$datereturns."','".$amountouts."','".$amountins."','".$return."')";
					}
					//echo $query;
					sql_query($query);
					//clearCookies();
				}
						
			$msg="Has been save..";
		}	
		
			if($_POST["go"] || $_GET['changes']=="1"){
				$count=intval($_POST["count"]);
				$purn=$_POST['purn'];
				for($i=0;$i<$purn;$i++){
					$descr[$i]=$_POST["descr".$i];
					$datereturn[$i]=$_POST["datepicker".$i];
					$amountout[$i]=$_POST["amountout".$i];
					$amountin[$i]=$_POST["amountin".$i];
					$retur[$i]=$_POST["return".$i];
					
					if($retur[$i]=='on'){
						$dat[$i]="";
						$readonly[$i] = "";
						$checked[$i] = "checked";
					}else{
						$dat[$i] = "a";
						$readonly[$i] = 'readonly="readonly"';
						$checked[$i] = "";
					}
					//echo $readonly[$i];					
				}
			}
	}else{	
		$tracode=getMyCookies("evalaidtra");
		if ($tracode<>""){
			$query="select * from `tbtratraininga` where `tracode`='$tracode'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$traininglist=$r['trasubject'];
		}
		
	}
	if($_POST['go2']){
		$nomor=""; $name=""; $empid=""; $count="";	
	}	
	function clearCookies(){
		clearMyCookies("nomor");	
		clearMyCookies("empid");	
		clearMyCookies("nama");	
		clearMyCookies("custodyid");	
		clearMyCookies("asset");	
		clearMyCookies("date");	
		clearMyCookies("datereturn");	
		clearMyCookies("return");	
		clearMyCookies("in");	
		clearMyCookies("out");	
	}
	$n=$count; 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Training -> Evaluation Table</title>
<link media="screen" rel="stylesheet" type="text/css" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script><script language="javascript">
	var isdrag=false;
	var x,y;
	var dobj;
	var ie=document.all;
	var nn6=document.getElementById&&!document.all;
	
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		var jumdate = document.getElementById('count').value;
		for(a=0;a<=jumdate;a++){
			$( "#datepicker"+a).datepicker({ 
			changeYear:true,                        
			changeMonth:true,
			dateFormat: 'yy-mm-dd'
			});
			
			$( "#datepicker"+a).datepicker( "option", "showAnim", "slideDown" );		
		}
	});
	
	function cekDate(varID,varID2){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var el2= document.getElementById(varID2);
		var M2=el2.value.match(re);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		if(!M2){alert('Date not valid..'); return false;}
		return compareDate('datepicker1','datepickeer2');
	}
	
	function changeBG(varID, varEvent){
		var BG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else if(parseInt(varEvent)==2){
			IDBG.style.background="#C4FFC4";
		}else if (parseInt(varEvent)==3){
			IDBG.style.background="#FFFFE1";
		}else if (parseInt(varEvent)==4){
			IDBG.style.background="#F0FBFF";
		}else if (parseInt(varEvent)==5){
			IDBG.style.background="#F7F0FF";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function gotoLink(varLink){
		window.location=varLink	
	}
	
	function tanyadel(){
	  	var empid=document.getElementById("empid").value.replace(" ","");
	  
	  	if (empid!=""){
			if(confirm("Do yo want delete data ?")){
		  		return true;
			}else{
		  		return false;
			}
	  	}else{
			return false;
	  	}
	}
		
	function tanyasave(){
	  	var empid=document.getElementById("empid").value.replace(" ","");
	  
	  	if (empid!=""){
			if(confirm("Do yo want to save data ?")){
		  		return cekDate("datepicker");
			}else{
		  		return false;
			}
	  	}else{			
			return false;
	  	}
	}
	
	
	function autoSUM(){
		var desc=new Array();
		amount=new Array();
		ttl_amount=0;
	  
	  	for (i=1;i<=10;i++){
			desc[i]=document.getElementById("desc"+i).value;
			amount[i]=parseInt(document.getElementById("amount"+i).value);
			if (isNaN(amount[i])){amount[i]=0;}
			desc[i]=trimString(desc[i]);
	 	 }
	  
	  	for (i=1;i<=10;i++){	
			if (desc[i]!=""){
				ttl_amount=ttl_amount + amount[i];
			}
	  	}
	  
	  	document.getElementById("ttl_amount").value=ttl_amount;
		
	}

	function GL(){
		var g=0
		var glasses= document.getElementById("glasses").value;
		hasil=glasses;
		
		document.getElementById("ttl_amount").value=hasil;
		
		
			
	}
	
	function FR(){
		R=0
		frame= document.getElementById("frame").value;
		glasses= document.getElementById("glasses").value;
		R=frame+glasses;
		document.getElementById("ttl_amount").value=R;
			
	}
	function keynumbers(e){
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ if (unicode<48||unicode>57) return false }
	}
	
	function trimString(Char){
		return Char.replace(/^([\s]+)|([\s]+)$/gm, "");
	}
	
	function validProcess(){
		document.getElementById("cek").value="1";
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
</script></head>

<body onLoad="<?php echo $load;?>" id="content">
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Needed By Employee</span></p>
<form name="frmTRA" action="tbeqneedemp.php?action=change" method="post">
<div id="container">
<div style="border:1px solid #CCC; width:100%; overflow:auto">
<table width="843" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="121">No.</td>
    <td width="334"><input type="text" name="nomor" id="nomor" value="<?php echo $nomor;?>"></td>
    <td width="296" style="color:#F00">&nbsp;</td>
  </tr>
  <tr>
    <td height="27"><strong>Employee ID</strong></td>
    <td><?php
			if(strtolower($keico_username) != "everyone"){
				
		?>
      <input name="empid" type="text"  value="<?php echo $empid; ?>" readonly>
      <input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
      <?php
			}else{
		?>
      <input name="empid" type="text" value="<?php echo $empid; ?>" readonly>
      <?php
			}
		?></td>
    <td style="color:#F00">&nbsp;</td>
  </tr>
  <tr>
    <td height="27"><strong>Name</strong></td>
    <td><input type="text" name="name" value="<?php echo $name; ?>" readonly size="34" /></td>
    <td style="color:#F00">&nbsp;</td>
  </tr>
  <tr>
    <td>Custody Type</td>
    <td><span style="padding:0">
      <select name="custodyid" id="custodyid" onChange="frmTRA.action='<?php echo $_SERVER['PHP_SELF']."?changes=1";?>';frmTRA.submit()">
        <?php 
					$sqlquery="SELECT * FROM `tbeqcustodytype`";
					$Rquery=sql_query($sqlquery);
					while($data=sql_fetch_array($Rquery)){ 
						$costudyname=$data['custodyname'];
						$idcost=$data['id'].",".$data['custodyname'];
							$ya=(strtolower($idcost)== strtolower($custodyid))?"selected":"";
							echo "<option value=\"$idcost\" $ya> $costudyname</option>";
					} 
			?>
      </select>
    </span></td>
    <td style="color:#F00">&nbsp;</td>
  </tr>
  <tr>
    <td>Date</td>
    <td><input name="datepicker" type="text" id="datepicker" onFocus="this.select();" onKeyPress="return DateValue(event)" value="<?php echo $datepicker;?>" size="20">
      <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><strong>Assets Count</strong></td>
    <td><input name="count" type="text" id="count" size="13" maxlength="3" value="<?php echo $count;?>" onKeyPress="return NumberOnly(event)">
      <input type="submit" name="go" id="go" value="   GO   ">
      <input type="submit" name="go2" id="go4" value="refresh"></td>
    <td style="color:#F00">* Delimeter Additional Level use &quot;,&quot;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><?php if(!empty($msg)) echo $msg;?></td>
    <td>&nbsp;</td>
  </tr>
</table>
</div>
<table width="917" height="73" border="1" cellpadding="2" cellspacing="2">
  <tr bgcolor="#F3F3F3">
    <td height="28" align="center" style="padding:0"><strong>No</strong></td>
    <td align="center" style="padding:0"><strong>Description</strong></td>
    <td align="center" style="padding:0"><strong>Return</strong></td>
    <td align="center" style="padding:0"><strong>Date Return</strong></td>
	<?php 
	$strcust = explode(",",$custodyid );
	$custodyid2 = $strcust[1];
	if(strtolower($custodyid2)=="advance"){
		echo '<td align="center" style="padding:0"><strong>Amount Out</strong></td>
			  <td align="center" style="padding:0"><strong>Amount In</strong></td>';
	}
    ?>
    </tr>
  <?php					
		for($i=0;$i<$n;$i++){
			
  ?>
  <tr>
    <td width="50" valign="top" style="padding:0; text-align:center;">
    <input name="no" type="hidden" id="no" style="background:#FFF; text-align:center" value="<?php echo $i + 1;?>" size="10" readonly>
    <?php echo $i + 1;?>
    </td>
    <td width="283" valign="top" style="padding:0">
      <textarea name="descr<?php echo $i;?>" cols="45" rows="1" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:100%;"><?php echo $descr[$i];?></textarea>
    </td>
        <td width="50" style="padding:0; text-align:center;"><input type="checkbox"  name="return<?php echo $i;?>" id="return<?php echo $i;?>" <?php echo $checked[$i];?> onClick="if(this.checked==false){document.getElementById('amountin<?php echo $i;?>').readOnly=true;document.getElementById('datepicker<?php echo $i;?>').disabled=true;}else{document.getElementById('amountin<?php echo $i;?>').readOnly=false;document.getElementById('datepicker<?php echo $i;?>').disabled=false;}"></td>
         <td width="158" style="padding:0; text-align:center;"><input name="datepicker<?php echo $i;?>" type="text" id="datepicker<?php echo $i;?>" onFocus="this.select();" onKeyPress="return DateValue(event)" value="<?php echo $datereturn[$i];?>" size="20" disabled>
      <img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker'+<?php echo $i;?>).focus();" align="top"></td>
			<?php 	
			$strcust = explode(",",$custodyid );
			$custodyid2 = $strcust[1];
			if(strtolower($custodyid2)=="advance"){
            echo '<td width="160" align="center"  style="padding:0"><input type="text" name="amountout'.$i.'" id="amountout'.$i.'" value="'.$amountout[$i].'"></td>
          	<td width="164" align="center"  style="padding:0"><input type="text" name="amountin'.$i.'" id="amountin'.$i.'" value="'.$amountin[$i].'" readonly></td>';
			}else{
				echo '<td width="160" align="center"  style="padding:0; display:none;"><input type="text" name="amountout'.$i.'" id="amountout'.$i.'" value="'.$amountout[$i].'" ></td>
	          	<td width="164" align="center"  style="padding:0; display:none;"><input type="text" name="amountin'.$i.'" id="amountin'.$i.'" value="'.$amountin[$i].'" readonly></td>';
			}?>
    </tr>
  <?php
		}
  ?>
  <input name="purn" type="hidden" value="<?php echo $i;?>">
</table>
</div>
<?php printListEmp("frmTRA");?>
<br />
<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>

<input type="submit" name="save" id="save" value="  save  " <?php echo $dis; ?>>
<input type="button" name="cancel" value="  cancel  " onClick="window.location='tbeqlistneedemp.php'">
</form>
</body>
</html>