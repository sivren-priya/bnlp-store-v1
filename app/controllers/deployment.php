<?php
class deployment extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	public function deploy()
	{
		if (P('submit') == 'Submit') {
			//print_r($_POST);
			$branch = 'master';
			$email = 'nathan@sivren.com';
			$clone = 'git clone git@bitbucket.org:rengu/sg-loanapp.git';

			$payload = array('new_ref' => P('new_ref'), 'branch' => $branch, 'email' =>$email, 'clone_url' => $clone);

			$payload = json_encode($payload);

			$exec_str = "curl -k -X POST -d 'payload=". $payload ."' https://sivren.deployhq.com/deploy/loan-app/to/". P('dest1') ."/" . P('dest2');

			$response = shell_exec($exec_str);
			echo $response;
		}else{
			$this->load->view("deployment/deployment");
		}
	}

	public function get_commitId()
	{
		//$exec_str = 'git log -10 --pretty=format:"%h %s"';
		$exec_str = 'curl -u sivren_dev:jFWHRT%Ch4 https://api.bitbucket.org/2.0/repositories/rengu/sg-loanapp/commits/';
		$response = shell_exec($exec_str);
		echo $response;
	}
}