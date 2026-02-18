<?php
  	include "function_file/function_paging.php";
	include "function_file/function_getsys.php";
	include "function_file/function_processa.php";
	getSystem();

	clearCOOKIES();//reset cookies title
	$valuemenu="rptaprinconca.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="KEY PERFORMANCE INDICATOR REPORT";
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	
	$username=getMyCookies("keico_username");
	$viewgraphics=0;

	//cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
	if (strtolower($username)!="admin"){
		$str="select * from `tbsecusernamea` where username='$username'";
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys);
		$empid=$dtsec['empid'];	
		setAction();
	}
	
	if($arrmenuread[$fndmenu]!="c"){header("location:rptaprinconca.php");exit();}	
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";		
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		setAction();
	}
	
	if($_GET['action'] =='change'){
		getPOST();
	}

	if ($_POST['viewgraphics']){
		$viewgraphics=1;
	}


	$Rfound=0;
	$sqlquery1="SELECT * FROM `tbapredita` WHERE `companyid`='$company'";
	$sqlquery2="  AND `divisionid`='$division'"; $sqlquery22="  AND `divisionid`=''";
	$sqlquery3=" AND `deptid`='$dept'"; $sqlquery33=" AND `deptid`=''";
	$sqlquery4=" AND `titleid`='$title'"; $sqlquery44=" AND `titleid`=''";

	$Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery3.$sqlquery4);
	while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery3.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery33.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery22.$sqlquery33.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==1) { 
		$sqlquery="SELECT * FROM `tbapredita` WHERE `aprid`='$aprid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$aprname=$data['aprname'];
			$aprdescr=$data['aprdescr'];
			$durationid=$data['durationid'];
			$direction=$data['companyid']." -> ".$data['divisionid']." -> ".$data['deptid']." -> ".$data['titleid'];
		}
	}

	$graphdatepicker2=($graphdatepicker2==""?date("Y-m-d"):$graphdatepicker2);
	if ($graphdatepicker==""){
		if ($durationid=="monthly") {$graphdatepicker=date("Y-m-d", strtotime('-2 month'));
		}else{$graphdatepicker=date("Y-m-d", strtotime('-3 year'));}
	}

	$graphdatepicker2YY=(int)substr($graphdatepicker2,0,4); //mengambil tahun
	$graphdatepickerYY=(int)substr($graphdatepicker,0,4); //mengambil tahun


	function clearCOOKIES(){
		clearMyCookies("titleidatts");
		clearMyCookies("companyid");
		clearMyCookies("name");
		clearMyCookies("divisi");
		clearMyCookies("deptid");		
	}
	function setAction(){
		global $requestid;global $empid;global $name;global $company;global $division;global $dept;
		global $title;global $position; global $countemp;
		
		//$empid=$_GET["empid"];
		$query="select `empid` from `tbempinfa`";		
		$mysql=sql_query($query);
		$countemp=sql_num_rows($mysql);

		$query="select * from `tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		$name=$row['firstname'];
		$name.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company=$row['companyid'];
		$position=$row['positionid'];
		$division=$row['divisionid'];
		$dept=$row['deptid'];
		$title=$row['titleid'];
	}

function getPOST(){		
		global $empid; global $name;
		global $title; global $dept; global $company; global $division; global $position;
		global $graphdatepicker; global $graphdatepicker2;
		
		$empid=$_POST["empid"];
		$name=$_POST["name"];

		$title=$_POST['title'];
		$dept=$_POST['dept'];
		$company=$_POST['company'];
		$division=$_POST['division'];
		$position=$_POST['position'];
		$graphdatepicker=$_POST['graphdatepicker'];
		$graphdatepicker2=$_POST['graphdatepicker2'];
		
		
 	} //end function getPOST(){
$ArrComp=Cek_Access_Comp($keico_username);
$ArrDiv=Cek_Access_Div($keico_username);
$ArrDept=Cek_Access_Dept($keico_username);
$ArrTitle=Cek_Access_Title($keico_username);


