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
<?php
  $keico_username=getMyCookies("keico_username");

// Get page start time
$starttime = ewrpt_microtime();

// Open connection to the database
$conn = ewrpt_Connect();

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptarecapitulationarpt", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptarecapitulationarpt_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptarecapitulationarpt_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptarecapitulationarpt_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptarecapitulationarpt_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptarecapitulationarpt_orderby", TRUE);

// Table level SQL
$EW_REPORT_TABLE_SQL_FROM = "`rep_sum_daily`";
$EW_REPORT_TABLE_SQL_SELECT = "SELECT * FROM " . $EW_REPORT_TABLE_SQL_FROM;
$EW_REPORT_TABLE_SQL_WHERE = "`username`='$keico_username'";
$EW_REPORT_TABLE_SQL_GROUPBY = "";
$EW_REPORT_TABLE_SQL_HAVING = "";
$EW_REPORT_TABLE_SQL_ORDERBY = "`name` ASC";
$EW_REPORT_TABLE_SQL_USERID_FILTER = "";
$EW_REPORT_TABLE_SQL_CHART_BASE = $EW_REPORT_TABLE_SQL_FROM;
$af_username = NULL; // Popup filter for username
$af_empid = NULL; // Popup filter for empid
$af_name = NULL; // Popup filter for name
$af_titleid = NULL; // Popup filter for titleid
$af_deptid = NULL; // Popup filter for deptid
$af_vt_normal = NULL; // Popup filter for vt_normal
$af_tot_normal = NULL; // Popup filter for tot_normal
$af_vt_jam_kerja = NULL; // Popup filter for vt_jam_kerja
$af_tot_jam_kerja = NULL; // Popup filter for tot_jam_kerja
$af_vt_terlambat = NULL; // Popup filter for vt_terlambat
$af_tot_terlambat = NULL; // Popup filter for tot_terlambat
$af_real_overtime = NULL; // Popup filter for real_overtime
$af_tot_overtime = NULL; // Popup filter for tot_overtime
$af_tot_srtlbr = NULL; // Popup filter for tot_srtlbr
$af_masuk = NULL; // Popup filter for masuk
$af_masuklibur = NULL; // Popup filter for masuklibur
$af_tdk_lengkap = NULL; // Popup filter for tdk_lengkap
$af_tdk_masuk = NULL; // Popup filter for tdk_masuk
$af_late = NULL; // Popup filter for late
$af_day_1 = NULL; // Popup filter for day_1
$af_day_2 = NULL; // Popup filter for day_2
$af_day_3 = NULL; // Popup filter for day_3
$af_day_4 = NULL; // Popup filter for day_4
$af_day_5 = NULL; // Popup filter for day_5
$af_day_6 = NULL; // Popup filter for day_6
$af_day_7 = NULL; // Popup filter for day_7
$af_day_8 = NULL; // Popup filter for day_8
$af_day_9 = NULL; // Popup filter for day_9
$af_day_10 = NULL; // Popup filter for day_10
$af_day_11 = NULL; // Popup filter for day_11
$af_day_12 = NULL; // Popup filter for day_12
$af_day_13 = NULL; // Popup filter for day_13
$af_day_14 = NULL; // Popup filter for day_14
$af_day_15 = NULL; // Popup filter for day_15
$af_day_16 = NULL; // Popup filter for day_16
$af_day_17 = NULL; // Popup filter for day_17
$af_day_18 = NULL; // Popup filter for day_18
$af_day_19 = NULL; // Popup filter for day_19
$af_day_20 = NULL; // Popup filter for day_20
$af_day_21 = NULL; // Popup filter for day_21
$af_day_22 = NULL; // Popup filter for day_22
$af_day_23 = NULL; // Popup filter for day_23
$af_day_24 = NULL; // Popup filter for day_24
$af_day_25 = NULL; // Popup filter for day_25
$af_day_26 = NULL; // Popup filter for day_26
$af_day_27 = NULL; // Popup filter for day_27
$af_day_28 = NULL; // Popup filter for day_28
$af_day_29 = NULL; // Popup filter for day_29
$af_day_30 = NULL; // Popup filter for day_30
$af_day_31 = NULL; // Popup filter for day_31
$af_day_32 = NULL; // Popup filter for day_32
$af_day_33 = NULL; // Popup filter for day_33
$af_day_34 = NULL; // Popup filter for day_34
$af_day_35 = NULL; // Popup filter for day_35
$af_day_36 = NULL; // Popup filter for day_36
$af_day_37 = NULL; // Popup filter for day_37
$af_day_38 = NULL; // Popup filter for day_38
$af_day_39 = NULL; // Popup filter for day_39
$af_day_40 = NULL; // Popup filter for day_40
$af_day_41 = NULL; // Popup filter for day_41
$af_day_42 = NULL; // Popup filter for day_42
$af_day_43 = NULL; // Popup filter for day_43
$af_day_44 = NULL; // Popup filter for day_44
$af_day_45 = NULL; // Popup filter for day_45
$af_day_46 = NULL; // Popup filter for day_46
$af_day_47 = NULL; // Popup filter for day_47
$af_day_48 = NULL; // Popup filter for day_48
$af_day_49 = NULL; // Popup filter for day_49
$af_day_50 = NULL; // Popup filter for day_50
$af_day_51 = NULL; // Popup filter for day_51
$af_day_52 = NULL; // Popup filter for day_52
$af_day_53 = NULL; // Popup filter for day_53
$af_day_54 = NULL; // Popup filter for day_54
$af_day_55 = NULL; // Popup filter for day_55
$af_day_56 = NULL; // Popup filter for day_56
$af_day_57 = NULL; // Popup filter for day_57
$af_day_58 = NULL; // Popup filter for day_58
$af_day_59 = NULL; // Popup filter for day_59
$af_day_60 = NULL; // Popup filter for day_60
$af_day_61 = NULL; // Popup filter for day_61
$af_day_62 = NULL; // Popup filter for day_62
$af_leave1 = NULL; // Popup filter for leave1
$af_leave2 = NULL; // Popup filter for leave2
$af_leave3 = NULL; // Popup filter for leave3
$af_leave4 = NULL; // Popup filter for leave4
$af_leave5 = NULL; // Popup filter for leave5
$af_leave6 = NULL; // Popup filter for leave6
$af_leave7 = NULL; // Popup filter for leave7
$af_leave8 = NULL; // Popup filter for leave8
$af_leave9 = NULL; // Popup filter for leave9
$af_leave10 = NULL; // Popup filter for leave10
$af_leave11 = NULL; // Popup filter for leave11
$af_leave12 = NULL; // Popup filter for leave12
$af_leave13 = NULL; // Popup filter for leave13
$af_leave14 = NULL; // Popup filter for leave14
$af_leave15 = NULL; // Popup filter for leave15
$af_leave16 = NULL; // Popup filter for leave16
$af_leave17 = NULL; // Popup filter for leave17
$af_leave18 = NULL; // Popup filter for leave18
$af_leave19 = NULL; // Popup filter for leave19
$af_leave20 = NULL; // Popup filter for leave20
$af_leave21 = NULL; // Popup filter for leave21
$af_leave22 = NULL; // Popup filter for leave22
$af_leave23 = NULL; // Popup filter for leave23
$af_leave24 = NULL; // Popup filter for leave24
$af_leave25 = NULL; // Popup filter for leave25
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

