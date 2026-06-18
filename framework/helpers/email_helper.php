<?php
/**
	@class Email
	
	@brief
	Helper class to send out emails and log them
*/

class Email
{
	/**
		@brief
		Send out emails and log them to database
	*/
	public static function send($options)
	{
		$success_emails = self::_send($options);
		return $success_emails;
		//Now log the emails sent out
	}
	
	/**
		@brief
		Log emails to database for sending later
	*/
	public static function schedule($options)
	{
		
	}
	
	/**
		@brief
		Function send mail
		
		@details
		Structure of options array
		
		$options = array(
			'subject' => $subject ,
			'message' => $message ,
			
			'recipient' => $recipient ,
			
			'smtp_name' => $r['smtp_name'] , 
			
			'replyto_name' => $r['replyto_name'] , 
			'replyto_address' => $r['replyto_address'] ,
			
			'smtp_details' => array(
				'require_auth' => $r['require_auth'] , 
				'encryption' => $r['encryption'] ,
				'host' => $r['host'] ,
				'port' => $r['port'] ,
				'username' => $r['username'] ,
				'password' => $r['password'] ,
			) ,
			
			'attachments' => $attachments
		);
		
		This function returns an array of emails which are successfully delivered
	*/
	public static function _send($options)
	{
		$smtp_name = $options['smtp_name'];
		
		$subject = $options['subject'];
		$message = $options['message'];
		$recipient = $options['recipient'];

		$replyto_name = $options['replyto_name'];
		$replyto_address = $options['replyto_address'];
		
		if(!is_array($recipient)) 
		{
			$recipient = array($recipient);
		}
		
		$date = date('Y-m-d');
		
		//$db = load_class('database');
		
		//Log the email_message
		//$email_message_id = $db->get_last_insert_id();
		
		/*
			PHP mail method to send the mail
		*/
		if($smtp_name == 'mail')
		{
			//Use PHP mail function
			//$lender_name = get_option("lender_name");
			//$headers = "From: $lender_name\r\n"; 
			//$headers .= "From: $replyto_name\r\nReply-to: $replyto_address";
			return mail($recipient , $subject , $message, $headers);
		}
		
		/*
			Specific SMTP Server or direct (html based)
			Use PHPMailer library to send html mails directly or via smtp server
		*/
		else 
		{
			//Load phpmailer library and class
			include(BASEPATH."/lib/PHPMailer/class.phpmailer.php");
			$mail = new PHPMailer();
			
			//setup smtp information
			
			if($smtp_name == 'direct')
			{
				///OK dont need to setup custom smtp server information
			}
			
			//External smtp server to send the mail , using PHPMailer
			else
			{
				$s = $options['smtp_details'];
				
				$mail->IsSMTP();
				$mail->SMTPAuth = ( intval($s['require_auth']) == 1) ? true : false;
				$mail->SMTPSecure = $s['encryption'];
				$mail->Host = $s['host'];
				$mail->Port = $s['port'];
				
				$mail->Username = $s['username'];
				$mail->Password = $s['password'];
			}
			
			//now try to send email
			try 
			{
				$email_to = $recipient;
				$email_to = array_map('trim' , $email_to);
				
				$return['success'] = $return['fail'] = 0;
				$success_recipients = array();
				
				//Send each mail one at a time to avoid appearance of cc in each mail !!
		
				$body = $message;
				//$body = eregi_replace("[\]",'',$body);
			
				$mail->From = $options['email_from'];
				$mail->FromName = $options['from_name'];
			
				//Subject
				$mail->Subject = $subject;
			
				//$mail->AltBody = "This is the body when user views in plain text format"; //Text Body
				$mail->AltBody = $body; //Text Body
				$mail->WordWrap = 50; // set word wrap
				
				$mail->MsgHTML($body);
				
				//add replyto address if it is present there
				if( strlen($options['replyto_address']) > 0)
				{
					$mail->AddReplyTo($options['replyto_address'] , $options['replyto_name']);
				}
			
				$mail->IsHTML(true); // send as HTML
				
				//add the Attachments one by one , it contains sub arrays of which have path and name
				foreach($options['attachments'] as $a)
				{
					$mail->AddAttachment( $a['path'] , $a['name'] );
				}
				
				//Embed images one by one
				foreach($options['embedded_image'] as $a)
				{
					$mail->AddEmbeddedImage( $a['path'] , $a['cid'] , $a['name'] );
				}
				
				//handle each recipient one by one
				foreach($email_to as $email)
				{
					//Log the email_address
					
					$mail->AddAddress($email , "");
					//die(var_dump($mail));
					if($mail->Send())
					{
						$success_recipients[] = $email;
					}
	
					#Clear out address and attachements so that the next recipient in the loop does not get that.
					$mail->ClearAddresses();
				}
				
				//return the list of emails who were successful
				return $success_recipients;
			} 
			
			//Some problem with sending email
			catch (phpmailerException $e) 
			{
				echo $e->errorMessage(); //Pretty error messages from PHPMailer
			} 
			catch (Exception $e) 
			{
				echo $e->getMessage(); //Boring error messages from anything else!
			}
		}
		
		return false;
	}
}