?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>
<?php echo $grabber;?>
<script language="javascript" type="text/javascript">

	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="block";
		wait.top="75px";
		content.display="none";
		container.display="none";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}

	$(function() {
		$( "#graphdatepicker" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#graphdatepicker" ).datepicker( "option", "showAnim", "slideDown" );
		
		$( "#graphdatepicker2" ).datepicker({ 
			changeYear:true,                        
    		changeMonth:true,
			dateFormat: 'yy-mm-dd'
		});
		
		$( "#graphdatepicker2" ).datepicker( "option", "showAnim", "slideDown" );
	});


</script>


</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Incongruity Report</p>
<form method="POST" name="frmTable" action="<?php echo $uri;?>?menu=rptaprinconca.php&action=change">
<div id="container">
    <div style="border:1px solid #CCC; width:auto; overflow:auto">
      <table width="100%" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="4" class="title_in_box1">Sorting Method</td>
        </tr>
        <tr>
          <td height="5" colspan="4"></td>
        </tr>
        <tr>
          <td width="107" height="25"><strong>Employee ID</strong></td>
          <td width="351" ><input name="empid"  type="text" id="empid" value="<?php echo $empid; ?>" size="22">
            <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" /></td>
          <td colspan="2"><?php if ($aprid!=""){echo $aprid." - ".$aprname;}else{echo "";} ?></td>
        </tr>
        <tr>
          <td width="107" height="25"><strong>Name</strong></td>
          <td width="351" ><input name="name"  type="text" id="name" value="<?php echo $name; ?>" size="34" readonly="readonly" style="background:#FFF"/></td>
          <td width="111"><strong>Description</strong></td>
          <td width="392" rowspan="2" valign="top"><textarea name="aprdescr" cols="55" readonly="readonly" id="aprdescr" style="background:#FFF"><?php echo $aprdescr; ?></textarea></td>
        </tr>
        <tr>
          <td height="25"><strong>Position</strong></td>
          <td>
            <?php if ($empid==""){?>
            <select name="position" id="position">
              <option value=""></option>
              <?php 		

//***************************************************************************************
				$sqlquery="SELECT * FROM `tbtpositiona` ORDER BY `grade` desc";
				$Rquery=sql_query($sqlquery);
				$n=0;
				while($data=sql_fetch_array($Rquery)){
					$n++;
					$arrPos[$n]=$data['positionid'].",".$data['descr'];
				}
//***************************************************************************************

				for($i=1;$i<=count($arrPos);$i++){ 
					$pos=$arrPos[$i];
					$ya=(strtolower($pos) == strtolower($position))?"selected":"";
					echo "<option value=\"$pos\" $ya> $pos</option>";
				} 

			?>
            </select>
            <?php }else{?>
          <input name="position" readonly="readonly"  type="text" id="position" size="35" value="<?php echo $position;?>" style="background:#FFF"/>
          <?php } ?></td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td width="107" height="25"><strong>Company</strong></td>
          <td><?php if ($empid==""){?>
            <select name="company" id="company" onChange="frmTable.submit();">
              <option value=""></option>
             <?php

				$comp= explode(",",$companyids);
				
				if (!empty($companyids)){
					$query2="select * from `tbtcompanya` where companyid='$comp[0]'";
				}else{
					$query2="select * from `tbtcompanya`";
				}
				
				$mysql=sql_query($query2);
              
				while($data=sql_fetch_array($mysql)){
				
				$compName=$data['companyname'];
				
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyids))?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			}
            ?>
            </select>
            <?php }else{?>
            <input name="company" readonly="readonly"  type="text" id="company" size="35" value="<?php echo $company;?>" style="background:#FFF"/>
            <?php } ?></td>
          <td><strong>Duration</strong></td>
          <td valign="top"><input name="durationid"  type="text" id="durationid" style="background:#FFF" value="<?php echo $durationid; ?>" size="34" readonly="readonly"/></td>
        </tr>
        <tr>
          <td height="25"><strong>Division</strong></td>
          <td><?php if ($empid==""){?>
            <select name="division" id="division" onChange="frmTable.submit();">
              <option value=""></option>
              <?php 
              $query="select * from `tbtdivisiona` where branchfrid ='$companyids'";
              $mysql=sql_query($query);
              while($r=sql_fetch_array($mysql)){
                $div=$r['divisionid'].",".$r['divisionname'];
                $ya=($div==$division)?"selected":"";
                echo "<option value='$div' $ya> $div</option>";  
              }
            ?>
            </select>
            <?php }else{?>
            <input name="division" readonly="readonly"  type="text" id="division" size="35" value="<?php echo $division;?>" style="background:#FFF"/>
            <?php } ?></td>
          <td>&nbsp;</td>
          <td valign="top">&nbsp;</td>
        </tr>
        <tr>
          <td height="25"><strong>Department</strong></td>
          <td><?php if ($empid==""){?>
            <select name="dept" id="dept" onChange="frmTable.submit();">
              <option value=""></option>
              <?php 
              $query="select * from `tbtdepta` where `branchfrid`='$division' and `companyid`='$company' ";
              $mysql=sql_query($query);
              while($r=sql_fetch_array($mysql)){
                $dpt=$r['deptid'].",".$r['deptname'];
                $ya=($dpt==$dept)?"selected":"";
                echo "<option value='$dpt' $ya> $dpt</option>";  
              }
            ?>
            </select>
            <?php }else{?>
            <input name="dept" readonly="readonly"  type="text" id="dept" size="35" value="<?php echo $dept;?>" style="background:#FFF"/>
            <?php } ?></td>
          <td>&nbsp;</td>
          <td valign="top">&nbsp;</td>
        </tr>
        <tr>
          <td height="25"><strong>Title</strong></td>
          <td><?php if ($empid==""){?>
            <select name="title" id="title" >
              <option value=""></option>
              <?php 		
              $query="SELECT * FROM `tbttitlea` where `branchfrid`='$dept' order by `titleid` asc";
              $mysql=sql_query($query);
              while($r=sql_fetch_array($mysql)){
                $ttl=$r['titleid'].",".$r['titlename'];
                $ya=($ttl==$title)?"selected":"";
                echo "<option value='$ttl' $ya> $ttl </option>";  
              }
            ?>
            </select>
            <?php }else{?>
            <input name="title" readonly="readonly"  type="text" id="title" size="35" value="<?php echo $title;?>" style="background:#FFF"/>
            <?php } ?></td>
          <td><strong>From</strong></td>
          <td valign="top"><?php
				if(strtolower($keico_username)!="everyone"){
			?>
            <input name="graphdatepicker" type="text" id="graphdatepicker" style="background:#FFF" onFocus="this.select();" value="<?php echo $graphdatepicker;?>" size="15" readonly="readonly"/>
            <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('graphdatepicker').focus();" onMouseOver="this.style.cursor='pointer'">
            <?php
				}else{
					echo "<input type=\"text\" name=\"graphdatepicker\" size=\"22\" value=\"$graphdatepicker\" style=\"background:#FFF;\" readonly />";
				}
		    ?>
            <?php
				if(strtolower($keico_username)!="everyone"){
			?>
            <input name="graphdatepicker2" type="text" id="graphdatepicker2" style="background:#FFF" onFocus="this.select();" value="<?php echo $graphdatepicker2;?>" size="15" readonly="readonly"/>
            <img src="image/iconCalendar.gif" alt="" width="20" height="20" align='top' onClick="document.getElementById('graphdatepicker2').focus();" onMouseOver="this.style.cursor='pointer'">
          <?php
				}else{
					echo "<input type=\"text\" name=\"graphdatepicker2\" size=\"22\" value=\"$graphdatepicker2\" style=\"background:#FFF;\" readonly />";
				}
		    ?></td>
        </tr>
        <tr>
          <td height="25">&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td valign="top">&nbsp;</td>
        </tr>
        <tr>
          <td height="25"><input type="submit" name="viewgraphics" class="button_add" value="View Report" id="viewgraphics"></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td valign="top"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input type="hidden" name="countemp" id="countemp" value="<?php echo $countemp;?>" />
          </span></td>
        </tr>
      </table>
    </div>
  </left>
