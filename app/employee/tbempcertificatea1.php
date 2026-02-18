<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
  	include "function_file/function_paging.php";
	getSystem();

	//untuk dapetin companyid
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$divisionaccess=Cek_Access_ListDiv("`tbtdivisiona`.`divisionid`",$keico_username);
	$deptaccess=Cek_Access_ListDept("`tbtdepta`.`deptid`",$keico_username);
	
	$divisionaccessemp=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
	$deptaccessemp=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
	$titleaccessemp=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
	
	$valuemenu="tbemplistloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Certificate Employee";
	
	if($arrmenuread[$fndmenu]!="c"){ header("location:tbemplistloga.php"); exit;}
		
	if(empty($empid)){
		$empid=$_GET['empid'];
	}
		
	if(empty($empid)){
		echo "<script language='javascript'>
			  alert('Employee ID Not set...\\nPlease select Employee ID first..');	
			  window.location='tbemplistloga.php';
			  </script>";
		exit;
	}
	$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		$companys=@explode(",", $r['companyid']);
		$positions=@explode(",", $r['positionid']);
		$divisions=@explode(",", $r['divisionid']);
		$departments=@explode(",", $r['deptid']);
		$titles=@explode(",", $r['titleid']);
		$company=$companys[1];
		$position=$positions[1];
		$division=$divisions[1];
		$department=$departments[1];
		$title=$titles[1];
		
		$supervisor=$r['supervisor'];
		$place=$r['placeofjob'];
		$jobdesc=$r['jobdesc'];
	}
	
	if ($_POST['save']){
		$datepicker=$_POST['datepicker'];
		$certificate=$_POST['certificate'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$datepicker2=$_POST['datepicker2'];
		$certificate2=$_POST['certificate2'];
		$descr2=$_POST['descr2'];
		$imagedir=$_POST['imagedir'];
		
		//training
		$courses=$_POST['courses'];
		$datepicker1=$_POST['datepicker1'];$datepicker3=$_POST['datepicker3'];
		$type=$_POST['type'];
		$place=$_POST['place'];
		$organizer=$_POST['organizer'];
		//==================================
		save();
	}else{
		$certificate2 = $_GET['certificate'];
		$datepicker2 = $_GET['year'];
		$descr2 = $_GET['descr'];
		//echo "empid ".$empid." cer ".$certificate2." date ".$datepicker2." descr ".$descr2;
		if(!empty($datepicker2) || !empty($certificate2) || !empty($descr2)){
			$query="SELECT * FROM `tbempcertificatea` WHERE `empid`='$empid' and `certificate`='$certificate2' ";
			$query.="and `yearfr`='$datepicker2' and `descr`='$descr2'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$certificate=$r['certificate'];
			$datepicker=$r['yearfr'];
			$descr=$r['descr'];
			$imagedir=$r['imagedir'];
			$weight=intval($r['weighting']);
			$yearfr=$r['yearfr'];
			$courses=$r['topic'];
			$datepicker1=$r['datefr'];$datepicker3=$r['datetl'];
			$type=$r['typetra'];
			$place=$r['place'];
			$organizer=$r['provider'];
			
		}
	}

	function save() {
		global $keico_username;global $now;global $empid;global $datepicker;global $certificate;global $descr;global $datepicker2;
		global $certificate2;global $descr2;global $msg;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
		global $imagedir;
		global $courses;
		global $datepicker1;global $datepicker3;
		global $type;
		global $place;
		global $organizer;
			
		
		$file_name = $_FILES['image']['name'];
		$tmp_name  = $_FILES['image']['tmp_name'];
		$file_size = $_FILES['image']['size'];
		$file_type = $_FILES['image']['type'];
	  
		$file_content="";
		$filesave=", ";
	 	if (!empty($file_name)){
			if($file_type=="image/jpeg"){
				$fp = fopen($tmp_name, 'r');
				$file_content = fread($fp, $file_size);
				$file_content = mysql_real_escape_string($file_content);
				$filesave=", `imagedir`='$file_content', ";
				fclose($fp);
			}
		}
	  
	  
		if(!empty($yearfr2) || !empty($certificate2) || !empty($descr2)){
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
			
			if ($authorized==1){
				
				$query="UPDATE `tbempcertificatea` SET `updated`='$now', `username`='$keico_username',  ";
				$query.="`certificate`='$certificate', `yearfr`='$datepicker' ".$filesave."`descr`='$descr',";
				$query.="`topic`='$courses', `datefr`='$datepicker1', `datetl`='$datepicker3',`place`='$place',`typetra`='$type',`provider`='$organizer' ";
				$query.="WHERE `empid`='$empid' and `certificate`='$certificate2' ";
				$query.="and `yearfr`='$datepicker2' and `descr`='$descr2'";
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
				$query="INSERT INTO `tbempcertificatea` (`empid`, `certificate`, `yearfr`, `descr`, 
				`imagedir`,`updated`,`username`,`topic`,`datefr`,`datetl`,`typetra`,`place`,`provider`) VALUES  ";
				$query.="('$empid', '$certificate', '$datepicker', '$descr', '$file_content','$now','$keico_username',";  
				$query.="'$courses','$datepicker1','$datepicker3','$type','$place','$organizer')";
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
	 	//echo $query;
		//exit;
		$hasil=sql_query($query);    	  
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$certificate);
				}
					
				/*echo "<script language='javascript'>alert('Save process success..');window.location='tbemplogcontainera2.php?empid=$empid';</script>";*/
				echo "<script language='javascript'>alert('Save process success..');window.location='tbemplogCertificate.php?empid=$empid';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}

  	$property="style='background:#FFF' readonly='readonly'"; 
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$divisionid=$_POST['divisionid'];
	$deptid=$_POST['deptid'];
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>
<title>Employee -> Log Certificate Employee</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<link type="text/css" media="screen" rel="stylesheet" href="style/jquery-ui-1.8.16.custom.css" />
<style type="text/css">
img{border:0;}
.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
</style>

<script src="js/event_keypress.js"></script>
<script src="js/jquery-1.6.2.min.js"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js"></script>
<script language="javascript" type="text/javascript">
$(function() {
		$( "#datepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker3" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker1" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker1" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#datepicker4" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
	});
		
	function tanyasave(){
  		var empid=document.getElementById("empid").value.replace(" ","");
  
		if (empid!=""){
			if(confirm("Do yo want to save data ?")){
				return validData();
			}else{
				return false;
			}
		}else{			
			return false;
		}
	}
	
	function validData(){
		var a=document.getElementById("certificates").value;
		
		if(a.replace(" ","")==""){
			alert ("Require data is empty...");
			return false;
		}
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
</script>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Employee Certificate Log</div>
<form action="tbempcertificatea1.php" method="post" name="frmTable" enctype="multipart/form-data">
<div style="border:1px solid #CCC; width:850px; overflow:auto; margin-top:20px;">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC"><strong>Employee Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
      <tr>
        <td width="123"><strong>Emp ID</strong></td>
        <td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/>
        <input name="search" type="submit" value="  Search  " style="font-size:11px"></td>
        <td width="161"><strong>Immediate Supervisor</strong></td>
        <td><input name="supervisor" type="text" value="<?php echo $supervisor; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Full Name</strong></td>
        <td width="270"><input name="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
        <td scope="row"><strong>Place Of Job</strong></td>
        <td><input name="place" type="text" value="<?php echo $place; ?>" size="35" <?php echo $property;?>/></td>
      </tr>
      <tr>
        <td scope="row"><strong>Company</strong></td>
        <td width="270"><input name="company" type="text" value="<?php echo $company; ?>" size="40" <?php echo $property;?>/></td>
        <td><strong>Job Description</strong></td>
        <td width="270" rowspan="5" valign="top"><textarea name="jobdesc" cols="28" rows="7" <?php echo $property;?>><?php echo $jobdesc; ?></textarea></td>
      </tr>
      <tr>
        <td scope="row"><strong>Position</strong></td>
        <td width="270"><input name="position" type="text" value="<?php echo $position; ?>" size="30" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td scope="row"><strong>Division</strong></td>
        <td><input name="division" type="text" value="<?php echo $division; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="22"><strong>Department</strong></td>
        <td width="270"><input name="department" type="text" value="<?php echo $department; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td scope="row"><strong>Title</strong></td>
        <td width="270"><input name="title" type="text" value="<?php echo $title; ?>" size="40" <?php echo $property;?>/></td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td height="5" colspan="4"></td>
      </tr>
    </table>
  </div>
<div style="clear:both; height:10px;"></div>
      <div style="border:1px solid #CCC; width:850px; overflow:hidden;">
<table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="3" style="color:#F00;background:url(images/field.png);border:1px solid #CCC">Shift Change for Department</td>
        </tr>
        <tr>
          <td height="5" colspan="3"></td>
        </tr>
        <tr>
          <td width="81" height="27"><strong>Division</strong></td>
          <td colspan="2"><select name="divisionid" id="divisionid" onChange="frmTable.submit();">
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
          <td width="471"><select name="deptid" id="deptid" onChange="frmTable.submit();">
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
          <td width="278"><strong>Search</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <input name="tfind" type="text" id="tfind" style="font-size:11px" size="25" value="<?php echo $tfind;?>">
          <input name="find" type="submit" value="  find  " style="font-size:11px"></td>
        </tr>
        <tr>
			<?php
			$n1=0;
			$order=" order by `firstname`,`midname`,`lastname`";
				if ($deptid==""){
                	$qry="Select * from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and (".$deptaccessemp.") and (".$titleaccessemp.")".$order;
					$qrytotal="Select count(*) as total from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and (".$deptaccessemp.") and (".$titleaccessemp.")".$order;
					//echo $qry;
				}else{
					$qry="Select * from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and deptid='$deptid' and (".$titleaccessemp.")".$order;
					$qrytotal="Select count(*) as total from `tbempinfa` where companyid='$companyid' and divisionid='$divisionid' and deptid='$deptid' and (".$titleaccessemp.")".$order;
					//echo $qry;
				}
                $sql=sql_query($qry);
				$sql1=sql_query($qrytotal);
				$adarecord=sql_fetch_array($sql1);
				//ECHO "DATA-->".$qry;
				$a=0;
            ?>  
          <?php if($adarecord['total']>0){?>  
          <td height="27" colspan="3"><table width=100% border="0" style="border:1px solid #CCC;">
            <tr style="background:url(images/field.png)">
              <th width="53" scope="col" style="color:#000">Action</th>
              <th width="103" scope="col" style="color:#000">Employee ID</th>
              <th width="177" scope="col" style="color:#000">Name</th>
              <th width="261" scope="col" style="color:#000">Department</th>
              <th width="210" scope="col" style="color:#000">Title</th>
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
              <td style="color:#000"><?php echo $dat['titleid']?></td>
             </tr>
             <?php } ?>
          </table>
          <p style="color:#F03">Total&nbsp; <?php echo $adarecord['total']; ?>&nbsp; Users</p>
          <p><span style="border:1px solid #CCC; background:#999 width:850px; overflow:hidden">
          <input name="num1" id="num1" type="hidden" value="<?php echo $n1;?>">
          <a href="javascript:void();" onClick="checkall1();">Check All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="javascript:void();" onClick="uncheckall1();">UnCheck All</a></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
          <td height="5" colspan="3"></td>
        </tr>
      </table>
    </div>
  <div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Training Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Topic</strong></td>
        <td width="713">
        <input name="courses" type="text" id="courses" size="30" value="<?php echo $courses;?>" onKeyPress="return NotCharSpecial(event)" />
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="courses2" id="courses2" value="<?php echo $courses2; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <input type="text" name="datepicker1" id="datepicker1" value="<?php echo $datepicker1;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">&nbsp;<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker1').focus();" align="top">
        &nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;
        <input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">&nbsp;<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker3').focus();" align="top">
        <input type="hidden" name="date1" id="date1" value="<?php echo $date1; ?>"/>
        <input type="hidden" name="date2" id="date2" value="<?php echo $date2; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Type Training</strong></td>
        <td><span style="padding:0">
          <select name="typetra" id="type">
            <option value=""> ===Select One=== </option>
            <?php
			$query="select * from `tbtratypea`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){				
				$ya=(strtolower($r['trainingid'])==strtolower($type))?"selected":"";
				echo "<option value=\"".$r['trainingid']."\" $ya> ".$r['trainingname']."</option>";
			}
		?>
          </select>
        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span> </span></td>
      </tr>
      <tr>
        <td valign="top"><strong>Place</strong></td>
        <td>
        <textarea name="place" cols="35" rows="3" id="place" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:50%"><?php echo $place;?></textarea>
        <input type="hidden" name="place2" id="place2" value="<?php echo $place2; ?>"/>
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Organizer</strong></td>
        <td>
        <input name="organizer" type="text" id="organizer" size="35" value="<?php echo $organizer;?>" onKeyPress="return NotCharSpecial(event)" />
        <input type="hidden" name="organizer2" id="organizer2" value="<?php echo $organizer2; ?>"/>
        </td>
      </tr>

      <tr>
        <td height="5" colspan="2"></td>
      </tr>
    </table>
  </div>
  <div style="clear:both; height:10px;"></div>
  <span style="left:874px; position:absolute; top: 69px; width: 122px; height: 174px;">
  <table width="120" border="1" cellspacing="0" cellpadding="0">
    <tr>
      <td height="30" style="color:#F00;background:#F3F3F3;border:1px solid #CCC; text-align:center"><strong>Certificate</strong></td>
    </tr>
    <tr>
      <td style="padding:0" align="center" height="135"><img src="function_file/function_setimage.php?action=certificate&id=<?php echo $empid;?>&certificate=<?php echo $certificate;?>&tahun=<?php echo $yearfr;?>" alt="Images Certificate"  title="Images Certificate" width="100%" height="100%" style="border:#CCC 1px solid" longdesc="image/default.jpg" /></td>
    </tr>
  </table>
  </span>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Certificate Information</strong></td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123"><strong>Certificate</strong></td>
        <td width="713"><span style="border:1px solid #CCCCCC; border-top:0;">
        <!--<select name="certificate" id="certificate">
          <option value=""></option>
          <?php 
		  $query="select * from `tbtcertifica`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$comp=$r['certificid'].",".$r['descr'];
			$ya=($comp==$certificate)?"selected":"";
		    echo "<option value='$comp' $ya> $comp</option>";  
		  }
		?>
        </select>--><textarea cols="25" rows="2" id="certificate" name="certificate" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:50%"><?php echo $certificate;?></textarea>
        </span>        <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
        <input type="hidden" name="certificate2" id="certificate2" value="<?php echo $certificate2; ?>"/>
        </td>
      </tr>
      <tr>
        <td width="123"><strong>Valid Until</strong></td>
        <td width="713">
         <input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)">&nbsp;<img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">&nbsp;&nbsp;&nbsp;<span style="vertical-align:middle">
         <input type="hidden" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2; ?>"/></td>
      </tr>
      <tr>
        <td valign="top"><strong>Description</strong></td>
        <td>
        <textarea name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:50%"><?php echo $descr; ?></textarea>
        <input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
        </td>
      </tr>
      <tr>
      <td><strong>Certificate Image</strong></td>
        <td>
        <input class="textbox" type="hidden" name="MAX_FILE_SIZE" value="100000000">
        <input class="textbox" type="file" name="image" size="20">&nbsp;Max : 2 MB&nbsp;&nbsp<?php if(!empty($imagedir)){?>   <span class="quest"><a href="javascript:void();" class="linkquest" onClick="window.open('tbempcertview.php?id=<?php echo $empid;?>&certificate=<?php echo $certificate;?>&tahun=<?php echo $yearfr;?>','mywindow','resizable=1,width=750px,scrollbars=1,height=750px')">
                <img src="image/view.gif" width="18" height="18" align="center" alt="View Certificate" title="View Certificate">
                VIEW CERTIFICATE</a></span> <?php }?></td>
      </tr>
      <tr>
        <td valign="top"><strong>Weighting</strong></td>
        <td>
        <select name="weighting">
        <option value=""></option>
        <?php
			for ($i=1;$i<=4;$i++){
				if($i==$weight){$ya="selected";}else{$ya="";}
		?>
		<option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
		<?php
			}
		?>
        </select>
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
        <td height="30" style="color:#F00;background:url(images/field.png);border:1px solid #CCC"><strong>Control And Information Form</strong></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
      <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
      <input type="button" name="cancel" value="Cancel" onClick="window.location='tbemplogCertificate.php?empid=<?php echo $empid;?>'" class="button_delete">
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
</form>
</body>
</html>