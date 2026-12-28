<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin sign-in, sign-out and password.
 */
class Auth extends Admin_Controller {

	protected $guest_methods = array('login', 'logout');

	public function login()
	{
		if ($this->admin) redirect('admin');

		$this->load->library('recaptcha');
		$username = '';
		$errors   = array();

		if ($this->input->method() === 'post')
		{
			$username = $this->text('username');
			$password = $this->text('password', FALSE);
			$ip       = $this->input->ip_address();
			$window   = $this->config->item('login_window');
			$user_key = 'login|'.$ip.'|'.strtolower($username);

			// Counted before the password is checked, so a burst of parallel
			// guesses cannot get extra tries in.
			if ($this->Rate_limit_model->hit('login|'.$ip, $window) > $this->config->item('login_max_per_ip'))
			{
				$blocked = TRUE;
			}
			// A missed robot check is not a password guess, so it only counts
			// towards the wider limit above. If Google is down (NULL) the
			// sign-in goes ahead, still held to these limits.
			elseif ($this->recaptcha->is_on() && $this->recaptcha->check($this->input->post('g-recaptcha-response')) === FALSE)
			{
				$blocked = FALSE;
				$errors['form'] = 'Please tick “I’m not a robot” and try again.';
			}
			else
			{
				$blocked = $this->Rate_limit_model->hit($user_key, $window) > $this->config->item('login_max_per_user');
			}

			if ($errors)
			{
				$this->output->set_status_header(400);
			}
			elseif ($blocked)
			{
				$this->output->set_status_header(429);
				$errors['form'] = 'Too many sign-in attempts. Please wait 15 minutes and try again.';
			}
			// "website" is hidden from people; only bots fill it in.
			elseif ($this->text('website') === '' && strlen($password) <= 72
				&& ($admin = $this->Admin_model->authenticate($username, $password)))
			{
				$this->Rate_limit_model->clear($user_key, $window);
				$this->start_session($admin);
				$this->session->set_userdata('previous_login', array($admin->last_login_at, $admin->last_login_ip));
				$this->Admin_model->record_login($admin->id, $ip);
				redirect('admin');
			}
			else
			{
				$this->output->set_status_header(401);
				$errors['form'] = 'Wrong username or password.';
			}
		}

		$this->render('login', array(
			'title'     => 'Sign in',
			'username'  => $username,
			'recaptcha' => $this->recaptcha,
			'errors'    => $errors,
		));
	}

	public function logout()
	{
		$this->require_post();
		$this->session->sess_destroy();
		redirect('admin/login');
	}

	public function account()
	{
		$errors = array();

		if ($this->input->method() === 'post')
		{
			$current = $this->text('current_password', FALSE);
			$new     = $this->text('new_password', FALSE);
			$min     = $this->config->item('password_min_length');
			$window  = $this->config->item('login_window');

			if ($this->Rate_limit_model->hit('password|'.$this->admin->id, $window) > $this->config->item('login_max_per_user') * 2)
			{
				$errors['current_password'] = 'Too many attempts. Please wait 15 minutes and try again.';
			}
			elseif ( ! password_verify($current, $this->admin->password_hash))
			{
				$errors['current_password'] = 'That is not your current password.';
			}
			elseif (mb_strlen($new) < $min)
			{
				$errors['new_password'] = "Use at least {$min} characters.";
			}
			elseif (strlen($new) > 72)
			{
				$errors['new_password'] = 'Use 72 characters or fewer.';
			}
			elseif ($new === $current OR stripos($new, $this->admin->username) !== FALSE)
			{
				$errors['new_password'] = 'Choose a password that is new and does not contain your username.';
			}
			elseif ($new !== $this->text('confirm_password', FALSE))
			{
				$errors['confirm_password'] = 'The two new passwords do not match.';
			}
			else
			{
				$this->Admin_model->set_password($this->admin->id, $new);
				$this->start_session($this->Admin_model->find($this->admin->id));
				$this->session->set_flashdata('notice', 'Password changed. Any other signed-in browser has been signed out.');
				redirect('admin');
			}
		}

		$this->render('account', array(
			'title'          => 'Account',
			'errors'         => $errors,
			'min_length'     => $this->config->item('password_min_length'),
			'previous_login' => $this->session->userdata('previous_login'),
		));
	}

	/** A POST field as a string; arrays and missing fields become ''. */
	private function text($field, $trim = TRUE)
	{
		$value = $this->input->post($field);
		if ( ! is_string($value)) return '';
		return $trim ? trim($value) : $value;
	}
}
