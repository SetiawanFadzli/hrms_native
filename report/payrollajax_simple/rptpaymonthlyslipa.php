<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_paging.php";
	getSystem();
	$username=getMyCookies("keico_username");
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$empid=str_replace("*","",$_POST["empid"]);
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["findid"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];
		$deptid=str_replace("*","",$_POST['deptid']);
		$titleid=str_replace("*","",$_POST['titleid']);	
		$yearfr=$_POST["from_years"];
		$page=1;
	}else{	
		$deptid=getMyCookies("deptidpay");
		$titleid=getMyCookies("titleidpay");
		$yearfr=getMyCookies("yearfr");
	}
	
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	$from_years=(empty($yearfr))?date("Y"):$yearfr;
	
	if ($_POST["view"]){
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
		$yearfr=$_POST["from_years"];
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("yearfr", $yearfr);
		
		$nmdb="`hr_rpt`.`rptrekapmonthly_".$keico_username."`"; // Nama Database
		
		// Hapus tabel Rekap berdasar nama user
		$query="drop table $nmdb";
		@mysql_query($query);
		
		// Buat tabel rekap baru berdasar nama user
		$query="create table $nmdb (empid CHAR(35), name CHAR(35), deptid CHAR(35), ";
		$query.="titleid CHAR(35), maritalsts CHAR(5)";
		for ($i=1;$i<=12;$i++){
			$query.=", ".date("F", mktime(0,0,0,$i+1,0,0))." CHAR(15)";
			$desc[$i]=date("F", mktime(0,0,0,$i+1,0,0));
		} // end for i
		$query.=", THR CHAR(15), Bonus CHAR(15))";
		$desc[13]="THR";$desc[14]="Bonus";$amount[13]=encrypt(0);$amount[14]=encrypt(0);
		@mysql_query($query);
		// Cek Dept ID dan Title ID untuk pencarian
		$SQL_PARAMETER_WHERE="";
		if(!empty($empid)){$SQL_PARAMETER_WHERE.=" `empid`='$empid'";}
		if(!empty($deptid)){if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" `deptid`='$deptid'";}
		if(!empty($titleid)){if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE.=" and ";} $SQL_PARAMETER_WHERE.=" `titleid`='$titleid'";}
		
		if(!empty($SQL_PARAMETER_WHERE)){$SQL_PARAMETER_WHERE=" where".$SQL_PARAMETER_WHERE;}
		
		$Rquery="select * from `hr_emp`.`tbempinfa`".$SQL_PARAMETER_WHERE;
		$mysql=@mysql_query($Rquery);
		while($r=@mysql_fetch_array($mysql)){
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			$mysql1=@mysql_query($query);
			$dr=@mysql_fetch_array($mysql1);
			if($dr){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}		
		
			$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON 
			`tbsecdenyviewa`.`grpdenyviewa` ";
			$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[empid]' 
			AND `tbsecusernamea`.`username` = ";
			$query.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
			$mysql1=@mysql_query($query);
			$data=@mysql_fetch_array($mysql1);
			$num1=@mysql_num_rows($mysql1);
			if(strtolower($vslry) == "c"){ 
			  if($num1 > 0){ 
				  if(($data['empid']==$r['empid']) && strtolower($username)<>"admin"){
					  $vslry="c"; 	
				  }else{
					  $vslry="u"; 
				  }
			  }else{
				  $vslry="c"; 
			  }
			}
				
			if ($vslry=='c'){
				$name=$r['firstname'];
				if (!empty($r['midname'])){$name.=" ".$r['midname'];}
				if (!empty($r['lastname'])){$name.=" ".$r['lastname'];}
				
				$amount=array();
				for($i=1; $i<=14; $i++){
					$amount[$i]=0;
				}
				
				$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%' and ";
				$query.="`tbpayprocessa`.`processpay`='sly' and `tbpayprocessa`.`empid`='".$r['empid']."'order by ";
				$query.="`tbpayprocessa`.`datetl` asc";
				$mysql2=@mysql_query($query);
				while($r2=@mysql_fetch_array($mysql2)){
					$month=substr($r2['datetl'],5,2)+0;
					$amount[$month]+=floatval(decrypt($r2['netto']));
				} // end while r2
			
				$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%' and ";
				$query.="`tbpayprocessa`.`processpay`='thr' and `tbpayprocessa`.`empid`='".$r['empid']."' order by ";
				$query.="`tbpayprocessa`.`datetl` asc";
				$mysql2=@mysql_query($query);
				while($r2=@mysql_fetch_array($mysql2)){
					$amount[13]+=floatval(decrypt($r2['netto']));
				} // end while r2
			
				$query="select * from `hr_pay`.`tbpayprocessa` where `tbpayprocessa`.`datetl` like '$yearfr%' and ";
				$query.="`tbpayprocessa`.`processpay`='bns' and `tbpayprocessa`.`empid`='".$r['empid']."' order by ";
				$query.="`tbpayprocessa`.`datetl` asc";
				$mysql2=@mysql_query($query);
				while($r2=@mysql_fetch_array($mysql2)){			
					$amount[14]+=floatval(decrypt($r2['netto']));
				} // end while r2
			
				$query="insert into $nmdb (`empid`, `name`, `deptid`, `titleid`, `maritalsts`";
				for ($i=1;$i<=14;$i++){
					$query.=", `".$desc[$i]."`";
				}
				$query.=") values ('".$r['empid']."', '".$name."', '".$r['deptid']."', '".$r['titleid']."', '".$r['maritalcid'];
				$query.="'";
				for ($i=1;$i<=14;$i++){
					$query.=", '".encrypt($amount[$i])."'";
				}
				$query.=")";
				
				@mysql_query($query);
			}//endif
		} // end while r
		
		header("location:".$uri."?menu=rptpaymonthlysliparpt.php");
		exit;
	}else if($_POST["clear"]){		
		$empid="";
		$name="";
		$deptid="";
		$titleid="";	
		$from_years="";	
		
		clearMyCookies("deptidpay");
		clearMyCookies("titleidpay");
		clearMyCookies("yearfr");
	}
	
	if(empty($empid)){ $empid="*"; $name="*"; }
	if(empty($from_years)) $from_years=date("Y");	
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Monthly Rekap Slip Gaji</title>
<?php echo $grabber;?>
<script language="javascript">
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
</script>
</head>