if($_POST['btn_fix']){
	$s="";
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
$nDisplayGrps = 10; // Groups per page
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
$x_username = NULL;
$x_empid = NULL;
$x_name = NULL;
$x_titleid = NULL;
$x_deptid = NULL;
$x_vt_normal = NULL;
$x_tot_normal = NULL;
$x_vt_jam_kerja = NULL;
$x_tot_jam_kerja = NULL;
$x_vt_terlambat = NULL;
$x_tot_terlambat = NULL;
$x_vt_ot1 = NULL;
$x_tot_ot1 = NULL;
$x_vt_ot2 = NULL;
$x_tot_ot2 = NULL;
$x_vt_ot3 = NULL;
$x_tot_ot3 = NULL;
$x_vt_ot4 = NULL;
$x_tot_ot4 = NULL;
$x_vt_overtime = NULL;
$x_real_overtime = NULL;
$x_tot_overtime = NULL;
$x_vt_srtlbr = NULL;
$x_tot_srtlbr = NULL;
$x_masuk = NULL;
$x_masuklibur = NULL;
$x_tdk_lengkap = NULL;
$x_tdk_masuk = NULL;
$x_lbr_kerja = NULL;
$x_hari_libur = NULL;
$x_late = NULL;
$x_v_bulan = NULL;
$x_bulan = NULL;
$x_day_1 = NULL;
$x_day_2 = NULL;
$x_day_3 = NULL;
$x_day_4 = NULL;
$x_day_5 = NULL;
$x_day_6 = NULL;
$x_day_7 = NULL;
$x_day_8 = NULL;
$x_day_9 = NULL;
$x_day_10 = NULL;
$x_day_11 = NULL;
$x_day_12 = NULL;
$x_day_13 = NULL;
$x_day_14 = NULL;
$x_day_15 = NULL;
$x_day_16 = NULL;
$x_day_17 = NULL;
$x_day_18 = NULL;
$x_day_19 = NULL;
$x_day_20 = NULL;
$x_day_21 = NULL;
$x_day_22 = NULL;
$x_day_23 = NULL;
$x_day_24 = NULL;
$x_day_25 = NULL;
$x_day_26 = NULL;
$x_day_27 = NULL;
$x_day_28 = NULL;
$x_day_29 = NULL;
$x_day_30 = NULL;
$x_day_31 = NULL;
$x_day_32 = NULL;
$x_day_33 = NULL;
$x_day_34 = NULL;
$x_day_35 = NULL;
$x_day_36 = NULL;
$x_day_37 = NULL;
$x_day_38 = NULL;
$x_day_39 = NULL;
$x_day_40 = NULL;
$x_day_41 = NULL;
$x_day_42 = NULL;
$x_day_43 = NULL;
$x_day_44 = NULL;
$x_day_45 = NULL;
$x_day_46 = NULL;
$x_day_47 = NULL;
$x_day_48 = NULL;
$x_day_49 = NULL;
$x_day_50 = NULL;
$x_day_51 = NULL;
$x_day_52 = NULL;
$x_day_53 = NULL;
$x_day_54 = NULL;
$x_day_55 = NULL;
$x_day_56 = NULL;
$x_day_57 = NULL;
$x_day_58 = NULL;
$x_day_59 = NULL;
$x_day_60 = NULL;
$x_day_61 = NULL;
$x_day_62 = NULL;
$x_temp1 = NULL;
$x_temp2 = NULL;
$x_temp3 = NULL;
$x_temp4 = NULL;
$x_temp5 = NULL;
$x_leave1 = NULL;
$x_leave2 = NULL;
$x_leave3 = NULL;
$x_leave4 = NULL;
$x_leave5 = NULL;
$x_leave6 = NULL;
$x_leave7 = NULL;
$x_leave8 = NULL;
$x_leave9 = NULL;
$x_leave10 = NULL;
$x_leave11 = NULL;
$x_leave12 = NULL;
$x_leave13 = NULL;
$x_leave14 = NULL;
$x_leave15 = NULL;
$x_leave16 = NULL;
$x_leave17 = NULL;
$x_leave18 = NULL;
$x_leave19 = NULL;
$x_leave20 = NULL;
$x_leave21 = NULL;
$x_leave22 = NULL;
$x_leave23 = NULL;
$x_leave24 = NULL;
$x_leave25 = NULL;

// Detail variables
$o_username = NULL; $t_username = NULL; $ft_username = 200; $rf_username = NULL; $rt_username = NULL;
$o_empid = NULL; $t_empid = NULL; $ft_empid = 200; $rf_empid = NULL; $rt_empid = NULL;
$o_name = NULL; $t_name = NULL; $ft_name = 200; $rf_name = NULL; $rt_name = NULL;
$o_titleid = NULL; $t_titleid = NULL; $ft_titleid = 200; $rf_titleid = NULL; $rt_titleid = NULL;
$o_deptid = NULL; $t_deptid = NULL; $ft_deptid = 200; $rf_deptid = NULL; $rt_deptid = NULL;
$o_vt_normal = NULL; $t_vt_normal = NULL; $ft_vt_normal = 3; $rf_vt_normal = NULL; $rt_vt_normal = NULL;
$o_tot_normal = NULL; $t_tot_normal = NULL; $ft_tot_normal = 200; $rf_tot_normal = NULL; $rt_tot_normal = NULL;
$o_vt_jam_kerja = NULL; $t_vt_jam_kerja = NULL; $ft_vt_jam_kerja = 3; $rf_vt_jam_kerja = NULL; $rt_vt_jam_kerja = NULL;
$o_tot_jam_kerja = NULL; $t_tot_jam_kerja = NULL; $ft_tot_jam_kerja = 200; $rf_tot_jam_kerja = NULL; $rt_tot_jam_kerja = NULL;
$o_vt_terlambat = NULL; $t_vt_terlambat = NULL; $ft_vt_terlambat = 3; $rf_vt_terlambat = NULL; $rt_vt_terlambat = NULL;
$o_tot_terlambat = NULL; $t_tot_terlambat = NULL; $ft_tot_terlambat = 200; $rf_tot_terlambat = NULL; $rt_tot_terlambat = NULL;
$o_real_overtime = NULL; $t_real_overtime = NULL; $ft_real_overtime = 200; $rf_real_overtime = NULL; $rt_real_overtime = NULL;
$o_tot_overtime = NULL; $t_tot_overtime = NULL; $ft_tot_overtime = 200; $rf_tot_overtime = NULL; $rt_tot_overtime = NULL;
$o_tot_srtlbr = NULL; $t_tot_srtlbr = NULL; $ft_tot_srtlbr = 200; $rf_tot_srtlbr = NULL; $rt_tot_srtlbr = NULL;
$o_masuk = NULL; $t_masuk = NULL; $ft_masuk = 200; $rf_masuk = NULL; $rt_masuk = NULL;
$o_masuklibur = NULL; $t_masuklibur = NULL; $ft_masuklibur = 200; $rf_masuklibur = NULL; $rt_masuklibur = NULL;
$o_tdk_lengkap = NULL; $t_tdk_lengkap = NULL; $ft_tdk_lengkap = 200; $rf_tdk_lengkap = NULL; $rt_tdk_lengkap = NULL;
$o_tdk_masuk = NULL; $t_tdk_masuk = NULL; $ft_tdk_masuk = 200; $rf_tdk_masuk = NULL; $rt_tdk_masuk = NULL;
$o_late = NULL; $t_late = NULL; $ft_late = 200; $rf_late = NULL; $rt_late = NULL;
$o_day_1 = NULL; $t_day_1 = NULL; $ft_day_1 = 200; $rf_day_1 = NULL; $rt_day_1 = NULL;
$o_day_2 = NULL; $t_day_2 = NULL; $ft_day_2 = 200; $rf_day_2 = NULL; $rt_day_2 = NULL;
$o_day_3 = NULL; $t_day_3 = NULL; $ft_day_3 = 200; $rf_day_3 = NULL; $rt_day_3 = NULL;
$o_day_4 = NULL; $t_day_4 = NULL; $ft_day_4 = 200; $rf_day_4 = NULL; $rt_day_4 = NULL;
$o_day_5 = NULL; $t_day_5 = NULL; $ft_day_5 = 200; $rf_day_5 = NULL; $rt_day_5 = NULL;
$o_day_6 = NULL; $t_day_6 = NULL; $ft_day_6 = 200; $rf_day_6 = NULL; $rt_day_6 = NULL;
$o_day_7 = NULL; $t_day_7 = NULL; $ft_day_7 = 200; $rf_day_7 = NULL; $rt_day_7 = NULL;
$o_day_8 = NULL; $t_day_8 = NULL; $ft_day_8 = 200; $rf_day_8 = NULL; $rt_day_8 = NULL;
$o_day_9 = NULL; $t_day_9 = NULL; $ft_day_9 = 200; $rf_day_9 = NULL; $rt_day_9 = NULL;
$o_day_10 = NULL; $t_day_10 = NULL; $ft_day_10 = 200; $rf_day_10 = NULL; $rt_day_10 = NULL;
$o_day_11 = NULL; $t_day_11 = NULL; $ft_day_11 = 200; $rf_day_11 = NULL; $rt_day_11 = NULL;
$o_day_12 = NULL; $t_day_12 = NULL; $ft_day_12 = 200; $rf_day_12 = NULL; $rt_day_12 = NULL;
$o_day_13 = NULL; $t_day_13 = NULL; $ft_day_13 = 200; $rf_day_13 = NULL; $rt_day_13 = NULL;
$o_day_14 = NULL; $t_day_14 = NULL; $ft_day_14 = 200; $rf_day_14 = NULL; $rt_day_14 = NULL;
$o_day_15 = NULL; $t_day_15 = NULL; $ft_day_15 = 200; $rf_day_15 = NULL; $rt_day_15 = NULL;
$o_day_16 = NULL; $t_day_16 = NULL; $ft_day_16 = 200; $rf_day_16 = NULL; $rt_day_16 = NULL;
$o_day_17 = NULL; $t_day_17 = NULL; $ft_day_17 = 200; $rf_day_17 = NULL; $rt_day_17 = NULL;
$o_day_18 = NULL; $t_day_18 = NULL; $ft_day_18 = 200; $rf_day_18 = NULL; $rt_day_18 = NULL;
$o_day_19 = NULL; $t_day_19 = NULL; $ft_day_19 = 200; $rf_day_19 = NULL; $rt_day_19 = NULL;
$o_day_20 = NULL; $t_day_20 = NULL; $ft_day_20 = 200; $rf_day_20 = NULL; $rt_day_20 = NULL;
$o_day_21 = NULL; $t_day_21 = NULL; $ft_day_21 = 200; $rf_day_21 = NULL; $rt_day_21 = NULL;
$o_day_22 = NULL; $t_day_22 = NULL; $ft_day_22 = 200; $rf_day_22 = NULL; $rt_day_22 = NULL;
$o_day_23 = NULL; $t_day_23 = NULL; $ft_day_23 = 200; $rf_day_23 = NULL; $rt_day_23 = NULL;
$o_day_24 = NULL; $t_day_24 = NULL; $ft_day_24 = 200; $rf_day_24 = NULL; $rt_day_24 = NULL;
$o_day_25 = NULL; $t_day_25 = NULL; $ft_day_25 = 200; $rf_day_25 = NULL; $rt_day_25 = NULL;
$o_day_26 = NULL; $t_day_26 = NULL; $ft_day_26 = 200; $rf_day_26 = NULL; $rt_day_26 = NULL;
$o_day_27 = NULL; $t_day_27 = NULL; $ft_day_27 = 200; $rf_day_27 = NULL; $rt_day_27 = NULL;
$o_day_28 = NULL; $t_day_28 = NULL; $ft_day_28 = 200; $rf_day_28 = NULL; $rt_day_28 = NULL;
$o_day_29 = NULL; $t_day_29 = NULL; $ft_day_29 = 200; $rf_day_29 = NULL; $rt_day_29 = NULL;
$o_day_30 = NULL; $t_day_30 = NULL; $ft_day_30 = 200; $rf_day_30 = NULL; $rt_day_30 = NULL;
$o_day_31 = NULL; $t_day_31 = NULL; $ft_day_31 = 200; $rf_day_31 = NULL; $rt_day_31 = NULL;
$o_day_32 = NULL; $t_day_32 = NULL; $ft_day_32 = 200; $rf_day_32 = NULL; $rt_day_32 = NULL;
$o_day_33 = NULL; $t_day_33 = NULL; $ft_day_33 = 200; $rf_day_33 = NULL; $rt_day_33 = NULL;
$o_day_34 = NULL; $t_day_34 = NULL; $ft_day_34 = 200; $rf_day_34 = NULL; $rt_day_34 = NULL;
$o_day_35 = NULL; $t_day_35 = NULL; $ft_day_35 = 200; $rf_day_35 = NULL; $rt_day_35 = NULL;
$o_day_36 = NULL; $t_day_36 = NULL; $ft_day_36 = 200; $rf_day_36 = NULL; $rt_day_36 = NULL;
$o_day_37 = NULL; $t_day_37 = NULL; $ft_day_37 = 200; $rf_day_37 = NULL; $rt_day_37 = NULL;
$o_day_38 = NULL; $t_day_38 = NULL; $ft_day_38 = 200; $rf_day_38 = NULL; $rt_day_38 = NULL;
$o_day_39 = NULL; $t_day_39 = NULL; $ft_day_39 = 200; $rf_day_39 = NULL; $rt_day_39 = NULL;
$o_day_40 = NULL; $t_day_40 = NULL; $ft_day_40 = 200; $rf_day_40 = NULL; $rt_day_40 = NULL;
$o_day_41 = NULL; $t_day_41 = NULL; $ft_day_41 = 200; $rf_day_41 = NULL; $rt_day_41 = NULL;
$o_day_42 = NULL; $t_day_42 = NULL; $ft_day_42 = 200; $rf_day_42 = NULL; $rt_day_42 = NULL;
$o_day_43 = NULL; $t_day_43 = NULL; $ft_day_43 = 200; $rf_day_43 = NULL; $rt_day_43 = NULL;
$o_day_44 = NULL; $t_day_44 = NULL; $ft_day_44 = 200; $rf_day_44 = NULL; $rt_day_44 = NULL;
$o_day_45 = NULL; $t_day_45 = NULL; $ft_day_45 = 200; $rf_day_45 = NULL; $rt_day_45 = NULL;
$o_day_46 = NULL; $t_day_46 = NULL; $ft_day_46 = 200; $rf_day_46 = NULL; $rt_day_46 = NULL;
$o_day_47 = NULL; $t_day_47 = NULL; $ft_day_47 = 200; $rf_day_47 = NULL; $rt_day_47 = NULL;
$o_day_48 = NULL; $t_day_48 = NULL; $ft_day_48 = 200; $rf_day_48 = NULL; $rt_day_48 = NULL;
$o_day_49 = NULL; $t_day_49 = NULL; $ft_day_49 = 200; $rf_day_49 = NULL; $rt_day_49 = NULL;
$o_day_50 = NULL; $t_day_50 = NULL; $ft_day_50 = 200; $rf_day_50 = NULL; $rt_day_50 = NULL;
$o_day_51 = NULL; $t_day_51 = NULL; $ft_day_51 = 200; $rf_day_51 = NULL; $rt_day_51 = NULL;
$o_day_52 = NULL; $t_day_52 = NULL; $ft_day_52 = 200; $rf_day_52 = NULL; $rt_day_52 = NULL;
$o_day_53 = NULL; $t_day_53 = NULL; $ft_day_53 = 200; $rf_day_53 = NULL; $rt_day_53 = NULL;
$o_day_54 = NULL; $t_day_54 = NULL; $ft_day_54 = 200; $rf_day_54 = NULL; $rt_day_54 = NULL;
$o_day_55 = NULL; $t_day_55 = NULL; $ft_day_55 = 200; $rf_day_55 = NULL; $rt_day_55 = NULL;
$o_day_56 = NULL; $t_day_56 = NULL; $ft_day_56 = 200; $rf_day_56 = NULL; $rt_day_56 = NULL;
$o_day_57 = NULL; $t_day_57 = NULL; $ft_day_57 = 200; $rf_day_57 = NULL; $rt_day_57 = NULL;
$o_day_58 = NULL; $t_day_58 = NULL; $ft_day_58 = 200; $rf_day_58 = NULL; $rt_day_58 = NULL;
$o_day_59 = NULL; $t_day_59 = NULL; $ft_day_59 = 200; $rf_day_59 = NULL; $rt_day_59 = NULL;
$o_day_60 = NULL; $t_day_60 = NULL; $ft_day_60 = 200; $rf_day_60 = NULL; $rt_day_60 = NULL;
$o_day_61 = NULL; $t_day_61 = NULL; $ft_day_61 = 200; $rf_day_61 = NULL; $rt_day_61 = NULL;
$o_day_62 = NULL; $t_day_62 = NULL; $ft_day_62 = 200; $rf_day_62 = NULL; $rt_day_62 = NULL;
$o_leave1 = NULL; $t_leave1 = NULL; $ft_leave1 = 5; $rf_leave1 = NULL; $rt_leave1 = NULL;
$o_leave2 = NULL; $t_leave2 = NULL; $ft_leave2 = 5; $rf_leave2 = NULL; $rt_leave2 = NULL;
$o_leave3 = NULL; $t_leave3 = NULL; $ft_leave3 = 5; $rf_leave3 = NULL; $rt_leave3 = NULL;
$o_leave4 = NULL; $t_leave4 = NULL; $ft_leave4 = 5; $rf_leave4 = NULL; $rt_leave4 = NULL;
$o_leave5 = NULL; $t_leave5 = NULL; $ft_leave5 = 5; $rf_leave5 = NULL; $rt_leave5 = NULL;
$o_leave6 = NULL; $t_leave6 = NULL; $ft_leave6 = 5; $rf_leave6 = NULL; $rt_leave6 = NULL;
$o_leave7 = NULL; $t_leave7 = NULL; $ft_leave7 = 5; $rf_leave7 = NULL; $rt_leave7 = NULL;
$o_leave8 = NULL; $t_leave8 = NULL; $ft_leave8 = 5; $rf_leave8 = NULL; $rt_leave8 = NULL;
$o_leave9 = NULL; $t_leave9 = NULL; $ft_leave9 = 5; $rf_leave9 = NULL; $rt_leave9 = NULL;
$o_leave10 = NULL; $t_leave10 = NULL; $ft_leave10 = 5; $rf_leave10 = NULL; $rt_leave10 = NULL;
$o_leave11 = NULL; $t_leave11 = NULL; $ft_leave11 = 5; $rf_leave11 = NULL; $rt_leave11 = NULL;
$o_leave12 = NULL; $t_leave12 = NULL; $ft_leave12 = 5; $rf_leave12 = NULL; $rt_leave12 = NULL;
$o_leave13 = NULL; $t_leave13 = NULL; $ft_leave13 = 5; $rf_leave13 = NULL; $rt_leave13 = NULL;
$o_leave14 = NULL; $t_leave14 = NULL; $ft_leave14 = 5; $rf_leave14 = NULL; $rt_leave14 = NULL;
$o_leave15 = NULL; $t_leave15 = NULL; $ft_leave15 = 5; $rf_leave15 = NULL; $rt_leave15 = NULL;
$o_leave16 = NULL; $t_leave16 = NULL; $ft_leave16 = 5; $rf_leave16 = NULL; $rt_leave16 = NULL;
$o_leave17 = NULL; $t_leave17 = NULL; $ft_leave17 = 5; $rf_leave17 = NULL; $rt_leave17 = NULL;
$o_leave18 = NULL; $t_leave18 = NULL; $ft_leave18 = 5; $rf_leave18 = NULL; $rt_leave18 = NULL;
$o_leave19 = NULL; $t_leave19 = NULL; $ft_leave19 = 5; $rf_leave19 = NULL; $rt_leave19 = NULL;
$o_leave20 = NULL; $t_leave20 = NULL; $ft_leave20 = 5; $rf_leave20 = NULL; $rt_leave20 = NULL;
$o_leave21 = NULL; $t_leave21 = NULL; $ft_leave21 = 5; $rf_leave21 = NULL; $rt_leave21 = NULL;
$o_leave22 = NULL; $t_leave22 = NULL; $ft_leave22 = 5; $rf_leave22 = NULL; $rt_leave22 = NULL;
$o_leave23 = NULL; $t_leave23 = NULL; $ft_leave23 = 5; $rf_leave23 = NULL; $rt_leave23 = NULL;
$o_leave24 = NULL; $t_leave24 = NULL; $ft_leave24 = 5; $rf_leave24 = NULL; $rt_leave24 = NULL;
$o_leave25 = NULL; $t_leave25 = NULL; $ft_leave25 = 5; $rf_leave25 = NULL; $rt_leave25 = NULL;
?>
<?php

// Filter
$sFilter = "";

// Aggregate variables
// 1st dimension = no of groups (level 0 used for grand total)
// 2nd dimension = no of fields

$nDtls = 107;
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
$col = array(FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE, FALSE);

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

//convert_query($sSql);
$nTotalGrps = GetCnt($sSql);
//convert_query($sSql);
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
<table id="ewContainer" cellspacing="0" cellpadding="0" border="0">
<!-- Top Container (Begin) -->
<tr><td colspan="3"><div id="ewTop" class="phpreportmaker">
<!-- top slot -->
<a name="top"></a>
<?php } ?>
<span style="font-weight: bold;	color: #900; font-size:12px">Attendance -> Recapitulation Report</span>
<br /><br /><br />
<?php
	echo "<b>Periode : " . $_SESSION["date1"] . "&nbsp; &nbsp; To &nbsp; &nbsp;" . $_SESSION["date2"] . "</b>";
