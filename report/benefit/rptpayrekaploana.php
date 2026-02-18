<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$datefr_detail=getMyCookies("datefr_loan");
	$from_years=substr($datefr_detail,0,4);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];

	if (empty($from_years)){$from_years=date("Y")+0;}
	
	if ($_POST["btnview"]){
		$empid=str_replace("*","",$_POST["empid"]);
		$deptid=str_replace("*","",$_POST["dept"]);
		$titleid=str_replace("*","",$_POST["empstid"]);
		
		if (!empty($deptid)) setMyCookies("deptid_loan", $deptid);
		if (!empty($titleid)) setMyCookies("titleid_loan", $titleid);
		
		$from_years=$_REQUEST["from_years"];		
		
		$datefr=$from_years;
		if (!empty($datefr)){setcookie("datefr_loan", $datefr, time()+60*60*24*100,"/");}
		
		$nmdb="`rptrekaploan_".$keico_username."`"; // Nama Database
		
		// Hapus tabel Rekap berdasar nama user
		$query="drop table $nmdb";
		@mysql_query($query);
		
		// Buat tabel rekap baru berdasar nama user
		$query="create table $nmdb (empid CHAR(35), name CHAR(35), deptid CHAR(35), titleid CHAR(35)";
		$mysql=@mysql_query("select * from `tbpayloanlsta`");
		$num=0;
		$varloan=array();
		while($r=@mysql_fetch_array($mysql)){
			if (!empty($r['loantype'])){
				$num++;
				$varloan[$num]=str_replace(" ","_",$r['loantype']);
				$query.=", ".$varloan[$num]." DOUBLE";
			}
		} // end while r
		$query.=")";
		@mysql_query($query);
		
		// Cek Dept ID dan Title ID untuk pencarian
		$SQL_PARAMETER_WHERE="";
		if(!empty($empid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.empid='$empid'";}		
		
		if(!empty($empid)){
			if(!empty($deptid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.deptid='$deptid'";}
		}else{
			if(!empty($deptid)){$SQL_PARAMETER_WHERE.=" `tbempinfa`.deptid='$deptid'";}
		}
		
		if(!empty($empid) || !empty($deptid)){
			if(!empty($titleid)){$SQL_PARAMETER_WHERE.=" and `tbempinfa`.titleid='$titleid'";}
		}else{
			if(!empty($titleid)){$SQL_PARAMETER_WHERE.=" `tbempinfa`.titleid='$titleid'";}
		}		
		
		if (!empty($SQL_PARAMETER_WHERE)){
			$SQL_PARAMETER_WHERE=" WHERE".$SQL_PARAMETER_WHERE;
		}
		
		$desc=array();
		$query="select * from `tbempinfa`";
		$query.=$SQL_PARAMETER_WHERE;
		$mysql=@mysql_query($query);
		while($r=@mysql_fetch_array($mysql)){
			$idemp=$r['empid'];
			$nmemp=$r['firstname'];
			if (!empty($r['midname'])){$nmemp.=" ".$r['midname'];}
			if (!empty($r['lastname'])){$nmemp.=" ".$r['lastname'];}
			$idtitles=explode(",",$r['deptid']);
			$iddepts=explode(",",$r['titleid']);
			$idtitle=$idtitles[1];
			$iddept=$iddepts[1];
			for ($i=1;$i<=$num;$i++){
				$varloan[$i]=str_replace("_"," ",$varloan[$i]);
				$query="select SUM(`tbpayloantrka`.payamnt) as ttl from `tbpayloantrka` where ";
				$query.="`tbpayloantrka`.empid='".$r['empid']."' and `tbpayloantrka`.loantype='".$varloan[$i];
				$query.="' and `tbpayloantrka`.dtofpay like '$datefr%' and `tbpayloantrka`.processed='c'";
				$mysql2=@mysql_query($query);
				$r2=@mysql_fetch_array($mysql2);
				$ttl[$i]=$r2['ttl'];
			} // end for i
			
			$query="insert into $nmdb values ('$idemp', '$nmemp', '$idtitle', '$iddept'";
			for ($i=1;$i<=$num;$i++){
				$ttl[$i]=(empty($ttl[$i]))?0:$ttl[$i];
				$query.=", ".$ttl[$i];
			} // end for i
			$query.=")";
			@mysql_query($query);			
		} // end while r
		
		header("location:$uri?menu=rptpayrekaploanarpt.php?years_date=$datefr");
		exit;
	} // end if action=process
	
  	$empid=(empty($_GET['empid']))?"*":$_GET['empid'];
	$mysql=@mysql_query("select `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname` from `tbempinfa` where `tbempinfa`.`empid`='$empid'");
	$r=@mysql_fetch_array($mysql);
	if ($r){
		$name=$r[0];
		if($r[1]!=""){$name.=" ".$r[1];}
		if($r[2]!=""){$name.=" ".$r[2];}
	}else{
		$name="";
	}
	
	$name=(empty($_GET['name']))?"*":$_GET['name'];
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Process Details Rekap Slip Gaji</title>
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
</script>
</head>

<body>
<p class="title_top_content">Salary Details</p>
<table border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="596" style="padding:0"><table width="600" border="0" cellspacing="2" cellpadding="2">
      <form name="frmSlip" action="<?php echo $uri; ?>?menu=rptpayrekaploana.php" runat="server" method="post">
        <tr>
          <td width="116"class="asADS"><strong>Employee ID</strong></td>
          <td width="770">
          <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly="readonly" style="background:#FFF"/>
          <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&callphp=<?php echo $uri; ?>
          __menu=rptpayrekaploana.php'"/>
          </td>
        </tr>
        <tr>
          <td class="asADS"><strong>Name</strong></td>
          <td>
          <input type="text" name="name" value="<?php echo $name; ?>" readonly="readonly" size="32" style="background:#FFF"/>
          </td>
        </tr>
        <tr>
          <td class="asADS"><strong>Company</strong></td>
          <td>
          <select name="companyid" id="companyid">
          <option value="">*</option>
          <?php
			  $mysql=@mysql_query("select * from `tbtcompanya`");
			  while($r=@mysql_fetch_array($mysql)){
				  $varcom=$r['companyid'].",".$r['companyname'];
				  if($varcom == $company){$ya="selected";}else{$ya="";}
				  echo "<option value=\"$varcom\" $ya> $varcom</option>";
			  }
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td class="asADS"><strong>Division</strong></td>
          <td>
          <select name="divisionid" id="divisionid">
          <option value="">*</option>
          <?php
			  $mysql=@mysql_query("select * from `tbtdivisiona`");
			  while($r=@mysql_fetch_array($mysql)){
				  $vardiv=$r['divisionid'].",".$r['divisionname'];
				  if($vardiv == $division){$ya="selected";}else{$ya="";}
				  echo "<option value=\"$vardiv\" $ya> $vardiv</option>";
			  }
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td class="asADS"><strong>Department</strong></td>
          <td>
          <select name="deptid" id="deptid">
          <option value="">*</option>
          <?php
			  $mysql=@mysql_query("select `tbtdepta`.`deptid`, `tbtdepta`.`deptname` from `tbtdepta`");
			  while($r=@mysql_fetch_array($mysql)){
				  $vardept=$r['deptid'].",".$r['deptname'];
				  if($vardept == $dept){$ya="selected";}else{$ya="";}
				  echo "<option value=\"$vardept\" $ya> $vardept</option>";
			  }
		  ?>
          </select>
          </td>
        </tr>
        <tr>
          <td class="asADS"><strong>Title</strong></td>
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
          <td class="asADS"><strong>Year Process</strong></td>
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
          <td height="40">&nbsp;</td>
          <td>
          <input type="submit" name="btnview" id="btnview" value="  process  " />
          <input type="button" name="btnclear" id="btnclear" value="   clear   " onClick="frmSlip.action='rptpayrekapslipa.php';document.frmSlip.submit();" />
          </td>
        </tr>
      </form>
    </table></td>
    <td width="340" valign="top" style="padding:0"><table border="1" id="tbemplanguagea2">
      <tr>
        <td height='25' bgcolor="#F3F3F3" colspan="3"><strong>Calculation List</strong></td>
      </tr>
      <tr bgcolor="#F3F3F3">
        <td width="75" height='25' align="center"><b>Date From</b></td>
        <td width="75" align="center"><b>Date Until</b></td>
      </tr>
      <?php
//***** TABLE LIST *************************************************************************
// hitung total halaman
$valuemenu="tbemplanguagea.php";

$Rlimit=10;
$page=@$_GET['page'];
if (empty($page)){
  $position=1;
  $page=1;
}else{
  $position=($page * $Rlimit)-$Rlimit+1;
}

$Rcount=0;
$n=0;

$sqlquery="SELECT * FROM `tbpayprocessa` order by `processpay`, `datetl` desc";
$Rquery=@mysql_query($sqlquery);
while($data=@mysql_fetch_array($Rquery)){
  if($datetl != $data['datetl']){
	  $datetl = $data['datetl']; $Rcount++;
	  $inccolor+=1; $modcolor=$inccolor%2;

	  if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  {	
	  	$n++;
?>
      <tr id='list<?php echo $n;?>' onMouseOver="changeBG('list<?php echo $n;?>', 1);" onMouseOut="changeBG('list<?php echo $n;?>', 0);">
        <?php	  
		if(strtolower($data['processpay'])=="sly"){
			$slr="Salary Slip";
		}else if(strtolower($data['processpay'])=="bns"){
			$slr="Bonus";
		}else if(strtolower($data['processpay'])=="thr"){
			$slr="THR";
		}
		
		echo"<td>".$data['datefr']."<br></td>";
		echo"<td>".$data['datetl']."<br></td>";
		echo"<tr>";
	  }
  }
}
?>
      </table>
      <br />
    <?php
$Rpages=ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";

// link ke halaman sebelumnya Prev
if($page > 1){
  $prev=$page - 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev\"><< Prev </a>";
}else{
  echo " << Prev ";
}

// menampilkan halaman 1 2 3 4 5 ...
for ($i=1; $i <=$Rpages;$i++){
  if($i != $page){
    echo "<a href=\"$_SERVER[PHP_SELF]?page=$i\"> $i </a>";
  }else{
    echo (" $i ");
  }
}

// menampilkan halaman berikutnya Next
if($page < $Rpages){
  $next=$page + 1;
  echo "<a href=\"$_SERVER[PHP_SELF]?page=$next\"> Next >> </a>";
}else{
  echo " Next >>";
}
?></td>
  </tr>
</table>

<p>&nbsp;</p>
</body>
</html>