<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	//require "function_file/function_CekAccess.php";
  	getSystem();
	
	//untuk dapetin companyid
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$divisionaccess=Cek_Access_ListDiv("`tbtdivisiona`.`divisionid`",$keico_username);
	$deptaccess=Cek_Access_ListDept("`tbtdepta`.`deptid`",$keico_username);
	
	$divisionaccessemp=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$deptaccessemp=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$titleaccessemp=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	
	
	//========================================================out permit====================================================
	 if($_GET["action"]=="mark1"){
		$datepicker1=$_POST['datepicker1'];
		$oldshift=$_POST['old'];
		$newshift=$_POST['newshiftdept'];
		$descr=$_POST['descr'];
		 for($i=1;$i<=1000;$i++){
			 $noletter=date("YmdHis").$i;
				$empid=$_POST["empid".$i];	
				if($_POST["chk1".$i] == "on"){
					//$hasil=sql_query("update `tbnotiinboxa` set `flag`='1' where noreff='$noreff'");	
					$where=" where empid='$empid' and datet='$datepicker1' and noletter='$noletter'";			
					$hasil=sql_query("select * from `tbashfchga`".$where);						
					if ($hasil){
						$yes++;				
						$insert=sql_query("insert into `tbashfchga` values('$noletter','$empid','$datepicker1','$olshift','$newshift','$descr','$now','$keico_username')");
					}else{
						$update=sql_query("update `tbashfchga` set `newshift`='$newshift',`oldshift`='$oldshift'".$where);						
						$no++;
					}
					list($year, $month, $day)=explode("-", $datepicker1);
					update_history_sum_daily($empid, $year, $datepicker1);				
					
				}
			}	 
	 }
	 //===========================================================================================================
	 
		
	$valuemenu="tbalistshiftchangea.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Attendance Shift Change";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbalistshiftchangea.php"); exit;}
	
	if(getMyCookies("nolettercookies")!="")
		$noletter=getMyCookies("nolettercookies");
	else
		$noletter=date("YmdHis");		    
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}else{
		$empid=(getMyCookies("keico_empid")!="")?getMyCookies("keico_empid"):$_POST['empid'];
	}
	
	//echo $keico_username." masuk bro ";
	if($_POST["save"] || strtolower($_GET["action"])=="selected" || $_POST["savedept"]){
		$datepicker=$_POST['datepicker'];
		$oldshift=$_POST['old'];
		$newshift=$_POST['new'];
		$descr=$_POST['descr'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		if($_POST["save"]) save();
		if($_POST["savedept"]) savedept();
		
	}else{
		$noletter = getMyCookies("nolettercookies");
		$sqlquery="SELECT * FROM `tbashfchga` WHERE `noletter`='$noletter'";	
		$Rquery=sql_query($sqlquery);
		$data=sql_fetch_array($Rquery);
		$empid=$data['empid'];
		$datepicker=$data['datet'];		
		$oldshift=$data['oldshift'];
		$newshift=$data['newshift'];
		$descr=$data['descr'];
		$updateid=$data['updateid'];
		$divisionid=$_POST['divisionid'];
		$deptid=$_POST['deptid'];
		//echo "SELECT * FROM `tbtdivisiona` where (".$divisionaccess.") `branchfrid`='$companyid'";
		if($divisionid=="*"){
			$divisionid="";
		}
		//$keico_username=$data['username'];	
	}//endif
		
	if(strtolower($keico_username) == "everyone") $empid=getMyCookies("keico_empid");
	
	$query="SELECT * FROM `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$groupid=$r['shiftid'];				
	
	function save() {
		global $msg;global $empid;global $datepicker;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;
	
		if(getMyCookies("nolettercookies")!=""){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$sqlquery="UPDATE `tbashfchga` SET `empid`='$empid', `datet`='$datepicker', `oldshift`=";
				$sqlquery.="'$oldshift', `newshift`='$newshift', `descr`='$descr', `updated`='$now', `username`=";
				$sqlquery.="'$keico_username' WHERE `noletter` = '$noletter'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbashfchga` (`noletter`, `empid`, `datet`, `oldshift`, `newshift`, ";
				$sqlquery.="`descr`, `updated`, `username`) VALUES ('$noletter', '$empid', '$datepicker', '$oldshift', ";
				$sqlquery.="'$newshift','$descr','$now','$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}//endif
		 
		$hasil=sql_query($sqlquery);
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $noletter);
				}else{
					Log_User("Update", $hal, getMyCookies("nolettercookies")." => ".$noletter);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='tbalistshiftchangea.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}//endif
	}//end function			
	
	
	//======================================= simpan kedalam shift secara department============
	function savedept() {
		global $msg;global $empid;global $datepicker1;global $oldshift;global $newshift;global $descr;
		global $updateid;global $keico_username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;
	  	global $hal;global $noletter;global $now;
	
		if(getMyCookies("nolettercookies")!=""){ 
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$sqlquery="UPDATE `tbashfchga` SET `empid`='$empid', `datet`='$datepicker', `oldshift`=";
				$sqlquery.="'$oldshift', `newshift`='$newshift', `descr`='$descr', `updated`='$now', `username`=";
				$sqlquery.="'$keico_username' WHERE `noletter` = '$noletter'";
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$sqlquery="INSERT INTO `tbashfchga` (`noletter`, `empid`, `datet`, `oldshift`, `newshift`, ";
				$sqlquery.="`descr`, `updated`, `username`) VALUES ('$noletter', '$empid', '$datepicker', '$oldshift', ";
				$sqlquery.="'$newshift','$descr','$now','$keico_username')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}//endif
		 
		$hasil=sql_query($sqlquery);
		if ($hasil){
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $noletter);
				}else{
					Log_User("Update", $hal, getMyCookies("nolettercookies")." => ".$noletter);
				}
				
				echo "<script language='javascript'>alert('Save process success..');window.location='tbalistshiftchangea.php';</script>";
			}
		}else{ 
			if(empty($msg)){
				$msg="Save process fail..";
				echo "<script language='javascript'>alert('Save process fail..');</script>";
			}
		}//endif
	}//end function			
	//==========================================================================================
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
?>
<html>
<head>
<title>Attendance -> Shift Change</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<script type="text/javascript" src="style/tablecloth.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript">
	$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	$(function() {
		$( "#datepicker1" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker1" ).datepicker( "option", "showAnim", "slideDown" );
	});
	
	function cekDate(varID){
		var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
		var el= document.getElementById(varID);
		var M= el.value.match(re);
		if(!M){alert('Date not valid..'); return false;}
	}
	
	function gotoLocation(varLink){
		window.location=varLink;	
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
	}
	
	function tanyaSave(){
		var id=document.getElementById("empid").replace(" ", "");
		
		if (id!=""){
			if(confirm("are you sure want save this data ?!")){
				return cekDate("datepicker1");
			}else{
				return false;
			}
		}else{
			return false;
		}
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
	
	function checkall1(){
		var a=parseInt(document.getElementById("num1").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk1"+i).checked = true;
		}
	}
	function uncheckall1(){
		var a=parseInt(document.getElementById("num1").value);
		for (i=1;i<=a;i++){
			document.getElementById("chk1"+i).checked = false;
		}
	}
	
	//========================================================
	function Mark(id){
		h=0;
		i=0;
		j=parseInt(document.getElementById("num"+id).value);
		
		for (i=1;i<=j;i++){
			if(document.getElementById("chk"+id+i).checked == true){
				h=1;
				break;
			}
		}
		
		if(h==0){
			alert ("No Records selected for approved..");
		}else{
			document.forms["frmTAS"].action='tbashiftchangea.php?action=mark'+id; 
			document.forms["frmTAS"].submit();
		}
	}
	//========================================================
	
	
</script>
</head>

<body id="content" <?php echo $load;?>>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span class="organization">Shift Change</span></p>
<form method="POST" action="tbashiftchangea.php" name="frmTAS">
  <div id="container">
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Leave Information</strong></td>
</tr>
<tr>
<td height="5" colspan="2"></td>
</tr>
<tr>
<td width="136" height="25"><strong>Employee ID</strong></td>
<td width="700" >
<?php
	if(strtolower($keico_username) != "everyone"){
?>
<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="22" readonly/>
<input type="button" name="searchemp" id="search" value="search" onClick="showFind();">
<span style="color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
<?php
	}else{
?>
<input name="empid" type="text" id="empid" style="background:#FFF" value="<?php echo $empid; ?>" size="34" readonly/>
<?php
	}
?>
</td>
</tr>
<tr>
<td height="25"><strong>Full Name</strong></td>
<td><input name="name" type="text" id="name" size="34" readonly value="<?php echo $name;?>" style="background:#FFF"></td>
</tr>
<tr>
  <td height="5"></td>
  <td></td>
</tr>
</table>
</td>
</tr>
</table>
</div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden;">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" style="color:#F00;background:#F3F3F3;border:1px solid #CCC">Shift Change for Department</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="123" height="27"><strong>Division</strong></td>
          <td width="713"><select name="divisionid" id="divisionid" onChange="frmTAS.submit();">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbtdivisiona` where (".$divisionaccess.") and  `branchfrid`='$companyid'";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$divName=$data['divisionname'];
				$divs=$data['divisionid'].','.$data['divisionname'];
				$ketemu=array_search($divName,$ArrDiv);
				if($ketemu){
					$ya=(strtolower($divs) == strtolower($divisionid))?"selected":"";
					echo "<option value='$divs' $ya> ".$data['divisionname']."</option>";
				}
			} 
		?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Department</strong></td>
          <td><select name="deptid" id="deptid" onChange="frmTAS.submit();">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `branchfrid`='$divisionid' and (".$deptaccess.") and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$deptName=$data['deptname'];
				$depts=$data['deptid'].','.$data['deptname'];
				$ono=array_search($deptName,$ArrDept);
				if($ono){
					$ya=(strtolower($depts) == strtolower($deptid))?"selected":"";
					echo "<option value='$depts' $ya> ".$data['deptname']."</option>";
				}
			} 
		?>
          </select></td>
        </tr>
        <tr>
          <td height="27"><strong>Date</strong></td>
          <td><input type="text" name="datepicker1" id="datepicker1" value="<?php echo $datepicker1;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">
          <img src="image/iconCalendar.gif" alt="" width="20" height="20" align="top" onClick="document.getElementById('datepicker1').focus();" onMouseOver="this.style.cursor='pointer'"></td>
        </tr>
        <tr>
          <td height="27">Change to Shift</td>
          <td><select name="newshiftdept" id="newshiftdept">
            <?php 
                  	$sqlquery="SELECT DISTINCT(`shiftworkname`) AS `shiftworkname` FROM `tbtshifta` order by `shiftworkname` asc";
					//$sqlquery="SELECT * FROM `tbtshifta` ORDER BY 'shiftid' asc";
					$Rquery=sql_query($sqlquery);
					echo"<option value=''>Off</option>";
					while($data=sql_fetch_array($Rquery)){ 			
						$ya=(strtolower($newshift)==strtolower($data['shiftworkname']))?"selected":"";
						$shift=(empty($data["shiftworkname"]))?"Off":$data["shiftworkname"];
						echo "<option value'".$data["shiftworkname"]."' $ya> $shift</option>";
					}//end whi
					?>
          </select></td>
        </tr>
        <tr>
			<?php
			$n1=0;
				if ($deptid==""){
                	$qry="Select * from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and (".$deptaccessemp.") and (".$titleaccessemp.")";
					$qrytotal="Select count(*) as total from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and (".$deptaccessemp.") and (".$titleaccessemp.")";
					//echo $qry;
				}else{
					$qry="Select * from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and deptid='$deptid' and (".$titleaccessemp.")";
					$qrytotal="Select count(*) as total from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and deptid='$deptid' and (".$titleaccessemp.")";
					//echo $qry;
				}
                $sql=sql_query($qry);
				$sql1=sql_query($qrytotal);
				$adarecord=sql_fetch_array($sql1);
				//ECHO "DATA-->".$qry;
				$a=0;
            ?>  
          <?php if($adarecord['total']>0){?>  
          <td height="27" colspan="2"><table width=100% border="0">
            <tr style="background:#9CF">
              <th width="53" scope="col" style="color:#000">Action</th>
              <th width="103" scope="col" style="color:#000">Employee ID</th>
              <th width="177" scope="col" style="color:#000">Name</th>
              <th width="261" scope="col" style="color:#000">Department</th>
              <th width="210" scope="col" style="color:#000">Group Schedule</th>
            </tr>
 			<?php while ($dat=sql_fetch_array($sql)){ $n1++;?>
            	<!--- buat belang2in !--->
				<?php if ($a==0){ $a++; ?>
                    <tr style="font-family:Verdana, Geneva, sans-serif; background-color:#FFF">
                <?php }else{ $a=0; ?>
                    <tr style="font-family:Verdana, Geneva, sans-serif; background-color:#CFE9FC">
                <?php } ?>
              <th scope="row"><input type="checkbox" name="chk1<?php echo $n1;?>" id="chk1<?php echo $n1;?>"></th>
              <td style="color:#000">&nbsp;
                <input name="empid<?php echo $n1;?>" type="hidden" id="empid<?php echo $n1;?>" value="<?php echo $dat['empid'];?>"><?php echo $dat['empid']?></td>
              <td style="color:#000">&nbsp;<?php echo $dat['firstname']." ".$dat['midname']." ".$dat['lastname']?></td>
              <td style="color:#000"><?php echo $dat['deptid']?></td>
              <td style="color:#000"><?php echo $dat['groupid']?></td>
             </tr>
             <?php } ?>
          </table>
          <p style="color:#F03">Total&nbsp; <?php echo $adarecord['total']; ?>&nbsp; Users</p>
          <p><span style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden">
          <input name="num1" id="num1" type="hidden" value="<?php echo $n1;?>">
          <a href="javascript:void();" onClick="checkall1();">Check All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="uncheckall1();">UnCheck All</a></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <input type="submit" name="savedept" value="   save   "  onClick="return Mark('1')">
          <?php } ?>
          </p></td>
        </tr>
        <!--<tr>
        <td height="27"><strong>Project</strong></td>
        <td>
        <select name="projectid" id="projectid">
        <option value="">*</option>
        <?php 
			$query="select * from `tbtprocntrcta` WHERE `statusid` <> '2,Not Active' order by `projectid` asc";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$projct=$r['projectid'];
				$ya=(strtolower($projct) == strtolower($projectid))?"selected":"";
				echo "<option value='$projct' $ya> $projct</option>";
			}
		?>
        </select>
        </td>
      </tr>-->
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
      </table>
    </div>
    <div style="clear:both; height:10px;"></div>
<div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
<tr>
<td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC"><strong>Control Form</strong></td>
</tr>
<tr>
<td height="5"></td>
</tr>
<tr>
<td>
<input type="submit" name="save" value="   save   " onClick="return tanyasave()">
<input type="submit" name="reload" value="  reload  ">
<input type="button" name="cancel" value="  cancel  " onClick="window.location='tbalistshiftchangea.php'">
<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
<span style="color:#F00000;font-weight:bold"><br /><br />
  &nbsp;&nbsp;&nbsp;* = Require</span>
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
</body>
</html>
