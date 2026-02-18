    <p>
      <?php
		
		$name=array("A","A","B","C","D","E","F","G","H");
		$colors = array('AFD8F8','F6BD0F','8BBA00','FF8E46','008E8E','D64646','8E468E','588526','B3AA00','008ED6','9D080D','A186BE','CC6600','FDC689','ABA000','F26D7D','FFF200','0054A6','F7941C','CC3300','006600','663300','6DCFF6'); 

	if ($viewgraphics==1){
?>
    </p>
    <table width="958" border="0">
      <tr>
      <td width="363">  
  <p><span id="myChart1Container">Loading FusionCharts!</span>
    <script type="text/javascript">
	$('#myChart1Container').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "600",
		height: "250",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "Pie3D",
		type: "Column3D",
		type: "Area2D",
		type: "Line2D",
		type: "Pie3D",
		data: "<graph caption='Percentage By KPI Performance Weight <?php echo $datepicker2YY;?>' xAxisName='Criteria' yAxisName='Percentase' numberPrefix='' numbersuffix='%' enableRotation='0' startingAngle='10' slicingDistance='20'>" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$counttable;$n++) { ?>
	"<set name='<?php echo $name[$n]."-".$namekpi[$y][$n]; ?>' value='<?php echo $subweightapr[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		<?php } ?>
		"</graph>"
	});
	</script>
  </p></td>
      <td width="585">    
  <p><span id="myChart1Container0">Loading FusionCharts!</span>
    <script type="text/javascript">
	$('#myChart1Container0').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "380",
		height: "250",		
		dataFormat: "XMLData",
		wMode: "transparent",
		type: "Bar2D",
		data: "<graph caption='Percentage By KPI Performance Result <?php echo $datepicker2YY;?>' xAxisName='Performance' YAxisMaxValue='110' yAxisName='Percentase' numberPrefix='' >" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$counttable;$n++) { ?>
		"<set name='<?php echo $name[$n]; ?>' value='<?php echo $ttl_kpisubvalue[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		<?php } ?>
		"<set name='' value='' color='<?php echo $colors[$n]; ?>'/>" +
		"<set name='Average' value='<?php echo $ttl_kpivalue[$y]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		"</graph>"
	});
	</script>
  </p></td>
    </tr>
      <tr>
        <td>&nbsp;</td>
        <td align="center" valign="middle" bgcolor="#F9F9F9"><h3 class="ui-state-error-text"><strong><?php echo $conclusion; ?></strong></h3></td>
      </tr>
    </table>
		
		
    <?php 
		
	for($n=1;$n<=$counttable;$n++) { ?>
  </left>
</p>
</p>
  <table width="959" border="0">
    <tr>
    <td width="364" rowspan="8" align="left" valign="top">
      <left>
        <p><span id="myChart1Container<?php echo $n; ?>">Loading FusionCharts!</span>
          <script type="text/javascript">
	$('#myChart1Container<?php echo $n; ?>').insertFusionCharts({
		swfPath: "Charts/",
		id: "chart1",
		width: "400",
		height: "300",		
		dataFormat: "XMLData",
		wMode: "transparent",
		swpath: "Flash",
		type: "Pie2D",
		type: "Column3D",
		type: "Area2D",
		type: "Line2D",
		type: "Doughnut2D",
		type: "Funnel",
		type: "Bar2D",
		type: "MSColumn3D",
		type: "MSColumn3DLineDY",
		data: "<graph caption='<?php echo $namekpi[$countyear][$n]?>' xAxisName='<?php echo $durationid?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$datepickerYY;$y<=$datepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   "<dataset seriesName='Score' color='<?php echo $colors[$n+5];?>'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_kpisubvalue[$y][$n]?>' />" +
	<?php } ?> 
   "</dataset>" +
   "<dataset seriesName='Target' color='<?php echo $colors[4];?>' parentYAxis='S' lineThickness='6'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_kpisubweight[$y][$n]?>' />" +
	<?php } ?> 
   "</dataset>" +
   "<dataset seriesName='Threshold' color='<?php echo $colors[1];?>' parentYAxis='S' lineThickness='6'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_kpiadequacyvalue[$y][$n]?>' />" +
	<?php } ?> 
   "</dataset>" +
