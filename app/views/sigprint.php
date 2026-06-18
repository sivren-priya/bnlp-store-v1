<?php

$liburl = EXTERNAL."lib/pdfdemo/example";
ob_start( );
?>
	<script type="text/javascript" src="<?php echo $liburl; ?>/jquery-1.4.4.min.js"></script>
    <script type="text/javascript" src="<?php echo $liburl; ?>/jquery.signature-panel.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo $liburl; ?>/jquery.signature-panel.css" />

	<script type="text/javascript">

        function signatureOK(signatureData, $code) {
            // Send the signature to the server and generate an image file.
            $disbursement_id = $("#disbursement_id").val();
            var $url = "<?php echo site_url('disbursement/process_signature?'); ?>";
            $url += "&disbursement_id="+$disbursement_id;
            $url += "&code="+$code;
            console.log($url);
            $.ajax({
                url:$url,
                type:"POST",
                data:JSON.stringify(signatureData),
                contentType:"application/json; charset=utf-8",
                dataType:"text",
                success: function(data, textStatus, jqXHR){
                    $("iframe")[0].src = $("iframe")[0].src
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Failed! Please try again.");
                }
            });
            $("#my-panel").signaturePanel("clear");
        }

        function signatureCancel() {
            //alert("You clicked Cancel.");
        }

        $(document).ready(function() {
            $(".my-panel").signaturePanel({
                okCallback: signatureOK,
                cancelCallback: signatureCancel
            });

            //$(".borrowersign .signature-panel-ok").attr("data-code", "b1");
            $(".suretysign .signature-panel-ok").attr("data-code", "s1");
            $(".lendersign .signature-panel-ok").attr("data-code", "lendersign");

            $(".my-panel").each(function(){
                $(this).find(".signature-panel-ok").attr("data-code", $(this).attr("data-code"))
            });

            $(".siglabels button").click(function(){
                var code = "."+$(this).attr("data-code");
                $(code).toggleClass("active");
            });

            $(".supersign").click(function(){
                $(this).prevAll().not(".secondrow").toggleClass("active");
            });
        });

    </script>   

    <style>
        .my-panel {width: 33.33%; height: 150px; background: hsl(130, 70%, 90%); float: left; visibility: hidden; opacity: 0.75;}
        .my-panel:hover {opacity: 1;}
        .ss {margin-top: 924px; position: relative;}
        #signsheet {overflow: visible; display: inline-block; vertical-align: top; width: 900px; _border: 2px solid orange; box-sizing: border-box; position: absolute; margin-top: 70px; top: 0; left: 15px; _opacity: 0.5;}
        iframe {display: inline-block; width: 900px; height: 15000px; box-sizing: border-box; border: 1px solid black;}

        /*.secondrow {visibility: hidden;}*/
        .secondrow {visibility: hidden;}
        .siglabels {position: absolute; bottom: 100%; width: 100%; visibility: hidden; background: rgba(255, 255, 255, 0.75);}
        .siglabels span {display: block; width: 33.33%; float: left; font-weight: bold; font-size: 15px; color: #333; padding: 0 5px; box-sizing: border-box;}
        .siglabels span button {float: right;}


        .supersign {background: blue;color: white; font-weight: bold; position: absolute; bottom: 0; left: 100%; padding: 10px; font-size: 20px; border: 0 none; outline: none; border-radius: 3px; width: 200px; cursor: pointer;}

        .active {visibility: visible !important;}

        .clearfix:after { visibility: hidden; display: block; font-size: 0; content: " "; clear: both; height: 0; }
        .clearfix { display: inline-block; }
        /* start commented backslash hack \*/
        * html .clearfix { height: 1%; }
        .clearfix { display: block; }
        /* close commented backslash hack */
    </style>

	
	<input type="hidden" value="<?php echo $disbursement_id; ?>" id="disbursement_id" />

    

	<iframe src="<?php echo site_url("disbursement/print_all/$disbursement_id"); ?>"> </iframe>
    <!-- <iframe src="http://localhost/clients/loan/ins/index.php/disbursement/print_all/<?php echo $disbursement_id; ?>"> </iframe> -->
    <div id="signsheet">
        <?php for($i=1; $i<=11; $i++) { ?>
        <div class="ss clearfix">
            <div class="siglabels">
                <span>
                    Customer 1
                    <button class="addsign" data-code="b1_<?php echo $i*2; ?>">2nd sign</button>
                </span>
                <span>
                    Surety 1
                    <button class="addsign" data-code="s1_<?php echo $i*2; ?>">2nd sign</button>
                </span>
                <span>
                    Lender
                    <button class="addsign" data-code="l_<?php echo $i*2; ?>">2nd sign</button>
                </span>
            </div>

            <div class="my-panel" data-code="b1_<?php echo $i*2-1; ?>" style="background: hsl(130, 70%, 90%);"></div>
            <div class="my-panel" data-code="s1_<?php echo $i*2-1; ?>" style="background: hsl(210, 70%, 90%);"></div>
            <div class="my-panel" data-code="l_<?php echo $i*2-1; ?>" style="background: hsl(290, 70%, 90%);"></div>
            
            <div class="my-panel secondrow b1_<?php echo $i*2; ?>" data-code="b1_<?php echo $i*2; ?>" style="background: hsl(130, 70%, 90%);"></div>
            <div class="my-panel secondrow s1_<?php echo $i*2; ?>" data-code="s1_<?php echo $i*2; ?>" style="background: hsl(210, 70%, 90%);"></div>
            <div class="my-panel secondrow l_<?php echo $i*2; ?>" data-code="l_<?php echo $i*2; ?>" style="background: hsl(290, 70%, 90%);"></div>

            <button class="supersign">Sign this page</button>
        </div>
        <?php } ?>
    </div>
    
<?php

$content = ob_get_clean( );

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
