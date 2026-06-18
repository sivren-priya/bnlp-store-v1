<?php $this->load->view('doctype'); ?>

<head>
	<title><?php echo $title; ?></title>
	<?php $this->load->view('includes');?>
	<style type="text/css">
		.bubble {
			background-color: #33CCFF;
			background-image: -webkit-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:    -moz-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:     -ms-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:      -o-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:         linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			border-radius: 5px;
			box-shadow: inset 0 1px 1px hsla(0,0%,100%,.5), 3px 3px 0 hsla(0,0%,0%,.1);
			color: #333;
			display: inline-block;
			font: 16px/25px sans-serif;
			padding: 15px 25px;
			position: relative;
			text-shadow: 0 1px 1px hsla(0,0%,100%,.5);
			width:auto;
			height: auto;
			margin-left:50px;
			margin-right:100px;
		}

		.bubble:after, .bubble:before {
			border-bottom: 25px solid transparent;
			border-right: 25px solid #33CCFF;
			bottom: -25px;
			content: "";
			position: absolute;
			top:16px; /* controls vertical position */
			left:-50px; /* value = - border-left-width - border-right-width */
			bottom: auto;
			border-width:10px 50px 10px 0;
			border-color:transparent #33CCFF;	
		}

		.triangle-isosceles {
			background-color: #33CCFF;
			background-image: -webkit-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:    -moz-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:     -ms-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:      -o-linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			background-image:         linear-gradient(top, hsla(0,0%,100%,.5), hsla(0,0%,100%,0));
			border-radius: 5px;
			box-shadow: inset 0 1px 1px hsla(0,0%,100%,.5), 3px 3px 0 hsla(0,0%,0%,.1);
			color: #333;
			display: inline-block;
			font: 16px/25px sans-serif;
			padding: 15px 25px;
			position: relative;
			text-shadow: 0 1px 1px hsla(0,0%,100%,.5);
			width:auto;
			height: auto;
			margin-right:50px;
			margin-left:100px;
		}

		.triangle-isosceles.right {
			margin-right:50px;
			background:#f3961c;
		}

		/* creates triangle */
		.triangle-isosceles:after {
			content:"";
			position:absolute;
			bottom:-15px; /* value = - border-top-width - border-bottom-width */
			left:50px; /* controls horizontal position */
			border-width:15px 15px 0; /* vary these values to change the angle of the vertex */
			border-style:solid;
			border-color:#f3961c transparent;
			/* reduce the damage in FF3.0 */
			display:block; 
			width:0;
		}

		.triangle-isosceles.right:after {
			top:16px; /* controls vertical position */
			right:-50px; /* value = - border-left-width - border-right-width */
			bottom:auto;
			left:auto;
			border-width:10px 0 10px 50px;
			border-color:transparent #f3961c;
		}
	</style>
	<style type="text/css">
		.ui-bar, .ui-body {
			position: relative;
			padding: .4em 15px;
			overflow: hidden;
			display: block;
			clear: both;
		}
		fieldset {
			border-width: 0;
		}
		.ui-body, .ui-body input, .ui-body select, .ui-body textarea, .ui-body button {
			font-family: Helvetica,Arial,sans-serif;
		}
		textarea.ui-input-text {
			height: 50px;
			-webkit-transition: height 200ms linear;
			-moz-transition: height 200ms linear;
			-o-transition: height 200ms linear;
			transition: height 200ms linear;
		}		
		textarea.ui-input-text {
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			-ms-box-sizing: border-box;
			box-sizing: border-box;
		}
		input.ui-input-text, textarea.ui-input-text {
			background-image: none;
			padding: .4em;
			margin: .5em 0;
			min-height: 1.4em;
			line-height: 1.4em;
			font-size: 16px;
			display: block;
			width: 100%;
			outline: 0;
		}
		.ui-btn {
			display: block;
			text-align: center;
			cursor: pointer;
			position: relative;
			margin: .5em 0;
			padding: 0;
		}
		.ui-shadow {
			-moz-box-shadow: 0px 1px 3px rgba(0,0,0,.2);
			-webkit-box-shadow: 0px 1px 3px rgba(0,0,0,.2);
			box-shadow: 0px 1px 3px rgba(0,0,0,.2);
		}
		.ui-corner-all, .ui-btn-corner-all {
			-webkit-background-clip: padding;
			background-clip: padding-box;
		}
		.ui-btn-corner-all {
			-webkit-border-radius: 1em;
			border-radius: 1em;
		}
		.ui-custom {
			float: none;
			text-align: center !important;
			margin: auto;
			padding: 3px 10px;
			font-size: 15px;
		}
		.ui-body label, .conv_label {
			font-size: 15px;
			font-weight: bold;
			color: #444444;
		}
		#borrower_id {
			margin: .5em 0;
		}
		#wrapper {
			min-width: 830px;
		}
		#contact-area, #borrower-area {
			width: 100%;
			max-width: 200px;
			padding-bottom: 20px;
		}
		#conversations {
			padding: 1px;
			overflow: auto;
			min-height: 100px;
		}
	</style>
