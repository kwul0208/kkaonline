<body>
	<?php $this->load->view('sites/Loader'); ?>
	<main class="main-wrapper">    
	<section class="section-wrap" style="margin-top:-50px">
        <div class="container">
			<?php echo $this->session->flashdata('response'); ?>
			<?php if ($action=='grafik' && $tokenval==TOKEN_KKAONLINE){ ?>
          		<div class="tabs__content tabs__content-trigger"  style="width:1600px">             
                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-1" style="width:1600px">
						<a href="<?php echo base_url(); ?>mobile/grafikifr?childid=<?php echo $this->input->get('childid'); ?>&token=<?php echo $this->input->get('token'); ?>" class="pricing__button btn btn--lg btn--color"><span>Usia 0-36 bulan</span></a> <a href="<?php echo base_url(); ?>mobile/grafikifr?childid=<?php echo $this->input->get('childid'); ?>&token=<?php echo $this->input->get('token'); ?>&type=chart2" class="pricing__button btn btn--lg btn--alt-color"><span>Usia 36-72 bulan</span></a>
						<div id="container">
							<div id="divchart" style="width:1600px"></div>
						</div>					
					</div>
				  </div>
				<style>
					#divchart {
					  width: 100%;
					  height: 600px;
					  margin: 0;
					  padding: 0;
    				}
					
				  </style>
				  <?php
				  	$ltinggi[]='0';
					$ltinggi[]='11';
					$ltinggi[]='22';
					$ltinggi[]='35';
					$ltinggi[]='46';
					$ltinggi[]='59';
					$ltinggi[]='71';
					$ltinggi[]='83';
					$ltinggi[]='95';
					$ltinggi[]='107';
					$ltinggi[]='119';
					$ltinggi[]='132';
					$ltinggi[]='144';
					$ltinggi[]='156';
					$ltinggi[]='167';
					$ltinggi[]='179';
					$ltinggi[]='191';
					$ltinggi[]='203';
					$ltinggi[]='215';
					$ltinggi[]='227';
					$ltinggi[]='239';
					$ltinggi[]='251';
					$ltinggi[]='263';
					$ltinggi[]='275';
					$ltinggi[]='287';
					$ltinggi[]='299';
					$ltinggi[]='311';
					$ltinggi[]='323';
					$ltinggi[]='335';
					$ltinggi[]='347';
					$ltinggi[]='359';
					$ltinggi[]='371';
					$ltinggi[]='383';
					$ltinggi[]='395';
					$ltinggi[]='407';
					$ltinggi[]='419';


					$ltinggi[39]='0';
					$ltinggi[42]='43';
					$ltinggi[45]='86';
					$ltinggi[48]='127';
					$ltinggi[51]='168';
					$ltinggi[54]='209';
					$ltinggi[57]='250';
					$ltinggi[60]='291';
					$ltinggi[63]='333';
					$ltinggi[66]='374';








					$alist=array(39,42,45,48,51,54,57,60,63,66);

                    $y[1]=650;
                    $y[2]=639;
                    $y[3]=628;
                    $y[4]=615;
                    $y[5]=604;
                    $y[6]=591;
                    $y[7]=579;
                    $y[8]=567;
                    $y[9]=555;
                    $y[10]=543;
                    $y[11]=531;
                    $y[12]=518;
                    $y[13]=506;
                    $y[14]=494;
                    $y[15]=483;
                    $y[16]=471;
                    $y[17]=459;
                    $y[18]=447;
                    $y[19]=435;
                    $y[20]=423;
                    $y[21]=411;
                    $y[22]=399;
                    $y[23]=387;
                    $y[24]=375;
                    $y[25]=363;
                    $y[26]=351;
                    $y[27]=339;
                    $y[28]=327;
                    $y[29]=315;
                    $y[30]=303;
                    $y[31]=291;
                    $y[32]=279;
                    $y[33]=267;
                    $y[34]=255;
                    $y[35]=243;
                    $y[36]=231;

					$x[1]=495;
                    $x[2]=508;
                    $x[3]=521;
                    $x[4]=534;
                    $x[5]=547;
                    $x[6]=560;
                    $x[7]=573;
                    $x[8]=586;
                    $x[9]=599;
                    $x[10]=612;
                    $x[11]=623;
                    $x[12]=636;
                    $x[13]=649;
                    $x[14]=662;
                    $x[15]=675;
                    $x[16]=688;
                    $x[17]=701;
                    $x[18]=714;
                    $x[19]=727;
                    $x[20]=740;
                    $x[21]=753;
                    $x[22]=766;
                    $x[23]=779;
                    $x[24]=791;
                    $x[25]=804;
                    $x[26]=818;
                    $x[27]=829;
                    $x[28]=843;
                    $x[29]=855;
                    $x[30]=869;
                    $x[31]=881;
                    $x[32]=894;
                    $x[33]=907;
                    $x[34]=919;
                    $x[35]=932;
                    $x[36]=946;



				  	if ($this->input->get('type')==''){
						//$sql="SELECT a.umur kkaid,b.tugas_id FROM tugas_kka a JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.umur ORDER BY a.umur";
						$sql="SELECT DISTINCT tugas_id FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' AND tugas_id<'39' ORDER BY tugas_id";
						//echo $sql;
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $row){
							//echo $row->tugas_id.'<br>';
							if ($row->tugas_id!='' && $row->tugas_id<37) echo '<img src="'.base_url().'assets/images/red-cross.png" style="height:12px;position:absolute; left: 474px;top: '.(650-($ltinggi[$row->tugas_id-1])).'px;">';
						}
						// tandain utk yg tidak bisa
						$sql="SELECT umur,tugas_id FROM children_kka WHERE children_id = '".$rw['id']."' AND status IS NULL";
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $row){
							if (!empty($x[$row->umur])) echo '<img src="'.base_url().'assets/images/blue-cross.png" style="height:12px;position:absolute; left: '.$x[$row->umur].'px;top: '.$y[$row->tugas_id].'px;">';
						}
						/*
						for ($i=1;$i<=36;$i++) {
						   echo '<img src="'.base_url().'assets/images/blue-cross.png" style="height:12px;position:absolute; left: '.$x[$i].'px;top:660px;">';
						}
						*/
					}
					if ($this->input->get('type')=='chart2'){
						//$sql="SELECT a.umur kkaid,b.tugas_id FROM tugas_kka a JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.umur ORDER BY a.umur";
						$sql="SELECT DISTINCT tugas_id FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' AND tugas_id > '36' ORDER BY tugas_id";
						//echo $sql;
						$cn = $this->db->query($sql);
						foreach ($cn->result() as $row){
							if ($row->tugas_id!='') echo '<img src="'.base_url().'assets/images/red-cross.png" style="height:12px;position:absolute; left: 663px;top: '.(662-$ltinggi[$row->tugas_id]).'px;">';
						}
						/*
						for ($i=0;$i<count($alist);$i++) {
							echo '<img src="'.base_url().'assets/images/red-cross.png" style="height:12px;position:absolute; left: 552px;top: '.(700-$ltinggi[$alist[$i]]).'px;">';
							//echo $ltinggi[$alist[$i]].'<br>';
						}
						*/
					}
				  ?>
			<?php } ?>
		</div>
      </section>
	</main>
	<?php $this->load->view('sites/FooterJs'); ?>
	<script src="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-base.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-ui.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-exports.min.js"></script>
	<link href="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-ui.min.css" type="text/css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>assets/plugins/anycharts/anychart-font.min.css" type="text/css" rel="stylesheet">
	<script>
	<?php if ($this->input->get('type')=='chart2'){ ?>
	anychart.onDocumentReady(function () {
      // create data set on our data
      var dataSet = anychart.data.set(getData());

      // map data for the first series, take x from the zero column and value from the first column of data set
      var firstSeriesData = dataSet.mapAs({ x: 0, value: 1 });
	  
	 

      // map data for the second series, take x from the zero column and value from the second column of data set
    //  var secondSeriesData = dataSet.mapAs({ x: 0, value: 2 });

      // map data for the third series, take x from the zero column and value from the third column of data set
      //var thirdSeriesData = dataSet.mapAs({ x: 0, value: 3 });

      // create line chart
      var chart = anychart.line();

      // turn on chart animation
      chart.animation(true);
	  
	   // Set width bound
		chart.width('1158');

		// Set height bound
		chart.height('600');

      // set chart padding
      //chart.padding([top, right, bottom, left]);
	  //chart.padding([90, 395, 114, 365]);
	  //chart.padding([72, 295, 94, 282]);
	  //chart.padding([72]);
	  
	  var padding = chart.padding();

		padding.top(107);
		padding.left(515);
		padding.bottom(100);
		padding.right(510);
	  
	  // enable major grids
	  /*
		chart.xGrid().enabled(true);
		chart.yGrid().enabled(true);
		// enable minor grids
		chart.xMinorGrid().enabled(true);
		chart.yMinorGrid().enabled(true);
		*/
		
      // turn on the crosshair
      chart.crosshair().enabled(true).yLabel(false).yStroke(null);

      // set tooltip mode to point
      chart.tooltip().positionMode('point');
		
	  chart.yScale().maximum(66);
      chart.yAxis().ticks().position("outside");
	  chart.yScale().ticks().allowFractional(false);
	  chart.yScale().minimum(39.0)

	  
	  var xAxis = chart.xAxis();
	  xAxis.enabled(false);
	  var yAxis = chart.yAxis();
	  yAxis.enabled(false);

      // set yAxis title
     // chart.yAxis().title('Number of Bottles Sold (thousands)');
      //chart.xAxis().labels().padding(5);

      // create first series with mapped data
       var firstSeries = chart.line(firstSeriesData);
      firstSeries.name('Tumbuh Kembang Anak');
	  firstSeries.stroke("3 red");
      firstSeries.hovered().markers().enabled(true).type('circle').size(8);
      firstSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);
		
		// adjust markers of a series
		  var markers = firstSeries.markers();
		  markers.enabled(true);
		  markers.fill("red");
		  markers.stroke("1 white");
		  var hoverMarkers = firstSeries.hovered().markers();
		  hoverMarkers.fill("darkred");
		  hoverMarkers.stroke("1 white");
		  
		  
	

      // create second series with mapped data
/*     
	 var secondSeries = chart.line(secondSeriesData);
      secondSeries.name('Whiskey');
      secondSeries.hovered().markers().enabled(true).type('circle').size(4);
      secondSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

      // create third series with mapped data
      var thirdSeries = chart.line(thirdSeriesData);
      thirdSeries.name('Tequila');
      thirdSeries.hovered().markers().enabled(true).type('circle').size(4);
      thirdSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

	*/
  // turn the legend on
      //chart.legend().enabled(true).fontSize(13).padding([0, 0, 10, 0]);
	  
	  // set chart background
	  chart.background().fill({
		src: "<?php echo base_url(); ?>assets/images/kkaform2.PNG",
		mode: "fit"
	  });
	

      // set container id for the chart
      chart.container('divchart');
      // initiate chart drawing
      chart.draw();
    });
	<?php
		$data="";
		//$sql="SELECT a.umur kkaid,b.umur FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.tugas_id ORDER BY a.umur";
		$sql="SELECT (a.umur) kkaid,MAX(b.tugas_id) tugas_id FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' ) b ON a.umur=b.umur WHERE a.umur>36 GROUP BY a.umur  ORDER BY a.umur";
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			if ($rw->tugas_id!='') $data.="['".$rw->kkaid."','".$rw->tugas_id."'],"; else $data.="['".$rw->kkaid."',],";
		}
	?>
    function getData() {
      return [
        <?php echo $data; ?>
      ];
    }
	<?php } ?>
	<?php if ($this->input->get('type')==''){ ?>
    anychart.onDocumentReady(function () {
      // create data set on our data
      var dataSet = anychart.data.set(getData());

      // map data for the first series, take x from the zero column and value from the first column of data set
      var firstSeriesData = dataSet.mapAs({ x: 0, value: 1 });
	  
	 

      // map data for the second series, take x from the zero column and value from the second column of data set
    //  var secondSeriesData = dataSet.mapAs({ x: 0, value: 2 });

      // map data for the third series, take x from the zero column and value from the third column of data set
      //var thirdSeriesData = dataSet.mapAs({ x: 0, value: 3 });

      // create line chart
      var chart = anychart.line();

      // turn on chart animation
      chart.animation(true);
	  
	   // Set width bound
		chart.width('1158');

		// Set height bound
		chart.height('600');

      // set chart padding
      //chart.padding([top, right, bottom, left]);
	  //chart.padding([90, 395, 114, 365]);
	  //chart.padding([72, 295, 94, 282]);
	  //chart.padding([72]);
	  
	  var padding = chart.padding();

		padding.top(72);
		padding.left(322);
		padding.bottom(94);
		padding.right(249);
	  
	  // enable major grids
	  /*
		chart.xGrid().enabled(true);
		chart.yGrid().enabled(true);
		// enable minor grids
		chart.xMinorGrid().enabled(true);
		chart.yMinorGrid().enabled(true);
	*/	
		
      // turn on the crosshair
      chart.crosshair().enabled(true).yLabel(false).yStroke(null);

      // set tooltip mode to point
      chart.tooltip().positionMode('point');
		
	  chart.yScale().maximum(36);
      chart.yAxis().ticks().position("outside");
	  chart.yScale().ticks().allowFractional(false);
	  chart.yScale().minimum(0.0)

	  
	  var xAxis = chart.xAxis();
	  xAxis.enabled(false);
	  var yAxis = chart.yAxis();
	  yAxis.enabled(false);

      // set yAxis title
     // chart.yAxis().title('Number of Bottles Sold (thousands)');
      //chart.xAxis().labels().padding(5);

      // create first series with mapped data
      var firstSeries = chart.line(firstSeriesData);
      firstSeries.name('Tumbuh Kembang Anak');
	  firstSeries.stroke("3 red");
      firstSeries.hovered().markers().enabled(true).type('circle').size(8);
      firstSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);
		
		// adjust markers of a series
		  var markers = firstSeries.markers();
		  markers.enabled(true);
		  markers.fill("red");
		  markers.stroke("1 white");
		  var hoverMarkers = firstSeries.hovered().markers();
		  hoverMarkers.fill("darkred");
		  hoverMarkers.stroke("1 white");
		  
	
		

      // create second series with mapped data
/*     
	 var secondSeries = chart.line(secondSeriesData);
      secondSeries.name('Whiskey');
      secondSeries.hovered().markers().enabled(true).type('circle').size(4);
      secondSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

      // create third series with mapped data
      var thirdSeries = chart.line(thirdSeriesData);
      thirdSeries.name('Tequila');
      thirdSeries.hovered().markers().enabled(true).type('circle').size(4);
      thirdSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);

	*/
  // turn the legend on
      //chart.legend().enabled(true).fontSize(13).padding([0, 0, 10, 0]);
	  
	  // set chart background
	  chart.background().fill({
		src: "<?php echo base_url(); ?>assets/images/kkaform.PNG",
		mode: "fit"
	  });
	

      // set container id for the chart
      chart.container('divchart');
      // initiate chart drawing
      chart.draw();
    });
	<?php
		$data="";
		//$sql="SELECT a.umur kkaid,b.umur FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' ) b ON a.umur=b.tugas_id ORDER BY a.umur";
		$sql="SELECT (a.umur) kkaid,MAX(b.tugas_id) tugas_id FROM tugas_kka a LEFT JOIN (SELECT * FROM children_kka WHERE children_id='".$rw['id']."' AND status='1' ) b ON a.umur=b.umur GROUP BY a.umur  ORDER BY a.umur";
		$cn = $this->db->query($sql);
		foreach ($cn->result() as $rw){
			if ($rw->tugas_id!='') $data.="['".$rw->kkaid."','".$rw->tugas_id."'],"; else $data.="['".$rw->kkaid."',],";
		}
	?>
    function getData() {
      return [
        <?php echo $data; ?>
      ];
    }
  	<?php } ?>
	
</script>
</body>
</html>