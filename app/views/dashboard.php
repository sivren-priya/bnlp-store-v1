<?php 
$plus = BASEURL."files/plus100.png"; 
$minus = BASEURL."files/minus100.png";
//echo site_url(); die();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Dashboard</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/font-awesome.min.css">
    <!-- Bootstrap core CSS -->
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/mdb.min.css" rel="stylesheet">
    <!-- Your custom styles (optional) -->
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/style.css" rel="stylesheet">
    
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/material/css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
	<link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/material/css/colors/blue.css" id="theme" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
	<style type="text/css">
		.error{
			color: red;
		}
		.jq-icon-info,.jq-icon-warning,.jq-icon-success,.jq-icon-error {
		    color: #ffffff;
		}
		.jq-icon-info {
		    background-color: #1e88e5;
		    
		}
		.jq-icon-warning {
		    background-color: #ffb22b;
		}
		.jq-icon-success {
		    background-color: #26c6da;
		}
		.jq-icon-error {
		    background-color: #fc4b6c;
		}
		.no-spin::-webkit-inner-spin-button, .no-spin::-webkit-outer-spin-button {
		    -webkit-appearance: none !important;
		    margin: 0 !important;
		    -moz-appearance:textfield !important;
		}
		.md-form label,.md-form label.active,.md-form input[type=date].valid, .md-form input[type=date]:focus.valid, .md-form input[type=datetime-local].valid, .md-form input[type=datetime-local]:focus.valid, .md-form input[type=email].valid, .md-form input[type=email]:focus.valid, .md-form input[type=number].valid, .md-form input[type=number]:focus.valid, .md-form input[type=password].valid, .md-form input[type=password]:focus.valid, .md-form input[type=search-md].valid, .md-form input[type=search-md]:focus.valid, .md-form input[type=search].valid, .md-form input[type=search]:focus.valid, .md-form input[type=tel].valid, .md-form input[type=tel]:focus.valid, .md-form input[type=text].valid, .md-form input[type=text]:focus.valid, .md-form input[type=time].valid, .md-form input[type=time]:focus.valid, .md-form input[type=url].valid, .md-form input[type=url]:focus.valid, .md-form textarea.md-textarea.valid, .md-form textarea.md-textarea:focus.valid,.md-form input[type=number].valid,.md-form input[type=date], .md-form input[type=datetime-local], .md-form input[type=email], .md-form input[type=number],.error,.md-form input[type=text],[type="radio"]:checked + label,.form-inline label,[type="radio"]:not(:checked) + label,.custom-select,form label,label,.md-form,.col-sm{ font-size: 13px; font-weight: normal; font-family: arial; }
			h3,h5,.h3,h4,.h4{ font-size: 18px; font-family: arial; }
			.with-gap,.input[type=radio], input[type=radio]{ cursor: pointer;  }
	</style>
		<link href="<?php echo EXTERNAL; ?>themes/omikron/css/menu.css" rel="stylesheet">
		<style>
			@import url(<?php echo EXTERNAL; ?>themes/blue2/font-awesome/css/font-awesome.min.css);

			#menu {height: 44px;float: right;background: hsl(-130, 60%, 50%); background: hsl(298, 30%, 34%); padding-right: 30px;}
			#menu a:hover {background: #222 !important;}

			ul.navigation-1 {background: none; border: 0 none; height: auto; float: left;}
			ul.navigation-1 li, ul.navigation-1 li:hover {background: none; border: 0 none;}
			ul.navigation-1 li a:link, ul.navigation-1 li a:visited {padding: 0 10px;}
			ul.navigation-1 li a:link, ul.navigation-1 li a:visited, ul.navigation-1 li .navigation-box li a:link, ul.navigation-1 li .navigation-box li a:visited, ul.navigation-1 li .navigation-box li a, ul.navigation-1 li .navigation-box h1 {color: white; font-size: 11px; font-weight: bold; line-height: 44px;} 
			ul.navigation-1 li a:hover, ul.navigation-1 li a:active, ul.navigation-1 li:hover>a {background: #222;}
			ul.navigation-1 li ul.navigation-2, .navigation-box {background: #333; border: 0 none; border-radius: 0; top: 100%;}
			ul.navigation-1 li:last-child ul.navigation-2, ul.navigation-1 li:nth-last-child(2) ul.navigation-2 {left: auto; right: 0;}
			ul.navigation-1 li ul.navigation-2 li a:active, ul.navigation-1 li ul.navigation-2 li a:hover, ul.navigation-1 li ul.navigation-2 li:hover>a {background: #222;}
			ul.navigation-1 li ul.navigation-2 li {background: transparent;}
			ul.navigation-1 li ul.navigation-2 li a:link, ul.navigation-1 li ul.navigation-2 li a:visited, ul.navigation-1 li ul.navigation-2 li a {border: 0 none;}

			ul.navigation-1 li ul.navigation-2 li ul.navigation-3 { border: 0 none; left: auto; right: 100%;}
			ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li a:link, ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li a:visited {background: #333; border: 0 none;}
			ul.navigation-1 li:last-child {border-radius: 0;}

			ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li:last-child, ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li:last-child a {border-radius: 0;}

			[href*='authentication/logout'] {font-size: 0 !important; height: 45px !important;}
			[href*='authentication/logout']:before {
				content: "\f011";
				font-family: FontAwesome;
				font-size: 15px;
			}

			#links {float: right; }
			#session_information
			{
				background:#ffffff; color: #000;
				border:1px solid #ccc;
				display:none; 
				position:absolute; top:30px; right: 0;
				padding:5px;
				
			}

			#session_information table {border-collapse: collapse;}

			#session_information th {text-align: left; white-space: nowrap;border-bottom: 1px solid #ccc;}
			#session_information td {border-bottom: 1px solid #ccc; padding: 5px;}

			#logout
			{
				z-index:4;
				position: absolute;
				top: 14px;
				right: 15px;
			}

			#logout a, #logout .context_menu span {background: none; border: 0 none; padding: 0; line-height: 13px; color: #fff; font-weight: bold; border-bottom: 1px dotted #fff; padding-bottom: 2px; margin: 0 5px;}
			#logout a {border-bottom: 0 none;}
			#logout a:hover {text-decoration: none;}
			#logout .context_menu_active {-webkit-box-shadow:0px 0px 0px #fff; -moz-box-shadow:0px 0px 0px #fff; box-shadow:0px 0px 0px #fff;}
			#logout .context_menu_active .context_menu_on {border-bottom: 0 none;}
			#logout div.context_menu div {-webkit-box-shadow:0px 0px 0px #fff; -moz-box-shadow:0px 0px 0px #fff; box-shadow:0px 0px 0px #fff; -webkit-border-radius:2px 2px 0 0; 	-moz-border-radius:2px 2px 0 0; border-radius:2px 2px 0 0; left: 3px; top: 100%; border: 1px solid #ccc;}
			#logout div.context_menu div ul {margin: 0;color: #000;}
			#logout div.context_menu div ul li a{line-height: 25px; border-bottom: 0 none; font-weight: normal; color: #000;}

			#logout #links {float: right; }
			#logout i { font-size: 15px; }

			#logout table a {color: #00a; padding: 5px 0; display: block;}
.header_top{
    background: hsl(-130, 60%, 50%);
    background: hsl(298, 30%, 34%);
	height: 44px;
}
.header{
    height: 44px;
    float: left;
    background: hsl(-130, 60%, 50%);
    background: hsl(298, 30%, 34%);
    padding-right: 30px;
	width="50%"
}

h1 {
    position: absolute;
    line-height: 45px;
    padding: 0;
    font-size: 14px;
    text-transform: uppercase;
    font-weight: bold;
    left: 10px;
    top: 0;
    color: white;
}
.list-numbered {
  list-style: none;
  margin-left: 1em;
  counter-reset: line;
}

.list-numbered > li {
  position: relative;
  margin-bottom: 1.5em;
}

.list-numbered > li:before {
	position: absolute;
	left: -2.25em;
	display: inline-block;
  width: 22px;
	height: 22px;
	margin-right: 0.5em;
  background-color: #2bbbad;
	border-radius: 50%;
	color: #fff;
	text-align:center;
  line-height: 1.25em;
	counter-increment: line;
	content: counter(line);
	top: -2px;
	line-height: 2em;
}
		</style>
		<style>
			* {box-sizing: border-box; -moz-box-sizing: border-box; padding: 0; margin: 0;}
			body {
				font-family: arial; 
				font-size: 11px;
				color: #000;
			}
			a {color: #333; text-decoration: none;}
			
		</style>
</head>

<body class="grey lighten-4">
<?php $this->load->view('topmenu_dashboard'); ?>
    <!-- Start your project here-->
     <section>
    	<div class="container-fluid first-form" style="padding-top: 5%;max-width: 650px;">
    	<div class="align-items-center" style="height: 100%;">
                <div class="row">
                    <div class="col">
                        	<!--Card-->
							<div class="card">
							    <!--Card content-->
							    <div class="card-body">
							        <!--Title-->
							        <h4 class="card-title">System Status</h4>
									
									<ol class="list-numbered">
									<?php
									$lines = file('system_update.txt');

									// Loop through our array, show HTML source as HTML source; and line numbers too.
									foreach ($lines as $line_num => $line) {
										echo "<li>" . htmlspecialchars($line) . "</li>";
									}

									?>									
							       </ol>
							       
							        
									
							    </div>
							    <div class="card-body">
							        
									<a href="<?php print site_url("page/analytics");?>" class="btn btn-default btn-lg btn-block oa_old">View Analytics</a>
									
							    </div>

							</div>
							<!--/.Card-->
                        
                    </div>
                </div>
        </div>
		</div>
	</section>


	
    
</body>

</html>
