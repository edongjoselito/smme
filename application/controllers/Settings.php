<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site settings. Super Admin only.
 */
class Settings extends Admin_Controller {

	protected $super_only = TRUE;

	public function __construct()
	{
		parent::__construct();
		$this->load->library(array('form_validation', 'recaptcha'));
	}

	public function index()
	{
		$site_key = $this->recaptcha->site_key();

		if ($this->input->method() === 'post')
		{
			$secret_rules = 'trim|regex_match[/^[A-Za-z0-9_-]{30,100}$/]|differs[site_key]';
			$not_a_key    = 'This does not look like a reCAPTCHA key. Copy it again from Google.';
			$this->form_validation
				->set_rules('site_key', 'site key', 'trim|required|regex_match[/^[A-Za-z0-9_-]{30,100}$/]',
					array('required' => 'Enter the site key.', 'regex_match' => $not_a_key))
				->set_rules('secret_key', 'secret key', $this->recaptcha->has_keys() ? $secret_rules : 'required|'.$secret_rules,
					array('required' => 'Enter the secret key.', 'regex_match' => $not_a_key, 'differs' => 'This is the same as the site key. Google gives you two different keys.'));

			if ($this->form_validation->run())
			{
				$this->recaptcha->save_keys($this->input->post('site_key'), $this->input->post('secret_key'));
				$this->session->set_flashdata('notice', 'Keys saved.');
				redirect('admin/settings');
			}
			$site_key = is_string($this->input->post('site_key')) ? $this->input->post('site_key') : '';
		}

		$this->render('settings', array(
			'title'     => 'Settings',
			'section'   => 'settings',
			'site_key'  => $site_key,
			'recaptcha' => $this->recaptcha,
			'errors'    => $this->form_validation->error_array(),
		));
	}

	/** Turn the check on, but only after it has been passed with the saved keys. */
	public function recaptcha_on()
	{
		$this->require_post();
		$passed = $this->recaptcha->has_keys() ? $this->recaptcha->check($this->input->post('g-recaptcha-response')) : FALSE;

		if ($passed)
		{
			$this->recaptcha->turn(TRUE);
			$this->session->set_flashdata('notice', 'reCAPTCHA is on. Every sign-in now asks for it.');
		}
		else
		{
			$this->session->set_flashdata('error', $passed === NULL
				? 'Google could not be reached, so the keys were not tested. Please try again.'
				: 'Google did not accept that. Tick the box and try again. If it keeps failing, check that the secret key belongs to this site key.');
		}
		redirect('admin/settings');
	}

	public function recaptcha_off()
	{
		$this->require_post();
		$this->recaptcha->turn(FALSE);
		$this->session->set_flashdata('notice', 'reCAPTCHA is off. The sign-in limits still apply.');
		redirect('admin/settings');
	}
}
