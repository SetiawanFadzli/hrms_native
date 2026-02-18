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
<?php include "function_file/function_cookies.php"; ?>
<?php	// Get page start time

$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "tbpayreimbursea", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "tbpayreimbursea_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "tbpayreimbursea_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "tbpayreimbursea_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "tbpayreimbursea_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "tbpayreimbursea_orderby", TRUE);

// Table level SQL
$empid=getMyCookies("empidpay");
$divisionid=getMyCookies("divisionidpay");

$deptid=getMyCookies("deptidpay");
$titleid=getMyCookies("titleidpay");
$startdate=getMyCookies("datepickerpay");
$enddate=getMyCookies("datepickerpay2");
$companyid=getMyCookies("companyidpay");

//echo $empid."--".$divisionid."--".$deptid."--".$titleid."--".$startdate."--".$enddate."--".$companyid;

$SELECT="SELECT `tbpayreimbursea`.*, `tbempinfa`.`firstname`, `tbempinfa`.`midname`, `tbempinfa`.`lastname` FROM ";
$FROM="`tbpayreimbursea` INNER JOIN `tbempinfa` ON `tbpayreimbursea`.`empid`=`tbempinfa`.`empid`";
$WHERE="`tbpayreimbursea`.`approved`='c' and `tbpayreimbursea`.`date_treat` between '$startdate' and '$enddate'";

$SELECT2="SELECT [tbpayreimbursea].*, [tbempinfa].[firstname], [tbempinfa].[midname], [tbempinfa].[lastname] FROM ";
$FROM2="[tbpayreimbursea] INNER JOIN [tbempinfa] ON [tbpayreimbursea].[empid]=[tbempinfa].[empid]";
$WHERE2="[tbpayreimbursea].[approved]='c' and [tbpayreimbursea].[date_treat] between '$startdate' and '$enddate'";

if(!empty($empid)){
	$WHERE.=" and `tbempinfa`.`empid`='$empid'";
	$WHERE2.=" and [tbempinfa].[empid]='$empid'";
}

if(!empty($divisionid)){
	$WHERE.=" and `tbempinfa`.`divisionid`='$divisionid'";
	$WHERE2.=" and [tbempinfa].[divisionid]='$divisionid'";
}

if(!empty($deptid)){
	$WHERE.=" and `tbempinfa`.`deptid`='$deptid'";
	$WHERE2.=" and [tbempinfa].[deptid]='$deptid'";
}

if(!empty($titleid)){
	$WHERE.=" and `tbempinfa`.`titleid`='$titleid'";
	$WHERE2.=" and [tbempinfa].[titleid]='$titleid'";
}

if(!empty($companyid)){
	$WHERE.=" and `tbempinfa`.`companyid`='$companyid'";
	$WHERE2.=" and [tbempinfa].[companyid]='$companyid'";
}

$GROUPBY="";
$HAVING="";
$GROUPBY2="";
$HAVING2="";
$ORDER="`tbpayreimbursea`.`date_treat`";
$ORDER2="[tbpayreimbursea].[date_treat]";
$FILTER="";
$FILTER2="";

$EW_REPORT_TABLE_SQL_FROM = $FROM;
$EW_REPORT_TABLE_SQL_SELECT = $SELECT . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = $WHERE;
$EW_REPORT_TABLE_SQL_GROUPBY = $GROUPBY;
$EW_REPORT_TABLE_SQL_HAVING = $HAVING;
$EW_REPORT_TABLE_SQL_ORDERBY = $ORDER;
$EW_REPORT_TABLE_SQL_USERID_FILTER = $FILTER;
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;


$EW_REPORT_TABLE_SQL_FROM2 = $FROM2;
$EW_REPORT_TABLE_SQL_SELECT2 = $SELECT2 . $EW_REPORT_TABLE_SQL_FROM2;
$EW_REPORT_TABLE_SQL_WHERE2 = $WHERE2;
$EW_REPORT_TABLE_SQL_GROUPBY2 = $GROUPBY2;
$EW_REPORT_TABLE_SQL_HAVING2 = $HAVING2;
$EW_REPORT_TABLE_SQL_ORDERBY2 = $ORDER2;
$EW_REPORT_TABLE_SQL_USERID_FILTER2 = $FILTER2;
$EW_REPORT_TABLE_SQL_CHART_BASE2 = $EW_REPORT_TABLE_SQL_FROM2;

