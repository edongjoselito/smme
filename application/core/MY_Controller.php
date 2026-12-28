<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base for every controller: connects the database and slows down floods.
 * Security headers for all responses are set in the root .htaccess.
 */
class MY_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set('Asia/Manila');

		$this->config->load('smme');
		$this->load->database();
		$this->load->model('Rate_limit_model');

		if (is_cli()) return;

		$this->output->set_header('Cache-Control: no-cache, must-revalidate');

		// Public pages carry on without the database; see also Faq_model.
		if ( ! $this->db->conn_id) return;

		$ip = $this->input->ip_address();
		if ($this->Rate_limit_model->hit('page|'.$ip, 60) > $this->config->item('requests_per_minute'))
		{
			header('Retry-After: 60');
			show_error('Too many requests from your network. Please wait a minute and try again.', 429, 'Please slow down');
		}
	}
}

/**
 * Base for the admin area. Every method needs a signed-in admin unless it is
 * listed in $guest_methods, so a new method is protected by default.
 */
class Admin_Controller extends MY_Controller {

	/** @var object|null the signed-in admin's row */
	protected $admin;

	protected $guest_methods = array();

	/** Set to TRUE in a controller that only the Super Admin may use. */
	protected $super_only = FALSE;

	public function __construct()
	{
		parent::__construct();

		// A session cookie sent over plain HTTP can be read on the network.
		if (ENVIRONMENT === 'production' && ! is_https())
		{
			redirect(preg_replace('/^http:/i', 'https:', site_url(uri_string())), 'location', 302);
		}

		if ( ! $this->db->conn_id)
		{
			show_error('The admin area cannot reach its database. Please try again in a few minutes.', 503, 'Admin is unavailable');
		}

		$this->output
			->set_header('Cache-Control: no-store')
			->set_header('X-Robots-Tag: noindex, nofollow, noarchive');

		$this->load->library('session');
		$this->load->helper(array('form', 'faq', 'icon'));
		$this->load->model('Admin_model');

		$this->admin = $this->resume_session();
		$method = $this->router->fetch_method();

		if ($this->admin === NULL)
		{
			if ( ! in_array($method, $this->guest_methods, TRUE)) redirect('admin/login');
		}
		elseif ($this->admin->must_change_password && ! in_array($method, array('account', 'logout'), TRUE))
		{
			redirect('admin/account');
		}
		elseif ($this->super_only && $this->admin->role !== 'super_admin')
		{
			show_error('Only the Super Admin can open this page.', 403, 'Not available to your account');
		}
	}

	/** Return the admin this session belongs to, or NULL after ending a bad session. */
	private function resume_session()
	{
		$s = $this->session->userdata('admin');
		if ( ! is_array($s)) return NULL;

		$now    = time();
		$admin  = $this->Admin_model->find($s['id']);
		$reason = NULL;

		if ( ! $admin OR ! $admin->is_active OR (int) $admin->session_version !== $s['version']
			OR ! hash_equals($s['browser'], $this->browser_hash()))
		{
			$reason = 'Please sign in again.';
		}
		elseif ($now - $s['seen'] > $this->config->item('admin_idle_timeout')
			OR $now - $s['started'] > $this->config->item('admin_max_session'))
		{
			$reason = 'Your session ended for security. Please sign in again.';
		}

		if ($reason !== NULL)
		{
			$this->session->unset_userdata('admin');
			$this->session->sess_regenerate(TRUE);
			$this->session->set_flashdata('error', $reason);
			return NULL;
		}

		$s['seen'] = $now;
		$this->session->set_userdata('admin', $s);
		return $admin;
	}

	/** Open a signed-in session under a brand new session ID. */
	protected function start_session($admin)
	{
		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata('admin', array(
			'id'      => (int) $admin->id,
			'version' => (int) $admin->session_version,
			'browser' => $this->browser_hash(),
			'started' => time(),
			'seen'    => time(),
		));
	}

	/** A session cookie copied to a different browser stops working. */
	private function browser_hash()
	{
		return hash('sha256', (string) $this->input->user_agent());
	}

	/** Anything that changes data must arrive as a POST, which CSRF then checks. */
	protected function require_post()
	{
		if ($this->input->method() !== 'post') show_404();
	}

	protected function render($view, $data = array())
	{
		$data += array('admin' => $this->admin, 'errors' => array());
		$data['notice'] = $this->session->flashdata('notice');
		$data['alert']  = $this->session->flashdata('error');

		$this->load->view('admin/header', $data);
		$this->load->view('admin/'.$view, $data);
		$this->load->view('admin/footer', $data);
	}
}
