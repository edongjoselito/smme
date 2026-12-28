<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Terminal commands. Not reachable from a browser.
 *
 *   php index.php tools admin USERNAME
 *   php index.php tools superadmin USERNAME
 *   php index.php tools recaptcha_off
 */
class Tools extends MY_Controller {

	public function __construct()
	{
		is_cli() OR show_404();
		parent::__construct();
		$this->load->model('Admin_model');
	}

	/** Create an admin, or reset an existing one, with a one-time password. */
	public function admin($username = '')
	{
		$this->account($username, 'admin', 'admin');
	}

	/** The same for a Super Admin, who looks over the FAQs and runs Settings. */
	public function superadmin($username = '')
	{
		$this->account($username, 'super_admin', 'superadmin');
	}

	/** Turn the sign-in check off when bad keys keep everyone out. */
	public function recaptcha_off()
	{
		$this->load->library('recaptcha');
		$this->recaptcha->turn(FALSE);
		echo "reCAPTCHA is off.\n";
	}

	private function account($username, $role, $command)
	{
		if ( ! preg_match('/^[a-z0-9._-]{4,60}$/i', $username))
		{
			exit("Usage: php index.php tools {$command} USERNAME  (4-60 letters, numbers, dots, dashes)\n");
		}

		$existing = $this->Admin_model->find_by_username($username);
		if ($existing && $existing->role !== $role)
		{
			exit("{$username} already exists with a different role. Nothing was changed.\n");
		}

		$password = implode('-', str_split(bin2hex(random_bytes(8)), 4));
		$ok = $existing
			? $this->Admin_model->set_password($existing->id, $password, TRUE)
			: $this->Admin_model->create($username, $password, $role);

		if ( ! $ok) exit("Could not save. Check application/config/database.local.php.\n");

		echo ($existing ? 'Reset' : 'Created')." {$command}: {$username}\n"
			."One-time password: {$password}\n"
			."You will be asked to choose your own password at the first sign-in.\n";
	}
}
