<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin accounts.
 */
class Admin_model extends CI_Model {

	const HASH_OPTIONS = array('cost' => 12);

	public function find($id)
	{
		return $this->db->where('id', (int) $id)->get('admin_users')->row();
	}

	public function find_by_username($username)
	{
		return $this->db->where('username', $username)->get('admin_users')->row();
	}

	/** Return the admin when the password is right, otherwise NULL. */
	public function authenticate($username, $password)
	{
		$admin = $this->find_by_username($username);

		// Hash something either way, so response time does not reveal
		// whether the username exists.
		if ( ! $admin)
		{
			password_hash($password, PASSWORD_BCRYPT, self::HASH_OPTIONS);
			return NULL;
		}

		return (password_verify($password, $admin->password_hash) && $admin->is_active) ? $admin : NULL;
	}

	public function record_login($id, $ip)
	{
		$this->db->where('id', (int) $id)->update('admin_users', array(
			'last_login_at' => date('Y-m-d H:i:s'),
			'last_login_ip' => $ip,
		));
	}

	/** Set a password and invalidate every session opened with the old one. */
	public function set_password($id, $password, $must_change = FALSE)
	{
		return $this->db
			->set('password_hash', password_hash($password, PASSWORD_BCRYPT, self::HASH_OPTIONS))
			->set('must_change_password', $must_change ? 1 : 0)
			->set('session_version', 'session_version + 1', FALSE)
			->where('id', (int) $id)
			->update('admin_users');
	}

	public function create($username, $password, $role)
	{
		return $this->db->insert('admin_users', array(
			'username'      => $username,
			'password_hash' => password_hash($password, PASSWORD_BCRYPT, self::HASH_OPTIONS),
			'role'          => $role,
			'created_at'    => date('Y-m-d H:i:s'),
		));
	}
}
