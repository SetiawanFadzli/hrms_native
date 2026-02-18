
<html>
    <style type="text/css">
        <!--
        .asaa {
            text-align: left;
        }
        .asADS {
	text-align: left;
        }
        body {
            background-image: url();
        }
        .organization {
            font-weight: bold;
            color: #900;
        }
        body,td,th {
	color: #009;
	text-align: left;
        }
        .bold {
            font-weight: bold;
        }
.left {
	text-align: left;
}
        -->
    </style>
<body>
<?php
include"connhr_atts.php";

if ($_GET['select']=='selectempid') {
	$empid = $_GET['empid'];
	$firstname=$_GET['firstname'];
	$midname=$_GET['midname'];
	$lastname=$_GET['lastname'];
}
else if ($_GET['action']=='selectuser'){	
	$empid = $_GET['empid'];	
	$midname=$_GET['midname'];
	$firstname=$_GET['firstname'];
	$lastname=$_GET['lastname'];
}
else {
	$empid ="*";
	$midname="*";
	$firstname="*";
	$lastname="*";
	
	
}

if ($to_years=='') $to_years = date("Y");
	if ($to_month=='') $to_month = date("m");
	if ($to_date=='') { 
		//$to_date = date("d");
		$to_date = '20';
		$to=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
		}

	$from=date("Y-m-d",mktime(0,0,0,(int)$to_month-1,(int)$to_date,(int)$to_years));
	if ($from_years=='') $from_years=substr($from,0,4);
	if ($from_month=='') $from_month=substr($from,5,2);
	if ($from_date=='') {
		//$from_date = date("d");
		$from_date = '21';
		$from=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date,(int)$from_years));
	    }

if ($_POST['preview']=="preview") {
  Cetak_laporan();
}


function Cetak_laporan(){	
	include"connhr_atts.php";
	$query = "SELECT * FROM `hr_tas`.`tbamonthlytsa`";
	$sql = mysql_query ($query);	
	$data = array();
	while ($row = mysql_fetch_assoc($sql)) {	
			array_push($data, $row);
	}
	
#setting judul laporan dan header tabel
$judul = "MONTHLY TIME SHEET";
$name = "Name";
$position="Position";
$from="From";
$to="To";

$header = array(
	array("label"=>"DATE", "length"=>16, "align"=>"L"),
	array("label"=>"DAY", "length"=>15, "align"=>"L"),
	array("label"=>"WORKING TIME", "length"=>25, "align"=>"L"),
	array("label"=>"NUMBER OF HOURS PER PROJECT", "length"=>50, "align"=>"L"),
	array("label"=>"REMARKS", "length"=>20, "align"=>"L"));

#sertakan library FPDF dan bentuk objek
	require_once ("fpdf16/fpdf.php");
	$pdf = new FPDF();
	$pdf->AddPage();
#tampilkan judul laporan
	$pdf->SetFont('Arial','B','8');
	$pdf->Cell(0,20, $judul, '0', 1, 'C');
	
#tampilkan nama
	$pdf->SetFont('Arial','B','8');
	$pdf->Cell(0,30, $name, '0', 1, 'C');
	$pdf->Cell(0,36, $position, '0', 1, 'C');
	$pdf->Cell(0,42, $from, '0', 1, 'C');
	$pdf->Cell(0,48, $to, '0', 1, 'C');
#buat header tabel
	$pdf->SetFont('Arial','','8');
	$pdf->SetFillColor(255,0,0);
	$pdf->SetTextColor(255);
	$pdf->SetDrawColor(128,0,0);
	foreach ($header as $kolom) {
		$pdf->Cell($kolom['length'], 5, $kolom['label'], 1, '0', $kolom['align'], true);
	}
	$pdf->Ln();
#tampilkan data tabelnya
	$pdf->SetFillColor(224,235,255);
	$pdf->SetTextColor(0);
	$pdf->SetFont('');
	$fill=false;
	foreach ($data as $baris) {
		$i = 0;
		foreach ($baris as $cell) {
			$pdf->Cell($header[$i]['length'], 3, $cell, 1, '0', $kolom['align'], $fill);
			$i++;}
			$fill = !$fill;
			$pdf->Ln();
	}
#output file PDF
$pdf->Output();
}
?>