$af_empid = NULL; // Popup filter for empid
$af_date_treat = NULL; // Popup filter for date_treat
$af_date_pay = NULL; // Popup filter for date_pay
$af_ttl_amount = NULL; // Popup filter for ttl_amount
$af_strdesc = NULL; // Popup filter for strdesc
$af_processed = NULL; // Popup filter for processed
$af_acc = NULL; // Popup filter for acc
$af_stmnt = NULL; // Popup filter for stmnt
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
$nDisplayGrps = 100; // Groups per page
$nGrpRange = 10;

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
$x_date_treat = NULL;
$x_date_pay = NULL;
$x_ttl_amount = NULL;
$x_strdesc = NULL;
$x_processed = NULL;
$x_approved = NULL;
$x_acc = NULL;
$x_stmnt = NULL;
$x_desc1 = NULL;
$x_desc2 = NULL;
$x_desc3 = NULL;
$x_desc4 = NULL;
$x_desc5 = NULL;
$x_desc6 = NULL;
$x_desc7 = NULL;
$x_desc8 = NULL;
$x_desc9 = NULL;
$x_desc10 = NULL;
$x_count_day1 = NULL;
$x_count_day2 = NULL;
$x_count_day3 = NULL;
$x_count_day4 = NULL;
$x_count_day5 = NULL;
$x_count_day6 = NULL;
$x_count_day7 = NULL;
$x_count_day8 = NULL;
$x_count_day9 = NULL;
$x_count_day10 = NULL;
$x_amount1 = NULL;
$x_amount2 = NULL;
$x_amount3 = NULL;
$x_amount4 = NULL;
$x_amount5 = NULL;
$x_amount6 = NULL;
$x_amount7 = NULL;
$x_amount8 = NULL;
$x_amount9 = NULL;
$x_amount10 = NULL;
$x_username = NULL;
$x_updated = NULL;

// Detail variables
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_firstname = NULL; $t_firstname = NULL; $ft_firstname = 200; $rf_firstname = NULL; $rt_firstname = NULL;
$o_midname = NULL; $t_midname = NULL; $ft_midname = 200; $rf_midname = NULL; $rt_midname = NULL;
$o_lastname = NULL; $t_lastname = NULL; $ft_lastname = 200; $rf_lastname = NULL; $rt_lastname = NULL;
$o_date_treat = NULL; $t_date_treat = NULL; $ft_date_treat = 133; $rf_date_treat = NULL; $rt_date_treat = NULL;
$o_date_pay = NULL; $t_date_pay = NULL; $ft_date_pay = 133; $rf_date_pay = NULL; $rt_date_pay = NULL;
$o_ttl_amount = NULL; $t_ttl_amount = NULL; $ft_ttl_amount = 3; $rf_ttl_amount = NULL; $rt_ttl_amount = NULL;
$o_strdesc = NULL; $t_strdesc = NULL; $ft_strdesc = 200; $rf_strdesc = NULL; $rt_strdesc = NULL;
$o_processed = NULL; $t_processed = NULL; $ft_processed = 200; $rf_processed = NULL; $rt_processed = NULL;
$o_acc = NULL; $t_acc = NULL; $ft_acc = 200; $rf_acc = NULL; $rt_acc = NULL;
$o_stmnt = NULL; $t_stmnt = NULL; $ft_stmnt = 200; $rf_stmnt = NULL; $rt_stmnt = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 9;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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

