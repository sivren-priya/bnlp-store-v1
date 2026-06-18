<?php
/**
	@class Highcharts
	
	@brief
	Generate JS code from PHP array for high charts
*/
class VT_Highcharts
{
	function __construct()
	{
		//line, spline, area, areaspline, column, bar, pie and scatter charts are there in highcharts
		$this->graph_types = array(
			'line' => 'Line' ,
			'spline' => 'Spline' ,
			'area' => 'Area' ,
			'areaspline' => 'Areaspline' ,
			'column' => 'Column' ,
			'column-stacked' => 'Stacked Column' ,
			'bar' => 'Bar' ,
			'bar-stacked' => 'Stacked Bar' ,
			'pie' => 'Pie' ,
			'scatter' => 'Scatter' 
		);
	}
	
	/**
		@brief
		line, spline, area, areaspline, column, bar, pie and scatter
	*/
	function generate_chart($data_set , $params)
	{
		$categories = array_keys($data_set);
		$total_categories = count($categories);
		
		$categories = "['".implode("','" , $categories)."']";
		
		
		
		//$data = array_values($data_set);
		//$data = implode(',' , $data);
		/*
		{
							name: 'Data',
							data: [$data]
						} 
		*/
		$data = array();
		
		//Data for multiseries
		if($params['multiseries'] == true)
		{
			foreach($data_set as $name => $set)
			{
				$c2_names = array_keys($set);
			}
			
			foreach($c2_names as $c2_name)
			{
				$d = array();
				foreach($data_set as $name => $set)
				{
					$prop = $set[$c2_name];
					
					$d[] = "{ y: {$prop['value']}, url: '{$prop['url']}' , name : '$name - $c2_name' , percent: '{$prop['percent']}' }";
				}
				$d = implode(',' , $d);
				$data[] = "{ name: '$c2_name' , data: [$d] }";
			}
			
			$legend2 = "
			legend: {
						layout: 'vertical',
						backgroundColor: '#FFFFFF',
						align: 'left',
						verticalAlign: 'top',
						x: 50,
						y: 10,
						floating: true,
						shadow: true
					} ,
			";
			
			//$show_in_legend = 'false';
		}
		//Data for single series
		else
		{
			$d = array();
			foreach($data_set as $name => $prop)
			{
				$d[] = "{ y: {$prop['value']}, url: '{$prop['url']}' , name : '$name' , percent: '{$prop['percent']}' }";
			}
			$d = implode(",\n\n" , $d);
			$data[] = "{ name: '{$params['yaxis_title']}' , data: [$d] }";
			
			//$show_in_legend = 'false';
		}
		
		$data = implode(",\n\n" , $data);
		
		$graph_type = $params['graph_type'];
		if(!in_array($graph_type , array_keys($this->graph_types)) or $graph_type == '')
		{
			$graph_type = 'column' ;
		}
		
		if(stristr($graph_type , 'stacked'))
		{
			list($graph_type , $a) = explode('-' , $graph_type);
			$stacked = 'normal';
		}
		
		if($params['graph_size'] == 'small')
		{
			$legend_floating = 'false';
			$show_in_legend = 'false';
		}
		else
		{
			$legend_floating = 'true';
			$show_in_legend = 'true';
		}
		
		$chart_js = "
		
		<script type=\"text/javascript\"> 
		
			$(document).ready(function() {
				//asd
				var chart
				
				var rotation = 0
				
				if( $('#{$params['render_to']}').width() / $total_categories < 100 )
				{
					 //rotation = 300;
				}
				
				chart = new Highcharts.Chart({
					chart: {
						renderTo: '{$params['render_to']}',
						defaultSeriesType: '$graph_type' ,
						zoomType:'y'
						
					},
					exporting: {
						enabled: false
					} ,
					credits: {
						enabled: false
					} ,
					
					title: {
						text: '{$params['title']}'
					},
					/*
					subtitle: {
						text: '{$params['title']}'
					},
					*/
					xAxis: {
						categories: $categories ,
						title: {
							text: '{$params['xaxis_title']}'
						} ,
						labels: {
							rotation: rotation ,
							y:25
						}
					},
					yAxis: {
						min: 0,
						title: {
							text: '{$params['yaxis_title']}'
						}
					},
					
					legend: {
						layout: 'vertical',
						align: 'right',
						backgroundColor: '#FFFFFF',
						//align: 'left',
						verticalAlign: 'top',
						borderWidth: 0, 
						y: 20,
						floating: $legend_floating ,
						itemStyle: { 
							fontWeight: 'bold' ,
							fontsize: '20px'
						}
					} ,
					
					tooltip: {
						//crosshairs: true ,
						formatter: function() {
							return '' + this.point.name + ' : '+ format_number(this.y) + ' {$params['yaxis_title']}' + ' (' + this.point.percent + '%)';
						}
					},
					plotOptions: {
						
						series: {
							cursor: 'pointer',
							stacking: '$stacked' ,
							point: {
								events: {
									//Drill down behaviour
									click: function() 
									{
										window.open(this.options.url);
									}
								}
							}
						} ,
						
						/*
							Options for pie charts
						*/
						pie: {
							size: '60%', 
							allowPointSelect: true,
							cursor: 'pointer',
							dataLabels: {
								enabled: true,
								//connectorWidth: 0, 
								distance : 20, 
								formatter: function() {
									return ''+ this.point.name + ' : ' + format_number(this.y) + ' (' + this.point.percent + '%)';
								} ,
								distance:15
							} ,
							showInLegend: $show_in_legend ,
							showCheckbox: true
						} ,
						
						/*
							Options for column charts
						*/
						column: {
							allowPointSelect: true ,
							pointPadding: 0.2 ,
							borderWidth: 0 ,
							stacking: '$stacked' ,
							dataLabels: {
								enabled: true ,
								formatter: function() {
									return format_number(this.y);
								}
							} ,
							
							showInLegend: $show_in_legend ,
						} ,
						
						/*
							Options for spline charts
						*/
						spline: {
							allowPointSelect: true,
							dataLabels: {
								enabled: true ,
								formatter: function() {
									return format_number(this.y);
								}
							} ,
							showInLegend: $show_in_legend ,
						}
					},
					
					/*
						Data to be plotted
					*/
				    series: [
						$data
					]
				});
				
				//#designflicks
				if(typeof window.charts == 'undefined')
					window.charts={}; 
				console.log(chart.options.chart.renderTo);
				window.charts[chart.options.chart.renderTo] = chart;


			});
				
		</script> 
		";
		
		return $chart_js;
	}
}