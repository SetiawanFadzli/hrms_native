<?php
session_start();
ob_start();

$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include "report/phprptinc/ewrcfg3.php"; ?>
<?php include "report/phprptinc/ewmysql.php"; ?>
<?php include "report/phprptinc/ewrfn3.php"; ?>
<?php include "function_file/function_crypt.php"; ?>
<?php include "function_file/function_cookies.php"; ?>
<?php
// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();
$datepicker=$_GET['datepicker'];
$debet=$_GET['debet'];
// echo "27->".$_GET['debet']."<br/>";
// echo "28->".$_GET['datepicker']."<br/>";

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptpayinstbanka_admin", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptpayinstbanka_admin_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptpayinstbanka_admin_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptpayinstbanka_admin_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptpayinstbanka_admin_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptpayinstbanka_admin_orderby", TRUE);

$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
$username=getMyCookies("keico_username");
// Table level SQL
$grpreport=$_POST['grpreport'];
// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`rptpayinstbanka_".$username."`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`rptpayinstbanka_".$username."`.`deptid` asc, `rptpayinstbanka_".$username."`.`name` asc";
$EW_REPORT_TABLE_SQL_ORDERBY = "";
//$EW_REPORT_TABLE_SQL_ORDERBY = "`rptpayinstbanka_".$username."`.`companyid`, `rptpayinstbanka_".$username."`.`///divisionid`, `rptpayinstbanka_".$username."`.`deptid`, `rptpayinstbanka_".$username."`.`titleid`, //`rptpayinstbanka_".$username."`.`empid` ASC";
$af_empid = NULL; // Popup filter for empid
$af_fullname = NULL; // Popup filter for firstname
$af_companyid = NULL; // Popup filter for companyid
$af_divisionid = NULL; // Popup filter for divisionid
$af_deptid = NULL; // Popup filter for deptid
$af_titleid = NULL; // Popup filter for titleid
?>
<?php
$sExport = @$_REQUEST["export"]; // Load export request
if ($sExport == "html") {

	// Printer friendly
}
if ($sExport == "excel") {
	header('Content-Type: application/vnd.ms-excel');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.xls');
}
if ($sExport == "word") {
	header('Content-Type: application/vnd.ms-word');
	header('Content-Disposition: attachment; filename=' . EW_REPORT_TABLE_VAR .'.doc');
}
?>
<?php

// Initialize common variables
// Paging variables

$nRecCount = 0; // Record count
$nStartGrp = 0; // Start group
$nStopGrp = 0; // Stop group
$nTotalGrps = 0; // Total groups
$nGrpCount = 0; // Group count
$nDisplayGrps = 50; // Groups per page
$nGrpRange = 50;

// Clear field for ext filter
$sClearExtFilter = "";

// Non-Text Extended Filters
// Text Extended Filters
// Custom filters

$ewrpt_CustomFilters = array();
?>
<?php
?>
<?php

// Field variables
$x_empid = NULL;
$x_name = NULL;
$x_companyid = NULL;
$x_divisionid = NULL;
$x_deptid = NULL;
$x_titleid = NULL;
$x_datefr = NULL;
$x_bankid = NULL;
$x_accnumber = NULL;
$x_accname = NULL;
$x_salrypertrans = NULL;
$x_bankamount = NULL;
$x_terbilang = NULL;


// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_name = NULL; $t_name = NULL; $ft_name = 200; $rf_name = NULL; $rt_name = NULL;
$o_companyid = NULL; $t_companyid = NULL; $ft_companyid = 200; $rf_companyid = NULL; $rt_companyid = NULL;
$o_divisionid = NULL; $t_divisionid = NULL; $ft_divisionid = 200; $rf_divisionid = NULL; $rt_divisionid = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 200; $rf_deptid = NULL; $rt_deptid = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 200; $rf_titleid = NULL; $rt_titleid = NULL;
$o_datefr = NULL; $t_datefr = NULL; $ft_datefr = 200; $rf_datefr = NULL; $rt_datefr = NULL;
$o_bankid = NULL; $t_bankid = NULL; $ft_bankid = 200; $rf_bankid = NULL; $rt_bankid = NULL;
$o_accnumber = NULL; $t_accnumber = NULL; $ft_accnumber = 200; $rf_accnumber = NULL; $rt_accnumber = NULL;
$o_accname = NULL; $t_accname = NULL; $ft_accname = 200; $rf_accname = NULL; $rt_accname = NULL;
$o_salrypertrans = NULL; $t_salrypertrans = NULL; $ft_salrypertrans = 3; $rf_salrypertrans = NULL; $rt_salrypertrans = NULL;
$o_bankamount = NULL; $t_bankamount = NULL; $ft_bankamount = 5; $rf_bankamount = NULL; $rt_bankamount = NULL;
$o_terbilang = NULL; $t_terbilang = NULL; $ft_terbilang = 200; $rf_terbilang = NULL; $rt_terbilang = NULL;


// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 14;
$nGrps = 1;
$val = ewrpt_InitArray($nDtls, 0);
$cnt = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$smry = ewrpt_Init2DArray($nGrps, $nDtls, 0);
$mn = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$mx = ewrpt_Init2DArray($nGrps, $nDtls, NULL);
$grandsmry = ewrpt_InitArray($nDtls, 0);
$grandmn = ewrpt_InitArray($nDtls, NULL);
$grandmx = ewrpt_InitArray($nDtls, NULL);

// Set up if accumulation required
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

// Set up groups per page dynamically
SetUpDisplayGrps();

// Set up popup filter
SetupPopup();

// Extended filter
$sExtendedFilter = "";

// Build popup filter
$sPopupFilter = GetPopupFilter();

//echo "popup filter: " . $sPopupFilter . "<br>";
if ($sPopupFilter <> "") {
	if ($sFilter <> "")
		$sFilter = "($sFilter) AND ($sPopupFilter)";
	else
		$sFilter = $sPopupFilter;
}

// No filter
$bFilterApplied = FALSE;

// Get sort
$sSort = getSort();

// Get total count
$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, $EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);

$Q=sql_query($sSql);
$Jumlahrecord=0;
$Jumlahbankamount=0;
while($D=sql_fetch_array($Q)){
	$Jumlahrecord++;
	
	$Jumlahbankamount+=decrypt($D['bankamount']);
}

$nTotalGrps = GetCnt($sSql);
if ($nDisplayGrps <= 0) // Display all groups
	$nDisplayGrps = $nTotalGrps;
$nStartGrp = 1;

// Show header
$bShowFirstHeader = ($nTotalGrps > 0);

//$bShowFirstHeader = TRUE; // Uncomment to always show header
// Set up start position if not export all

if (EW_REPORT_EXPORT_ALL && @$sExport <> "")
    $nDisplayGrps = $nTotalGrps;
else
    SetUpStartGroup(); 

// Get current page records
$rs = GetRs($sSql, $nStartGrp, $nDisplayGrps);

?>
<?php include "report/phprptinc/header.php"; ?>
<?php if (@$sExport == "") { ?>
<script type="text/javascript">
var EW_REPORT_DATE_SEPARATOR = "-";
if (EW_REPORT_DATE_SEPARATOR == "") EW_REPORT_DATE_SEPARATOR = "/"; // Default date separator
</script>
<script type="text/javascript" src="phprptjs/ewrpt.js"></script>
<?php } ?>
<?php if (@$sExport == "") { ?>
<script src="phprptjs/popup.js" type="text/javascript"></script>
<script src="phprptjs/ewrptpop.js" type="text/javascript"></script>
<script src="FusionChartsFree/JSClass/FusionCharts.js" type="text/javascript"></script>
<script type="text/javascript">

var EW_REPORT_POPUP_ALL = "(All)";
var EW_REPORT_POPUP_OK = "  OK  ";
var EW_REPORT_POPUP_CANCEL = "Cancel";
var EW_REPORT_POPUP_FROM = "From";
var EW_REPORT_POPUP_TO = "To";
var EW_REPORT_POPUP_PLEASE_SELECT = "Please Select";
var EW_REPORT_POPUP_NO_VALUE = "No value selected!";

// popup fields
</script>
<?php } ?>
<?php if (@$sExport == "") { ?>
<!-- Table Container (Begin) -->
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
<!-- Top Container (Begin) -->
<tr><td colspan="3"><div id="ewTop" class="phpreportmaker">
<!-- top slot -->
<a name="top"></a>
<?php } 
$categorys=@explode(",", getMyCookies("categorypay"));
	$category=ucwords($categorys[1]);
	
	$periode=getMyCookies("periodepay");
