<link href="<?php echo EXTERNAL; ?>js/bootstrap01.css" rel="stylesheet" id="bootstrap-css">
<link href="<?php echo EXTERNAL; ?>js/mbr-additional.css" rel="stylesheet" id="additioal-css">

<link href="//netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

<?php
$technical_url = site_url().'/application/addticket?subj=tech';
$billing_url = site_url().'/application/addticket?subj=bill';
$suggestion_url = site_url().'/application/addticket?subj=sugg';

$content = <<<EOF
    <style>
        .display-2,h2{ font-size:4.3rem }
        .content h3{ background:none; }

        .glyphicon {
            font-size: 80px;
        }

        .u-layout {
            display: block;
            margin-left: auto;
            margin-right: auto;
            max-width: 980px;
            width: 90%;
            text-align: center;
        }

        .u-layout--2up .u-layout-item {
            width: 33%;
            float: left;
        }

        .contentLink-item {
            width: 100%;
            margin-top: 0;
            padding: 0;
        }

        .contentLink-block {
            max-width: 100%;
            margin-left: 0;
            text-align:left;;
        }

        .contentLink-title a{
            display: block;
            color:#333;
            text-align:left;
            margin-left: 0;
            margin-right: 0;
            margin-top: 8px;
            margin-top: .5rem;
            margin-bottom: 8px;
            margin-bottom: .5rem;
            font-size: 32px;
            line-height: 1.09375;
            font-weight: 500;
            letter-spacing: .011em;
            text-decoration: none;
            font-family: "SF Pro Display","SF Pro Icons","Helvetica Neue","Helvetica","Arial",sans-serif;
        }

        .contentLink-copy {
            margin-bottom: 0;
            text-align:justify;
            font-size: 16px;
            line-height: 1.5294717647;
            font-weight: 400;
            letter-spacing: -0.021em;
            font-family: "SF Pro Text","SF Pro Icons","Helvetica Neue","Helvetica","Arial",sans-serif;
            background-color: white;
            color: #333;
            font-style: normal;
            margin-right: 40px;            
        }

        .sectionTitle {
            position: relative;
            box-sizing: border-box;
            margin: 0 auto;
            width: 980px;
            width: 817px;
            padding-bottom: 30px;
            word-wrap: break-word;
            text-align: center;
        }

        .sectionTitle-heading {
            margin-bottom: 0;
            font-size: 40px;
            line-height: 1.05;
            font-weight: 500;
            letter-spacing: .008em;
            font-family: "SF Pro Display","SF Pro Icons","Helvetica Neue","Helvetica","Arial",sans-serif;
        }

    </style>

    <section class="mbr-section form1 cid-qv7s7YQkMT" id="form1-73" data-rv-view="11165" style="padding-top:25px;">
        <div class="container">
        
            <div class="sectionTitle ">
                <span class="sectionTitle-heading">We’re here to help.</span>
            </div>
            <div class="u-layout u-layout--2up">
                <div class="u-layout-item">
                    <div class="contentLink-item">
                        <div class="contentLink-block">
                            <span class="glyphicon glyphicon-wrench" style="cursor:pointer;" onclick=window.location.href="$technical_url"></span>
                            <span class="contentLink-title"><a href="$technical_url">Technical</a></span>
                            <p class="contentLink-copy">Write your technical queries related to our rendered products.</p>
                        </div>
                    </div>
                </div>
                <div class="u-layout-item">
                    <div class="contentLink-item">
                        <div class="contentLink-block">
                            <span class="glyphicon glyphicon-pushpin" style="cursor:pointer;" onclick=window.location.href="$billing_url"></span>
                            <span class="contentLink-title"><a href="$billing_url">Billing</a></span>
                            <p class="contentLink-copy">We are glad to receive any doubts regarding our products billing</p>		
                        </div>
                    </div>
                </div>
                <div class="u-layout-item">
                    <div class="contentLink-item">
                        <div class="contentLink-block">
                            <span class="glyphicon glyphicon-comment" style="cursor:pointer;" onclick=window.location.href="$suggestion_url"></span>
                            <span class="contentLink-title"><a href="$suggestion_url">Suggestion</a></span>
                            <p class="contentLink-copy">Give us your valuable suggestions which help us to improve our service.</p>	
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
EOF;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);

?>
