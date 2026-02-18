<?php
	session_start();
	ob_start();
	include "function_file/function_cookies.php";
	include "function_file/function_CekAccess.php";

	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	

	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	
	$company=getMyCookies("companyid");
	$criteria=getMyCookies("criteria");	
	//$criteria=$_GET["criteria"];	
	//echo $criteria;
    $keico_username=getMyCookies("keico_username");

	$n=0;
	switch (strtolower($criteria)){
		case "division":
		// untuk mendapatkan Where 1
			
			if(empty($company)){
				$company=Cek_Access_ListComp("`branchfrid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `branchfrid`='$company' ";
			}
			
			if(strtolower($DBTYPE)=="sql server")
				$div=Cek_Access_ListDiv("([divisionid] + ',' + [divisionname])",$keico_username);
			else
				$div=Cek_Access_ListDiv("CONCAT(`divisionid`, ',' , `divisionname`)",$keico_username);
			
			
			
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			
			if(!empty($where))$where=" Where ".$where;	
			// end get where 1
	
			// Get Where 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			if(!empty($where2))$where2=" where ".$where2;
			// end Where 2
			
			$query="select * from `tbtdivisiona` ".$where;
			//convert_query($query);
			//convert_query($query);
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}
			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				
				$n++;
				$kode[$n]=$r['divisionid'];
				$dept[$n]=$r['divisionname'];
				
				$query = "SELECT count(divisionid) as total FROM `tbempinfa` ";
				$query .= "where `divisionid`='".$r['divisionid'].",".$r['divisionname']."'";	
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}				
				//convert_query($query);
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa`  ".$where2;		
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}						
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}	
			}	
			
			//cari div yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			if(!empty($where2))$where2.=" AND (`divisionid`='' or divisionid is null) ";

			$query = "SELECT count(divisionid) as total FROM `tbempinfa` ".$where2;
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}
			//echo $query;
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[$n]=$ttl;
			if ($ttlemp==0 || intval($ttl)==0){
				$value[$n]=0;
			}else{
				$value[$n]=(intval($ttl) * 100) / $ttlemp;
			}	
				
			break;
		case "department":
			//GET WHERE 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`branchfrid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`deptname`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			// END WHERE 1
			
			// GET WHERE 2
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			$div2=Cek_Access_ListDiv("`divisionid`",$keico_username);
			if(!empty($div2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$div2.") ";
			}
			if(!empty($where2))$where2=" where ".$where2;
			
			$query="select * from `tbtdepta`".$where;

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['deptid'];
				$dept[$n]=$r['deptname'];
				$query = "SELECT count(deptid) as total FROM `tbempinfa` ";
				$query .= "where `deptid`='".$r['deptid'].",".$r['deptname']."'";	
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where2;				

				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}						
			}
			
			//cari div yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			if(!empty($where2))$where2.=" AND (`deptid`='' or deptid is null) ";
			$query = "SELECT count(deptid) as total FROM `tbempinfa` ".$where2;
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[$n]=$ttl;
			if ($ttlemp==0 || intval($ttl)==0){
				$value[$n]=0;
			}else{
				$value[$n]=(intval($ttl) * 100) / $ttlemp;
			}	
			break;
		case "title":
			//GET WHERE 1
			if(empty($company)){
				$company=Cek_Access_ListComp("`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`division`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`branchfrid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			
			$company2=Cek_Access_ListComp("`companyid`",$keico_username);
			if(!empty($company2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$company2.") ";
			}
			$div2=Cek_Access_ListDiv("`divisionid`",$keico_username);
			if(!empty($div2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$div2.") ";
			}
			$deptid2=Cek_Access_ListDept("`deptid`",$keico_username);
			if(!empty($deptid2)){
				if(!empty($where2))$where2.=" AND ";
				$where2.=" (".$deptid2.") ";
			}
			
			
			if(!empty($where2))$where2=" where ".$where2;
			
			$query="select * from `tbttitlea` ".$where;
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}
			//echo $query;
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['titleid'];
				$dept[$n]=$r['titlename'];
				$query = "SELECT count(titleid) as total FROM `tbempinfa` ".$where2;
				$query .= " AND (`titleid`='".$r['titleid'].",".$r['titlename']."')";	

				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}				
			
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where2;	
				
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}		
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}						
			}	
			//cari div yang kosong
			$n++;
			$kode[$n]="NULL";
			$dept[$n]="NULL";
			if(!empty($where2))$where2.=" AND (`titleid`='' or titleid is null) ";
			$query = "SELECT count(titleid) as total FROM `tbempinfa` ".$where2;
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}			
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[$n]=$ttl;
			if ($ttlemp==0 || intval($ttl)==0){
				$value[$n]=0;
			}else{
				$value[$n]=(intval($ttl) * 100) / $ttlemp;
			}	
			break;
		case "education":
		
			if(empty($company)){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `tbempinfa`.`companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
			
			$query="select * from `tbteducationa` order by grade asc";
			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}
			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				$kode[$n]=$r['eduid'];
				$dept[$n]=$r['eduid'];
				$query = "SELECT count(eduid) as total FROM `tbempeducationa` inner join `tbempinfa` on `tbempeducationa`.`empid`=`tbempinfa`.`empid` ".$where
				;
				$query .= " AND  `eduid`='".$r['eduid'].",".$r['descr']."'  ";	
				
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}
	
				//convert_query($query);
				
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttl=$row['total'];
				$ttl=$ttl;
				$totalC[$n]=$ttl;
				
				$query = "SELECT count(*) as ttlemp FROM `tbempinfa` ".$where;				
				
				if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
					$query=convert_query($query, 1);
				}else{
					$query=$query;
				}
				$execute=sql_query($query);
				$row=sql_fetch_array($execute);
				$ttlemp=$row['ttlemp'];//jumlah employee					
				
				
				if ($ttlemp==0 || intval($ttl)==0){
					$value[$n]=0;
				}else{
					$value[$n]=(intval($ttl) * 100) / $ttlemp;
				}
			}	
			break;
		case "gender": 	
		
			if(empty($company)){
				$company=Cek_Access_ListComp("`tbempinfa`.`companyid`",$keico_username);
				$where=" (".$company.")";
			}else {
				$where=" `tbempinfa`.`companyid`='$company' ";
			}
			$div=Cek_Access_ListDiv("`tbempinfa`.`divisionid`",$keico_username);
			if(!empty($div)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$div.") ";
			}
			$deptid=Cek_Access_ListDept("`tbempinfa`.`deptid`",$keico_username);
			if(!empty($deptid)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$deptid.") ";
			}
			$title=Cek_Access_ListTitle("`tbempinfa`.`titleid`",$keico_username);
			if(!empty($title)){
				if(!empty($where))$where.=" AND ";
				$where.=" (".$title.") ";
			}
			if(!empty($where))$where=" Where ".$where;	
				
			$query = "SELECT count(*) as ttlemp FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;			

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}			
			//echo $query;
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttlemp=$row['ttlemp'];//jumlah employee					
			
			
			$kode[1]="M";
			$dept[1]="Male";
			$query = "SELECT count(genderid) as total FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
			$query .= " AND `genderid`='1,Male'";	

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}				
			//echo "</br>".$query;
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[1]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[1]=0;
			}else{
				$value[1]=(intval($ttl) * 100) / $ttlemp;
			}		

			$kode[2]="F";
			$dept[2]="Female";
			$query = "SELECT count(genderid) as total FROM `tbemppersinfa` inner join `tbempinfa` on `tbemppersinfa`.`empid`=`tbempinfa`.`empid` ".$where;				
			$query .= " AND `genderid`='2,Female'";	

			if(strtolower($GLOBALS['DBTYPE'])=="sql server"){
				$query=convert_query($query, 1);
			}else{
				$query=$query;
			}				
			$execute=sql_query($query);
			$row=sql_fetch_array($execute);
			$ttl=$row['total'];
			$ttl=$ttl;
			$totalC[2]=$ttl;
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[2]=0;
			}else{
				$value[2]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$kode[3]="Other";
			$dept[3]="Other";			
			$totalC[3]=intval($ttlemp)-($totalC[1]+$totalC[2]);
			
			if ($ttlemp==0 || intval($ttl)==0){
				$value[3]=0;
			}else{
				$value[3]=(intval($ttl) * 100) / $ttlemp;
			}		
			
			$n=3;								
			break;
	}
	
	$cek=0;
	for ($i=1;$i<=$n;$i++){
		if ($value[$i]+0>0)$cek=1;
		
	}

	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Graphics - Working Day</title>
<?php echo $grabber;?>
</head>

<body>
<p><span class='organization'>Graphics -&gt; Man Power</span></p>
<?php
	if ($cek==0){
		echo "<p style='padding-left:15px'><b>Data Record's Null for $criteria.</b></p>";
	}else{
?>
<center>
	
    <?php
		echo "<span style='font-size:14px;font-weight:bold;'>".date("d M Y", strtotime($_GET["startdate"]))."&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp; ".date("d M Y", strtotime($_GET["enddate"]))."</span><br />";
	?>

	<span id="myChart1Container">Loading FusionCharts!</span>
	
	<script type="text/javascript">
		$(document).ready(function () {            
			$(".iframe").colorbox({
					iframe:true, 
					fastIframe:false, 
					width:"95%", 
					height:"90%", 
					transition:"flat", 
					scrolling : true
				});
			});
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600", 
		height: "400",		
		type: "<?php if(strtolower($criteria)=="gender") echo "Pie3D"; else echo "Column3D"; ?>",
		data: "graphic/employee/viewmanpowera.php?companyid=<?php echo $company;?>",
		dataFormat: "URIData"
	});
	</script>
	
    
    <table width="500" height="100" border="1">
    	<tr bgcolor="#F3F3F3">
        	<td style="color:#000; font-weight:bold; width:20px">No</td>
            <td style="color:#000; font-weight:bold ">Code</td>
            <td style="color:#000;font-weight:bold"><?php echo $criteria;?></td>
            <td style="color:#000;font-weight:bold">Count</td>
        </tr>
        <?php
			for ($i=1;$i<=$n;$i++){
				if ($dept[$i]<>"NULL"){	$total+=intval($totalC[$i]);}
				echo "";
					if (($i==$n) && ($dept[$i]=="NULL")){
						echo "<tr bgcolor=\"#FFF9FA\">
								<td height=\"25\">$i</td>
								<td>$kode[$i]</td>
								<td>$dept[$i]</td>
								<td><a class=\"iframe\" href=\"javascript:Popup('".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]')\">$totalC[$i]</a></td>
								</tr>";					
					}else{
						echo "<tr>
								<td height=\"25\">$i</td>
								<td>$kode[$i]</td>
								<td>$dept[$i]</td>
								<td><a class=\"iframe\" href=\"".$uri."?menu=viewgraphlistmanpower.php&data=$kode[$i]\">$totalC[$i]</a></td>
								</tr>";				
					}
				if ($i==$n){
				echo "<tr bgcolor=\"#F3F3F3\">
					<td colspan=3 height=\"25\">Total $criteria</td>
					<td >$total</td>	
				</tr>";	
				echo "<tr bgcolor=\"#F3F3F3\">
					<td colspan=3 height=\"25\">Total Employee</td>
					<td>$ttlemp</td>	
				</tr>";	
				}
			}
		?>
    </table>
    </center>
<?php
	}
?>

<script type="text/javascript">
 <!--
  var stile = "top=10, left=350, width=600, height=500 status=no, menubar=yes, toolbar=yes, scrollbars=yes";
     function Popup(apri) {
        window.open(apri, "", stile);
     }
 //-->
</script>
</body>
</html>