</p>
</p>

<?php

if ($viewgraphics==1){

	$name=array("A","A","B","C","D","E","F","G","H");
	$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 

?>
	<table width="955" border="1">
<?php

$empcount=0;
if ($empid!="") {
	$empsqlquery="select `empid`,`firstname`,`lastname` from `tbempinfa` where `empid`='$empid'";
}else{
	$empsqlquery="select `empid`,`firstname`,`lastname` from `tbempinfa`";
}
$empRquery=sql_query($empsqlquery);
while($empdata=sql_fetch_array($empRquery)){
	$empid=$empdata['empid'];
	$empname=$empdata['firstname']." ".$empdata['lastname'];
	setAction();

//***************************************************************************
//***************************************************************************


	$Rfound=0;
	$sqlquery1="SELECT * FROM `tbapredita` WHERE `companyid`='$company'";
	$sqlquery2="  AND `divisionid`='$division'"; $sqlquery22="  AND `divisionid`=''";
	$sqlquery3=" AND `deptid`='$dept'"; $sqlquery33=" AND `deptid`=''";
	$sqlquery4=" AND `titleid`='$title'"; $sqlquery44=" AND `titleid`=''";

	$Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery3.$sqlquery4);
	while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery3.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery2.$sqlquery33.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==0) { $Rquery=sql_query($sqlquery1.$sqlquery22.$sqlquery33.$sqlquery44);
		while($data=sql_fetch_array($Rquery)){
		$Rfound=1; $aprid=$data['aprid'];
		}
	}

	if ($Rfound==1) { 
		$sqlquery="SELECT * FROM `tbapredita` WHERE `aprid`='$aprid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$aprname=$data['aprname'];
			$aprdescr=$data['aprdescr'];
			$durationid=$data['durationid'];
			$direction=$data['companyid']." -> ".$data['divisionid']." -> ".$data['deptid']." -> ".$data['titleid'];
		}
	}

	$graphdatepicker2=($graphdatepicker2==""?date("Y-m-d"):$graphdatepicker2);
	if ($graphdatepicker==""){
		if ($durationid=="monthly") {$graphdatepicker=date("Y-m-d", strtotime('-2 month'));
		}else{$graphdatepicker=date("Y-m-d", strtotime('-3 year'));}
	}

	$graphdatepicker2YY=(int)substr($graphdatepicker2,0,4); //mengambil tahun
	$graphdatepickerYY=(int)substr($graphdatepicker,0,4); //mengambil tahun


