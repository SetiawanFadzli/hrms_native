<?php
	include "function_file/function_getsys.php";
	include "function_file/function_crypt.php";
	include "function_file/function_getdate.php";
	getSystem();
?>
<style>
	#listluar {
		border: 1px solid #CCC;
		
		width: auto;
		border-radius: 7px;
		box-shadow: 2px 1px 2px 2px #CCC;
		margin-bottom: 20px;
	}
	
	.listheader {
		background: url('images/header.png') repeat scroll 0% 0% transparent;
		height: 39px;
		color: #FFF;
		width: 98.7%;
		border-radius: 7px 7px 0px 0px;
		text-align: right;
		padding-top: 1.5%;
		padding-right: 1.3%;
	}
	
	.fieldlisth {
		background: url('images/field.png') repeat scroll 0% 0% transparent;
		height: 24px;
		color: #000;
		border-right: 1px solid #CCC;
		text-align: center;
		border-bottom: 1px solid #999;
	}

	.fieldname {
		background: url('images/field.png') repeat scroll 0% 0% transparent;
		height: 24px;
		color: #000;
		border-right: 1px solid #CCC;
		text-align: center;
		border-bottom: 1px solid #999;
		padding: 0px 10px;
	}
	
	.fieldvalue {
		height: 24px;
		color: #000;
		border-right: 1px solid #CCC;
		border-bottom: 1px solid #CCC;
		text-align: right;
		padding: 0px 10px 0px 4px;
	}
	
	.listbawah {
		height: 59px;
		width: 100%;
		background: url('images/bawah.png') repeat scroll 0% 0% transparent;
		border-radius: 0px 0px 10px 10px;
	}
</style>
<body>
<div id="listluar" style="width: 606px;">
	<table width="600">
		<tbody>
			<tr>
				<td>
					<div class="listheader">
						<table width="600" cellspacing="0" cellpadding="0" border="0">
							<tbody>
								<tr>
									<td width="400" align="center"></td>
									<td width="400" align="center"></td>
									<td width="400" align="center"></td>
									<td align="right" style="color: #FFF; font-weight: bold;"></td>
								</tr>
							</tbody>
						</table>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
	<table width="606" cellspacing="0" cellpadding="0" border="0">
		<tbody>
		<tr>
			<td class="fieldlisth" width="100" colspan="1">Date</td>
			<td class="fieldname">Old Salary </td>
			<td class="fieldname">New Salary</td>
		</tr>
		<?php
			$s="select `empid`,`salaryold`,`salarynew`,`date` from `tbempprssalarya` where 
				`empid`='$_GET[id]' ORDER BY `date` DESC";
			$q=sql_query($s);
			while($d=sql_fetch_array($q)){
		?>
			<tr>
				<td class="fieldvalue" nowrap="" align="right">&nbsp;<?php echo $d['date']?></td>
				<td class="fieldvalue" nowrap="" align="right">&nbsp;<?php echo decrypt($d['salaryold'])?></td>
				<td class="fieldvalue" nowrap="" align="right">&nbsp;<?php echo decrypt($d['salarynew'])?></td>
			</tr>
		<?php
			}
		?>
		<tr>
			<td colspan="3">
				<div class="listbawah">
					<div style="float: left; margin-top: 16px; margin-left: 10px; width: 48%;"></div>
					<div style="float: left; margin-top: 5px; margin-bottom: 5px; width: 49%;"></div>
					<div style="clear: both;"></div>
				</div>
			</td>
		</tr>
		</tbody>
	</table>
</div>
</body>