?>
<p><span class="organization" style="font-size:12px">Bank Payment Instruction</span></p>

<?php
	if(strtolower($category) == "daily"){
		echo "<p><strong>Periode : $periode</strong></p>";
  		echo "<p><strong>Date : ".date("F Y", strtotime(getMyCookies("datefrpay")."-01"))."</strong></p>";
	}else{
		echo "<p><strong>Periode : ".date("F Y", strtotime(getMyCookies("datefrpay")."-01"))."</strong></p>";
	}
?>
<?php if (@$sExport == "") { ?>
<a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&export=word">Export to Word</a>
<?php } ?>
<br /><br />
<?php if (@$sExport == "") { ?>
</div></td></tr>
<!-- Top Container (End) -->
<tr>
	<!-- Left Container (Begin) -->
	<td valign="top"><div id="ewLeft" class="phpreportmaker">
	<!-- Left slot -->
	</div></td>
	<!-- Left Container (End) -->
	<!-- Center Container - Report (Begin) -->
	<td valign="top" class="ewPadding"><div id="ewCenter" class="phpreportmaker">
	<!-- center slot -->
<?php } ?>
<!-- summary report starts -->
<div id="report_summary">
<table class="ewGrid" cellspacing="0"><tr>
	<td class="ewGridContent">
<!-- Report Grid (Begin) -->
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0">
<tr>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			P
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				$pecah_datepicker=explode("-",$datepicker);
				echo $pecah_datepicker[0].$pecah_datepicker[1].$pecah_datepicker[2];
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				echo $debet;
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				echo $Jumlahrecord;
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				echo $Jumlahbankamount;
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				
			?>
		</td>
</tr>
<?php

// Set the last group to display if not export all
if (EW_REPORT_EXPORT_ALL && @$sExport <> "") {
	$nStopGrp = $nTotalGrps;
} else {
	$nStopGrp = $nStartGrp + $nDisplayGrps - 1;
}

// Stop group <= total number of groups
if (intval($nStopGrp) > intval($nTotalGrps))
	$nStopGrp = $nTotalGrps;
$nRecCount = 0;

// Get first row
if ($nTotalGrps > 0) {
	GetRow(1);
	$nGrpCount = 1;
}


while (($rs && !$rs->EOF) || $bShowFirstHeader) {

	// Show header
	if(@$sExport <> ""){
		$border1="background-color:#ACB5FD; border:1px solid #000;"; 
		$border2="border:1px solid #000;"; 
	}else{		
		$border1=""; 
		$border2="";	
	}

	// Show header
	if ($bShowFirstHeader) {
?>
	
	<tbody>
<?php
		$bShowFirstHeader = FALSE;
	}
	$nRecCount++;

		// Set row color
		$sItemRowClass = " class=\"ewTableRow\"";
		
		if (@$sExport <> "") {
			$ncolor++;
			if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
		}

		// Display alternate color for rows
		if ($nRecCount % 2 <> 1)
			$sItemRowClass = " class=\"ewTableAltRow\"";
?>
	<tr>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php echo ewrpt_ViewValue($x_accnumber) ?>
		</td>
		
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php echo ewrpt_ViewValue($x_name) ?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			IDR
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php echo number_format(floatval(decrypt(ewrpt_ViewValue($x_bankamount))),0,".",",") ?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			GAJI <?php echo date("F Y", strtotime(getMyCookies("datefrpay")."-01"));?>
		</td>
		
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
		<?php
			list($bankid,$bankname)=explode(",",$x_bankid);
			
			if(strtolower($bankname)=="bank mandiri"){
				echo "IBU";
			}else{
				echo "LBU";
			}
			?>
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">

		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
			<?php echo $bankname; ?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			<?php
				$S_infa="SELECT * FROM `tbempinfa` WHERE `empid`='$x_empid'";
				$Q_infa=sql_query($S_infa);
				$D_infa=sql_fetch_array($Q_infa);
				echo $D_infa['bankplace1'];
			?>
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
				
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
				N
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
				
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
				
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
				
		</td>
		<td <?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
			Ext Payment Detail
		</td>
	</tr>
<?php

		// Accumulate page summary
		AccumulateSummary();

		// Get next record
		GetRow(2);
	$nGrpCount++;
} // End while
?>
	</tbody>
	<tfoot>
	</tfoot>
