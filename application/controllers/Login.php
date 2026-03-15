<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->database();
	}


	public function index()
	{
		// loginredirect();
		// checklogin();
		$this->session->unset_userdata("username");
		$data['title'] = "Login";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/login');
		// $this->load->view('login');
	}


	// login page



	public function forgotpassword()
	{
		$this->session->unset_userdata("username");
		$data['title'] = "Forgot Password";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/forgotpassword');
	}

	public function enterotp()
	{
		if ($this->session->userdata('username') === NULL) {
			redirect('login/');
		}
		$data['title'] = "Enter OTP";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/enterotp');
	}

	public function resetpassword()
	{
		if ($this->session->username === NULL) {
			redirect('login/');
		}
		$data['title'] = "Reset Password";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/resetpassword');
	}

	public function logout()
	{
		if ($this->session->user !== NULL) {
			$data = array("user", "name", "role", "project");
			$this->session->unset_userdata($data);
		}
		redirect('login/');
	}


	public function validatelogin()
	{
		$data = $this->input->post();
		unset($data['login']);
		$result = $this->Account_model->login($data);
		if ($result['verify'] === true) {
			$this->startsession($result);
			loginredirect('./home');
		} else {
			$this->session->set_flashdata('logerr', $result['verify']);
			redirect('login/');
		}
	}

	public function startsession($result)
	{
		$data['id'] = $result['id'];
		$data['user'] = md5($result['id']);
		$data['name'] = $result['name'];
		$data['role'] = $result['role'];
		$data['project'] = PROJECT_NAME;
		$this->session->set_userdata($data);
	}

	public function validateUser()
	{
		if ($this->input->post('forgotpassword') !== NULL) {
			$username = $this->input->post('username');
			$result = $this->Account_model->createotp($username);
			// if($result['status']===true){
			// $otp=$result['otp'];
			// $verification_msg="$otp is your One Time Password to Reset password . This OTP is valid for 15 minutes.";
			// echo $verification_msg;
			// $smsdata=array("mobile"=>$result['mobile'],"message"=>$verification_msg);

			//send_sms($smsdata);

			// $this->session->set_userdata("username",$username);
			// redirect('enterotp/'.$otp);
			// }
			// else{
			$this->session->set_flashdata("logerr", "Username not valid!");
			redirect('forgotpassword/');
			// }
		} else {
			redirect('login/');
		}
	}

	public function validateOTP()
	{
		if ($this->session->username === NULL) {
			redirect('login/');
		}
		if ($this->input->post('submitotp') !== NULL) {
			$data['otp'] = $this->input->post('otp');
			$data['username'] = $this->session->username;
			$result = $this->Account_model->verifyotp($data);
			if ($result['verify'] === true) {
				redirect('resetpassword/');
			} else {
				$this->session->set_flashdata("logerr", $result['verify']);
				redirect('enterotp/');
			}
		}
		redirect('login/');
	}

	public function skipreset()
	{
		if ($this->session->username !== NULL) {
			$username = $this->session->username;
			$this->session->unset_userdata("username");
			$result = $this->Account_model->getuser(array("username" => $username));
			$this->startsession($result);
			redirect('/');
		}
		redirect("login/");
	}

	public function changepassword()
	{
		if ($this->session->username !== NULL) {
			$password = $this->input->post('password');
			$username = $this->session->userdata("username");
			$where['username'] = $username;
			$result = $this->Account_model->changepassword($password, $where);
		}
		redirect('login/');
	}

	public function createadmin()
	{
		$data['title'] = "Create Admin";
		$data['body_class'] = "login-page";
		$this->load->view('includes/top-section', $data);
		$this->load->view('pages/createadmin');
	}

	public function vendorregister()
	{
		if ($this->input->post('createvendor') !== NULL) {
			$data = $this->input->post();
			unset($data['createvendor']);
			$this->Account_model->createvendor($data);
		}
		redirect('login/');
	}



	public function validatevendorlogin()
	{
		$data = $this->input->post();
		unset($data['login']);
		$result = $this->Account_model->vendorlogin($data);
		if ($result['verify'] === true) {
			$this->startsession($result);
			loginredirect('./home');
		} else {
			$this->session->set_flashdata('logerr', $result['verify']);
			redirect('login/');
		}
	}

public function insertadmin()
	{
		if ($this->input->post('createadmin') !== NULL) {
			$data = $this->input->post();
			unset($data['createadmin']);
			$this->Account_model->createadmin($data);
		}
		redirect('login/');
	}


	// login check
	public function login_check()
	{

		$email = $this->input->post('email');
		$password = md5($this->input->post('password'));

		$this->db->where('email', $email);
		$this->db->where('password', $password);

		$user = $this->db->get('sm_users')->row();

		if ($user) {

			$this->session->set_userdata([
				'user_id' => $user->id,
				'name' => $user->name,
				'role' => $user->role,
				'logged_in' => TRUE
			]);

			// ROLE BASED REDIRECT

			if ($user->role == 1) {
				redirect('admin/dashboard');
			} elseif ($user->role == 2) {
				redirect('vendor/dashboard');
			} elseif ($user->role == 3) {
				redirect('user/dashboard');
			}
		} else {

			$this->session->set_flashdata('error', 'Invalid Login');
			redirect('login');
		}
	}
}
