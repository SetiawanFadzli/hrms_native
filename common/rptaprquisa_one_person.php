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
		data: "<graph caption='Percentage By Questioner Weight <?php echo $datepicker2YY;?>' xAxisName='Criteria' yAxisName='Percentase' numberPrefix='' numbersuffix='%'>" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$counttable;$n++) { ?>
	"<set name='<?php echo $name[$n]."-".$namequis[$y][$n]; ?>' value='<?php echo $subweightapr[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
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
		data: "<graph caption='Percentage By Questioner Result <?php echo $datepicker2YY;?>' xAxisName='Performance' YAxisMaxValue='110' yAxisName='Percentase' numberPrefix='' >" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$counttable;$n++) { ?>
		"<set name='<?php echo $name[$n]; ?>' value='<?php echo $ttl_subquisvalue[$y][$n]*20/$countquest[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		<?php } ?>
		"<set name='' value='' color='<?php echo $colors[$n]; ?>'/>" +
		"<set name='Average' value='<?php echo $ttl_quisvalue[$y]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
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
		data: "<graph caption='<?php echo $namequis[$countyear][$n]?>' xAxisName='<?php echo $durationid?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='' PYAxisMaxValue='' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$datepickerYY;$y<=$datepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   "<dataset seriesName='Score' color='<?php echo $colors[$n+4];?>'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_subquisvalue[$y][$n]?>' />" +
	<?php } ?> 
   "</dataset>" +
   "<dataset seriesName='Value' color='0000FF' parentYAxis='S' lineThickness='6'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_subquisvalue[$y][$n]?>' />" +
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
    <td align="left" valign="middle"><textarea name="quisdescr<?php echo $n; ?>" cols="45" readonly="readonly" id="quisdescr<?php echo $n; ?>" style="background:#FFF"><?php echo $quisdescr[$n]; ?></textarea></td>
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
<table width="834" border="0">
  <tr>
    <td width="85">COMP ID</td>
    <td width="358">: <strong>
      <input name="idquis<?php echo $y.$n;?>" type="text" id="idquis<?php echo $y.$n;?>" style="background:#FFF" value="<?php echo $idquis[$y][$n];?>" size="35" readonly="readonly"/>
    </strong></td>
    <td width="377" align="right" style='color:red'><?php echo "Year : ".$yy; ?></td>
  </tr>
  <tr>
    <td>COMP Name</td>
    <td>: <strong>
      <input name="namequis<?php echo $y.$n;?>" type="text" id="namequis<?php echo $y.$n;?>" style="background:#FFF" value="<?php echo $namequis[$y][$n];?>" size="55" readonly="readonly"/>
    </strong></td>
    <td align="right">&nbsp;</td>
  </tr>
</table>
<table width="838" border="1" cellpadding="0" cellspacing="0">
  <tr>
    <td width="81" height="25" align="center" valign="middle" bgcolor="#FFFFCC"><strong>No.</strong></td>
    <td width="151" align="center" valign="middle" bgcolor="#FFFFCC"><span id="result_box" lang="en">Correspondent</span></td>
    <td width="395" align="center" valign="middle" bgcolor="#FFFFCC"> Competency</td>
    <td width="144" align="center" valign="middle" bgcolor="#FFFFCC"><strong> Evaluation</strong></td>
    <td width="55" align="center" valign="middle" bgcolor="#FFFFCC"><strong>Value</strong></td>
    </tr>
  <?php
	for ($i=1;$i<=$countquest[$y][$n];$i++){
	?>
  <tr>
    <td height="25" align="center" valign="top"><strong><?php echo $i.".";?></strong></td>
    <td width="151" align="left" valign="middle"><strong>
      <input name="choice<?php echo $y.$n.$i;?>" type="text" id="choice<?php echo $y.$n.$i;?>" style="background:#FFF" value="1" size="5" readonly="readonly"/>
    </strong></td>
    <td valign="middle"><textarea name="askdesc<?php echo $y.$n.$i;?>" cols="50" rows="1" readonly="readonly" style="background:#FFF" id="askdesc<?php echo $y.$n.$i;?>" onKeyPress="return NotCharSpecial(event)"><?php echo $askdesc[$y][$n][$i];?></textarea></td>
    <td valign="middle"><strong>
      <input name="quiseval<?php echo $y.$n.$i;?>" type="text" id="quiseval<?php echo $y.$n.$i;?>" style="background:#FFF" value="<?php echo $quiseval[$y][$n][$i];?>" size="15" maxlength="15" readonly="readonly"/>
    </strong></td>
    <td valign="middle"><strong>
      <input name="$quisvalue<?php echo $y.$n.$i;?>" type="text" id="$quisvalue<?php echo $y.$n.$i;?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" value="<?php echo $quisvalue[$y][$n][$i];?>" size="4" readonly="readonly"/>
    </strong></td>
    </tr>
  <?php
		} //from for ($i=1;$i<=$countq....
  ?>
  <tr>
    <td height="25" colspan="3" align="center" valign="top" bgcolor="#F9F9F9"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
      <input type="hidden" name="countquest<?php echo $y.$n;?>" id="countquest<?php echo $y.$n;?>" value="<?php echo $countquest[$y][$n];?>" />
    </span></td>
    <td align="right" valign="middle" bgcolor="#F9F9F9">Sub Total</td>
    <td align="left" valign="middle" bgcolor="#F9F9F9"><strong>
      <input name="$ttl_subquisvalue<?php echo $y.$n;?>" type="text" id="$ttl_subquisvalue<?php echo $y.$n;?>" style="background:#FFF" onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_subquisvalue[$y][$n];?>" size="4" readonly="readonly"/>
    </strong></td>
    </tr>
</table>
<p>
  <?php  // Ambil dari tabel tbapredita_quis
		}// from for ($n=1;$n<=$countt.....
		}// from for ($y=1;$y<=$county.....
	}//if ($viewgraphics==1) 

  ?>
</p>
