                     
<html>
<head>
  <script src="https://cdn.anychart.com/releases/v8/js/anychart-base.min.js"></script>
  <script src="https://cdn.anychart.com/releases/v8/js/anychart-ui.min.js"></script>
  <script src="https://cdn.anychart.com/releases/v8/js/anychart-exports.min.js"></script>
  <link href="https://cdn.anychart.com/releases/v8/css/anychart-ui.min.css" type="text/css" rel="stylesheet">
  <link href="https://cdn.anychart.com/releases/v8/fonts/css/anychart-font.min.css" type="text/css" rel="stylesheet">
  <style type="text/css">

    html,
    body,
    #container {
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
    }
  
</style>
</head>
<body>
  
  <div id="container"></div>
  

  <script>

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

      // set chart padding
      //chart.padding([top, right, bottom, left]);
	  chart.padding([90, 395, 114, 365]);
	  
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
      firstSeries.hovered().markers().enabled(true).type('circle').size(4);
      firstSeries
        .tooltip()
        .position('right')
        .anchor('left-center')
        .offsetX(5)
        .offsetY(5);
		
		// adjust markers of a series
		  var markers = firstSeries.markers();
		  markers.enabled(true);
		  markers.fill("#1c18ef");
		  markers.stroke("2 white");
		  var hoverMarkers = firstSeries.hovered().markers();
		  hoverMarkers.fill("darkred");
		  hoverMarkers.stroke("2 white");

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
		src: "assets/images/kkaform.PNG",
		mode: "stretch"
	  });
	

      // set container id for the chart
      chart.container('container');
      // initiate chart drawing
      chart.draw();
    });

    function getData() {
      return [
        ['0', 0, 2.3, 2.8, 11.5],
        ['1', 2, 4.0, 4.1, 14.1],
        ['2', 3, 6.2, 5.1, 17.5],
        ['3', 9.2, 11.8, 6.5, 18.9],
        ['4', 10.1, 13.0, 12.5, 20.8],
        ['5', 11.6, 13.9, 18.0, 22.9],
        ['6', 16.4, 18.0, 21.0, 25.2],
        ['7', 18.0, 23.3, 20.3, 27.0],
        ['8', 13.2, 24.7, 19.2, 26.5],
        ['9', 12.0, 18.0, 14.4, 25.3],
        ['10', 3.2, 15.1, 9.2, 23.4],
        ['11', 4.1, 11.3, 5.9, 19.5],
        ['12', 6.3, 14.2, 5.2, 17.8],
        ['13', 9.4, 13.7, 4.7, 16.2],
        ['14', 11.5, 9.9, 4.2, 15.4],
        ['15', 13.5, 12.1, 1.2, 14.0],
        ['16', 14.8, 13.5, 5.4, 12.5],
        ['17', 16.6, 15.1, 6.3, 10.8],
        ['18', 18.1, 17.9, 8.9, 8.9],
        ['19', 17.0, 18.9, 10.1, 8.0],
        ['20', 16.6, 20.3, 11.5, 6.2],
        ['21', 14.1, 20.7, 12.2, 5.1],
        ['22', 15.7, 21.6, 10, 3.7],
        ['23', 12.0, 22.5, 8.9, 1.5],
		['24', 12.0, 22.5, 8.9, 1.5],
		['25', 12.0, 22.5, 8.9, 1.5],
		['26', 12.0, 22.5, 8.9, 1.5],
		['27', 12.0, 22.5, 8.9, 1.5],
		['28', 12.0, 22.5, 8.9, 1.5],
		['29', 12.0, 22.5, 8.9, 1.5],
		['30', 12.0, 22.5, 8.9, 1.5],
		['31', 12.0, 22.5, 8.9, 1.5],
		['32', 12.0, 22.5, 8.9, 1.5],
		['33', 12.0, 22.5, 8.9, 1.5],
		['34', 12.0, 22.5, 8.9, 1.5],
		['35', 12.0, 22.5, 8.9, 1.5],
		['36', 12.0, 22.5, 8.9, 1.5],
		['37', 12.0, 22.5, 8.9, 1.5],
		['38', 12.0, 22.5, 8.9, 1.5],
		['39', 12.0, 22.5, 8.9, 1.5],
		['40', 12.0, 22.5, 8.9, 1.5],
		['41', 12.0, 22.5, 8.9, 1.5],
		['42', 12.0, 22.5, 8.9, 1.5],
      ];
    }
  
</script>
</body>
</html>

                