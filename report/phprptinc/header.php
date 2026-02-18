<html>
<head>
	<title></title>
<?php if (@$sExport == "" || @$sExport == "html") { ?>
<?php echo $grabber; ?>
<link href="report/phprptcss/makerphp.css" rel="stylesheet" type="text/css">
<?php } ?>
<meta name="generator" content="PHP Report Maker v3.0.0.1" />
</head>
<body>
<?php if (@$sExport == "") { ?>
<script type="text/javascript">
var EW_REPORT_IMAGES_FOLDER = "phprptimages";
</script>
<script src="report/phprptjs/x.js" type="text/javascript"></script>
<div class="ewLayout">
	<!-- header (begin) --><!-- *** Note: Only licensed users are allowed to change the logo *** -->
	<div class="ewHeaderRow"></div>
	<!-- header (end) -->
	<!-- content (begin) -->
	<!-- navigation -->
	<table cellspacing="0" class="ewContentTable">
		<tr>	
			<td class="ewMenuColumn"></td>
			<td class="ewContentColumn">
<?php } ?>