//***************************************************************************
//***************************************************************************


?>
  <tr>
    <td width="52" align="left" valign="middle" bgcolor="#F9F9F9"><left><p>No.</p></left></td>
    <td width="158" align="left" valign="middle" bgcolor="#F9F9F9">Emp. ID / Name</td>
    <td width="195" align="left" valign="middle" bgcolor="#F9F9F9">Appraisal</td>
    <td width="44" align="left" valign="middle" bgcolor="#F9F9F9">Year</td>
    <td width="44" align="left" valign="middle" bgcolor="#F9F9F9">Sub</td>
    <td width="254" align="left" valign="middle" bgcolor="#F9F9F9">Indicator</td>
    <td width="180" align="left" valign="middle" bgcolor="#F9F9F9">Score/Threshold/Target</td>
  </tr>

<?php	
//AWAL DARI PROSES GRAFIK KPI *****************************************************************************
	//Pencarian Score
	$y=0;
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
		$y++; $n=0; $datatahun[$y]="";
		$query="SELECT * FROM `tbapr_kpia` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
		//if ($y==7) {echo $yy." SQL ".$query." ---- ";}
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$n++;
			$kpiscore[$y][$n]=explode(",",$r['score']);
			array_unshift($kpiscore[$y][$n], "0");
  		}
		if ($n==0) { $datatahun[$y]="available"; }
	}
	//Akhir Pencarian Score

	$y=0;
    $inconccount=0;
    $tblinconccount=0;
	$yyy=0;
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
	  $y++;
	  if ($datatahun[$y]=="available"){
				$tblinconccount++;
				$inconccount++;
		?>
              	<tr>
		<?php
				if ($inconccount==1) { 
			  		$empcount++;
		?>
                	<td align="left" valign="top"><?php echo $empcount."."; ?></td>
                	<td align="left" valign="top"><?php echo $empid."<BR>".$empname; ?></td>
        <?php 	}else{ ?>
           	    	<td align="left" valign="top"></td>
                	<td align="left" valign="top"></td>
       	<?php 	} ?>
        <?php if ($tblinconccount==1) { ?>
		        	<td align="left" valign="top">Key Performance Indicator</td>
        <?php }else{ ?>
                	<td align="left" valign="top"></td>
        <?php } ?>
    <td width="44" align="left" valign="middle"><?php echo $yy; ?></td>
    <td width="44" align="left" valign="middle"></td>
    <td width="254" align="left" valign="middle">Data not available</td>
    <td width="180" align="left" valign="middle"></td>
  </tr>
<?php		  
	  }else{
	  // Ambil dari tabel tbapredita_kpi
	  //************************* Belum di filter tahun dan bulan
	  $sqlquery="SELECT * FROM `tbapredita_kpi` WHERE `aprid`='$aprid' order by `numberapr` asc";
	  $Rquery=sql_query($sqlquery);
	  $counttable=sql_num_rows($Rquery);
	  $n=0;
	  $ttl_kpivalue[$y]=0;
	  $ttl_kpiweight[$y]=0;
	  while($data=sql_fetch_array($Rquery)){
		$n++;

		$numberapr[$y][$n]=$data['numberapr'];
		$subweightapr[$y][$n]=$data['subweightapr'];
	    $ttl_kpiweight[$y]+=$subweightapr[$y][$n];
		$indicatorapr[$y][$n]=$data['indicatorapr'];
		$arrindicatorapr=explode(",",$data['indicatorapr']);
		$idkpi[$y][$n]=$arrindicatorapr[0];
		$namekpi[$y][$n]=$arrindicatorapr[1];

		$i=0;
		$ttl_kpisubweight[$y][$n]=0;
		$ttl_kpiadequacyvalue[$y][$n]=0;
		$ttl_kpisubvalue[$y][$n]=0;
		$Tidkpi=$idkpi[$y][$n];
		
		//************************* Belum di filter tahun dan bulan
		$query="select `descrkpi` from `tbaprkpilista` where `idkpi`='$Tidkpi'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$kpidescr[$n]=$r["descrkpi"];
		} //from while

	    //************************* Belum di filter tahun dan bulan
		$query="select * from `tbaprkpia` where `idkpi`='$Tidkpi' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
		$mysql=sql_query($query);
		$countquest[$y][$n]=sql_num_rows($mysql);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$kpiindicator[$y][$n][$i]=$r["kpiindicator"];
			$kpimainarea[$y][$n][$i]=$r["kpimainarea"];
			$kpiweight[$y][$n][$i]=$r["kpiweight"];
			$kpitarget[$y][$n][$i]=$r["kpitarget"];
			$kpiunit[$y][$n][$i]=$r["kpiunit"];
			$kpiadequacy[$y][$n][$i]=$r["kpiadequacy"];
			$ttl_kpisubweight[$y][$n]+=$kpiweight[$y][$n][$i];
			$kpiscorevalue[$y][$n][$i]=($kpiscore[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
			$kpiadequacyvalue[$y][$n][$i]=($kpiadequacy[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
			$ttl_kpisubvalue[$y][$n]+=$kpiscorevalue[$y][$n][$i];
			$ttl_kpiadequacyvalue[$y][$n]+=$kpiadequacyvalue[$y][$n][$i];
			if ($kpiscore[$y][$n][$i]<$kpiadequacy[$y][$n][$i]) {
				$tblinconccount++;
				$inconccount++;
		?>
              	<tr>
		<?php
				if ($inconccount==1) { 
			  		$empcount++;
		?>
                	<td align="left" valign="top"><?php echo $empcount."."; ?></td>
                	<td align="left" valign="top"><?php echo $empid."<BR>".$empname; ?></td>
        <?php 	}else{ ?>
           	    	<td align="left" valign="top"></td>
                	<td align="left" valign="top"></td>
       	<?php 	} ?>
        <?php if ($tblinconccount==1) { ?>
		        	<td align="left" valign="top">Key Performance Indicator</td>
        <?php }else{ ?>
                	<td align="left" valign="top"></td>
        <?php } ?>
		<?php 
				if ($yy!=$yyy) { 
					$yyy=$yy;
					$subyy=1;
		?>
                	<td align="left" valign="top"><?php echo $yy; ?></td>
                	<td align="left" valign="top"><?php echo $subyy; ?></td>
        <?php 	}else{ 
					$subyy++;
		?>
                	<td align="left" valign="top"></td>
                	<td align="left" valign="top"><?php echo $subyy; ?></td>
       	<?php 	} ?>
                <td align="left" valign="top"><?php echo $kpiindicator[$y][$n][$i]; ?></td>
                <td align="left" valign="top"><?php echo $kpiscore[$y][$n][$i]." / ".$kpiadequacy[$y][$n][$i]." / ".$kpitarget[$y][$n][$i]; ?></td>
              </tr>
            
	    <p>
		    <?php
			}// if ($kpiscore[$y][$n][...

		} //from while
	  } //from while
	  }//if ($datatahun[$y]...
	} //from for $y

//AWAL DARI PROSES GRAFIK COMPETENCY *****************************************************************************
	//Pencarian Score
	$y=0;
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
		$y++; $n=0; $datatahun[$y]="";
		$query="SELECT * FROM `tbapr_compa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$n++;
			$compscore[$y][$n]=explode(",",$r['score']);
			array_unshift($compscore[$y][$n], "0");
  		}
		if ($n==0) { $datatahun[$y]="available"; }
	}

	//Akhir Pencarian Score
	$y=0;
	$tblinconccount=0;
	$yyy=0;
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
	  $y++;
	  if ($datatahun[$y]=="available"){
				$tblinconccount++;
				$inconccount++;
		?>
              	<tr>
		<?php
				if ($inconccount==1) { 
			  		$empcount++;
		?>
                	<td align="left" valign="top"><?php echo $empcount."."; ?></td>
                	<td align="left" valign="top"><?php echo $empid."<BR>".$empname; ?></td>
        <?php 	}else{ ?>
           	    	<td align="left" valign="top"></td>
                	<td align="left" valign="top"></td>
       	<?php 	} ?>
        <?php if ($tblinconccount==1) { ?>
		        	<td align="left" valign="top">Competency</td>
        <?php }else{ ?>
                	<td align="left" valign="top"></td>
        <?php } ?>
    <td width="44" align="left" valign="middle"><?php echo $yy; ?></td>
    <td width="44" align="left" valign="middle"></td>
    <td width="254" align="left" valign="middle">Data not available</td>
    <td width="180" align="left" valign="middle"></td>
  </tr>
<?php		  
	  }else{
	  // Ambil dari tabel tbapredita_comp
	  //************************* Belum di filter tahun dan bulan
	  $sqlquery="SELECT * FROM `tbapredita_comp` WHERE `aprid`='$aprid' order by `numberapr` asc";
	  $Rquery=sql_query($sqlquery);
	  $counttable=sql_num_rows($Rquery);
	  $n=0;
	  $ttl_compvalue[$y]=0;
	  while($data=sql_fetch_array($Rquery)){
		$n++;

		$numberapr[$y][$n]=$data['numberapr'];
		$subweightapr[$y][$n]=$data['subweightapr'];
		$indicatorapr[$y][$n]=$data['indicatorapr'];
		$arrindicatorapr=explode(",",$data['indicatorapr']);
		$idcomp[$y][$n]=$arrindicatorapr[0];
		$namecomp[$y][$n]=$arrindicatorapr[1];

		$i=0;
		$Tidcomp=$idcomp[$y][$n];
		
		//************************* Belum di filter tahun dan bulan
		$query="select `descrcomp` from `tbaprcomplista` where `idcomp`='$Tidcomp'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$compdescr[$n]=$r["descrcomp"];
		} //from while

		$ttl_subcompvalue[$y][$n]=0;

	    //************************* Belum di filter tahun dan bulan
		$query="select * from `tbaprcompa` where `idcomp`='$Tidcomp' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
		$mysql=sql_query($query);
		$countquest[$y][$n]=sql_num_rows($mysql);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$askdesc[$y][$n][$i]=$r["askdesc"];
			$choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
			$weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
			switch ($compscore[$y][$n][$i]){
				case "a":
						$compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicea"];
						$compvalue[$y][$n][$i]=$r["weighta"];
						break;
				case "b":
						$compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choiceb"];
						$compvalue[$y][$n][$i]=$r["weightb"];
						break;
				case "c":
						$compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicec"];
						$compvalue[$y][$n][$i]=$r["weightc"];
						break;
				case "d":
						$compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choiced"];
						$compvalue[$y][$n][$i]=$r["weightd"];
						break;
				case "e":
						$compeval[$y][$n][$i]="(".$compscore[$y][$n][$i].") ".$r["choicee"];
						$compvalue[$y][$n][$i]=$r["weighte"];
						break;

			}
			$ttl_subcompvalue[$y][$n]+=$compvalue[$y][$n][$i];
			
			if ($compvalue[$y][$n][$i]<=2) {
			$tblinconccount++;

				$inconccount++;
		?>
              	<tr>
		<?php
				if ($inconccount==1) { 
			  		$empcount++;
		?>
                	<td align="left" valign="top"><?php echo $empcount."."; ?></td>
                	<td align="left" valign="top"><?php echo $empid."<BR>".$empname; ?></td>
        <?php 	}else{ ?>
           	    	<td align="left" valign="top"></td>
                	<td align="left" valign="top"></td>
       	<?php 	} ?>
        <?php if ($tblinconccount==1) { ?>
		        	<td align="left" valign="top">Competency</td>
        <?php }else{ ?>
                	<td align="left" valign="top"></td>
        <?php } ?>
		<?php 
				if ($yy!=$yyy) { 
					$yyy=$yy;
					$subyy=1;
		?>
                	<td align="left" valign="top"><?php echo $yy; ?></td>
                	<td align="left" valign="top"><?php echo $subyy; ?></td>
        <?php 	}else{ 
					$subyy++;
		?>
                	<td align="left" valign="top"></td>
                	<td align="left" valign="top"><?php echo $subyy; ?></td>
       	<?php 	} ?>
                <td align="left" valign="top"><?php echo $askdesc[$y][$n][$i]; ?></td>
                <td align="left" valign="top"><?php echo $compeval[$y][$n][$i]; ?></td>
              </tr>
            
	    <p>
		    <?php



				
				
			}
			
		} //from while
	  } //from while
	  }//if ($datatahun[$y]...
	} //from for $y

	$countyear=$y;
	$ttl_compvalue[$y]=0;
	for ($n=1;$n<=$counttable;$n++) {
		$ttl_compvalue[$y]+=($ttl_subcompvalue[$y][$n]/$counttable*20/$countquest[$y][$n]);
	}
		