?>
<br /><br /><br />
<?php if (@$sExport == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=html">Printer Friendly</a>
&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=excel">Export to Excel</a>
&nbsp;&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&export=word">Export to Word</a>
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

  $n=0;
  $query="Select * from `tbtleavea` order by `tbtleavea`.`leaveid` asc";
  $mysql=sql_query($query);
  while($row=sql_fetch_array($mysql)){
	  $n++;
	  $ketleave[$n]=$row['leaveid'];	
	  $ketname[$n]=$row['leavename'];	  
  }
  
	// Show header
	if ($bShowFirstHeader) {
?>
	<thead>
	<tr class="ewTableHeader">
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Emp. ID</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Emp. ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Name
		</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Department
		</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Department</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Title</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Title</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Working</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Working</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Normal</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Normal</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Late</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Late</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Actual Late</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Actual Late</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Early Out</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Early Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Actual Late + Early Out</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Actual Late + Early Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
    <td class="ewTableHeader" align="center">Overtime</td>
<?php } else { ?>
		<td class="ewTableHeader" >
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td align="center">Overtime</td>
			</tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		PSR
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>PSR</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		PSH
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>PSH</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		NC
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>NC</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		CH
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>CH</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		LT
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>LT</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">A</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>A</td>
			</tr></table>
		</td>
<?php } 
  for ($i=1;$i<=$n;$i++){
	if (@$sExport <> "") { 
?>
		<td valign="bottom" class="ewTableHeader">
		<?php echo $ketleave[$i];?>
		</td>
<?php } else { ?>
		<td class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td><?php echo $ketleave[$i];?></td>
			</tr></table>
		</td>
<?php 
	}
  }
?>
	</tr>
	</thead>
	<tbody>
<?php
		$bShowFirstHeader = FALSE;
	}
	$nRecCount++;

		// Set row color
		$sItemRowClass = " class=\"ewTableRow\"";

		// Display alternate color for rows
		if ($nRecCount % 2 <> 1)
			$sItemRowClass = " class=\"ewTableAltRow\"";