</head>
<body>

<?php $this->load->view('header' , array() , false , true); ?>

<div id="wrapper">
	
	<?php //The top red menu
		$this->load->view('topmenu');?>
	
	
	<div class="content" id="class_<?php echo $this->class_name; ?>_content">
		<div id="session_message">
		<?php //The session messages - success , info , error
			echo $this->message->get_session_messages();?>
		</div>

		<!-- main content -->
<?php $title = ( $data['title'] ) ? $data['title'] : 'Conversation';?>
		<div class="page_heading">
			<h1 class="pagetitle"><?php echo $title;?></h1>
			<h1><div style="clear:both;"></div></h1>
		</div>
		
		<div id="conversations">
<?php foreach( $data['conversations'] as $conversation ) :
			//dialog
			$id = $conversation['c_id'];
			$class_name = ($conversation['flow']=='OUT') ? 'bubble' : 'triangle-isosceles right';?>
			<div align="center">
				<p <?php echo "class=\"$class_name\" data-id=\"$id\"";?>> 
					<font size="-1" color="#000000" face="Verdana, Arial, Helvetica, sans-serif"> <?php echo $conversation['name'];?> &nbsp;&nbsp;&nbsp; <?php echo $conversation['add_date'];?> <br/></font>
					<font size="-1" color="#FFFFFF" face="Verdana, Arial, Helvetica, sans-serif"> <?php echo $conversation['message'];?> <br/></font>
				</p>
			</div>
			<br/>
<?php endforeach;?>
		</div>
		
<?php //form
		$contact = $data['contact_number'];
		$borrower_id = $data['borrower_id'];
		$borrower_name = $data['borrower_name'];?>
		<form class="ui-body ui-body-a ui-corner-all" id="msg-form" method="POST">
			<fieldset>
				<input type="hidden" name="source" value="conversation">
				<input type="hidden" name="borrower_id" id="b_id" value="<?php echo $borrower_id;?>" />
				<input type="hidden" name="b_contact_num" id="b_contact_num" value="<?php echo $contact;?>" />
				<input type="hidden" name="name" id="b_name" value="<?php echo $borrower_name;?>" />
				<input type="hidden" name="message" id="message" value="" />
				
<?php if( $data['borrowers'] ) :?>
				<div id="borrower-area">
				<label for="borrower_id" class="conv_label">Customer</label>
				<select name="borrower_id" id="borrower_id" class="" style="width:99%;">
					<option value="" data-contact="" >Select</option>
<?php foreach( $data['borrowers'] as $borrower ) :?>
					<option <?php echo "value=\"{$borrower['id']}\" data-contact=\"{$borrower['sms_phone']}\" data-name=\"{$borrower['name']}\"";?>><?php echo "{$borrower['name']} - {$borrower['sms_phone']}";?></option>
<?php endforeach;?>
				</select>
				</div>
<?php endif;?>

				<div id="contact-area">
				<label for="contact_number" class="conv_label">Contact</label>
				<input type="text" name="contact_number" id="contact_number" class=" validate[required]" value="<?php echo $contact;?>" />
				</div>


				<label for="txt-message">Your Message Here:</label>
				<textarea name="txt-message" id="txt-message" style="min-height:100px;" class="ui-input-text ui-body ui-corner-all ui-shadow-inset validate[required]"></textarea>
				<button type="submit" data-theme="a" name="submit" value="submit-value" class="toolbar_button ui-btn ui-custom" id="send-message">Send Message</button>
			</fieldset>
		</form>
		<!-- end main content -->
		
	</div><!--end class content-->
	
	<?php //The footer items
		$this->load->view('footer');?>
</div> <!--end wrapper-->

<?php $this->load->view('custom_html');?>
<?php //Javascript files , good to include at bottom
	$this->load->view('include_js');?>
	
	<script type="text/javascript">	
<?php $has_contact = ($data['contact_number']);?>
	var la_site_url = '<?php echo site_url();?>';
	function conv_escapeHtml( msg ){
		return msg.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
	}