</table>
</div>
<?php if (@$sExport == "") { ?>
<div class="ewGridLowerPanel">
<form action="payroll_report.php?menu=rptpayinstbankarpt.php&page=1" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $uri;?>?menu=rptpayinstbankarpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/lastdisab.gif" alt="Last" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpreportmaker">&nbsp;of <?php echo $Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpreportmaker"> <?php echo $Pager->FromIndex ?> to <?php echo $Pager->ToIndex ?> of <?php echo $Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($sFilter == "0=101") { ?>
	<span class="phpreportmaker">Please enter search criteria</span>
	<?php } else { ?>
	<span class="phpreportmaker">No records found</span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($nTotalGrps > 0) { ?>
		<td nowrap>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td align="right" valign="top" nowrap><span class="phpreportmaker">Records Per Page&nbsp;
<select name="<?php echo EW_REPORT_TABLE_GROUP_PER_PAGE; ?>" onChange="this.form.submit();" class="phpreportmaker">
<option value="1"<?php if ($nDisplayGrps == 1) echo " selected" ?>>1</option>
<option value="2"<?php if ($nDisplayGrps == 2) echo " selected" ?>>2</option>
<option value="3"<?php if ($nDisplayGrps == 3) echo " selected" ?>>3</option>
<option value="4"<?php if ($nDisplayGrps == 4) echo " selected" ?>>4</option>
<option value="5"<?php if ($nDisplayGrps == 5) echo " selected" ?>>5</option>
<option value="10"<?php if ($nDisplayGrps == 10) echo " selected" ?>>10</option>
<option value="20"<?php if ($nDisplayGrps == 20) echo " selected" ?>>20</option>
<option value="50"<?php if ($nDisplayGrps == 50) echo " selected" ?>>50</option>
<option value="ALL"<?php if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] == -1) echo " selected" ?>>All</option>
</select>
		</span></td>
<?php } ?>
	</tr>
</table>
</form>
</div>
<?php } ?>
</td></tr></table>
</div>
<!-- Summary Report Ends -->
<?php if (@$sExport == "") { ?>
	</div><br /></td>
	<!-- Center Container - Report (End) -->
	<!-- Right Container (Begin) -->
	<td valign="top"><div id="ewRight" class="phpreportmaker">
	<!-- Right slot -->
	</div></td>
	<!-- Right Container (End) -->
</tr>
<!-- Bottom Container (Begin) -->
<tr><td colspan="3"><div id="ewBottom" class="phpreportmaker">
	<!-- Bottom slot -->
	</div><br /></td></tr>
<!-- Bottom Container (End) -->
</table>
<!-- Table Container (End) -->
<?php } ?>
<?php
$conn->Close();

// display elapsed time
if (defined("EW_REPORT_DEBUG_ENABLED"))
	echo ewrpt_calcElapsedTime($starttime);
?>
<?php include "report/phprptinc/footer.php"; ?>
<?php

// Accummulate summary
function AccumulateSummary() {
	global $smry, $cnt, $col, $val, $mn, $mx;
	$cntx = count($smry);
	for ($ix = 0; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy]++;
			if ($col[$iy]) {
				$valwrk = $val[$iy];
				if (is_null($valwrk) || !is_numeric($valwrk)) {

					// skip
				} else {
					$smry[$ix][$iy] += $valwrk;
					if (is_null($mn[$ix][$iy])) {
						$mn[$ix][$iy] = $valwrk;
						$mx[$ix][$iy] = $valwrk;
					} else {
						if ($mn[$ix][$iy] > $valwrk) $mn[$ix][$iy] = $valwrk;
						if ($mx[$ix][$iy] < $valwrk) $mx[$ix][$iy] = $valwrk;
					}
				}
			}
		}
	}
	$cntx = count($smry);
	for ($ix = 1; $ix < $cntx; $ix++) {
		$cnt[$ix][0]++;
	}
}

// Reset level summary
function ResetLevelSummary($lvl) {
	global $smry, $cnt, $col, $mn, $mx, $nRecCount;

	// Clear summary values
	$cntx = count($smry);
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnty = count($smry[$ix]);
		for ($iy = 1; $iy < $cnty; $iy++) {
			$cnt[$ix][$iy] = 0;
			if ($col[$iy]) {
				$smry[$ix][$iy] = 0;
				$mn[$ix][$iy] = NULL;
				$mx[$ix][$iy] = NULL;
			}
		}
	}
	$cntx = count($smry);
	for ($ix = $lvl; $ix < $cntx; $ix++) {
		$cnt[$ix][0] = 0;
	}

	// Clear old values
	// Reset record count

	$nRecCount = 0;
}