?>
	<tr>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_empid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_name) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_deptid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_titleid) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_tot_jam_kerja) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_tot_normal) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_tot_terlambat) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_actuallate) ?>
</td>	
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_earlyout) ?>
</td>
		
		<td<?php echo $sItemRowClass; ?>>
<?php 

list($actualhour,$actualminute)=explode(":",$x_actuallate);
list($earlyhour,$earlyminute)=explode(":",$x_earlyout);
			
$tot_minute = intval($earlyminute) + $actualminute;
$tot_hour = intval($actualhour) + $earlyhour;

if($tot_minute>=60){
if($tot_minute%60<>"0"){
	$tot_minute-=60;
	$tot_hour++;
}
}

$ss=$tot_minute %60;
// echo $ss."--";
echo sprintf("%02d",$tot_hour).":".sprintf("%02d",$tot_minute); ?>
</td>
		
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_tot_overtime) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_masuk) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_masuklibur) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_tdk_lengkap) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_lbr_kerja) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_late) ?>
</td>
		<td<?php echo $sItemRowClass; ?>>
<?php echo ewrpt_ViewValue($x_tdk_masuk) ?>
</td>
		
<?php
  for ($i=1;$i<=$n;$i++){
?>
		<td<?php echo $sItemRowClass; ?>>
<?php 
if ($i==1){echo ewrpt_ViewValue($x_leave1);}
if ($i==2){echo ewrpt_ViewValue($x_leave2);}
if ($i==3){echo ewrpt_ViewValue($x_leave3);}
if ($i==4){echo ewrpt_ViewValue($x_leave4);}
if ($i==5){echo ewrpt_ViewValue($x_leave5);}
if ($i==6){echo ewrpt_ViewValue($x_leave6);}
if ($i==7){echo ewrpt_ViewValue($x_leave7);}
if ($i==8){echo ewrpt_ViewValue($x_leave8);}
if ($i==9){echo ewrpt_ViewValue($x_leave9);}
if ($i==10){echo ewrpt_ViewValue($x_leave10);}
if ($i==11){echo ewrpt_ViewValue($x_leave11);}
if ($i==12){echo ewrpt_ViewValue($x_leave12);}
if ($i==13){echo ewrpt_ViewValue($x_leave13);}
if ($i==14){echo ewrpt_ViewValue($x_leave14);}
if ($i==15){echo ewrpt_ViewValue($x_leave15);}
if ($i==16){echo ewrpt_ViewValue($x_leave16);}
if ($i==17){echo ewrpt_ViewValue($x_leave17);}
if ($i==18){echo ewrpt_ViewValue($x_leave18);}
if ($i==19){echo ewrpt_ViewValue($x_leave19);}
if ($i==20){echo ewrpt_ViewValue($x_leave20);}
if ($i==21){echo ewrpt_ViewValue($x_leave21);}
if ($i==22){echo ewrpt_ViewValue($x_leave22);}
if ($i==23){echo ewrpt_ViewValue($x_leave23);}
if ($i==24){echo ewrpt_ViewValue($x_leave24);}
if ($i==25){echo ewrpt_ViewValue($x_leave25);}
?>
</td>
<?php
  }
