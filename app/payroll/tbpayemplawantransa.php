<?php
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	getSystem();

	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	if (!empty($companyids)){$companyid=$companyids;}
	//============================
	$empid=str_replace("*","",$_POST["empid"]);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$load="onLoad='changePeriode()'";
	if(isset($_GET['limits'])){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}
	if($_GET['action']=="findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$page=1;
	}else if($_GET["action"]=="change"){
		$empid=$_POST["empid"];	
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$category=$_POST["category"];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
	}

	if (isset($_POST['view']))
	{	
	
		$empid=$_POST["empid"];	
		$companyid=$_POST['companyid'];
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		
		$where="";
		if (strlen($empid)>=2)  $where=" `tbempinfa`.`empid`='$empid'";
		if (strlen($companyid)>=2){
			if ($where==""){
				$where="`tbempinfa`.`companyid`='$companyid'";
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
	
	
		$csv_output="";
		$query="select `tbempinfa`.`taxid`,`tbempinfa`.`empid`,`tbempinfa`.`firstname`,`tbempinfa`.`midname`,`tbempinfa`.`lastname`,
		`tbemppersinfa`.`address1`,`tbemppersinfa`.`hometelp`,`tbemppersinfa`.`postcode1` from `tbempinfa` inner join `tbemppersinfa` 
		on (`tbempinfa`.`empid`=`tbemppersinfa`.`empid`) ".($where<>''?" where ".$where ."":'')." order by `tbempinfa`.`empid`";
		$mys=sql_query($query);	
		$csv_output="NPWP Lawan Transaksi;Nama Lawan Transaksi;Alamat;Telepon;Kode Pos\r\n";	
		while ($rowr = sql_fetch_array($mys)) {
			if (strlen($rowr['taxid'])>=11){
				$csv_output .= $rowr['taxid'].";".$rowr['empid'].";".$rowr['firstname']." ".$rowr['midname']." ".$rowr['lastname'].";".$rowr['address1'].";".$rowr['hometelp'].";".$rowr['postcode1']."\r\n";
			}
		}
		 
		//convert_query($query);
		$filename = "filename_".date("d-m-Y_H-i",time());
		 
		header("Content-type: application/vnd.ms-excel");
		header("Content-disposition: csv" . date("Y-m-d") . ".csv");
		header( "Content-disposition: filename=".$filename.".csv");
		 
		print $csv_output;
		 
		exit;
		
	}
	$query="select * from `tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($empid)){$empid="*";$name="*";} 
		
	if(empty($from_month)) $from_month=date("m"); 
	if(empty($from_years)) $from_years=date("Y"); 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	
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
<p class="title_top_content">Export Employee (Lawan Transaksi)</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=tbpayemplawantransa.php" method="post">
<div id='container'>
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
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
          <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyids;
			$comp= explode(",",$companyids);
			$i=0;
			
			if (!empty($companyids)){
				$sqlquery="SELECT * FROM `tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $compName</option>";
				}
			}
		?>
        </select>
        </span></td>
      </tr>
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `tbtdepta` where `companyid`='$companyid' ";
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
        </select>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Title</strong></td>
        <td>
          <select name="titleid" id="titleid">
            <option value="">*</option>
            <?php 
			$sqlquery="SELECT * FROM `tbttitlea` where `branchfrid`='$deptid' and `companyid`='$companyid' ";
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$titleName=$data['titlename'];
				$titles=$data['titleid'].','.$data['titlename'];
				$iso=array_search($titleName,$ArrTitle);
				if($iso){
					$ya=(strtolower($titles) == strtolower($titleid))?"selected":"";
					echo "<option value='$titles' $ya> ".$data['titlename']."</option>";
				}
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
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
        <input type="submit" name="view" id="view" value="Export" onClick="return validData();" class="button_add" />
        <input type="button" name="clear" id="clear" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=tbpayemplawantransa.php';" class="button_delete" />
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