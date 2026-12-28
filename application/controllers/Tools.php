<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Terminal commands. Not reachable from a browser.
 *
 *   php index.php tools admin USERNAME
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
		if ( ! preg_match('/^[a-z0-9._-]{4,60}$/i', $username))
		{
			exit("Usage: php index.php tools admin USERNAME  (4-60 letters, numbers, dots, dashes)\n");
		}

		$password = implode('-', str_split(bin2hex(random_bytes(8)), 4));
		$existing = $this->Admin_model->find_by_username($username);
		$ok = $existing
			? $this->Admin_model->set_password($existing->id, $password, TRUE)
			: $this->Admin_model->create($username, $password);

		if ( ! $ok) exit("Could not save. Check application/config/database.local.php.\n");

		echo ($existing ? 'Reset' : 'Created')." admin: {$username}\n"
			."One-time password: {$password}\n"
			."You will be asked to choose your own password at the first sign-in.\n";
	}
}