?>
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
  <br />
  <table width="700" border="0" cellspacing="2" cellpadding="2">
    <tr style="font-size:10px; border:0;">
      <td width="40" style="border:0;"><strong>OTL</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Overtime Letter</strong></td>
      <td width="40" style="border:0;"><strong>PSR</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Regular Day</strong></td>
      <td width="40" style="border:0;"><strong>PSH</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Holiday</strong></td>
    </tr>
    <tr style="font-size:10px; border:0;">
      <td style="border:0;"><strong>NC</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Not Complete</strong></td>
      <td style="border:0;"><strong>CH</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Current Holiday</strong></td>
      <td style="border:0;"><strong>LT</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Late</strong></td>
    </tr>
    <tr style="font-size:10px; border:0;">
      <td style="border:0;"><strong>A</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Absent</strong></td>
      <?php
	  for ($i=1;$i<=2;$i++){
		 if (!empty($ketleave[$i])){
           echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
		   echo "<td style='border:0;'>=</td>";
		   echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
		 }else{
		   echo "<td style='border:0;'></td>";
		   echo "<td style='border:0;'></td>";
		   echo "<td style='border:0;'></td>";
		 }
	  }
	?>
    </tr>
    <?php
	  if ($n>2){
		$k=0;
	    for ($i=3;$i<=$n;$i++){
		  $k++;
		  if($k==1){echo "<tr style='font-size:10px; border:0;'>";}
		  echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
		  echo "<td style='border:0;'>=</td>";
		  echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
		  if($k==3){echo "</tr>"; $k=1;}
		}	
		
		if ($k==1){
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "</tr>";
		}else if($k==2){
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "<td style='border:0;'></td>";
		  echo "</tr>";
		}
	  }
	?>
  </table><br />
  <form action="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php" name="ewpagerform" id="ewpagerform" class="ewForm" method="post">
<table border="0" cellspacing="0" cellpadding="0">
	<tr>
		<td nowrap>
<?php if (!isset($Pager)) $Pager = new cPrevNextPager($nStartGrp, $nDisplayGrps, $nTotalGrps) ?>
<?php if ($Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpreportmaker">Page&nbsp;</span></td>
<!--first page button-->
	<?php if ($Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->FirstButton->Start ?>"><img src="report/phprptimages/first.gif" alt="First" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/firstdisab.gif" alt="First" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->PrevButton->Start ?>"><img src="report/phprptimages/prev.gif" alt="Previous" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="report/phprptimages/prevdisab.gif" alt="Previous" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="pageno" id="pageno" value="<?php echo $Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->NextButton->Start ?>"><img src="report/phprptimages/next.gif" alt="Next" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="report/phprptimages/nextdisab.gif" alt="Next" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $_SERVER['PHP_SELF'];?>?menu=rptarecapitulationarpt.php&start=<?php echo $Pager->LastButton->Start ?>"><img src="report/phprptimages/last.gif" alt="Last" width="16" height="16" border="0"></a></td>	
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
		
		<!--<td>&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" name="btn_fix" value="Save To Fix Report"/></td>-->
<?php } ?>
	</tr>
</table>
</form>
</div>
<?php } ?></td></tr></table>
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

	//echo "sql (GetCnt): " . $sql . "<br>";
	$rscnt = $conn->Execute($sql);
	$cnt = ($rscnt) ? $rscnt->RecordCount() : 0;
	return $cnt;
}

