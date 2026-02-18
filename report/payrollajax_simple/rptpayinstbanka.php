<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_terbilang.php";
  	include "function_file/function_crypt.php";
  	include "function_file/function_paging.php";
	require_once "php_writeexcel-0.3.0/class.writeexcel_workbook.inc.php";
    require_once "php_writeexcel-0.3.0/class.writeexcel_worksheet.inc.php";
	
	getSystem();	
	$username=getMyCookies("keico_username");
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	//buat dapetin company
	$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	
	if ($_POST['export']){
		$fname = tempnam("/tmp", "borma.xls"); //membuka sebuah file baru diletakkan dalam /tmp
		$workbook = &new writeexcel_workbook($fname); //workbook diberinama
		$worksheet = &$workbook->addworksheet(); //nambah worksheet
		 
		//tulis
		$empid=$_POST["empid"];	
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$bank=$_POST['bank'];
		
		$empid=str_replace("*","",$empid);
		$dept=str_replace("*","",$deptid);
		$title=str_replace("*","",$titleid);
		$bank=str_replace("*","",$bank);
		
		$q="select * from `hr_atts`.`tbtcutoffa`";
		$s=sql_query($q);
		$res=sql_fetch_array($s);
			$start1_daily =$res['start1_daily'];
			$end1_daily=$res['end1_daily'];
			$start2_daily = $res['start2_daily'];
			$end2_daily=$res['end2_daily'];
			$cut1=$res['start_monthly'];
			$cut2=$res['end_monthly'];
			
		if (strtolower($category) == "2,daily"){
			if ($periode=="1"){
				
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
				$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
			}else if ($periode=="2"){
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
				$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
			}else{
				$datepicker="0000-00-00";
				$datepicker2="0000-00-00";
			}
		}else if (strtolower($category) == "1,monthly"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		}
		
		if (!empty($companyid)){
			if (!empty($SQL_WHERE_STATEMENT)){
				$SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`companyid`='$companyid'";
			}else {
			    $SQL_WHERE_STATEMENT.="`tbempinfa`.`companyid`='$companyid'";
			}
		}
		
		if (!empty($empid)){
		    $SQL_WHERE_STATEMENT="`tbempinfa`.`empid`='$empid'"; 
		}
				
		if (!empty($dept)){
			if (!empty($SQL_WHERE_STATEMENT)) {
				$SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`deptid`='$dept'";
			}else {
			    $SQL_WHERE_STATEMENT="`tbempinfa`.`deptid`='$dept'";
			}
		}
		
		if (!empty($title)){
			if (!empty($SQL_WHERE_STATEMENT)){
				$SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`titleid`='$title'";
			}else {
			    $SQL_WHERE_STATEMENT.="`tbempinfa`.`titleid`='$title'";
			}
		}
		
		if ($category!=""){
			if (!empty($SQL_WHERE_STATEMENT)) $SQL_WHERE_STATEMENT.=" AND ";
			$SQL_WHERE_STATEMENT.=" `tbempinfa`.`empcatid` ='$category'";
		}
		
		if (!empty($bank)){			
			if (!empty($SQL_WHERE_STATEMENT)) {
				$SQL_WHERE_STATEMENT.=" AND (`tbpayprocessa`.`bankid`='$bank' or `tbpayprocessa`.`bankid2`='$bank' or
											 `tbpayprocessa`.`bankid3`='$bank')";
			} else {
				
			$SQL_WHERE_STATEMENT.="(`tbpayprocessa`.`bankid`='$bank' or `tbpayprocessa`.`bankid2`='$bank' or `tbpayprocessa`.`bankid3`='$bank')";
			}
		}
		
		
		if (!empty($SQL_WHERE_STATEMENT)) $SQL_WHERE_STATEMENT.=" AND";
			$SQL_WHERE_STATEMENT.="  `tbpayprocessa`.`datefr` = '$datepicker' AND `tbpayprocessa`.`datetl` = '$datepicker2' and ( `tbpayprocessa`.`accnumber2` <>'' or `tbpayprocessa`.`accnumber3` <>'' or `tbpayprocessa`.`accnumber` <>'')";
			
		
		// akhir module pencarian
		
		// memasukan data
		$selectinproc="`tbpayprocessa`.`empid`, `tbpayprocessa`.`name`, ";
		$selectinproc.="`tbpayprocessa`.`bankid`, `tbpayprocessa`.`accnumber`, ";
		$selectinproc.="`tbpayprocessa`.`accname`, `tbpayprocessa`.`salrypertrans`, ";
		$selectinproc.="`tbpayprocessa`.`bankamount`, `tbpayprocessa`.`bankid2`, ";
		$selectinproc.="`tbpayprocessa`.`accnumber2`, `tbpayprocessa`.`accname2`, ";
		$selectinproc.="`tbpayprocessa`.`salrypertrans2`, `tbpayprocessa`.`bankamount2`, ";
		$selectinproc.="`tbpayprocessa`.`bankid3`, `tbpayprocessa`.`accnumber3`, ";
		$selectinproc.="`tbpayprocessa`.`accname3`, `tbpayprocessa`.`salrypertrans3`, ";
		$selectinproc.="`tbpayprocessa`.`bankamount3`,";
		$selectinproc.="`tbpayprocessa`.`netto`,`tbpayprocessa`.`name`";
		
		
		$selectinemp="`tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, ";
		$selectinemp.="`tbempinfa`.`titleid`,`tbempinfa`.`typesalary`";
		
		$query="select ".$selectinproc.",".$selectinemp." from `hr_pay`.`tbpayprocessa` ";
		$query.="inner join `hr_emp`.`tbempinfa` on `tbpayprocessa`.`empid`=`tbempinfa`.`empid`";
		$query.=" where ".$SQL_WHERE_STATEMENT;

		$sql=sql_query($query);
		$n=0;
		$jumlah=0; $ttl_emp=0;
		while($r=sql_fetch_array($sql)){
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			$sql1=sql_query($query);
			$dr=sql_fetch_array($sql1);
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
			$sql1=sql_query($query);
			$data=sql_fetch_array($sql1);
			$num1=sql_num_rows($sql1);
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
				$n++;
				$banks1=explode(",",$r['bankid']);
				$accname1=$r['accname'];
				$accnumber1=$r['accnumber'];
				$nominal1=decrypt($r['bankamount']);
				$banks2=explode(",",$r['bankid2']);
				$accname2=$r['accname2'];
				$accnumber2=$r['accnumber2'];
				$nominal2=decrypt($r['bankamount2']);
				$banks3=explode(",",$r['bankid3']);
				$accname3=$r['accname3'];
				$accnumber3=$r['accnumber3'];
				$nominal3=decrypt($r['bankamount3']);
				$bank1=$banks1[1];
				$bank2=$banks2[1];
				$bank3=$banks3[1];
				if (!empty($bank1)){
					$accname =	$accname1;
					$accnumber = $accnumber1;
					$total1= $nominal1;
				}else if (!empty($bank2)){
					$accname =	$accname2;
					$accnumber = $accnumber2;
					$total2= $nominal2;
				}else {
					$accname =	$accname3;
					$accnumber = $accnumber3;
					$total3= $nominal3;
				}
				if (empty($accname)){
					$accname =$r['name'];
				}
			
				$total =$total1 + $total2 + $total3;
				$netto=decrypt($r['netto']);
				
				if(strtolower($r['typesalary'])=="2,non real"){ //kalau non real maka netto-nya dijadikan 0
					$netto=0;
				}
				
				$jumlah=$jumlah + $netto;
				$ttl_emp= $ttl_emp + $n;
				if(!empty($accnumber)){
				$worksheet->write($n,0,$accnumber);
				$worksheet->write($n,1,$accname);
				$worksheet->write($n,5,"IDR");
				$worksheet->write($n,6,$netto);
				$worksheet->write($n,9,"IBU");
				$worksheet->write($n,16,"N");
				$worksheet->write($n,40,"Extended Payment Detail1");
				}
			}
		}
		
		$now=date("Ymd"); 
		$worksheet->write(0, 0,  "p");
		$worksheet->write(0, 1, $now);
		$worksheet->write(0, 3,  $n);
		$worksheet->write(0, 4,  $jumlah);
		$workbook->close();
		 
		header("Content-Type: application/x-msexcel; name=\"borma.xls\"");
		header("Content-Disposition: inline; filename=\"borma.xls\"");
		$fh=fopen($fname, "rb"); //membuka file namafile.xls , membacanya dan siap untuk mengolah dalam bentuk biner
		fpassthru($fh); //menuangkan data yang ada di buffer
		unlink($fname); //setelah terdownload, hapus file
		
	}
	
	
	$empid=str_replace("*","",$_POST["empid"]);
	
	$load="onLoad='changePeriode()'";
	
  	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind(); changePeriode();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$bank=$_POST['bank'];
		$page=1;
	}else if($_GET['action']=="change"){
		$empid=$_GET["empid"];	
		$deptid=str_replace("*","",$_POST["deptid"]);
		$titleid=str_replace("*","",$_POST["titleid"]);
	}else{		
		$deptid=getMyCookies('deptidpay');
		$titleid=getMyCookies('titleidpay');
		$date_slip=getMyCookies("datefrpay");
		$category=getMyCookies("categorypay");
		$from_month=substr($date_slip,5,2);
		$from_years=substr($date_slip,0,4);
		
		if(empty($from_month)) $from_month=date("m"); 
		if(empty($from_years)) $from_years=date("Y"); 
	}
	if(strtolower($keico_username)=="everyone")$empid=getMyCookies("keico_empid");
	$query="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
	$sql=sql_query($query);
	$r=sql_fetch_array($sql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	
	if($_POST["view"]){
		$empid=$_POST["empid"];	
		$deptid=$_POST['deptid'];
		$titleid=$_POST['titleid'];
		$category=$_POST['category'];
		$periode=$_POST['periode'];
		$from_month=$_POST["from_month"];
		$from_years=$_POST["from_years"];
		$bank=$_POST['bank'];
		
		sql_query("drop table `hr_rpt`.`rptpayinstbanka_".$keico_username."`");
		$query="create table `hr_rpt`.`rptpayinstbanka_".$keico_username."` (empid char(15), name char(55), companyid char(51), ";
		$query.="divisionid char(39), deptid char(38), titleid char(38), datefr char(7), ";
		$query.="bankid char(30), accnumber char(30), accname char(30), salrypertrans int, ";
		$query.="bankamount char(30), terbilang char(255))";
//		echo $query;
		sql_query($query);
		
		$empid=str_replace("*","",$empid);
		$dept=str_replace("*","",$deptid);
		$title=str_replace("*","",$titleid);
		$bank=str_replace("*","",$bank);
		
		$q="select * from `hr_atts`.`tbtcutoffa`";
		$s=sql_query($q);
		$res=sql_fetch_array($s);
			$start1_daily =$res['start1_daily'];
			$end1_daily=$res['end1_daily'];
			$start2_daily = $res['start2_daily'];
			$end2_daily=$res['end2_daily'];
			$cut1=$res['start_monthly'];
			$cut2=$res['end_monthly'];
			
		if (strtolower($category) == "2,daily"){
			if ($periode=="1"){
				
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $start1_daily, $from_years));
				$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end1_daily, $from_years));
			}else if ($periode=="2"){
				$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month, $start2_daily, $from_years));
				$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $end2_daily, $from_years));
			}else{
				$datepicker="0000-00-00";
				$datepicker2="0000-00-00";
			}
		}else if (strtolower($category) == "1,monthly"){
			$datepicker=date("Y-m-d", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
			$datepicker2=date("Y-m-d", mktime(0, 0, 0, $from_month, $cut2, $from_years));
		}
		
		if (!empty($empid)){
		    $SQL_WHERE_STATEMENT="`tbempinfa`.`empid`='$empid'"; 
		}
				
		if (!empty($dept)){
			if (!empty($SQL_WHERE_STATEMENT)) {
				$SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`deptid`='$dept'";
			}else {
			    $SQL_WHERE_STATEMENT="`tbempinfa`.`deptid`='$dept'";
			}
		}
		
		if (!empty($title)){
			if (!empty($SQL_WHERE_STATEMENT)){
				$SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`titleid`='$title'";
			}else {
			    $SQL_WHERE_STATEMENT.="`tbempinfa`.`titleid`='$title'";
			}
		}
		
		if (!empty($companyid)){
			if (!empty($SQL_WHERE_STATEMENT)){
				$SQL_WHERE_STATEMENT.=" AND `tbempinfa`.`companyid`='$companyid'";
			}else {
			    $SQL_WHERE_STATEMENT.="`tbempinfa`.`companyid`='$companyid'";
			}
		}
		
		
		if ($category!=""){
			if (!empty($SQL_WHERE_STATEMENT)) $SQL_WHERE_STATEMENT.=" AND ";
			$SQL_WHERE_STATEMENT.=" `tbempinfa`.`empcatid` ='$category'";
		}
		
		if (!empty($bank)){			
			if (!empty($SQL_WHERE_STATEMENT)) {
				$SQL_WHERE_STATEMENT.=" AND (`tbpayprocessa`.`bankid`='$bank' or `tbpayprocessa`.`bankid2`='$bank' or
											 `tbpayprocessa`.`bankid3`='$bank')";
			} else {
				
			$SQL_WHERE_STATEMENT.="(`tbpayprocessa`.`bankid`='$bank' or `tbpayprocessa`.`bankid2`='$bank' or `tbpayprocessa`.`bankid3`='$bank')";
			}
		}
		
		
		//if (!empty($SQL_WHERE_STATEMENT)) $SQL_WHERE_STATEMENT.=" AND";
			//$SQL_WHERE_STATEMENT.="  `tbpayprocessa`.`datefr` = '$datepicker' AND `tbpayprocessa`.`datetl` = '$datepicker2'";
			
		// memasukan data
		$selectinproc="`tbpayprocessa`.`empid`, `tbpayprocessa`.`name`, ";
		$selectinproc.="`tbpayprocessa`.`bankid`, `tbpayprocessa`.`accnumber`, ";
		$selectinproc.="`tbpayprocessa`.`accname`, `tbpayprocessa`.`salrypertrans`, ";
		$selectinproc.="`tbpayprocessa`.`bankamount`, `tbpayprocessa`.`bankid2`, ";
		$selectinproc.="`tbpayprocessa`.`accnumber2`, `tbpayprocessa`.`accname2`, ";
		$selectinproc.="`tbpayprocessa`.`salrypertrans2`, `tbpayprocessa`.`bankamount2`, ";
		$selectinproc.="`tbpayprocessa`.`bankid3`, `tbpayprocessa`.`accnumber3`, ";
		$selectinproc.="`tbpayprocessa`.`accname3`, `tbpayprocessa`.`salrypertrans3`, ";
		$selectinproc.="`tbpayprocessa`.`bankamount3`";
		
		$selectinemp="`tbempinfa`.`companyid`, `tbempinfa`.`divisionid`, `tbempinfa`.`deptid`, ";
		$selectinemp.="`tbempinfa`.`titleid`";
		
		$query="select ".$selectinproc.",".$selectinemp." from `hr_pay`.`tbpayprocessa` ";
		$query.="inner join `hr_emp`.`tbempinfa` on `tbpayprocessa`.`empid`=`tbempinfa`.`empid`";
		$query.=" Where ".$SQL_WHERE_STATEMENT;
