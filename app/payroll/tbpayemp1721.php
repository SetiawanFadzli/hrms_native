<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();
	
	$empid=str_replace("*","",$_POST["empid"]);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$load="onLoad='changePeriode()'";
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$companyid=$_POST['companyid'];
		$deptid=$_POST['deptid'];	
		$titleid=$_POST['titleid'];
		$page=1;
	}
	
	if (isset($_POST['view']))
	{	
		$empid=$_GET["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$companyid=$_POST['companyid'];
		$deptid=$_POST['deptid'];	
		$titleid=$_POST['titleid'];
		$rectification=$_POST['rectification'];
		
		
		$csv_output="";		
		$where="";
		if ($rectification=="")$rectification=0;//pembetulan
		if (strlen($empid)>=2)  $where=" `tbempinfa`.`empid`='$empid'";
		if (strlen($companyid)>=2){
			if ($where==""){
				$where=" `tbempinfa`.`companyid`='$companyid'";
			}else{
				$where=" and `tbempinfa`.`companyid`='$companyid'";
			}
		}
		
		if (strlen($deptid)>=2){
			if ($where==""){
				$where=" `tbempinfa`.`deptid`='$deptid'";
			}else{
				$where=" and `tbempinfa`.`deptid`='$deptid'";
			}
		}
		
		if (strlen($titleid)>=2){
			if ($where==""){
				$where=" `tbempinfa`.`titleid`='$titleid'";
			}else{
				$where=" and `tbempinfa`.`titleid`='$titleid'";
			}
		}
		
		if($_POST['data']==1){
			
			$filename = "1721T_".date("d-m-Y_H-i",time());
			$query="select * from `tbempinfa`".($where<>''?" where ".$where ."":'')." order by `tbempinfa`.`empid`";
			$mys=@mysql_query($query);	
			
			$csv_output="Masa Pajak;Tahun Pajak;Pembetulan;NPWP Pegawai;Nama Pegawai;Kode Status;Jumlah Tanggungan\r\n";	
			while ($rowr = mysql_fetch_array($mys)) {
				if (strlen($rowr['taxid'])>=11){
					$sql="select * from `tbempinfh` where `empid`='$rowr[empid]' and `updated`<='".$from_years."-".$from_month."-01'";
					$ms=@mysql_query($sql);
					$rowf=@mysql_fetch_array($ms);
					//status di pajak 1=TK  2=K   3=K/I   4=PH(pisah harta)    5=HB					
					if (strtolower($rowf['maritalcid'])=="1,s0")$strstatus="1";
					if (strtolower($rowf['maritalcid'])=="2,k0")$strstatus="2";					
					if (strtolower($rowf['maritalcid'])=="3,k1")$strstatus="2";					
					if (strtolower($rowf['maritalcid'])=="4,k2")$strstatus="2";
					if (strtolower($rowf['maritalcid'])=="5,k3")$strstatus="2";
					if (strtolower($rowf['maritalcid'])=="6,tk1")$strstatus="4";
					if (strtolower($rowf['maritalcid'])=="7,tk2")$strstatus="4";
					if (strtolower($rowf['maritalcid'])=="8,tk3")$strstatus="4";
					
					$sql="select * from `tbemppersinfh` where `empid`='$rowr[empid]' and `updated`<='".$from_years."-".$from_month."-01'";
					$ms=@mysql_query($sql);
					$rowfp=@mysql_fetch_array($ms);
					
					$csv_output .= $from_month.";".$from_years.";".$rectification.";".$rowr['taxid'].";".$rowr['firstname']." ".$rowr['midname']." ".$rowr['lastname'].";".$strstatus.";".$rowfp['numofchild']."\r\n";
				}
			}
		}else if ($_POST['data']==2){
			$filename = "1721II_".date("d-m-Y_H-i",time());
			$query="select `tbempinfa`.`taxid`,`tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,
			`tbemppersinfa`.`address1`,`tbemppersinfa`.`hometelp`,`tbemppersinfa`.`postcode1` from `tbempinfa` inner join `tbemppersinfa` 
			on (`tbempinfa`.`empid`=`tbemppersinfa`.`empid`) ".($where<>''?" where ".$where ."":'')." order by `tbempinfa`.`empid`";
			$mys=@mysql_query($query);	
			$csv_output="NPWP Lawan Transaksi;Nama Lawan Transaksi;Alamat;Telepon;Kode Pos\r\n";	
			while ($rowr = mysql_fetch_array($mys)) {
				if (strlen($rowr['taxid'])>=11){
					$csv_output .= $rowr['taxid'].";".$rowr['empid'].";".$rowr['firstname']." ".$rowr['midname']." ".$rowr['lastname'].";".$rowr['address1'].";".$rowr['hometelp'].";".$rowr['postcode1']."\r\n";
				}
			}
		}
		
		header("Content-type: application/vnd.ms-excel");
		header("Content-disposition: csv" . date("Y-m-d") . ".csv");
		header( "Content-disposition: filename=".$filename.".csv");
		 
		print $csv_output;
		 
		exit;
		
	}
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid)){$empid="*";$name="*";} 
		
	if(empty($from_month)) $from_month=date("m"); 
	if(empty($from_years)) $from_years=date("Y"); 
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Slip Gaji</title>
<?php echo $grabber; ?>
<script language="javascript">
	function validData(){
		var a=document.getElementById("category").value.replace(" ", "");
		if(a == ""){
			alert("Select category first..");
			return false;
		}
		
		return showWait();
	}
	
	function changeBG(varID, varEvent){
		var IDBG=document.getElementById(varID);
		
		if (parseInt(varEvent)==1){
			IDBG.style.background="#F5F5F5";
		}else{
			IDBG.style.background="#FFFFFF";
		}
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
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Export Employee 1721 T &amp; 1721 - II</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpayemp1721.php" method="post">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Filtering Export</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="123" height="27"><strong>Employee ID</strong></td>
        <td width="713">
        <input name="empid" type="text" value="<?php echo $empid; ?>" size="25" readonly style="background:#FFF"/>
        <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" />
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Name</strong></td>
        <td>
        <input name="name" type="text" id="name" size="37" readonly value="<?php echo $name;?>" style="background:#FFF">
        </td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Company</strong></td>
        <td><span style="padding:0">
          <select name="companyid" id="companyid">
            <option value="">*</option>
            <?php 
				$sqlquery="SELECT * FROM `tbtcompanya` order by `branchfr`, `branchfrid` asc";
				$Rquery=@mysql_query($sqlquery);
				while($data=@mysql_fetch_array($Rquery)){ 
					$company=$data['companyid'].','.$data['companyname'];
					$ya=(strtolower($company)== strtolower($companyid))?"selected":"";
					echo "<option value=\"$company\" $ya> $company</option>";
				} 
			?>
          </select>
        </span></td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid">
        <option value="">*</option>
        <?php
			$mysql=@mysql_query("select `tbtdepta`.`deptid`, `tbtdepta`.`deptname` from `tbtdepta`");
			while($r=@mysql_fetch_array($mysql)){
				$vardept=$r['deptid'].",".$r['deptname'];
				if($vardept==$deptid){$ya="selected";}else{$ya="";}
                echo "<option value=\"$vardept\" $ya> $vardept</option>";
			}
		?>
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Title</strong></td>
        <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php
			$mysql=@mysql_query("select * from `tbttitlea`");
			while($r=@mysql_fetch_array($mysql)){
				$vartitle=$r['titleid'].",".$r['titlename'];
				if($vartitle==$titleid){$ya="selected";}else{$ya="";}
                echo "<option value=\"$vartitle\" $ya> $vartitle</option>";
			}
		?>
            </select>
          </td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Month</strong></td>
        <td><select class="textbox" name="from_month">
          <?php
	  	for($i=1;$i<=12;$i++){
			if($i==$from_month) $ya="selected"; else $ya="";
      		echo "<option value=\"$i\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";      
		}
		?>
        </select class="textbox">
          <select class="textbox" name="from_years">
            <?php
	  	for($i=1995;$i<=date("Y") + 1;$i++){
			if($i==$from_years) $ya="selected"; else $ya="";
            echo "<option value=\"$i\" $ya> $i</option>";			
		}
		?>
          </select class="textbox"></td>
      </tr>
      <tr>
        <td height="27" scope="row"><span id="result_box" lang="en">Correction</span></td>
        <td><input name="rectification"  type="text" id="rectification" size="3" maxlength="2"></td>
      </tr>
      <tr>
        <td height="27" scope="row"><strong>Data</strong></td>
        <td><input name="data" type="radio" id="radio" value="1" checked>
          1721-T&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <input type="radio" name="data" id="radio2" value="2">
1721-II</td>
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
        <input type="submit" name="view" id="view" class="button_add" value="Export" onClick="return validData();" />
        <input type="button" name="clear" id="clear" class="button_delete" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=tbpayemp1721.php';">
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
<div id="wait" style="position:absolute; display: none; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>