<p><span class="organization">Report Monthly Sheet</span></p>
<form method="POST" action="rptamonthlytsa.php" target="_blank"  >
<table width="1103" border="0">
  <tr>
 
    <th width="97" class="asADS" scope="row">Employee Id</th>
    <td width="216"><input name="empid" type="text" value="<?php echo $empid; ?>">
       <a href='tblstempinfa.php?action=finduser&callphp=rptamonthlytsa.php'>
      <input type="submit" name="searchemp" id="search" value="search">
    </span></td>
    <td width="776" colspan="2" rowspan="10" valign="top"><span class="asADS">
      <table width="790" border="1" id="InputInfA">
        <tr>
          <td bgcolor="#CCCCCC" colspan="5"><b>Employee List</b>
        <tr>
            <td width="96"  bgcolor="#CCCCCC"><b>Select</b></td>
            <td width="96"  bgcolor="#CCCCCC"><b>Employee ID</b></td>
            <td width="236"  bgcolor="#CCCCCC"><b>Employee Name</b></td>
            <td width="125"  bgcolor="#CCCCCC"><b>Department</b></td>
            <td width="101"  bgcolor="#CCCCCC"><b>Title</b></td>
        </tr>
        <?php
//***** TABLE LIST *************************************************************************

// hitung total halaman
$Rlimit = 10;
$page = @$_GET['page'];
if (empty($page)){
	$position = 1;
	$page = 1;
	}
else {
	$position = ($page * $Rlimit)-$Rlimit+1;
}