//		echo $query;
		
		$sql=sql_query($query);
		while($r=sql_fetch_array($sql)){
			
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			$sql1=sql_query($query);
			$dr=sql_fetch_array($sql1);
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
			
			$sql1=sql_query($query);
			$data=sql_fetch_array($sql1);
			$num1=sql_num_rows($sql1);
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
				
			if ($vslry=='c' || strtolower($username)=="everyone"){
			
				$companys=explode(",",$r['companyid']);
				$divisions=explode(",",$r['divisions']);
				$depts=explode(",",$r['deptid']);
				$titles=explode(",",$r['titleid']);
				$banks1=explode(",",$r['bankid']);
				$banks2=explode(",",$r['bankid2']);
				$banks3=explode(",",$r['bankid3']);
				$company=$companys[1];
				$division=$divisions[1];
				$dept=$depts[1];
				$title=$titles[1];
				$bank1=$banks1[1];
				$bank2=$banks2[1];
				$bank3=$banks3[1];

//				echo "1 : ".$r['accnumber']."<br>";echo "2 : ".$r['accname']."<br>"; echo "3 : ".$r['salrypertrans']."<br>"; 
//				$xm = floatval(decrypt($r['bankamount']));
//				echo "4 : ".$xm."<br>";
				
				if (!empty($r['accnumber']) && !empty($r['accname']) && !empty($r['salrypertrans']) && floatval(decrypt($r['bankamount'])) > 0){
					$query="insert into `hr_rpt`.`rptpayinstbanka_".$keico_username."` values ('$r[empid]', '$r[name]', ";
					$query.="'$company', '$division', '$dept', '$title', '$dateprc', '$bank1', ";
					$query.="'$r[accnumber]', '$r[accname]', '$r[salrypertrans]', '$r[bankamount]', '";
					$query.=encrypt(Terbilang(floatval(decrypt($r['bankamount']))))."')";
					
					
					
					sql_query($query);
				}
			
				if (!empty($r['accnumber2']) && !empty($r['accname2']) && !empty($r['salrypertrans2']) && floatval(decrypt($r['bankamount2'])) > 0){
					$query="insert into `hr_rpt`.`rptpayinstbanka_".$keico_username."` values ('$r[empid]', '$r[name]', ";
					$query.="'$company', '$division', '$dept', '$title', '$dateprc', '$bank2', ";
					$query.="'$r[accnumber2]', '$r[accname2]', '$r[salrypertrans2]', '$r[bankamount2]', '";
					$query.=encrypt(Terbilang(floatval(decrypt($r['bankamount2']))))."')";
					
					
					
					sql_query($query);
				}
			
				if (!empty($r['accnumber3']) && !empty($r['accname3']) && !empty($r['salrypertrans3']) && floatval(decrypt($r['bankamount3'])) > 0){
					$query="insert into `hr_rpt`.`rptpayinstbanka_".$keico_username."` values ('$r[empid]', '$r[name]', ";
					$query.="'$company', '$division', '$dept', '$title', '$dateprc', '$bank3', ";
					$query.="'$r[accnumber3]', '$r[accname3]', '$r[salrypertrans3]', '$r[bankamount3]', '";
					$query.=encrypt(Terbilang(floatval(decrypt($r['bankamount3']))))."')";
					
					
					
					sql_query($query);
				}
			}
		}
		
		setMyCookies("deptidpay", $deptid);
		setMyCookies("titleidpay", $titleid);
		setMyCookies("categorypay", $category);
		setMyCookies("periodepay", $periode);
		setMyCookies("datefrpay", $datepicker2);
		
		header("location:".$uri."?menu=rptpayinstbankarpt.php");
	}
	
	if(empty($empid)){$empid="*";$name="*";} 
	if(empty($from_month)) $from_month=date("m"); 
	if(empty($from_years)) $from_years=date("Y"); 
	
	$ArrComp=Cek_Access_Comp($keico_username);
	$ArrDiv=Cek_Access_Div($keico_username);
	$ArrDept=Cek_Access_Dept($keico_username);
	$ArrTitle=Cek_Access_Title($keico_username);
	if (!empty($companyids)){$companyid=$companyids;}
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -> Bank Payment Instruction</title>
<?php echo $grabber;?>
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
		var container=document.getElementById("container").style;
		wait.display="block";
		wait.top="75px";
		container.display="none";
	}
	
	function showBack(){
		var wait=document.getElementById("wait").style;
		var container=document.getElementById("container").style;
		wait.display="none";
		container.display="block";
	}
	
	function showDefault(){
		document.getElementById("container").style.display="block";	
		document.getElementById("srcEMP").style.display="none";	
		document.getElementById("wait").style.display="none";
	}
	
	function showFind(){
		document.getElementById("container").style.display="none";	
		document.getElementById("srcEMP").style.display="block";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
</script>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Bank Instruction</p>
<form name="frmPayroll" action="<?php echo $uri; ?>?menu=rptpayinstbanka.php&action=change" runat="server" method="post">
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
<td height="27" valign="middle"><strong>Company</strong></td>
        <td>
        <select name="companyid" id="companyid" onChange="frmPayroll.submit();">
          <?php 
		  	echo $companyid;
			$comp= explode(",",$companyid);
			$i=0;
			
			if (!empty($companyid)){
				$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya` where companyid='$comp[$i]'";
			}else{
				$sqlquery="SELECT * FROM `hr_atts`.`tbtcompanya`";
				?><option value="" >*</option><?php
			}
			
			$Rquery=sql_query($sqlquery);
			while($data=sql_fetch_array($Rquery)){ 
				$compName=$data['companyname'];
				$companys=$data['companyid'].','.$data['companyname'];
				$find=array_search($compName,$ArrComp);
				if($find){
					$ya=(strtolower($companys) == strtolower($companyid))?"selected":"";
					echo "<option value='$companys' $ya> $companys</option>";
				}
			}
		?>
        </select>
        </td>
      <tr>
        <td height="27" valign="middle"><strong>Department</strong></td>
        <td>
        <select name="deptid" id="deptid" onChange="frmPayroll.submit();">
        <option value="">*</option>
        <?php 
			$sqlquery="SELECT * FROM `hr_atts`.`tbtdepta` where `companyid`='$companyid'";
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
			$sqlquery="SELECT * FROM `hr_atts`.`tbttitlea` where `branchfrid`='$deptid'  and `companyid`='$companyid' ";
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
        <td height="27" scope="row"><strong>Category</strong></td>
        <td><select name="category" id="category" onChange="changePeriode();">
          <option value="">==Select One==</option>
          <?php
		$arrcat=array(1 => "1,Monthly", "2,Daily");
		for ($i=1; $i <= count($arrcat); $i++){
			$categoryid=$arrcat[$i];
			$ya=(strtolower($category) == strtolower($categoryid))?"selected":"";
			echo "<option value=\"$categoryid\" $ya>$categoryid</option>";	
		}
		?>
        </select>          <span id="periode"><span style="color:#F00; font-weight:bold; vertical-align:top;">&nbsp;&nbsp;*</span></span>
        </td>
      </tr>
      <tr>
        <td height="27"><strong>Group Report</strong></td>
        <td><select name="grpreport" id="grpreport">
          <option value="">*</option>
          <?php
		if(strtolower($keico_username)=="admin"){
			$str="SELECT * FROM `hr_sec`.`tbsecusernamea` where username<>'admin' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				$grpreportdata=$dtw['username'];									
				echo "<option value=\"$grpreportdata\" $ya> $grpreportdata</option>";
			}
		}else{
			$str="SELECT * FROM `hr_sec`.`tbsecusernamea` where username='$keico_username' order by username asc";
			$mys=sql_query($str);
			while ($dtw=sql_fetch_array($mys)){
				echo "<option value=\"$dtw[username]\" $ya> $dtw[username]</option>";
			}
		}
		
		?>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Date</strong></td>
        <td>
        <select class="textbox" name="from_month">
        <?php
			for($i=1;$i<=12;$i++){
				if($i==$from_month){$ya="selected";}else{$ya="";}
				$no=(strlen($i)==1)?"0".$i:$i;
                echo "<option value=\"$no\" $ya> ".date('F', mktime(0,0,0,$i,1))."</option>";
			}
		?>
        </select class="textbox">
        <select class="textbox" name="from_years">
        <?php
			for($i=1995;$i<=date("Y") + 1;$i++){
				if($i==$from_years){$ya="selected";}else{$ya="";}
                echo "<option value=\"$i\" $ya> $i</option>";
			}
	  	?>
        </select class="textbox">
        </td>
      </tr>
	  
      <tr>
        <td height="27"><strong>Bank</strong></td>
        <td><select name="bank" id="bank">
          <option value="">*</option>
          <?php
			$sql=sql_query("select `tbtbanka`.`bankid`, `tbtbanka`.`bankname` from `hr_atts`.`tbtbanka`");
			
			while($r=sql_fetch_array($sql)){
				$varbank=$r['bankid'].",".$r['bankname'];
				if(strtolower($varbank)==strtolower($bankid)){$ya="selected";}else{$ya="";}
                echo "<option value=\"$varbank\" $ya> $varbank</option>";               
			}
		?>
        </select></td>
      </tr>
      <tr>
        <td height="27"><strong>Process</strong></td>
        <td><select class="textbox" name="process">
          <?php
			$processes=array(1 => "Salary Slip","THR","Bonus");
			for ($i=1;$i<=3;$i++){
				$ya=($process==$i)?"selected":"";
                echo "<option value=\"$i\" $ya> ".$processes[$i]."</option>";
			}
	  	?>
        </select class="textbox"></td>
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
        <input type="submit" name="view" id="view" class="button_add" value="View Report" onClick="return validData();" />
        <input type="submit" name="export" id="export" value="Export to Excel"  onClick="return validData();" class="button_delete" />
        <input type="button" name="clear" id="clear" class="button_other" value="Clear" onClick="window.location='<?php echo $uri; ?>?menu=rptpayinstbanka.php';">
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