<?php if( $has_contact ) :?>
		$(document).ready(function(){ 
			var conversation = {  
				set_height : function(){
					var window_height = $( window ).height();
					var form_height = $( '#msg-form' ).height();
					var others = 170;
					$('#conversations').height( window_height - form_height - others);
					$('#conversations').animate({ scrollTop: 0 },500);
				},
				create_dialog : function( data ){
					var html = '<div align="center" style="display:none;">';
					var dclass = 'triangle-isosceles right';
					if(data.flow=='OUT') dclass = 'bubble';
					html += '<p class="'+ dclass +'" data-id="'+ data.c_id +'">';
					html += '<font size="-1" color="#000000" face="Verdana, Arial, Helvetica, sans-serif"> '+ data.name +' &nbsp;&nbsp;&nbsp; '+ data.add_date +' <br/></font>';
					html += '<font size="-1" color="#FFFFFF" face="Verdana, Arial, Helvetica, sans-serif"> '+ data.message +' <br/></font>';
					html += '</p></div><br />';
					return html;
				},
				is_getting_latest_msgs : false,
				max_id_updated : 0,
				get_latest_msgs : function( obj ){
					var self = this;
					if( self.is_getting_latest_msgs != true ){
						$.ajax({
							type: "POST", url: la_site_url+"/smschat/ajx_latest_msgs_action", 
							data: obj, cache: false,
							success: function(resp){
								// console.log( resp ); return false;
								data = $.parseJSON( resp );
								if( data.status=='success' ) {
									var mx = 0;
									data.msgs.forEach( function( dt ){
										if( mx < dt.c_id ) mx = dt.c_id;
										if( dt.c_id > self.get_max_id() )
											$( self.create_dialog( dt ) ).prependTo( '#conversations' ).fadeIn( 600 );
									});
								}
								self.is_getting_latest_msgs = false;
							},
							error : function(){ self.is_getting_latest_msgs = false; }
						});
						//read status update
						var new_id = parseInt(obj.max_id);
						if( new_id>self.max_id_updated ){
							self.update_stats({ 'max_id':obj.max_id, 'contact_number':obj.contact_number });
							self.max_id_updated = parseInt(new_id);
						}
					}
				},
				send_msg : function( obj ){
					var self = this;
					$.ajax({
						type: "POST", url: la_site_url+"/smschat/ajx_send_action", 
						data: obj, cache: false,
						dataType: "json",
						success: function(resp){
							data = resp;
							console.log(data);
							if( data.status=='success' ) {
								if( data.c_id > self.get_max_id() ) $( self.create_dialog( data ) ).prependTo( '#conversations' ).fadeIn( 600 );
								$('#conversations').animate({ scrollTop: 0 },500);
							}
							else if( data.status=='failed' ) {
								var pre_elem = '<ul class="message_error">';
								var post_elem = '</ul>';
								
								var errmsg = '';
								if(data.error_message) errmsg = '<li>' + data.error_message + '</li>';
								
								$('#session_message').append( pre_elem + '<li>Message not sent.</li>' + errmsg + post_elem );
							}
							$("#txt-message").val('');
						}
					});
					// console.log( obj );
				},
				update_stats : function( obj ){
					var self = this;
					$.ajax({
						type: "POST", url: la_site_url+"/smschat/ajx_update_stats", 
						data: obj, cache: false,
						success: function(resp){}
					});
				},
				start_polling : function(){
					var self = this;
					self.intId = setInterval( function(){ 
						var max_id = self.get_max_id();
						self.get_latest_msgs({ 
							'max_id': max_id, 
							'b_id'  : $( '#b_id' ).val(),
							'contact_number' : $( '#contact_number' ).val()
						});
					}, 5000);
				},
				get_max_id : function(){
					return $( '#conversations > div:first-child > p' ).attr( 'data-id' );
				}
			};
			$("#send-message").click(function(){
				$('#session_message').empty();
				var valid = $( '#msg-form' ).validationEngine('validate');
				if (valid != true) {
					$( '#msg-form' ).validationEngine({ 'promptPosition':"topLeft" });
					return;
				}
				$("#message").val( conv_escapeHtml($("#txt-message").val()) );
				conversation.send_msg( $( "#msg-form" ).serialize() );
				return false;
			});

			conversation.set_height();
			$( window ).resize(function() {
				conversation.set_height();
			});
			$('#contact_number').attr('readonly', true);
			
			conversation.start_polling();
		});
<?php else:?>
		$(document).ready(function(){ 
			$("select#borrower_id").bind("change", function() {
				var option = $(this).find(':selected');
				$("#b_id").val( option.attr('value') );
				$("#contact_number").val( option.attr('data-contact') );
				$("#b_name").val( option.attr('data-name') );
				$("#b_contact_num").val( option.attr('data-contact') );
			});
		});
		$("#send-message").click(function(){
			$('#session_message').empty();
			var valid = $( '#msg-form' ).validationEngine('validate');
			if (valid != true) {
				$( '#msg-form' ).validationEngine({ 'promptPosition':"topLeft" });
				return;
			}
			$("#message").val( conv_escapeHtml($("#txt-message").val()) );
			return;
		});
<?php endif;?>
	
		$(document).ready(function(){ 
			$( '#msg-form' ).validationEngine({ 'promptPosition' : "topLeft" });
		});
		
		
	</script>

</body>
</html>