?>
</p>

<?php  // Ambil dari tabel tbapredita_comp
//AKHIR DARI PROSES GRAFIK  COMPETENCY *****************************************************************************
?>


<?php
//AWAL DARI PROSES GRAFIK QUESTIONER *****************************************************************************
	//Pencarian Score
	$y=0;
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
		$y++; $n=0; $datatahun[$y]="";
		$query="SELECT * FROM `tbapr_quisa` WHERE `empid`='$empid' AND substring(assessmentdate,1,4)='$yy' order by `numberapr` asc";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$n++;
			$quisscore[$y][$n]=explode(",",$r['score']);
			array_unshift($quisscore[$y][$n], "0");
  		}
		if ($n==0) { $datatahun[$y]="available"; }
	}
	//Akhir Pencarian Score

	$y=0;
	$tblinconccount=0;
	$yyy=0;
	for ($yy=$graphdatepickerYY;$yy<=$graphdatepicker2YY;$yy++) {
	  $y++;
	  if ($datatahun[$y]=="available"){
				$tblinconccount++;
				$inconccount++;
		?>
              	<tr>
		<?php
				if ($inconccount==1) { 
			  		$empcount++;
		?>
                	<td align="left" valign="top"><?php echo $empcount."."; ?></td>
                	<td align="left" valign="top"><?php echo $empid."<BR>".$empname; ?></td>
        <?php 	}else{ ?>
           	    	<td align="left" valign="top"></td>
                	<td align="left" valign="top"></td>
       	<?php 	} ?>
        <?php if ($tblinconccount==1) { ?>
		        	<td align="left" valign="top">Questioner</td>
        <?php }else{ ?>
                	<td align="left" valign="top"></td>
        <?php } ?>
    <td width="44" align="left" valign="middle"><?php echo $yy; ?></td>
    <td width="44" align="left" valign="middle"></td>
    <td width="254" align="left" valign="middle">Data not available</td>
    <td width="180" align="left" valign="middle"></td>
  </tr>
<?php		  
	  }else{
	  // Ambil dari tabel tbapredita_quis
	  //************************* Belum di filter tahun dan bulan
	  $sqlquery="SELECT * FROM `tbapredita_quis` WHERE `aprid`='$aprid' order by `numberapr` asc";
	  $Rquery=sql_query($sqlquery);
	  $counttable=sql_num_rows($Rquery);
	  $n=0;
	  $ttl_quisvalue[$y]=0;
	  while($data=sql_fetch_array($Rquery)){
		$n++;

		$numberapr[$y][$n]=$data['numberapr'];
		$subweightapr[$y][$n]=$data['subweightapr'];
		$indicatorapr[$y][$n]=$data['indicatorapr'];
		$arrindicatorapr=explode(",",$data['indicatorapr']);
		$idquis[$y][$n]=$arrindicatorapr[0];
		$namequis[$y][$n]=$arrindicatorapr[1];

		$i=0;
		$Tidquis=$idquis[$y][$n];
		
		//************************* Belum di filter tahun dan bulan
		$query="select `descrquis` from `tbaprquislista` where `idquis`='$Tidquis'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$quisdescr[$n]=$r["descrquis"];
		} //from while

		$ttl_subquisvalue[$y][$n]=0;

	    //************************* Belum di filter tahun dan bulan
		$query="select * from `tbaprquisa` where `idquis`='$Tidquis' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
		$mysql=sql_query($query);
		$countquest[$y][$n]=sql_num_rows($mysql);
		while($r=sql_fetch_array($mysql)){
			$i++;
			$askdesc[$y][$n][$i]=$r["askdesc"];
			$choice[$y][$n][$i]=$r["choicea"].",".$r["choiceb"].",".$r["choicec"].",".$r["choiced"].",".$r["choicee"];
			$weight[$y][$n][$i]=$r["weighta"].",".$r["weightb"].",".$r["weightc"].",".$r["weightd"].",".$r["weighte"];
			switch ($quisscore[$y][$n][$i]){
				case "a":
						$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicea"];
						$quisvalue[$y][$n][$i]=$r["weighta"];
						break;
				case "b":
						$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiceb"];
						$quisvalue[$y][$n][$i]=$r["weightb"];
						break;
				case "c":
						$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicec"];
						$quisvalue[$y][$n][$i]=$r["weightc"];
						break;
				case "d":
						$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choiced"];
						$quisvalue[$y][$n][$i]=$r["weightd"];
						break;
				case "e":
						$quiseval[$y][$n][$i]="(".$quisscore[$y][$n][$i].") ".$r["choicee"];
						$quisvalue[$y][$n][$i]=$r["weighte"];
						break;

			}
			$ttl_subquisvalue[$y][$n]+=$quisvalue[$y][$n][$i];
			

			if ($quisvalue[$y][$n][$i]<=2) {
				$inconccount++;
				$tblinconccount++;
		?>
              	<tr>
		<?php
				if ($inconccount==1) { 
			  		$empcount++;
		?>
                	<td align="left" valign="top"><?php echo $empcount."."; ?></td>
                	<td align="left" valign="top"><?php echo $empid."<BR>".$empname; ?></td>
        <?php 	}else{ ?>
           	    	<td align="left" valign="top"></td>
                	<td align="left" valign="top"></td>
       	<?php 	} ?>

        <?php 	if($tblinconccount==1) { ?>
		        	<td align="left" valign="top">Questioner</td>
        <?php	 }else{ ?>
                	<td align="left" valign="top"></td>
        <?php 	} ?>

		<?php 
				if ($yy!=$yyy) { 
					$yyy=$yy;
					$subyy=1;
		?>
                	<td align="left" valign="top"><?php echo $yy; ?></td>
                	<td align="left" valign="top"><?php echo $subyy; ?></td>
        <?php 	}else{ 
					$subyy++;
		?>
                	<td align="left" valign="top"></td>
                	<td align="left" valign="top"><?php echo $subyy; ?></td>
       	<?php 	} ?>
                <td align="left" valign="top"><?php echo $askdesc[$y][$n][$i]; ?></td>
                <td align="left" valign="top"><?php echo $quiseval[$y][$n][$i]; ?></td>
              </tr>
            
		<?php
			}
			
			
			
		} //from while
	  } //from while
	  }//if ($datatahun[$y]...
	} //from for $y

	
	$countyear=$y;
	$ttl_quisvalue[$y]=0;
	for ($n=1;$n<=$counttable;$n++) {
		$ttl_quisvalue[$y]+=($ttl_subquisvalue[$y][$n]/$counttable*20/$countquest[$y][$n]);
	}
		
	} //Akhir dari While Empid 
?>
    </table>
		    
<?php

} //if ($viewgraphics==1) 
//AKHIR DARI PROSES GRAFIK QUESTIONER *****************************************************************************

?>

  <p>
   <?php if ($viewgraphics==2){ ?>
		<script language="Javascript1.2">
		<!--
		var message = "Print";
		function printpage() {
		window.print();  
		}

		document.write("<a href=\"#\" onClick=\"printpage()\">print</a>");

		//-->
		</script>

<?php
	}//if ($viewgraphics==2) 
?>
  </p>	


</div>

<?php printListEmp("frmTable");?>
</form>
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>