if(strtolower($DBTYPE)=="sql server"){
$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT2, $EW_REPORT_TABLE_SQL_WHERE2, $EW_REPORT_TABLE_SQL_GROUPBY2, $EW_REPORT_TABLE_SQL_HAVING2, 
$EW_REPORT_TABLE_SQL_ORDERBY2, $sFilter, @$sSort);
}else{
$sSql = ewrpt_BuildReportSql($EW_REPORT_TABLE_SQL_SELECT, $EW_REPORT_TABLE_SQL_WHERE, $EW_REPORT_TABLE_SQL_GROUPBY, $EW_REPORT_TABLE_SQL_HAVING, 
$EW_REPORT_TABLE_SQL_ORDERBY, $sFilter, @$sSort);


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
var EW_REPORT_DATE_SEPARATOR = "/";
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
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0" style="width:45%">
<!-- Top Container (Begin) -->
<tr><td><div id="ewTop" class="phpreportmaker">
<!-- top slot -->
<a name="top"></a>
<?php } ?>
<div style="padding-right:10px;">
  <p><span class="organization">Reimburse Receive Report</span></p>
  <p><strong>Periode : <?php echo date("d F Y", strtotime($startdate))."&nbsp;&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;&nbsp;".date("d F Y", strtotime($enddate));?></strong></p>
