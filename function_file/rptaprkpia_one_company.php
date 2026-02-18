    <p>
<?php

		$query="select distinct `divisionid` from `tbempinfa` where `companyid`='$company'";
		//echo $query. "<BR>";
		$mysql=sql_query($query);
		$count_arr_division=0;
		$arr_division=array();
		while($r=sql_fetch_array($mysql)){
			$count_arr_division++;
			$arr_division[$count_arr_division]=$r['divisionid'];
			//echo $arr_division[$count_arr_division];
		}
			//echo "<BR>";
		
		for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			$division=$arr_division[$i_div];
			//echo $i."-".$division."<BR>";
			$div_query="select * from `tbempinfa` where `divisionid`='$division'";
			//echo $div_query."<BR>";
			$div_mysql=sql_query($div_query);
			$emp_count=0;
			while($r_emp=sql_fetch_array($div_mysql)){
				$emp_count++;
				$empid=$r_emp['empid'];
				//echo $empid."<BR>";
				LoadScore($datepickerYY,$datepicker2YY);

				$y=0;
				for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {
				  $y++;
				  $emp_count_division[$y][$i_div]=$emp_count;
				  // Ambil dari tabel tbapredita_kpi
				  //************************* Belum di filter tahun dan bulan
				  $sqlquery="SELECT * FROM `hr_aprsl`.`tbapredita_kpi` WHERE `aprid`='$aprid' order by `numberapr` asc";
				  $Rquery=sql_query($sqlquery);
				  $counttable=sql_num_rows($Rquery);
				  $n=0;
				  $ttl_kpivalue[$y]=0;
				  $ttl_kpiweight[$y]=0;
				  while($data=sql_fetch_array($Rquery)){
					$n++;
			
					$numberapr[$y][$n]=$data['numberapr'];
					$subweightapr[$y][$n]=$data['subweightapr'];
					$ttl_kpiweight[$y]+=$subweightapr[$y][$n];
					$indicatorapr[$y][$n]=$data['indicatorapr'];
					$arrindicatorapr=explode(",",$data['indicatorapr']);
					$idkpi[$y][$n]=$arrindicatorapr[0];
					$namekpi[$y][$n]=$arrindicatorapr[1];
			
					$i=0;
					$ttl_kpisubweight[$y][$n]=0;
					$ttl_kpiadequacyvalue[$y][$n]=0;
					$ttl_kpisubvalue[$y][$n]=0;
					$Tidkpi=$idkpi[$y][$n];
					
					//************************* Belum di filter tahun dan bulan
					$query="select `descrkpi` from `hr_aprsl`.`tbaprkpilista` where `idkpi`='$Tidkpi'";
					$mysql=sql_query($query);
					while($r=sql_fetch_array($mysql)){
						$kpidescr[$n]=$r["descrkpi"];
					} //from while
			
					//************************* Belum di filter tahun dan bulan
					$query="select * from `hr_aprsl`.`tbaprkpia` where `idkpi`='$Tidkpi' AND substring(datefr,1,4)<='$yy' AND substring(datetl,1,4)>='$yy' order by `numberquest` asc";
					$mysql=sql_query($query);
					$countquest[$y][$n]=sql_num_rows($mysql);
					while($r=sql_fetch_array($mysql)){
						$i++;
						$kpiindicator[$y][$n][$i]=$r["kpiindicator"];
						$kpimainarea[$y][$n][$i]=$r["kpimainarea"];
						$kpiweight[$y][$n][$i]=$r["kpiweight"];
						$kpitarget[$y][$n][$i]=$r["kpitarget"];
						$kpiunit[$y][$n][$i]=$r["kpiunit"];
						$kpiadequacy[$y][$n][$i]=$r["kpiadequacy"];
						$ttl_kpisubweight[$y][$n]+=$kpiweight[$y][$n][$i];
						$kpiscorevalue[$y][$n][$i]=($kpiscore[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
						$kpiadequacyvalue[$y][$n][$i]=($kpiadequacy[$y][$n][$i]/$kpitarget[$y][$n][$i])*$kpiweight[$y][$n][$i];
						$ttl_kpisubvalue[$y][$n]+=$kpiscorevalue[$y][$n][$i];
						$ttl_kpiadequacyvalue[$y][$n]+=$kpiadequacyvalue[$y][$n][$i];
					} //from while($r=sql_...
				  } //from while($data=sql_fet....

				  for ($n=1;$n<=$count_arr_division;$n++) {
					$ttl_kpivalue[$y]+=$ttl_kpisubvalue[$y][$n]*$subweightapr[$y][$n]/$ttl_kpiweight[$y];
				  }
				  $ttl_kpivalue_division[$y][$i_div]+=$ttl_kpivalue[$y];

				} //for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {.....

				//echo $ttl_kpivalue_division[$y][$i_div]."<BR>";
	
			}//while($r_emp=sql_fetch_array...

		}//for ($i_div=1;$i_div<=$...

		for ($i_div=1;$i_div<=$count_arr_division;$i_div++) {
			$y=0;
			for ($yy=$datepickerYY;$yy<=$datepicker2YY;$yy++) {
				$y++;
				$ttl_kpivalue_division[$y][$i_div] = $ttl_kpivalue_division[$y][$i_div] / $emp_count_division[$y][$i_div];
				//echo "Jml : ".$emp_count_division[$y][$i_div]."<BR>";
				//echo $y." ".$ttl_kpivalue_division[$y][$i_div]."<BR>";
			}
			$ttl_kpivalue_company[$y]+=$ttl_kpivalue_division[$y][$i_div];
		}
		
		$ttl_kpivalue_company[$y]=$ttl_kpivalue_company[$y]/($i_div-1);
		
		$countyear=$y;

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
		type: "Doughnut2D",
		type: "Pie3D",
		data: "<graph caption='Number of Division <?php echo $datepicker2YY;?>' xAxisName='Criteria' yAxisName='Percentase' numberPrefix='' numbersuffix='' enableRotation='0' startingAngle='10' slicingDistance='20'>" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$count_arr_division;$n++) { ?>
	"<set name='<?php echo $name[$n]."-".$arr_division[$n]; ?>' value='<?php echo $emp_count_division[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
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
		data: "<graph caption='Percentage By KPI Performance Result <?php echo $datepicker2YY;?>' xAxisName='Division' YAxisMaxValue='110' yAxisName='Percentase' numberPrefix='' >" +
		<?php 
		$y=$countyear;
		for ($n=1;$n<=$count_arr_division;$n++) { ?>
		"<set name='<?php echo $name[$n]; ?>' value='<?php echo $ttl_kpivalue_division[$y][$n]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
		<?php } ?>
		"<set name='' value='' color='<?php echo $colors[$n]; ?>'/>" +
		"<set name='Company' value='<?php echo $ttl_kpivalue_company[$y]; ?>' color='<?php echo $colors[$n]; ?>'/>" +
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
		
	for($n=1;$n<=$count_arr_division;$n++) { ?>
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
		data: "<graph caption='<?php echo $arr_division[$n]?>' xAxisName='<?php echo $durationid?>' PYAxisName='Weight' SYAxisName='Weight' SYAxisMaxValue='110' PYAxisMaxValue='110' showValues='0' numberPrefix='' numberSuffix='' decimalPrecision='0'>" +
   "<categories>" +
	<?php for($y=$datepickerYY;$y<=$datepicker2YY;$y++){?>
      "<category name='<?php echo $y;?>' />" +
	<?php } ?> 
   "</categories>" +
   "<dataset seriesName='Score' color='<?php echo $colors[$n+5];?>'>" +
	<?php for($y=1;$y<=$countyear;$y++){?>
      "<set value='<?php echo $ttl_kpivalue_division[$y][$n]?>' />" +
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
    <td align="left" valign="middle"><?php echo $emp_count_division[$countyear][$n];?> person(s)</td>
  </tr>
  <tr>
    <td align="left" valign="middle">Division</td>
    <td align="left" valign="middle"><textarea name="kpidescr<?php echo $n; ?>" cols="45" readonly="readonly" id="kpidescr<?php echo $n; ?>" style="background:#FFF"><?php echo $arr_division[$n]; ?></textarea></td>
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
<p>
  <?php  // Ambil dari tabel tbapredita_kpi
		}// from for ($n=1;$n<=$countt.....
		}// from for ($y=1;$y<=$county.....
	}//if ($viewgraphics==1) 

  ?>
</p>
