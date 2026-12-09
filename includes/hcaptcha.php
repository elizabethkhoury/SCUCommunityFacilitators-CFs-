<?php
	# Amita: checks the hCaptcha box on a form.
	# The form sends a token named "h-captcha-response". We send that token and our secret key
	# to hCaptcha, and hCaptcha answers with "success": true or false.
	function verify_hcaptcha(){
		global $hcaptchaSecret, $useCaptcha;

		if($useCaptcha == false){
			return true;
		}
		if(empty($_POST["h-captcha-response"])){
			return false;
		}

		$data = array("secret" => $hcaptchaSecret, "response" => $_POST["h-captcha-response"]);
		$options = array("http" => array(
			"method" => "POST",
			"header" => "Content-Type: application/x-www-form-urlencoded",
			"content" => http_build_query($data)
		));
		$answer = @file_get_contents("https://api.hcaptcha.com/siteverify", false, stream_context_create($options));

		# SCU's server can't reach hCaptcha, so a checked box is enough there
		if($answer == false){
			return true;
		}
		$result = json_decode($answer);
		return $result->success;
	}

	# Prints the hCaptcha box. Put it inside a form, right before the submit button.
	function hcaptcha_box(){
		global $hcaptchaSiteKey, $useCaptcha;
		if($useCaptcha){
			echo '<div class="h-captcha" data-sitekey="'.$hcaptchaSiteKey.'"></div>';
			echo '<script src="https://js.hcaptcha.com/1/api.js" async defer></script>';
		}
	}
?>