"</graph>"
	});

	      </script></p>
      </left></td>
    <td width="194" align="left" valign="middle">&nbsp;</td>
    <td width="387" align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">Employee evaluated</td>
    <td align="left" valign="middle">1/<?php echo $countemp;?> person(s)</td>
  </tr>
  <tr>
    <td align="left" valign="middle">Weight</td>
    <td align="left" valign="middle"><?php echo $subweightapr[$countyear][$n]; ?>%</td>
  </tr>
  <tr>
    <td align="left" valign="middle">Description</td>
    <td align="left" valign="middle"><textarea name="kpidescr<?php echo $n; ?>" cols="45" readonly="readonly" id="kpidescr<?php echo $n; ?>" style="background:#FFF"><?php echo $kpidescr[$n]; ?></textarea></td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" valign="middle">&nbsp;</td>
    <td align="left" valign="middle">&nbsp;</td>
  </tr>
</table>
<left>
  <?php 
  }//for($n=1;$n<=1;$n++) {
  ?>
</left>

<p>
  <?php
	$y=0;
	for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {
    $y++;

	for ($n=1;$n<=$counttable;$n++){
?>
  <span style="width:100%; text-align:right; height:25px; padding-top:10px;">
  <input type="hidden" name="counttable" id="counttable" value="<?php echo $counttable;?>" />
  </span> <span style="width:100%; text-align:right; height:25px; padding-top:10px;">
  <input type="hidden" name="countyear" id="countyear" value="<?php echo $countyear;?>" />
  </span></p>
<table width="921" border="0">
  <tr>
    <td width="75">KPI ID</td>
    <td width="369">: <strong>
      <input name="idkpi<?php echo $y.$n;?>" type="text" id="idkpi<?php echo $y.$n;?>" style="background:#FFF" value="<?php echo $idkpi[$y][$n];?>" size="35" readonly="readonly"/>
    </strong></td>
    <td width="463" align="right" style='color:red'><?php echo "Year : ".$yy; ?></td>
  </tr>
  <tr>
    <td>KPI Name</td>
    <td>: <strong>
      <input name="namekpi<?php echo $y.$n;?>" type="text" id="namekpi<?php echo $y.$n;?>" style="background:#FFF" value="<?php echo $namekpi[$y][$n];?>" size="35" readonly="readonly"/>
    </strong></td>
    <td align="right">&nbsp;</td>
  </tr>
</table>
<table width="811" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <td width="43" height="25" align="center" valign="middle" bgcolor="#FFFFCC"><strong>No.</strong></td>
    <td width="109" align="center" valign="middle" bgcolor="#FFFFCC"><span id="result_box" lang="en">Correspondent</span></td>
    <td width="341" align="center" valign="middle" bgcolor="#FFFFCC"><strong>Key Performance Indicator</strong></td>
    <td width="69" align="center" valign="middle" bgcolor="#FFFFCC"><strong>KPI Weight(%)</strong></td>
    <td width="45" align="center" valign="middle" bgcolor="#FFFFCC"><strong>Unit</strong></td>
    <td width="58" align="center" valign="middle" bgcolor="#FFFFCC"><strong>Target</strong></td>
    <td width="52" align="center" valign="middle" bgcolor="#FFFFCC"><strong>Score</strong></td>
    <td width="76" align="center" valign="middle" bgcolor="#FFFFCC">Threshold</td>
    </tr>
  <?php
	for ($i=1;$i<=$countquest[$y][$n];$i++){
	?>
  <tr>
    <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
    <td width="109" align="left" valign="top"><strong>
      <input name="kpimainarea<?php echo $y.$n.$i;?>" type="text" id="kpimainarea<?php echo $y.$n.$i;?>" style="background:#FFF" value="1" size="5" readonly="readonly"/>
    </strong></td>
    <td valign="top"><textarea name="kpiindicator<?php echo $y.$n.$i;?>" cols="50" rows="1" readonly="readonly" style="background:#FFF" id="kpiindicator<?php echo $y.$n.$i;?>" onKeyPress="return NotCharSpecial(event)"><?php echo $kpiindicator[$y][$n][$i];?></textarea></td>
    <td valign="top"><strong>
      <input name="kpiweight<?php echo $y.$n.$i;?>" type="text" id="kpiweight<?php echo $y.$n.$i;?>" style="background:#FFF" value="<?php echo $kpiweight[$y][$n][$i];?>" size="3" maxlength="3" readonly="readonly"/>
    </strong></td>
    <td valign="top"><strong>
      <input name="kpiunit<?php echo $y.$n.$i;?>" type="text" id="kpiunit<?php echo $y.$n.$i;?>" style="background:#FFF" value="<?php echo $kpiunit[$y][$n][$i];?>" size="5" readonly="readonly"/>
    </strong></td>
    <td valign="top" bgcolor="#FFF"><p><strong>
      <input name="kpitarget<?php echo $y.$n.$i;?>" type="text" id="kpitarget<?php echo $y.$n.$i;?>" style="background:#FFF" value="<?php echo $kpitarget[$y][$n][$i];?>" size="4" readonly="readonly"/>
    </strong></p></td>
    <td valign="top" <?php if ($kpiscore[$y][$n][$i]<$kpiadequacy[$y][$n][$i]){ ?> bgcolor="#FF0000" <?php } ?>><strong>
      <input name="kpiscore<?php echo $y.$n.$i;?>" type="text" id="kpiscore<?php echo $y.$n.$i;?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" value="<?php echo $kpiscore[$y][$n][$i];?>" size="4" readonly="readonly"/>
    </strong></td>
    <td valign="top"><strong>
      <input name="kpiadequacy<?php echo $y.$n.$i;?>2" type="text" id="kpiadequacy<?php echo $y.$n.$i;?>2" style="background:#FFF" onKeyPress="return NumberOnly(event)" value="<?php echo $kpiadequacy[$y][$n][$i];?>" size="4" readonly="readonly"/>
    </strong></td>
    </tr>
  <?php
		} //from for ($i=1;$i<=$countq....
  ?>
  <tr>
    <td height="25" colspan="3" align="center" valign="top" bgcolor="#F9F9F9">&nbsp;</td>
    <td valign="top" bgcolor="#F9F9F9"><span style="border:1px solid #CCCCCC; border-top:0;">
      <input name="ttl_kpisubweight<?php echo $y.$n;?>" type="text" id="ttl_kpisubweight<?php echo $y.$n;?>"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight[$y][$n];?>" size="3" maxlength="3" style="background:#FFF" readonly="readonly">
    </span></td>
    <td align="right" valign="top" bgcolor="#F9F9F9"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
      <input type="hidden" name="countquest<?php echo $y.$n;?>" id="countquest<?php echo $y.$n;?>" value="<?php echo $countquest[$y][$n];?>" />
    </span></td>
    <td align="right" valign="top" bgcolor="#F9F9F9">&nbsp;</td>
    <td align="left" valign="top" bgcolor="#F9F9F9"><span style="width:100%; text-align:right; height:25px; padding-top:10px;"><span style="border:1px solid #CCCCCC; border-top:0;">
      <input name="ttl_kpisubvalue<?php echo $y.$n;?>" type="text" id="ttl_kpisubvalue<?php echo $y.$n;?>"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubvalue[$y][$n];?>" size="3" maxlength="3" style="background:#FFF" readonly="readonly">
    </span></span></td>
    <td align="left" valign="top" bgcolor="#F9F9F9"><span style="border:1px solid #CCCCCC; border-top:0;">
      <input name="ttl_kpiadequacyvalue<?php echo $y.$n;?>" type="text" id="ttl_kpiadequacyvalue<?php echo $y.$n;?>"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpiadequacyvalue[$y][$n];?>" style="background:#FFF" size="3" maxlength="3" readonly="readonly">
    </span></td>
    </tr>
</table>
<p>
  <?php  // Ambil dari tabel tbapredita_kpi
		}// from for ($n=1;$n<=$countt.....
		}// from for ($y=1;$y<=$county.....
	}//if ($viewgraphics==1) 

  ?>
</p>
