<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";	
	require ("function_file/function_getdate.php");
	//include "function_file/function_CekAccess.php";	
	getSystem();

	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$username=getMyCookies('keico_username');
		
	if(strtolower($keico_username) == "everyone"){
		setMyCookies("empidcookies", getMyCookies("keico_empid"));
		header("location:tbempinfa.php");
		exit;
	}
	
	$y=substr($now, 0, 4) + 0;
	$m=substr($now, 5, 2) + 0;
	$d=substr($now, 8, 2) + 0;
	
	if($_GET["action"]=="edit"){
		setMyCookies("empidcookies", $_GET["id"]);
		
		echo "<script language='javascript'>window.location='tbempinfa.php'</script>";
	}
	if(intval($_GET["page"])>0){
		$page=intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if ($_GET['action']=='delete'){
		$empid=$_GET['empid'];
		$nocontract=$_GET['nocontract'];
		$category=$_GET['category'];
		$date2=$_GET['date2'];
		$date3=$_GET['date3'];
		$now=date('Y-m-d');
		
		$update=@mysql_query("update `hr_emp`.`tbempappointltra` set flags='1',datetl='$now', updated='$now', 
		username='$keico_username' where empid='$empid' and nocontract='$nocontract' and datefr='$date2' and datetl='$date3' and `category`='$category'");
		
		//update ke tbempinfa		
		$update=@mysql_query("update `hr_emp`.`tbempinfa` set resigndate='$now',empstsid='3,Not Active',updated='$now', 
		username='$keico_username',resign_aktif='' where empid='$empid'");
		
	}
	function clearCOOKIES(){
		clearMyCookies("empidcookies");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Notification -> Employment Contract</title>
<link type="text/css" media="screen" rel="stylesheet" href="style/style.css" />
<script language="javascript">
function changeBG(IDSelect, IDEvent){
	if(parseInt(IDEvent) == 1){
		document.getElementById(IDSelect).style.background="#F9F9F9";
	}else{
		document.getElementById(IDSelect).style.background="#FFFFFF";
	}
}


function gotoLink(varParam, varPage){
		var linkPage='';
		
		if(varPage == 'addcontract'){linkPage='.php?action=addcontract';
		}else if(varPage == 'viewcontract'){linkPage='ntfemp6year.php?action=selectuser2';}
		
		window.location=linkPage + "?" + varParam;
}//end function gotolink
	
function deleteRCD(varParam, varPage){
	if(confirm("Are you sure want to end contract?!")){
		window.location='ntfemp6yea.php?action=delete&form=' + varPage + "&" + varParam;
	}
}
function clickIMG(linkdirect){
	window.location=linkdirect;
}
	
</script>

<style type="text/css">
	td{
		font-size:10px;	
	}
	
	td a:link, td a:visited{
		text-decoration:none;
		color:#00F;
		font-weight:700;
	}
	
	td a:hover{
		text-decoration:none;
		color:#306;
	}
</style>
</head>

<body>
<p style="width:100%; line-height:30px; background:#F9F9F9; border-bottom:2px double #CCCCCC; text-align:center;"><span style='font-weight: bold;color: #900;'>Employment &gt; 6 Year and Multiples</span></p>
<br />
<form name="frmEMP" method="post" action="ntfemp6year.php?page=1">
<table width="100%" border="1" cellpadding="2" cellspacing="2" id="ntfemp6year">
  <tr bgcolor="#F3F3F3"><br>
	<td width="5%"  height="25"><b>Seting</b></td>
    <td width="4%" style="text-align:center;"><b>No.</b></td>    
    <td width="8%"><b>Employee ID</b></td>
    <td width="19%"><b>Full Name</b></td>
    <td width="10%">Position</td>
    <td width="19%"><b>Division</b></td>
    <td width="11%"><b>Department</b></td>
    <td width="9%" align="center"><b>Total Work</b></td>
    <td width="15%" align="center"><b>Join Date</b></td>
  </tr>
  <?php
    $n=0;
  	$Rlimit=15;	
	$position=($page * $Rlimit)-$Rlimit+1;
		
	$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$username);
	$JUMLAH = 0;
	$n=0;
	$YEAR = date("Y-m-d", mktime(0,0,0, date("m")+1, date("d"), date("Y")));
	$SELECT_YEAR = "SELECT TIMESTAMPDIFF(YEAR,`tbempinfa`.`hiredate`,'$YEAR') as JUMLAH_YEAR, `tbempinfa`.`empid`, `tbempinfa`.`firstname`, 
	`tbempinfa`.`midname`, `tbempinfa`.`lastname`, `tbempinfa`.`positionid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, `tbempinfa`.`hiredate` from 
	`hr_emp`.`tbempinfa`";
	//echo $SELECT_YEAR;
	$CEK_YEAR = @mysql_query($SELECT_YEAR);
	while($DATA = @mysql_fetch_array($CEK_YEAR)){
		$ADA_YEAR = $DATA['JUMLAH_YEAR'];
		if($ADA_YEAR >= 6){
			if($ADA_YEAR%6==0){
				$JUMLAH++;
				$inccolor+=1; 
				if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
	  			{						
					$n++;
					$EMPID = $DATA['empid'];
					$EMPLOYNAME = $DATA['firstname']." ".$DATA['midname']." ".$DATA['lastname'];
					
					$POSISI = explode(",", $DATA['positionid']);
					$POSITIONID = $POSISI[1];
	
					$DIVIS = explode(",", $DATA['divisionid']);
					$DIVISIONID= $DIVIS[1];
					
					$DEPART = explode(",", $DATA['deptid']);
					$DEPARTMENT= $DEPART[1];
					
					$TOTAL_WORK = $DATA['JUMLAH_YEAR'];
					$HIRE_DATE = $DATA['hiredate'];
						
			
  ?>
  <tr  onMouseOver="changeBG('listemp<?php echo $n;?>', 1);" onMouseOut="changeBG('listemp<?php echo $n;?>', 0)" id="listemp<?php echo $n;?>">
  	<td align="center" style="padding:0"><a href="javascript:void();" class="linkquest" onClick="clickIMG('ntfemp6year.php?action=edit&id=<?php echo $EMPID;?>');"><img src="image/view.gif" width="18" height="18" align="center" alt="Lihat Employee" title="Lihat Employee">
</a></td>
    <td style="text-align:center;"><?php echo $n."<br/>";?></td>    
    <td><?php echo $EMPID."<br/>";?></td>    
    <td><?php echo $EMPLOYNAME."<br/>";?></td>
    <td><?php echo $POSITIONID."<br/>";?></td>
    <td><?php echo $DIVISIONID."<br/>";?></td>
    <td><?php echo $DEPARTMENT."<br/>"?> </td>
    <td align="center" style="color:#F00;"><?php echo $TOTAL_WORK."<br/>"?> </td>
    <td align="center" style="color:#F00;"><?php echo $HIRE_DATE."<br/>";?></td>
  </tr>
  <?php
				}
  			}
		}
	}
?>
</table>
</form>
<?php	
	$Rcount=$JUMLAH;
	$Rpages=ceil($Rcount/$Rlimit);	
	$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
	$PagingPage->PrintLinkPage();
?>
<div style="line-height:50px;">
<a href="main.php" target="_parent" style="text-decoration:none; font-weight:bold; color:#F00" onMouseOver="this.style.color='#00F'" onMouseOut="this.style.color='#F00'">Back To First Page</a>
</div>
</body>
</html>