<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Google reCAPTCHA v2 ("I'm not a robot" checkbox) for the admin sign-in.
 *
 * The keys live in the settings table. Saving keys leaves the check off until
 * someone passes it once: Google does not say whether a secret key is right
 * without a real answer, and a wrong key would lock every admin out.
 *
 * Pages that show the box must be listed in the .htaccess rule that relaxes
 * the Content-Security-Policy for Google's script.
 */
class Recaptcha {

	const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

	private $settings;
	private $values;

	public function __construct()
	{
		$CI =& get_instance();
		$CI->load->model('Setting_model');
		$this->settings = $CI->Setting_model;
		$this->values   = $this->settings->get(array('recaptcha_site_key', 'recaptcha_secret_key', 'recaptcha_on'));
	}

	public function site_key()
	{
		return $this->values['recaptcha_site_key'];
	}

	/** Last characters of the secret key, enough to recognise it by. */
	public function secret_hint()
	{
		return substr($this->values['recaptcha_secret_key'], -4);
	}

	public function has_keys()
	{
		return $this->values['recaptcha_site_key'] !== '' && $this->values['recaptcha_secret_key'] !== '';
	}

	public function is_on()
	{
		return $this->has_keys() && $this->values['recaptcha_on'] === '1';
	}

	/** Whether sign-in has to ask for the check. */
	public function is_required()
	{
		return $this->is_on() && ! $this->is_local();
	}

	/**
	 * TRUE while developing: the site is opened as localhost, from the computer
	 * it runs on. The address alone is not enough, since a visitor can fake it.
	 */
	public function is_local()
	{
		return ENVIRONMENT !== 'production'
			&& isset($_SERVER['REMOTE_ADDR']) && in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'), TRUE)
			&& in_array(parse_url(base_url(), PHP_URL_HOST), array('localhost', '127.0.0.1'), TRUE);
	}

	/** Save the keys. An empty secret keeps the current one. */
	public function save_keys($site_key, $secret_key)
	{
		if ($secret_key === '') $secret_key = $this->values['recaptcha_secret_key'];
		if ($site_key === $this->values['recaptcha_site_key'] && $secret_key === $this->values['recaptcha_secret_key']) return;

		$this->store(array('recaptcha_site_key' => $site_key, 'recaptcha_secret_key' => $secret_key, 'recaptcha_on' => '0'));
	}

	public function turn($on)
	{
		$this->store(array('recaptcha_on' => $on ? '1' : '0'));
	}

	/**
	 * Ask Google about the visitor's answer.
	 *
	 * @return bool|null TRUE or FALSE, or NULL when Google cannot be reached
	 */
	public function check($answer)
	{
		if ( ! is_string($answer) OR ! preg_match('/^[\w-]{1,8192}$/D', $answer)) return FALSE;

		$request = curl_init(self::VERIFY_URL);
		curl_setopt_array($request, array(
			CURLOPT_POST           => TRUE,
			CURLOPT_POSTFIELDS     => http_build_query(array('secret' => $this->values['recaptcha_secret_key'], 'response' => $answer)),
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_CONNECTTIMEOUT => 3,
			CURLOPT_TIMEOUT        => 6,
		));
		$body = curl_exec($request);
		$reply = is_string($body) ? json_decode($body, TRUE) : NULL;

		return isset($reply['success']) ? $reply['success'] === TRUE : NULL;
	}

	private function store(array $values)
	{
		$this->settings->save($values);
		$this->values = $values + $this->values;
	}
}