// Accummulate grand summary
function AccumulateGrandSummary() {
	global $cnt, $col, $val, $grandsmry, $grandmn, $grandmx;
	@$cnt[0][0]++;
	for ($iy = 1; $iy < count($grandsmry); $iy++) {
		if ($col[$iy]) {
			$valwrk = $val[$iy];
			if (is_null($valwrk) || !is_numeric($valwrk)) {

				// skip
			} else {
				$grandsmry[$iy] += $valwrk;
				if (is_null($grandmn[$iy])) {
					$grandmn[$iy] = $valwrk;
					$grandmx[$iy] = $valwrk;
				} else {
					if ($grandmn[$iy] > $valwrk) $grandmn[$iy] = $valwrk;
					if ($grandmx[$iy] < $valwrk) $grandmx[$iy] = $valwrk;
				}
			}
		}
	}
}

// Get count
function GetCnt($sql) {
	global $conn;

	//echo "sql (GetCnt): " . convert_query($sql) . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
 //convert_query($wrksql);
	//echo "wrksql: (rsgrp)" . convert_query($sSql) . "<br>";
	$rswrk = $conn->Execute($wrksql);
	return $rswrk;
}

// Get row values
function GetRow($opt) {
	global $rs, $val;
	if (!$rs)
		return;
	if ($opt == 1) { // Get first row
		$rs->MoveFirst();
	} else { // Get next row
		$rs->MoveNext();
	}
	if (!$rs->EOF) {
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_companyid'] = $rs->fields('companyid');
		$GLOBALS['x_divisionid'] = $rs->fields('divisionid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_datefr'] = $rs->fields('datefr');
		$GLOBALS['x_bankid'] = $rs->fields('bankid');
		$GLOBALS['x_accnumber'] = $rs->fields('accnumber');
		$GLOBALS['x_accname'] = $rs->fields('accname');
		$GLOBALS['x_salrypertrans'] = $rs->fields('salrypertrans');
		$GLOBALS['x_bankamount'] = $rs->fields('bankamount');
		$GLOBALS['x_terbilang'] = $rs->fields('terbilang');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_name'];
		$val[3] = $GLOBALS['x_companyid'];
		$val[4] = $GLOBALS['x_divisionid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_titleid'];
		$val[7] = $GLOBALS['x_datefr'];
		$val[8] = $GLOBALS['x_bankid'];
		$val[9] = $GLOBALS['x_accnumber'];
		$val[10] = $GLOBALS['x_accname'];
		$val[11] = $GLOBALS['x_salrypertrans'];
		$val[12] = $GLOBALS['x_bankamount'];
		$val[13] = $GLOBALS['x_terbilang'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_companyid'] = "";
		$GLOBALS['x_divisionid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_datefr'] = "";
		$GLOBALS['x_bankid'] = "";
		$GLOBALS['x_accnumber'] = "";
		$GLOBALS['x_accname'] = "";
		$GLOBALS['x_salrypertrans'] = "";
		$GLOBALS['x_bankamount'] = "";
		$GLOBALS['x_terbilang'] = "";
	}
}

//  Set up starting group
function SetUpStartGroup() {
	global $nStartGrp, $nTotalGrps, $nDisplayGrps;

	// Exit if no groups
	if ($nDisplayGrps == 0)
		return;

	// Check for a 'start' parameter
	if (@$_REQUEST[EW_REPORT_TABLE_START_GROUP] != "") {
		$nStartGrp = $_REQUEST[EW_REPORT_TABLE_START_GROUP];
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (@$_REQUEST["pageno"] != "") {
		$nPageNo = $_REQUEST["pageno"];
		if (is_numeric($nPageNo)) {
			$nStartGrp = ($nPageNo-1)*$nDisplayGrps+1;
			if ($nStartGrp <= 0) {
				$nStartGrp = 1;
			} elseif ($nStartGrp >= intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1) {
				$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps)*$nDisplayGrps+1;
			}
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
		} else {
			$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];
		}
	} else {
		$nStartGrp = @$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP];	
	}

	// Check if correct start group counter
	if (!is_numeric($nStartGrp) || $nStartGrp == "") { // Avoid invalid start group counter
		$nStartGrp = 1; // Reset start group counter
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (intval($nStartGrp) > intval($nTotalGrps)) { // Avoid starting group > total groups
		$nStartGrp = intval(($nTotalGrps-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to last page first group
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} elseif (($nStartGrp-1) % $nDisplayGrps <> 0) {
		$nStartGrp = intval(($nStartGrp-1)/$nDisplayGrps) * $nDisplayGrps + 1; // Point to page boundary
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	}
}

// Set up popup
function SetupPopup() {
	global $conn, $sFilter;

	// Initialize popup
	// Process post back form

	if (count($_POST) > 0) {
		$sName = @$_POST["popup"]; // Get popup form name
		if ($sName <> "") {
		$cntValues = (is_array(@$_POST["sel_$sName"])) ? count($_POST["sel_$sName"]) : 0;
			if ($cntValues > 0) {
				$arValues = ewrpt_StripSlashes($_POST["sel_$sName"]);
				if (trim($arValues[0]) == "") // Select all
					$arValues = EW_REPORT_INIT_VALUE;
				$_SESSION["sel_$sName"] = $arValues;
				$_SESSION["rf_$sName"] = ewrpt_StripSlashes(@$_POST["rf_$sName"]);
				$_SESSION["rt_$sName"] = ewrpt_StripSlashes(@$_POST["rt_$sName"]);
				ResetPager();
			}
		}

	// Get 'reset' command
	} elseif (@$_REQUEST["cmd"] <> "") {
		$sCmd = $_REQUEST["cmd"];
		if (strtolower($sCmd) == "reset") {
			ResetPager();
		}
	}

	// Load selection criteria to array
}

// Reset pager
function ResetPager() {

	// Reset start position (reset command)
	global $nStartGrp, $nTotalGrps;
	$nStartGrp = 1;
	$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
}
?>
<?php

// Set up number of groups displayed per page
function SetUpDisplayGrps() {
	global $nDisplayGrps, $nStartGrp;
	$sWrk = @$_REQUEST[EW_REPORT_TABLE_GROUP_PER_PAGE];
	if ($sWrk <> "") {
		if (is_numeric($sWrk)) {
			$nDisplayGrps = intval($sWrk);
		} else {
			if (strtoupper($sWrk) == "ALL") { // display all groups
				$nDisplayGrps = -1;
			} else {
				$nDisplayGrps = 50; // Non-numeric, load default
			}
		}
		$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] = $nDisplayGrps; // Save to session

		// Reset start position (reset command)
		$nStartGrp = 1;
		$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = $nStartGrp;
	} else {
		if (@$_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE] <> "") {
			$nDisplayGrps = $_SESSION[EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE]; // Restore from session
		} else {
			$nDisplayGrps = 50; // Load default
		}
	}
}
?>
<?php

