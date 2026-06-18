<link href="<?php echo EXTERNAL; ?>js/bootstrap01.css" rel="stylesheet" id="bootstrap-css">
<link href="<?php echo EXTERNAL; ?>js/mbr-additional.css" rel="stylesheet" id="additioal-css">

<?php
$email=get_option("email");
if(empty($email)){
	$email='dummy@sivren.com';
}
$back_url = site_url().'/application/showalltickets';

$subject = ($_GET['subj'] == 'tech') ? 'Technical' : (($_GET['subj'] == 'bill') ? 'Billing' : 'Suggestion')  ;

$errorMsg = '';
if($errors) {
    foreach($errors as $v) {
        $errorMsg .= $v.'<br>';
    }
}
$message = !empty($_POST['comment']) ? $_POST['comment'] : '';

$content = <<<EOF
   <style>
       .display-2,h2{ font-size:4.3rem }
      .content h3{ background:none; }
      .errMsg {
            padding-top: 3px;
            color: blue;
        }
   </style>
  
   <section class="mbr-section form1 cid-qv7s7YQkMT" id="form1-73" data-rv-view="11165" style="padding-top:15px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="title col-12 col-lg-8">
                <h2 class="mbr-section-title align-center pb-3 mbr-fonts-style display-2" style="font-size:4.3rem; border:none;text-align:center;">CREATE SUPPORT TICKET</h2>
                <h3 class="mbr-section-subtitle align-center mbr-light pb-3 mbr-fonts-style display-5" style="font-size: 2.2rem;text-align:center;color:#767676;font-weight:300;">Fields with * sign are mandatory.</h3>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="media-container-column col-lg-8" data-form-type="formoid">
                    <div data-form-alert="" hidden="">Check your email for instructions!</div>
            
                    <form class="mbr-form no_resubmit ticket_entry_form" method="post" id="ticket_add_form" enctype="multipart/form-data">
                        <input type="hidden" name="_form_name" value="default" />
                        <input type="hidden" name="module-view" value="ticket" />
                        <input type="hidden" name="_class_name" value="ticket" />
                        <input type="hidden" name="subject" value="$subject" />
                        <div>
                            <span class="errMsg">$errorMsg</span><br>
                        </div>
                        <div class="row row-sm-offset" style="display:none;">
                            <div class="col-md-8 multi-horizontal">
                                <div class="form-group">
                                    <label class="form-control-label mbr-fonts-style display-7" for="email-form1-73" style="font-size: 1.4rem;">*Email</label>
                                    <input  type="email" id="email" name="email" value="$email" class="form-control validate[required]" style="width:50%">
                                </div>
                            </div>
                        </div>
						
                        <div class="row row-sm-offset">
                            <div class="col-md-8 multi-horizontal">
                                <div class="form-group">
                                    <label class="form-control-label mbr-fonts-style display-7" for="name-form1-73" style="font-size: 1.4rem; cursor:auto;">*Message</label>
                                    <textarea class="form-control validate[required]" id="comment" name="comment" style="height: 9.5em;font-size:1.4em" maxlength="800">$message</textarea>
                                    <span class="reply">Max 800 characters</span>
                                </div>
                            </div><br><br>
                            <div class="col-md-8 multi-horizontal" data-for="email">
                                <div class="form-group">
                                <label class="form-control-label mbr-fonts-style display-7" for="email-form1-73" style="font-size: 1.4rem; cursor:auto;">Upload file (if necessary) <span class="reply">Only JPEG or PNG file</span></label>
                                    <div class="imageupload panel panel-default">
                                        <div class="file-tab panel-body">
                                            <label class="btn btn-default btn-file" style="padding:0px; margin:0;">
                                                <input type="file" class="form-control" name="filename" style="padding: 1.8rem;font-size: 1.4rem;">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="input-group-btn">
                            <button style="font-size: 1.6rem;" id="submit" type="submit" class="btn btn-primary btn-form display-4">Submit</button>
                            <button style="font-size: 1.6rem; background-color: #3d9970;" type="button" class="btn btn-form display-4" onclick=window.location.href="$back_url">Cancel</button></span>
                        </span>
                    </form>
            </div>
        </div>
    </div>
</section>
EOF;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);

?>
<script src="<?php echo EXTERNAL; ?>js/jquery-1.12.4.min.js"></script>
<script src="<?php echo EXTERNAL; ?>js/bootstrap-imageupload.js"></script>	

<script>
    var $imageupload = $('.imageupload');
    $imageupload.imageupload();

    $('#imageupload-disable').on('click', function() {
        $imageupload.imageupload('disable');
        $(this).blur();
    })

    $('#imageupload-enable').on('click', function() {
        $imageupload.imageupload('enable');
        $(this).blur();
    })

    $('#imageupload-reset').on('click', function() {
        $imageupload.imageupload('reset');
        $(this).blur();
    });

    $(document).ready(function() {
        $("#submit").click(function() {
            if($('.alert-danger').length) {
                return false;
            }
            else {
                $("#ticket_add_form").submit();
            }
        });

    });

</script>