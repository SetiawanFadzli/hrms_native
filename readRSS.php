<?php
include "function_file/function_getsys.php";
getSystem();


$maxRssItems = $_GET['maxRssItems']; 	// Maximum number of RSS news to show.
$rssUrl = $_GET['rssURL'];
if ($rssUrl=="visimisi"){
	echo "Visi and Mission\n\n";
	?>
    <td valign="top" style="font-weight:bold; padding-bottom:5px;">
    <?php
	if (strtolower(getMyCookies("keico_username")) != "everyone") include"ntfstatistica.php";
	exit;
}

exit;
?>