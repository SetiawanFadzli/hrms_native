<?php
session_start();
ob_start();
include "function_file/function_getsys.php";
require "function_file/function_paging.php";
require "common/function/export.php";
echo $grabber;
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];	

// Table level SQL
		
$query = "SELECT * FROM `tbempinfa`
`tbempinfa`.`empid`,
(`tbempinfa`.`firstname`+ ' ' + `tbempinfa`.`midname`+ ' ' +`tbempinfa`.`lastname`) AS nama,
`tbempappointltra`.`nocontract`,
`tbempappointltra`.`projectid`,
`tbempinfa`.`titleid`,
`tbempappointltra`.`datet`,
`tbempinfa`.`empstsid`,
`tbempappointltra`.`category`,
`tbempinfa`.`hiredate`,
`tbempinfa`.`resigndate`,
`tbempappointltra`.`reason`
 inner join `tbempappointltra` on `tbempinfa`.`empid`=`tbempappointltra`.`empid`";

$query_sql = "SELECT 
[tbempinfa].[empid],
([tbempinfa].[firstname]+ ' ' + [tbempinfa].[midname]+ ' ' +[tbempinfa].[lastname]) AS nama,
[tbempappointltra].[nocontract],
[tbempappointltra].[projectid],
[tbempinfa].[titleid],
[tbempappointltra].[datet],
[tbempinfa].[empstsid],
[tbempappointltra].[category],
[tbempinfa].[hiredate],
[tbempinfa].[resigndate],
[tbempappointltra].[reason]
FROM [dbo].[tbempinfa] inner join [dbo].[tbempappointltra] on [tbempinfa].[empid]=[tbempappointltra].[empid]";

	if(strtolower($_GET["export"]) == "pdf"):
		export_to_pdf($query);
	endif;
	
	$listview=new listview();
	$listview->query($query, $query_sql);
	$listview->modelist(2); // 0 show button action, 1 show view only
	$listview->sortlist($order . " " . $sort);
	$listview->convertlist(true, false, false);
	$listview->captionlist("employee id, name, No. Contract, Project, title, Contract Date, Status, Category, Join Date, Resign Date, Description");
	$listview->print_list();

?>