</div>
<br />
<?php if (@$sExport == "") { ?>
<a href="<?php echo $uri;?>?menu=rptpayreceivearpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptpayreceivearpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $uri;?>?menu=rptpayreceivearpt.php&export=word">Export to Word</a>
<br /><br />
<?php } ?>
<?php if (@$sExport == "") { ?>
</div></td></tr>
<!-- Top Container (End) -->
<tr>
	<!-- Left Container (Begin) -->
	<td valign="top"><div id="ewLeft" class="phpreportmaker">
	<!-- Left slot -->
	</div>
	  <div id="ewCenter" class="phpreportmaker">
	    <!-- center slot -->
  <?php } ?>
  <!-- summary report starts -->
  <div id="report_summary">
  <table class="ewGrid" cellspacing="0" width="" style="width:100%"><tr>
    <td class="ewGridContent">
  <!-- Report Grid (Begin) -->
  <div class="ewGridMiddlePanel">
    <table class="ewTable ewTableSeparate" cellspacing="0">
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
      <thead>
        <tr>
          <?php if (@$sExport <> "") { ?>
          <td width="6%" valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Employee ID</td>
          <?php } else { ?>
          <td width="7%" class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
              <td>Employee ID</td>
              </tr>
            </table></td>
          <?php } ?>
          <?php if (@$sExport <> "") { ?>
          <td width="20%" valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Name</td>
          <?php } else { ?>
          <td width="20%" class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
              <td>Name</td>
              </tr>
            </table></td>
          <?php } ?>
          <?php if (@$sExport <> "") { ?>
          <td width="15%" valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>"> Date Treat </td>
          <?php } else { ?>
          <td width="15%" class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
              <td>Date Treat</td>
              </tr>
            </table></td>
          <?php } ?>
          <?php if (@$sExport <> "") { ?>
          <td width="10%" valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>">Amount</td>
          <?php } else { ?>
          <td width="10%" class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
              <td>Amount</td>
              </tr>
            </table></td>
          <?php } ?>
          <?php if (@$sExport <> "") { ?>
          <td width="25%" valign="bottom" class="ewTableHeader" style="<?php echo $border1;?>"> Description</td>
          <?php } else { ?>
          <td width="25%" class="ewTableHeader"><table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
              <td>Description</td>
              </tr>
            </table></td>
          <?php } ?>
          </tr>
        </thead>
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
          <td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_empid) ?></td>
          <td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>">
		  <?php 
		  	$name=$x_firstname;
		  	$name.=(!empty($x_midname))?" ".$x_midname:"";
		  	$name.=(!empty($x_lastname))?" ".$x_lastname:"";
		  	echo $name;
		  ?>
          </td>
          <td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo date("d M Y", strtotime(ewrpt_ViewValue(ewrpt_FormatDateTime($x_date_treat,5)))) ?></td>
          <td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo number_format(ewrpt_ViewValue($x_ttl_amount),0,".",",") ?></td>
          <td<?php echo $sItemRowClass; ?> style="<?php echo $border2.' '.$color;?>"><?php echo ewrpt_ViewValue($x_strdesc) ?></td>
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
  <form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptpayreceivearpt.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
  <table border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td nowrap>
  <?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
  <?php if ($Pager->RecordCount > 0) { ?>
        <table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
  <!--first page button-->
          <?php if ($Pager->FirstButton->Enabled) { ?>
          <td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptpayreceivearpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
          <?php } else { ?>
          <td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
          <?php } ?>
  <!--previous page button-->
          <?php if ($Pager->PrevButton->Enabled) { ?>
          <td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptpayreceivearpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
          <?php } else { ?>
          <td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
          <?php } ?>
  <!--current page number-->
          <td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
  <!--next page button-->
          <?php if ($Pager->NextButton->Enabled) { ?>
          <td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptpayreceivearpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
          <?php } else { ?>
          <td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
          <?php } ?>
  <!--last page button-->
          <?php if ($Pager->LastButton->Enabled) { ?>
          <td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptpayreceivearpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
	    </div><br />	    <div id="ewRight" class="phpreportmaker">
	      <!-- Right slot -->
	      </div></td>
	<!-- Left Container (End) -->
	<!-- Center Container - Report (Begin) -->
	<!-- Center Container - Report (End) -->
	<!-- Right Container (Begin) -->
	<!-- Right Container (End) -->
</tr>
<!-- Bottom Container (Begin) -->
<tr><td><div id="ewBottom" class="phpreportmaker">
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

	//echo "sql (GetCnt): " . $sql . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);
	if(strtolower($GLOBALS["DBTYPE"]=="sql server")){
		$wrksql = convert_query($wrksql, 1);
	}
	//echo "wrksql: (rsgrp)" . $sSql . "<br>";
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
		$GLOBALS['x_firstname'] = $rs->fields('firstname');
		$GLOBALS['x_midname'] = $rs->fields('midname');
		$GLOBALS['x_lastname'] = $rs->fields('lastname');
		$GLOBALS['x_date_treat'] = $rs->fields('date_treat');
		$GLOBALS['x_date_pay'] = $rs->fields('date_pay');
		$GLOBALS['x_ttl_amount'] = $rs->fields('ttl_amount');
		$GLOBALS['x_strdesc'] = $rs->fields('strdesc');
		$GLOBALS['x_processed'] = $rs->fields('processed');
		$GLOBALS['x_approved'] = $rs->fields('approved');
		$GLOBALS['x_acc'] = $rs->fields('acc');
		$GLOBALS['x_stmnt'] = $rs->fields('stmnt');
		$GLOBALS['x_desc1'] = $rs->fields('desc1');
		$GLOBALS['x_desc2'] = $rs->fields('desc2');
		$GLOBALS['x_desc3'] = $rs->fields('desc3');
		$GLOBALS['x_desc4'] = $rs->fields('desc4');
		$GLOBALS['x_desc5'] = $rs->fields('desc5');
		$GLOBALS['x_desc6'] = $rs->fields('desc6');
		$GLOBALS['x_desc7'] = $rs->fields('desc7');
		$GLOBALS['x_desc8'] = $rs->fields('desc8');
		$GLOBALS['x_desc9'] = $rs->fields('desc9');
		$GLOBALS['x_desc10'] = $rs->fields('desc10');
		$GLOBALS['x_count_day1'] = $rs->fields('count_day1');
		$GLOBALS['x_count_day2'] = $rs->fields('count_day2');
		$GLOBALS['x_count_day3'] = $rs->fields('count_day3');
		$GLOBALS['x_count_day4'] = $rs->fields('count_day4');
		$GLOBALS['x_count_day5'] = $rs->fields('count_day5');
		$GLOBALS['x_count_day6'] = $rs->fields('count_day6');
		$GLOBALS['x_count_day7'] = $rs->fields('count_day7');
		$GLOBALS['x_count_day8'] = $rs->fields('count_day8');
		$GLOBALS['x_count_day9'] = $rs->fields('count_day9');
		$GLOBALS['x_count_day10'] = $rs->fields('count_day10');
		$GLOBALS['x_amount1'] = $rs->fields('amount1');
		$GLOBALS['x_amount2'] = $rs->fields('amount2');
		$GLOBALS['x_amount3'] = $rs->fields('amount3');
		$GLOBALS['x_amount4'] = $rs->fields('amount4');
		$GLOBALS['x_amount5'] = $rs->fields('amount5');
		$GLOBALS['x_amount6'] = $rs->fields('amount6');
		$GLOBALS['x_amount7'] = $rs->fields('amount7');
		$GLOBALS['x_amount8'] = $rs->fields('amount8');
		$GLOBALS['x_amount9'] = $rs->fields('amount9');
		$GLOBALS['x_amount10'] = $rs->fields('amount10');
		$GLOBALS['x_username'] = $rs->fields('username');
		$GLOBALS['x_updated'] = $rs->fields('updated');
		$val[1] = $GLOBALS['x_empid'];
		$val[2] = $GLOBALS['x_firstname'];
		$val[3] = $GLOBALS['x_midname'];
		$val[4] = $GLOBALS['x_lastname'];
		$val[5] = $GLOBALS['x_date_treat'];
		$val[6] = $GLOBALS['x_date_pay'];
		$val[7] = $GLOBALS['x_ttl_amount'];
		$val[8] = $GLOBALS['x_strdesc'];
		$val[9] = $GLOBALS['x_processed'];
		$val[10] = $GLOBALS['x_acc'];
		$val[11] = $GLOBALS['x_stmnt'];
	} else {
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_firstname'] = "";
		$GLOBALS['x_midname'] = "";
		$GLOBALS['x_lastname'] = "";
		$GLOBALS['x_date_treat'] = "";
		$GLOBALS['x_date_pay'] = "";
		$GLOBALS['x_ttl_amount'] = "";
		$GLOBALS['x_strdesc'] = "";
		$GLOBALS['x_processed'] = "";
		$GLOBALS['x_approved'] = "";
		$GLOBALS['x_acc'] = "";
		$GLOBALS['x_stmnt'] = "";
		$GLOBALS['x_desc1'] = "";
		$GLOBALS['x_desc2'] = "";
		$GLOBALS['x_desc3'] = "";
		$GLOBALS['x_desc4'] = "";
		$GLOBALS['x_desc5'] = "";
		$GLOBALS['x_desc6'] = "";
		$GLOBALS['x_desc7'] = "";
		$GLOBALS['x_desc8'] = "";
		$GLOBALS['x_desc9'] = "";
		$GLOBALS['x_desc10'] = "";
		$GLOBALS['x_count_day1'] = "";
		$GLOBALS['x_count_day2'] = "";
		$GLOBALS['x_count_day3'] = "";
		$GLOBALS['x_count_day4'] = "";
		$GLOBALS['x_count_day5'] = "";
		$GLOBALS['x_count_day6'] = "";
		$GLOBALS['x_count_day7'] = "";
		$GLOBALS['x_count_day8'] = "";
		$GLOBALS['x_count_day9'] = "";
		$GLOBALS['x_count_day10'] = "";
		$GLOBALS['x_amount1'] = "";
		$GLOBALS['x_amount2'] = "";
		$GLOBALS['x_amount3'] = "";
		$GLOBALS['x_amount4'] = "";
		$GLOBALS['x_amount5'] = "";
		$GLOBALS['x_amount6'] = "";
		$GLOBALS['x_amount7'] = "";
		$GLOBALS['x_amount8'] = "";
		$GLOBALS['x_amount9'] = "";
		$GLOBALS['x_amount10'] = "";
		$GLOBALS['x_username'] = "";
		$GLOBALS['x_updated'] = "";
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
				$nDisplayGrps = 100; // Non-numeric, load default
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
			$nDisplayGrps = 100; // Load default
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
			$_SESSION["sort_tbpayreimbursea_empid"] = "";
			$_SESSION["sort_tbpayreimbursea_date_treat"] = "";
			$_SESSION["sort_tbpayreimbursea_date_pay"] = "";
			$_SESSION["sort_tbpayreimbursea_ttl_amount"] = "";
			$_SESSION["sort_tbpayreimbursea_strdesc"] = "";
			$_SESSION["sort_tbpayreimbursea_processed"] = "";
			$_SESSION["sort_tbpayreimbursea_acc"] = "";
			$_SESSION["sort_tbpayreimbursea_stmnt"] = "";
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