<body id="content" <?php echo $load;?>>
<p class="title_top_content">Salary Monthly</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpaymonthlyslipa.php" runat="server" method="post">
  <div id='container'>
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" colspan="2" class="title_in_box1">Filtering Report</td>
        </tr>
        <tr>
          <td height="5" colspan="2"></td>
        </tr>
        <tr>
          <td width="123" height="27"><strong>Employee ID</strong></td>
          <td width="713">
          <input name="empid" type="text" value="<?php echo $empid; ?>" size="25" readonly="readonly" style="background:#FFF"/>
          <input type="button" name="searchemp" id="search" value="search" onClick="showFind()" />
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Name</strong></td>
          <td>
          <input name="name" type="text" id="name" size="37" readonly="readonly" value="<?php echo $name;?>" style="background:#FFF">
          </td>
        </tr>
        <tr>
          <td height="27" valign="middle"><strong>Department</strong></td>
          <td>
          <select name="deptid" id="deptid">
          <option value="">*</option>
          <?php
			$mysql=@mysql_query("select `hr_atts`.`tbtdepta`.`deptid`, `hr_atts`.`tbtdepta`.`deptname` from `hr_atts`.`tbtdepta`");
			while($r=@mysql_fetch_array($mysql)){
				$vardept=$r['deptid'].",".$r['deptname'];
				if(strtolower($vardept) == strtolower($deptid)){$ya="selected";}else{$ya="";}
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
			$mysql=@mysql_query("select * from `hr_atts`.`tbttitlea`");
			while($r=@mysql_fetch_array($mysql)){
				$vartitle=$r['titleid'].",".$r['titlename'];
				if(strtolower($vartitle) == strtolower($titleid)){$ya="selected";}else{$ya="";}
                echo "<option value=\"$vartitle\" $ya> $vartitle</option>";
			}
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td height="27"><strong>Year</strong></td>
          <td>
          <select class="textbox" name="from_years">
          <?php
			for($i=1995;$i<=date("Y");$i++){
				if($i==$from_years){$ya="selected";}else{$ya="";}
                echo "<option value=\"$i\" $ya> $i</option>";
			}
	  	  ?>
          </select class="textbox">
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
          <td height="30" class="title_in_box2">Control And Information Form</td>
        </tr>
        <tr>
          <td height="5"></td>
        </tr>
        <tr>
          <td class="asADS">
          <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="showWait();" />
          <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpaymonthlyslipa.php';">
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