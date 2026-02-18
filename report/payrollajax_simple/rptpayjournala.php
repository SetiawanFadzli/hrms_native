<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
  	$empid=(empty($_GET['empid']))?"*":$_GET['empid'];
	$mysql=@mysql_query("select * from `hr_emp`.`tbempinfa` where `hr_emp`.`tbempinfa`.`empid`='$empid'");
	$r=@mysql_fetch_array($mysql);
	if ($r){
		$name=$r['firstname'];
		if($r['midname']!=""){$name.=" ".$r['midname'];}
		if($r['lastname']!=""){$name.=" ".$r['lastname'];}
	}else{
		$name="*";
	}
	
	$date_month=substr($date_slip,5,2)+0;
	$date_years=substr($date_slip,0,4)+0;
	if($date_month==0){$date_month=date("m")+0;}
	if($date_years==0){$date_years=date("Y");}
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Payment Journal</title>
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
<p class="title_top_content">Payment Journal</p>
<table border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="396" style="padding:0" valign="top"><table width="450" border="0" cellspacing="2" cellpadding="2">
      <form action="<?php echo $uri; ?>?menu=rptpayjournalarpt.php" method="post" name="frmJournal" id="frmJournal" runat="server">
        <tr>
          <td width="120"class="asADS"><strong>Employee ID</strong></td>
          <td>
          <input type="text" name="empid" id="empid" value="<?php echo $empid;?>" readonly="readonly" style="background:#FFF"/>
          <input type="button" name="searchemp" id="search" value="search" onClick="window.location='tblstempinfa.php?action=finduser&amp;callphp=rptpayjournala.php'"/>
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
			  $mysql=@mysql_query("select * from `hr_atts`.`tbtcompanya`");
			  while($r=@mysql_fetch_array($mysql)){
				  $varcom=$r['companyid'].",".$r['companyname'];
				  if(strtolower($varcom) == strtolower($company)){$ya="selected";}else{$ya="";}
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
			  $mysql=@mysql_query("select * from `hr_atts`.`tbtdivisiona`");
			  while($r=@mysql_fetch_array($mysql)){
				  $vardiv=$r['divisionid'].",".$r['divisionname'];
				  if(strtolower($vardiv) == strtolower($division)){$ya="selected";}else{$ya="";}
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
			  $mysql=@mysql_query("select `hr_atts`.`tbtdepta`.`deptid`, `hr_atts`.`tbtdepta`.`deptname` from `hr_atts`.`tbtdepta`");
			  while($r=@mysql_fetch_array($mysql)){
				  $vardept=$r['deptid'].",".$r['deptname'];
				  if(strtolower($vardept) == strtolower($dept)){$ya="selected";}else{$ya="";}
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
          <td class="asADS"><strong>From</strong></td>
          <td>
          <select class="textbox" name="from_month">
          <?php
			  for($i=1;$i<=12;$i++){
				  if($i==$date_month){$ya="selected";}else{$ya="";}
				  $no=(strlen($i)==1)?"0".$i:$i;
				  echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			  }
          ?>
          </select class="textbox">
          <select class="textbox" name="from_years">
          <?php
			  for($i=1995;$i<=date("Y");$i++){
				  if($i==$date_years){$ya="selected";}else{$ya="";}
				  echo "<option value=\"$i\" $ya> $i</option>";
			  }
		  ?>
          </select class="textbox">
          </td>
        </tr>
        <tr>
          <td height="40">&nbsp;</td>
          <td>
          <input type="submit" name="btnview" id="btnview" class="button_add" value="Process" />
          <input type="button" name="btnclear" id="btnclear" value="Clear" onClick="frmJournal.action='<?php echo $uri; ?>?menu=rptpayjournala.php';document.frmJournal.submit();" />
          </td>
        </tr>
      </form>
    </table></td>
    <td width="496" valign="top" style="padding:0"><table border="1" id="tbemplanguagea2">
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

$sqlquery="SELECT * FROM `hr_pay`.`tbpayprocessa` order by `processpay`, `datetl` desc";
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
</body>
</html>