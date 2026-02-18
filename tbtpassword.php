<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	require ("function_file/function_crypt.php");	
	getSystem();

	$valuemenu="tbtpassword.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Setting Password Employee";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
   if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="showFind();";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid = $_POST['deptid'];
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];	
		$page=1;
	}else if ($_POST['save'] || $_GET['action']=='change'){
		$empid=$_POST["empid"];	
		$deptid = $_POST['deptid'];
		$companyid = $_POST['companyid'];
		$divisionid = $_POST['divisionid'];
		if($_POST['save']){
			$SQL_WHR="`empstsid` <>'3,Not Active'";
			if(!empty($empid)){
				if(!empty($SQL_WHR))$SQL_WHR.=" and ";
				$SQL_WHR.=" empid='$empid'";
			}
			
			if(!empty($companyid)){
				if(!empty($SQL_WHR))$SQL_WHR.=" and ";
				$SQL_WHR.=" companyid='$companyid'";
			}
			if(!empty($divisionid)){
				if(!empty($SQL_WHR))$SQL_WHR.=" and ";
				$SQL_WHR.=" divisionid='$divisionid'";
			}
			if(!empty($deptid)){
				if(!empty($SQL_WHR))$SQL_WHR.=" and ";
				$SQL_WHR.=" deptid='$deptid'";
			}
			$yes=0;$no=0;
			$query_infa="select * from `hr_emp`.`tbempinfa` where ".$SQL_WHR;
			$exec=@mysql_query($query_infa);
			while($data_infa=@mysql_fetch_array($exec)){
				$emp=$data_infa['empid'];
				$NM=strtolower(substr($data_infa['firstname'],0,2));
				$NM.=strtoupper(substr($data_infa['lastname'],0,1));
				$NM.="#";
				
				$query_pers="select * from `hr_emp`.`tbemppersinfa` where empid='$emp'";
				$ada=@mysql_query($query_pers);
				$ono=@mysql_fetch_array($ada);
				if(!empty($ono['birthday'])){
					$NM.=date("dmy",strtotime($ono['birthday']));
				}
				$qry="update `hr_emp`.`tbempinfa` set passid='".encrypt($NM)."' where `empid`='$emp'";
				$hasil=@mysql_query($qry);
				if($hasil){
					$yes++;
				}else {
					$no++;
				}
			}
			$msg="Save Process Success : ".$yes."...........Save Process Failed : ".$no.".........";
		}
	}
	
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html>
<head>
<title>Table -> Setting Password</title>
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
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
		
		return showWait();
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
</script>
</head>
<body onLoad="<?php echo $load;?>" id="content">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg</br></br>";}?>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Password Employees</span></p>
<form method="post" action="tbtpassword.php?action=change" name="frmPayroll">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Filtering Report</strong></td>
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
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td><input type="text" name="companyid" id="companyid" value="<?php echo $companyid;?>" style="width:255px;" readonly>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Division</strong></td>
        <td>
        <select name="divisionid" id="divisionid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdivisiona` where `branchfrid`='$companyid'";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
				echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				
			} 
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" >
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
			$Rquery=@mysql_query($sqlquery);
			while($data=@mysql_fetch_array($Rquery)){ 
				$depts=$data['deptid'].','.$data['deptname'];
				$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
				echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				
			} 
		?>
        </select>
        </td>
      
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
        <input type="submit" name="save" value="   Create Password   ">
      </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
 </div>
  <?php printListEmp("frmPayroll");?>
</form>

</body>
</html>