if (($findid=='') || ($findid=='*')) {
	$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` ORDER BY `empid` asc";
}
else if ($findid!='') {
	$sqlquery="SELECT * FROM `hr_emp`.`tbempinfa` WHERE `empid` LIKE '%$findid%' OR `firstname` LIKE '%$findid%' OR `midname` LIKE '%$findid%' OR `lastname` LIKE '%$findid%' ORDER BY `empid` asc";
}


$Rquery=mysql_query($sqlquery);
while($data=mysql_fetch_array($Rquery)){
$inccolor+=1; $modcolor=$inccolor%2;

if (($inccolor>=$position) && ($inccolor<($position+$Rlimit)))
{	
if ($modcolor==0) { echo"<tr bgcolor='#FFFFFF'>";}
else { echo"<tr bgcolor='#CCFFFF'>";}

echo"<td><div align=\"center\"><a href='rptamonthlytsa.php?action=selectuser&empid=$data[empid]&midname=$data[midname]
&firstname=$data[firstname]&lastname=$data[lastname]'>Select</a></div></td>";
echo"<td>$data[empid]"."<br></td>";
echo"<td>$data[firstname] $data[midname] $data[lastname]"."<br></td>";
echo"<td>$data[deptid]"."<br></td>";
echo"<td>$data[titleid]"."<br></td>";

echo"<tr>";
}
}
?>
      </table>
      <p>
        <?php


$Rcount=mysql_num_rows($Rquery);
$Rpages = ceil($Rcount/$Rlimit);
echo "Page : $page / ";
echo "Total records : $Rcount <br>";


// link ke halaman sebelumnya Prev
if($page > 1){
	$prev = $page - 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?page=$prev\"><< Prev </a>";
}
else echo " << Prev ";
// menampilkan halaman 1 2 3 4 5 ...
for ($i = 1; $i <=$Rpages;$i++){
if($i != $page){
echo "<a href=\"$_SERVER[PHP_SELF]?page=$i\"> $i </a>";
}
else {echo (" $i ");}
}

// menampilkan halaman berikutnya Next

if($page < $Rpages){
	$next = $page + 1;
	echo "<a href=\"$_SERVER[PHP_SELF]?page=$next\"> Next >> </a>";
	}
else echo " Next >>";

?>
    </p></td>
  </tr>
  <tr>
    <th width="97" class="asADS" scope="row">Name</th>
    <td width="216"><span class="asADS">
      <input name="firstname" type="text" disabled id="firstname" value="<?php echo $firstname; ?>">
    </span></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Department</th>
    <td><select name="deptid" id="deptid">
      <option>*</option>
      <?php 
					$sqlquery="SELECT * FROM `tbtdepta`";
					$Rquery=mysql_query($sqlquery);
					while($data=mysql_fetch_array($Rquery)){ ?>
      <option value="<?php echo $data[deptid],',',$data[deptname]; ?>" > <?php echo $data[deptid],',',$data[deptname]; ?></option>
      <?php } ?>
    </select></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">Start Date</th>
    <td><select class="textbox" name="from_date">
      <?php
						print "<option selected>$from_date</option>";
						for ($i=1;$i<=31;$i++)
						{
							if ($i!=date("d")) {print "<option>$i</option>";} else {print "<option>$i</option>";};
						}
					?>
    </select class="textbox">
      <select class="textbox" name="from_month">
        <option <?php if ($from_month==1) { print "selected ";}?>value=01>January</option>
        <option <?php if ($from_month==2) { print "selected ";}?>value=02>February</option>
        <option <?php if ($from_month==3) { print "selected ";}?>value=03>March</option>
        <option <?php if ($from_month==4) { print "selected ";}?>value=04>April</option>
        <option <?php if ($from_month==5) { print "selected ";}?>value=05>May</option>
        <option <?php if ($from_month==6) { print "selected ";}?>value=06>June</option>
        <option <?php if ($from_month==7) { print "selected ";}?>value=07>July</option>
        <option <?php if ($from_month==8) { print "selected ";}?>value=08>August</option>
        <option <?php if ($from_month==9) { print "selected ";}?>value=09>September</option>
        <option <?php if ($from_month==10) { print "selected ";}?>value=10>October</option>
        <option <?php if ($from_month==11) { print "selected ";}?>value=11>November</option>
        <option <?php if ($from_month==12) { print "selected ";}?>value=12>December</option>
      </select class="textbox">
      <select class="textbox" name="from_years">
        <?php
						for ($i=2000;$i<=date("Y");$i++)
						{
							if ($i == $from_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
  					    ?>
    </select class="textbox"></td>
  </tr>
  <tr>
    <th width="97" class="asADS" scope="row">End Date</th>
    <td width="216"><select class="textbox" name="to_date">
      <?php
						print "<option selected>$to_date</option>";
						for ($i=1;$i<=31;$i++)
						{
							if ($i!=date("d")) {print "<option>$i</option>";} else {print "<option>$i</option>";};
						}
					?>
    </select class="textbox">
      <select class="textbox" name="to_month">
        <option <?php if ($to_month==1) { print "selected ";}?>value=01>January</option>
        <option <?php if ($to_month==2) { print "selected ";}?>value=02>Februari</option>
        <option <?php if ($to_month==3) { print "selected ";}?>value=03>March</option>
        <option <?php if ($to_month==4) { print "selected ";}?>value=04>April</option>
        <option <?php if ($to_month==5) { print "selected ";}?>value=05>May</option>
        <option <?php if ($to_month==6) { print "selected ";}?>value=06>June</option>
        <option <?php if ($to_month==7) { print "selected ";}?>value=07>July</option>
        <option <?php if ($to_month==8) { print "selected ";}?>value=08>August</option>
        <option <?php if ($to_month==9) { print "selected ";}?>value=09>September</option>
        <option <?php if ($to_month==10) { print "selected ";}?>value=10>October</option>
        <option <?php if ($to_month==11) { print "selected ";}?>value=11>November</option>
        <option <?php if ($to_month==12) { print "selected ";}?>value=12>December</option>
      </select class="textbox">
      <select class="textbox" name="to_years">
        <?php
						for ($i=2000;$i<=date("Y");$i++)
						{
							if ($i == $to_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
					?>
    </select class="textbox"></td>
  </tr>
  <tr>
    <th class="asADS" scope="row">&nbsp;</th>
    <td><input type="submit" name="preview" id="preview" value="preview"  onclick="form.action='rptamtsa.php?action=viewuser'" name="viewuser" /></td>       
  </tr>
  <tr>
    <th class="asADS" scope="row">&nbsp;</th>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <th class="asADS" scope="row">&nbsp;</th>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <th class="asADS" scope="row">&nbsp;</th>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <th width="97" class="asADS" scope="row">&nbsp;</th>
    <td width="216">&nbsp;</td>
  </tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>