// Get rs
function GetRs($sql, $start, $grps) {
	global $conn;
	$wrksql = $sql . " LIMIT " . ($start-1) . ", " . ($grps);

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
		$GLOBALS['x_username'] = $rs->fields('username');
		$GLOBALS['x_empid'] = $rs->fields('empid');
		$GLOBALS['x_name'] = $rs->fields('name');
		$GLOBALS['x_titleid'] = $rs->fields('titleid');
		$GLOBALS['x_deptid'] = $rs->fields('deptid');
		$GLOBALS['x_vt_normal'] = $rs->fields('vt_normal');
		$GLOBALS['x_tot_normal'] = $rs->fields('tot_normal');
		$GLOBALS['x_vt_jam_kerja'] = $rs->fields('vt_jam_kerja');
		$GLOBALS['x_tot_jam_kerja'] = $rs->fields('tot_jam_kerja');
		$GLOBALS['x_vt_terlambat'] = $rs->fields('vt_terlambat');
		$GLOBALS['x_tot_terlambat'] = $rs->fields('tot_terlambat');
		$GLOBALS['x_vt_ot1'] = $rs->fields('vt_ot1');
		$GLOBALS['x_tot_ot1'] = $rs->fields('tot_ot1');
		$GLOBALS['x_vt_ot2'] = $rs->fields('vt_ot2');
		$GLOBALS['x_tot_ot2'] = $rs->fields('tot_ot2');
		$GLOBALS['x_vt_ot3'] = $rs->fields('vt_ot3');
		$GLOBALS['x_tot_ot3'] = $rs->fields('tot_ot3');
		$GLOBALS['x_vt_ot4'] = $rs->fields('vt_ot4');
		$GLOBALS['x_tot_ot4'] = $rs->fields('tot_ot4');
		$GLOBALS['x_vt_overtime'] = $rs->fields('vt_overtime');
		$GLOBALS['x_real_overtime'] = $rs->fields('real_overtime');
		$GLOBALS['x_tot_overtime'] = $rs->fields('tot_overtime');
		$GLOBALS['x_vt_srtlbr'] = $rs->fields('vt_srtlbr');
		$GLOBALS['x_tot_srtlbr'] = $rs->fields('tot_srtlbr');
		$GLOBALS['x_masuk'] = $rs->fields('masuk');
		$GLOBALS['x_masuklibur'] = $rs->fields('masuklibur');
		$GLOBALS['x_tdk_lengkap'] = $rs->fields('tdk_lengkap');
		$GLOBALS['x_tdk_masuk'] = $rs->fields('tdk_masuk');
		$GLOBALS['x_lbr_kerja'] = $rs->fields('lbr_kerja');
		$GLOBALS['x_hari_libur'] = $rs->fields('hari_libur');
		$GLOBALS['x_late'] = $rs->fields('late');
		$GLOBALS['x_v_bulan'] = $rs->fields('v_bulan');
		$GLOBALS['x_bulan'] = $rs->fields('bulan');
		$GLOBALS['x_day_1'] = $rs->fields('day_1');
		$GLOBALS['x_day_2'] = $rs->fields('day_2');
		$GLOBALS['x_day_3'] = $rs->fields('day_3');
		$GLOBALS['x_day_4'] = $rs->fields('day_4');
		$GLOBALS['x_day_5'] = $rs->fields('day_5');
		$GLOBALS['x_day_6'] = $rs->fields('day_6');
		$GLOBALS['x_day_7'] = $rs->fields('day_7');
		$GLOBALS['x_day_8'] = $rs->fields('day_8');
		$GLOBALS['x_day_9'] = $rs->fields('day_9');
		$GLOBALS['x_day_10'] = $rs->fields('day_10');
		$GLOBALS['x_day_11'] = $rs->fields('day_11');
		$GLOBALS['x_day_12'] = $rs->fields('day_12');
		$GLOBALS['x_day_13'] = $rs->fields('day_13');
		$GLOBALS['x_day_14'] = $rs->fields('day_14');
		$GLOBALS['x_day_15'] = $rs->fields('day_15');
		$GLOBALS['x_day_16'] = $rs->fields('day_16');
		$GLOBALS['x_day_17'] = $rs->fields('day_17');
		$GLOBALS['x_day_18'] = $rs->fields('day_18');
		$GLOBALS['x_day_19'] = $rs->fields('day_19');
		$GLOBALS['x_day_20'] = $rs->fields('day_20');
		$GLOBALS['x_day_21'] = $rs->fields('day_21');
		$GLOBALS['x_day_22'] = $rs->fields('day_22');
		$GLOBALS['x_day_23'] = $rs->fields('day_23');
		$GLOBALS['x_day_24'] = $rs->fields('day_24');
		$GLOBALS['x_day_25'] = $rs->fields('day_25');
		$GLOBALS['x_day_26'] = $rs->fields('day_26');
		$GLOBALS['x_day_27'] = $rs->fields('day_27');
		$GLOBALS['x_day_28'] = $rs->fields('day_28');
		$GLOBALS['x_day_29'] = $rs->fields('day_29');
		$GLOBALS['x_day_30'] = $rs->fields('day_30');
		$GLOBALS['x_day_31'] = $rs->fields('day_31');
		$GLOBALS['x_day_32'] = $rs->fields('day_32');
		$GLOBALS['x_day_33'] = $rs->fields('day_33');
		$GLOBALS['x_day_34'] = $rs->fields('day_34');
		$GLOBALS['x_day_35'] = $rs->fields('day_35');
		$GLOBALS['x_day_36'] = $rs->fields('day_36');
		$GLOBALS['x_day_37'] = $rs->fields('day_37');
		$GLOBALS['x_day_38'] = $rs->fields('day_38');
		$GLOBALS['x_day_39'] = $rs->fields('day_39');
		$GLOBALS['x_day_40'] = $rs->fields('day_40');
		$GLOBALS['x_day_41'] = $rs->fields('day_41');
		$GLOBALS['x_day_42'] = $rs->fields('day_42');
		$GLOBALS['x_day_43'] = $rs->fields('day_43');
		$GLOBALS['x_day_44'] = $rs->fields('day_44');
		$GLOBALS['x_day_45'] = $rs->fields('day_45');
		$GLOBALS['x_day_46'] = $rs->fields('day_46');
		$GLOBALS['x_day_47'] = $rs->fields('day_47');
		$GLOBALS['x_day_48'] = $rs->fields('day_48');
		$GLOBALS['x_day_49'] = $rs->fields('day_49');
		$GLOBALS['x_day_50'] = $rs->fields('day_50');
		$GLOBALS['x_day_51'] = $rs->fields('day_51');
		$GLOBALS['x_day_52'] = $rs->fields('day_52');
		$GLOBALS['x_day_53'] = $rs->fields('day_53');
		$GLOBALS['x_day_54'] = $rs->fields('day_54');
		$GLOBALS['x_day_55'] = $rs->fields('day_55');
		$GLOBALS['x_day_56'] = $rs->fields('day_56');
		$GLOBALS['x_day_57'] = $rs->fields('day_57');
		$GLOBALS['x_day_58'] = $rs->fields('day_58');
		$GLOBALS['x_day_59'] = $rs->fields('day_59');
		$GLOBALS['x_day_60'] = $rs->fields('day_60');
		$GLOBALS['x_day_61'] = $rs->fields('day_61');
		$GLOBALS['x_day_62'] = $rs->fields('day_62');
		$GLOBALS['x_temp1'] = $rs->fields('temp1');
		$GLOBALS['x_temp2'] = $rs->fields('temp2');
		$GLOBALS['x_temp3'] = $rs->fields('temp3');
		$GLOBALS['x_temp4'] = $rs->fields('temp4');
		$GLOBALS['x_temp5'] = $rs->fields('temp5');
		$GLOBALS['x_leave1'] = $rs->fields('leave1');
		$GLOBALS['x_leave2'] = $rs->fields('leave2');
		$GLOBALS['x_leave3'] = $rs->fields('leave3');
		$GLOBALS['x_leave4'] = $rs->fields('leave4');
		$GLOBALS['x_leave5'] = $rs->fields('leave5');
		$GLOBALS['x_leave6'] = $rs->fields('leave6');
		$GLOBALS['x_leave7'] = $rs->fields('leave7');
		$GLOBALS['x_leave8'] = $rs->fields('leave8');
		$GLOBALS['x_leave9'] = $rs->fields('leave9');
		$GLOBALS['x_leave10'] = $rs->fields('leave10');
		$GLOBALS['x_leave11'] = $rs->fields('leave11');
		$GLOBALS['x_leave12'] = $rs->fields('leave12');
		$GLOBALS['x_leave13'] = $rs->fields('leave13');
		$GLOBALS['x_leave14'] = $rs->fields('leave14');
		$GLOBALS['x_leave15'] = $rs->fields('leave15');
		$GLOBALS['x_leave16'] = $rs->fields('leave16');
		$GLOBALS['x_leave17'] = $rs->fields('leave17');
		$GLOBALS['x_leave18'] = $rs->fields('leave18');
		$GLOBALS['x_leave19'] = $rs->fields('leave19');
		$GLOBALS['x_leave20'] = $rs->fields('leave20');
		$GLOBALS['x_leave21'] = $rs->fields('leave21');
		$GLOBALS['x_leave22'] = $rs->fields('leave22');
		$GLOBALS['x_leave23'] = $rs->fields('leave23');
		$GLOBALS['x_leave24'] = $rs->fields('leave24');
		$GLOBALS['x_leave25'] = $rs->fields('leave25');
		$GLOBALS['x_earlyout']= $rs->fields('tot_early');
		$GLOBALS['x_actuallate']= $rs->fields('actual_late');
		$val[1] = $GLOBALS['x_username'];
		$val[2] = $GLOBALS['x_empid'];
		$val[3] = $GLOBALS['x_name'];
		$val[4] = $GLOBALS['x_titleid'];
		$val[5] = $GLOBALS['x_deptid'];
		$val[6] = $GLOBALS['x_vt_normal'];
		$val[7] = $GLOBALS['x_tot_normal'];
		$val[8] = $GLOBALS['x_vt_jam_kerja'];
		$val[9] = $GLOBALS['x_tot_jam_kerja'];
		$val[10] = $GLOBALS['x_vt_terlambat'];
		$val[11] = $GLOBALS['x_tot_terlambat'];
		$val[12] = $GLOBALS['x_real_overtime'];
		$val[13] = $GLOBALS['x_tot_overtime'];
		$val[14] = $GLOBALS['x_tot_srtlbr'];
		$val[15] = $GLOBALS['x_masuk'];
		$val[16] = $GLOBALS['x_masuklibur'];
		$val[17] = $GLOBALS['x_tdk_lengkap'];
		$val[18] = $GLOBALS['x_tdk_masuk'];
		$val[19] = $GLOBALS['x_late'];
		$val[20] = $GLOBALS['x_day_1'];
		$val[21] = $GLOBALS['x_day_2'];
		$val[22] = $GLOBALS['x_day_3'];
		$val[23] = $GLOBALS['x_day_4'];
		$val[24] = $GLOBALS['x_day_5'];
		$val[25] = $GLOBALS['x_day_6'];
		$val[26] = $GLOBALS['x_day_7'];
		$val[27] = $GLOBALS['x_day_8'];
		$val[28] = $GLOBALS['x_day_9'];
		$val[29] = $GLOBALS['x_day_10'];
		$val[30] = $GLOBALS['x_day_11'];
		$val[31] = $GLOBALS['x_day_12'];
		$val[32] = $GLOBALS['x_day_13'];
		$val[33] = $GLOBALS['x_day_14'];
		$val[34] = $GLOBALS['x_day_15'];
		$val[35] = $GLOBALS['x_day_16'];
		$val[36] = $GLOBALS['x_day_17'];
		$val[37] = $GLOBALS['x_day_18'];
		$val[38] = $GLOBALS['x_day_19'];
		$val[39] = $GLOBALS['x_day_20'];
		$val[40] = $GLOBALS['x_day_21'];
		$val[41] = $GLOBALS['x_day_22'];
		$val[42] = $GLOBALS['x_day_23'];
		$val[43] = $GLOBALS['x_day_24'];
		$val[44] = $GLOBALS['x_day_25'];
		$val[45] = $GLOBALS['x_day_26'];
		$val[46] = $GLOBALS['x_day_27'];
		$val[47] = $GLOBALS['x_day_28'];
		$val[48] = $GLOBALS['x_day_29'];
		$val[49] = $GLOBALS['x_day_30'];
		$val[50] = $GLOBALS['x_day_31'];
		$val[51] = $GLOBALS['x_day_32'];
		$val[52] = $GLOBALS['x_day_33'];
		$val[53] = $GLOBALS['x_day_34'];
		$val[54] = $GLOBALS['x_day_35'];
		$val[55] = $GLOBALS['x_day_36'];
		$val[56] = $GLOBALS['x_day_37'];
		$val[57] = $GLOBALS['x_day_38'];
		$val[58] = $GLOBALS['x_day_39'];
		$val[59] = $GLOBALS['x_day_40'];
		$val[60] = $GLOBALS['x_day_41'];
		$val[61] = $GLOBALS['x_day_42'];
		$val[62] = $GLOBALS['x_day_43'];
		$val[63] = $GLOBALS['x_day_44'];
		$val[64] = $GLOBALS['x_day_45'];
		$val[65] = $GLOBALS['x_day_46'];
		$val[66] = $GLOBALS['x_day_47'];
		$val[67] = $GLOBALS['x_day_48'];
		$val[68] = $GLOBALS['x_day_49'];
		$val[69] = $GLOBALS['x_day_50'];
		$val[70] = $GLOBALS['x_day_51'];
		$val[71] = $GLOBALS['x_day_52'];
		$val[72] = $GLOBALS['x_day_53'];
		$val[73] = $GLOBALS['x_day_54'];
		$val[74] = $GLOBALS['x_day_55'];
		$val[75] = $GLOBALS['x_day_56'];
		$val[76] = $GLOBALS['x_day_57'];
		$val[77] = $GLOBALS['x_day_58'];
		$val[78] = $GLOBALS['x_day_59'];
		$val[79] = $GLOBALS['x_day_60'];
		$val[80] = $GLOBALS['x_day_61'];
		$val[81] = $GLOBALS['x_day_62'];
		$val[82] = $GLOBALS['x_leave1'];
		$val[83] = $GLOBALS['x_leave2'];
		$val[84] = $GLOBALS['x_leave3'];
		$val[85] = $GLOBALS['x_leave4'];
		$val[86] = $GLOBALS['x_leave5'];
		$val[87] = $GLOBALS['x_leave6'];
		$val[88] = $GLOBALS['x_leave7'];
		$val[89] = $GLOBALS['x_leave8'];
		$val[90] = $GLOBALS['x_leave9'];
		$val[91] = $GLOBALS['x_leave10'];
		$val[92] = $GLOBALS['x_leave11'];
		$val[93] = $GLOBALS['x_leave12'];
		$val[94] = $GLOBALS['x_leave13'];
		$val[95] = $GLOBALS['x_leave14'];
		$val[96] = $GLOBALS['x_leave15'];
		$val[97] = $GLOBALS['x_leave16'];
		$val[98] = $GLOBALS['x_leave17'];
		$val[99] = $GLOBALS['x_leave18'];
		$val[100] = $GLOBALS['x_leave19'];
		$val[101] = $GLOBALS['x_leave20'];
		$val[102] = $GLOBALS['x_leave21'];
		$val[103] = $GLOBALS['x_leave22'];
		$val[104] = $GLOBALS['x_leave23'];
		$val[105] = $GLOBALS['x_leave24'];
		$val[106] = $GLOBALS['x_leave25'];
		$val[107] = $GLOBALS['x_earlyout'];
		$val[108] = $GLOBALS['x_actuallate'];
	} else {
		$GLOBALS['x_username'] = "";
		$GLOBALS['x_empid'] = "";
		$GLOBALS['x_name'] = "";
		$GLOBALS['x_titleid'] = "";
		$GLOBALS['x_deptid'] = "";
		$GLOBALS['x_vt_normal'] = "";
		$GLOBALS['x_tot_normal'] = "";
		$GLOBALS['x_vt_jam_kerja'] = "";
		$GLOBALS['x_tot_jam_kerja'] = "";
		$GLOBALS['x_vt_terlambat'] = "";
		$GLOBALS['x_tot_terlambat'] = "";
		$GLOBALS['x_vt_ot1'] = "";
		$GLOBALS['x_tot_ot1'] = "";
		$GLOBALS['x_vt_ot2'] = "";
		$GLOBALS['x_tot_ot2'] = "";
		$GLOBALS['x_vt_ot3'] = "";
		$GLOBALS['x_tot_ot3'] = "";
		$GLOBALS['x_vt_ot4'] = "";
		$GLOBALS['x_tot_ot4'] = "";
		$GLOBALS['x_vt_overtime'] = "";
		$GLOBALS['x_real_overtime'] = "";
		$GLOBALS['x_tot_overtime'] = "";
		$GLOBALS['x_vt_srtlbr'] = "";
		$GLOBALS['x_tot_srtlbr'] = "";
		$GLOBALS['x_masuk'] = "";
		$GLOBALS['x_masuklibur'] = "";
		$GLOBALS['x_tdk_lengkap'] = "";
		$GLOBALS['x_tdk_masuk'] = "";
		$GLOBALS['x_lbr_kerja'] = "";
		$GLOBALS['x_hari_libur'] = "";
		$GLOBALS['x_late'] = "";
		$GLOBALS['x_v_bulan'] = "";
		$GLOBALS['x_bulan'] = "";
		$GLOBALS['x_day_1'] = "";
		$GLOBALS['x_day_2'] = "";
		$GLOBALS['x_day_3'] = "";
		$GLOBALS['x_day_4'] = "";
		$GLOBALS['x_day_5'] = "";
		$GLOBALS['x_day_6'] = "";
		$GLOBALS['x_day_7'] = "";
		$GLOBALS['x_day_8'] = "";
		$GLOBALS['x_day_9'] = "";
		$GLOBALS['x_day_10'] = "";
		$GLOBALS['x_day_11'] = "";
		$GLOBALS['x_day_12'] = "";
		$GLOBALS['x_day_13'] = "";
		$GLOBALS['x_day_14'] = "";
		$GLOBALS['x_day_15'] = "";
		$GLOBALS['x_day_16'] = "";
		$GLOBALS['x_day_17'] = "";
		$GLOBALS['x_day_18'] = "";
		$GLOBALS['x_day_19'] = "";
		$GLOBALS['x_day_20'] = "";
		$GLOBALS['x_day_21'] = "";
		$GLOBALS['x_day_22'] = "";
		$GLOBALS['x_day_23'] = "";
		$GLOBALS['x_day_24'] = "";
		$GLOBALS['x_day_25'] = "";
		$GLOBALS['x_day_26'] = "";
		$GLOBALS['x_day_27'] = "";
		$GLOBALS['x_day_28'] = "";
		$GLOBALS['x_day_29'] = "";
		$GLOBALS['x_day_30'] = "";
		$GLOBALS['x_day_31'] = "";
		$GLOBALS['x_day_32'] = "";
		$GLOBALS['x_day_33'] = "";
		$GLOBALS['x_day_34'] = "";
		$GLOBALS['x_day_35'] = "";
		$GLOBALS['x_day_36'] = "";
		$GLOBALS['x_day_37'] = "";
		$GLOBALS['x_day_38'] = "";
		$GLOBALS['x_day_39'] = "";
		$GLOBALS['x_day_40'] = "";
		$GLOBALS['x_day_41'] = "";
		$GLOBALS['x_day_42'] = "";
		$GLOBALS['x_day_43'] = "";
		$GLOBALS['x_day_44'] = "";
		$GLOBALS['x_day_45'] = "";
		$GLOBALS['x_day_46'] = "";
		$GLOBALS['x_day_47'] = "";
		$GLOBALS['x_day_48'] = "";
		$GLOBALS['x_day_49'] = "";
		$GLOBALS['x_day_50'] = "";
		$GLOBALS['x_day_51'] = "";
		$GLOBALS['x_day_52'] = "";
		$GLOBALS['x_day_53'] = "";
		$GLOBALS['x_day_54'] = "";
		$GLOBALS['x_day_55'] = "";
		$GLOBALS['x_day_56'] = "";
		$GLOBALS['x_day_57'] = "";
		$GLOBALS['x_day_58'] = "";
		$GLOBALS['x_day_59'] = "";
		$GLOBALS['x_day_60'] = "";
		$GLOBALS['x_day_61'] = "";
		$GLOBALS['x_day_62'] = "";
		$GLOBALS['x_temp1'] = "";
		$GLOBALS['x_temp2'] = "";
		$GLOBALS['x_temp3'] = "";
		$GLOBALS['x_temp4'] = "";
		$GLOBALS['x_temp5'] = "";
		$GLOBALS['x_leave1'] = "";
		$GLOBALS['x_leave2'] = "";
		$GLOBALS['x_leave3'] = "";
		$GLOBALS['x_leave4'] = "";
		$GLOBALS['x_leave5'] = "";
		$GLOBALS['x_leave6'] = "";
		$GLOBALS['x_leave7'] = "";
		$GLOBALS['x_leave8'] = "";
		$GLOBALS['x_leave9'] = "";
		$GLOBALS['x_leave10'] = "";
		$GLOBALS['x_leave11'] = "";
		$GLOBALS['x_leave12'] = "";
		$GLOBALS['x_leave13'] = "";
		$GLOBALS['x_leave14'] = "";
		$GLOBALS['x_leave15'] = "";
		$GLOBALS['x_leave16'] = "";
		$GLOBALS['x_leave17'] = "";
		$GLOBALS['x_leave18'] = "";
		$GLOBALS['x_leave19'] = "";
		$GLOBALS['x_leave20'] = "";
		$GLOBALS['x_leave21'] = "";
		$GLOBALS['x_leave22'] = "";
		$GLOBALS['x_leave23'] = "";
		$GLOBALS['x_leave24'] = "";
		$GLOBALS['x_leave25'] = "";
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
			$_SESSION["sort_rptarecapitulationarpt_username"] = "";
			$_SESSION["sort_rptarecapitulationarpt_empid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_name"] = "";
			$_SESSION["sort_rptarecapitulationarpt_titleid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_deptid"] = "";
			$_SESSION["sort_rptarecapitulationarpt_vt_normal"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_normal"] = "";
			$_SESSION["sort_rptarecapitulationarpt_vt_jam_kerja"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_jam_kerja"] = "";
			$_SESSION["sort_rptarecapitulationarpt_vt_terlambat"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_terlambat"] = "";
			$_SESSION["sort_rptarecapitulationarpt_real_overtime"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_overtime"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tot_srtlbr"] = "";
			$_SESSION["sort_rptarecapitulationarpt_masuk"] = "";
			$_SESSION["sort_rptarecapitulationarpt_masuklibur"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tdk_lengkap"] = "";
			$_SESSION["sort_rptarecapitulationarpt_tdk_masuk"] = "";
			$_SESSION["sort_rptarecapitulationarpt_late"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_1"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_2"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_3"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_4"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_5"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_6"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_7"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_8"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_9"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_10"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_11"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_12"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_13"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_14"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_15"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_16"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_17"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_18"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_19"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_20"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_21"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_22"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_23"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_24"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_25"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_26"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_27"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_28"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_29"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_30"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_31"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_32"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_33"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_34"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_35"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_36"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_37"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_38"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_39"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_40"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_41"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_42"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_43"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_44"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_45"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_46"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_47"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_48"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_49"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_50"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_51"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_52"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_53"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_54"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_55"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_56"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_57"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_58"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_59"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_60"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_61"] = "";
			$_SESSION["sort_rptarecapitulationarpt_day_62"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave1"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave2"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave3"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave4"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave5"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave6"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave7"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave8"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave9"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave10"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave11"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave12"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave13"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave14"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave15"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave16"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave17"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave18"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave19"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave20"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave21"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave22"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave23"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave24"] = "";
			$_SESSION["sort_rptarecapitulationarpt_leave25"] = "";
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