// Return poup filter
function GetPopupFilter() {
	$sWrk = "";
	return $sWrk;
}
?>
<?php

//-------------------------------------------------------------------------------
// Function getSort
// - Return Sort parameters based on Sort Links clicked
// - Variables setup: Session[EW_REPORT_TABLE_SESSION_ORDER_BY], Session["sort_Table_Field"]
function getSort()
{

	// Check for a resetsort command
	if (strlen(@$_REQUEST["cmd"]) > 0) {
		$sCmd = @$_REQUEST["cmd"];
		if ($sCmd == "resetsort") {
			$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY] = "";
			$_SESSION[EW_REPORT_TABLE_SESSION_START_GROUP] = 1;
			$_SESSION["sort_rptpayinstbanka_admin_empid"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_name"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_companyid"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_divisionid"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_deptid"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_titleid"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_datefr"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_bankid"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_accnumber"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_accname"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_salrypertrans"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_bankamount"] = "";
			$_SESSION["sort_rptpayinstbanka_admin_terbilang"] = "";
		}

	// Check for an Order parameter
	} elseif (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY]) > 0) {
		$sSortSql = "";
		$sSortField = "";
		$sOrder = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY];
		if (strlen(@$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE]) > 0) {
			$sOrderType = @$_REQUEST[EW_REPORT_TABLE_ORDER_BY_TYPE];
		} else {
			$sOrderType = "";
		}
	}
	return @$_SESSION[EW_REPORT_TABLE_SESSION_ORDER_BY];
}
?>
