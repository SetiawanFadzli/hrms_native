<?php
$projectid=$_POST["projectid"];
/*
$y1=$_POST["from_years"];
$m2=$_POST["from_month"];
$d1=$_POST["from_date"];
$y2=$_POST["to_years"];
$m2=$_POST["to_month"];
$d2=$_POST["to_date"];

if(strlen($m2)==1){$m2="0".$m2;}
if(strlen($m1)==1){$m1="0".$m1;}
if(strlen($m2)==1){$m2="0".$m2;}
if(strlen($d1)==1){$d1="0".$d1;}

$datefr=$y1."-".$m1."-".$d1;
$datetl=$y2."-".$m2."-".$d2;
*/

if (!empty($projectid)){
	$myFile = "../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", fread($fh, filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_bgt", $koneksi);
	
	require_once 'phplot.php';
	include '../function_file/function_crypt.php';

$n=0;
$query="select * from `tbbgtprocessa` where `projectid` = '$projectid'";
$mysql=mysql_query($query);
while($r=mysql_fetch_array($mysql)){
	$ttl1+=floatval(decrypt($r["count_salary"]));
	$ttl2+=floatval(decrypt($r["count_overtime"]));
	$ttl3+=floatval(decrypt($r["count_site"]));
	$ttl4+=floatval(decrypt($r["count_transport"]));
	$ttl5+=floatval(decrypt($r["count_meal"]));
	$ttl6+=floatval(decrypt($r["count_other"]));
	$ttl7+=floatval(decrypt($r["count_projectallwnc"]));
	$ttl8+=floatval(decrypt($r["count_perfrmncallwnc"]));
	$ttl9+=floatval(decrypt($r["grandtotal"]));
	$n++;
}

if($n != 0 ){

$data = array(
  array('Salary', floatval($ttl1)),
  array('Project Allowance', floatval($ttl7)),
  array('Overtime', floatval($ttl2)),
  array('Performance Allowance', floatval($ttl8)),
  array('Site Allowance', floatval($ttl3)),
  array('Transport Allowance', floatval($ttl4)),
  array('Meal Allowance', floatval($ttl5)),
  array('Other Allowance', floatval($ttl6)),
);

$plot = new PHPlot(775,650);
$plot->SetImageBorderType('plain');

$plot->SetPlotType('pie');
$plot->SetDataType('text-data-single');
$plot->SetDataValues($data);

# Set enough different colors;
$plot->SetDataColors(array('red', 'green', 'blue', 'yellow', 'cyan',
                        'magenta', 'brown', 'lavender', 'pink', 'gray', 
						'orange', 'purple', 'violet'));

# Main plot title:
$plot->SetTitle("Graphics Details Budget\n( Project ID => $projectid )");

# Build a legend from our data array.
# Each call to SetLegend makes one line as "label: value".
foreach ($data as $row)
  $plot->SetLegend(implode(': ', $row));

$plot->DrawGraph(); 
$temp = 'images/IMGBGT_'.$projectid.'.jpg'; 
echo "<img src='graphics/$temp' width='700' height='500' /><br /><br />";
$query="select * from `tbbgtlista` where `projectid` = '$projectid'";
$mysqls=@mysql_query($query);
$rew=@mysql_fetch_array($mysqls);
$ttl10=floatval(decrypt($rew['budget_amount']));
$ttl11=$ttl10 - $ttl9;
?>
<form action="" method="post" name="frmBGT2">
  <table width="934" border="0">
    <tr>
      <th width="115" height="25" class="asADS" scope="row">Budget</th>
      <td width="10" style="padding:0">:</td>
      <td width="795" style="padding:0"><?php echo "Rp ".number_format(floatval($ttl10),0, ".", ","); ?></td>
    </tr>
    <tr>
      <th height="25" class="asADS" scope="row">Budget Use</th>
      <td style="padding:0">:</td>
      <td style="padding:0"><?php echo "Rp ".number_format(floatval($ttl9),0, ".", ","); ?></td>
    </tr>
    <tr>
      <th height="25" class="asADS" scope="row">Budget Available</th>
      <td style="padding:0">:</td>
      <td style="padding:0"><?php echo "Rp ".number_format(floatval($ttl11),0, ".", ","); ?></td>
    </tr>
  </table>
</form><br />
<?php }else{if($projectid=="*"){echo "<b>Please select Project ID first...</b>";}else{echo "<b>Calculation Not Found for this Project ID...</b>";}}}?>
