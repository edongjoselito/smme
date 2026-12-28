<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin accounts.
 */
class Admin_model extends CI_Model {

	const HASH_OPTIONS = array('cost' => 12);

	/** An admin with their full_name and photo_at (NULL without a photo). */
	public function find($id)
	{
		return $this->db->select('a.*, p.full_name, p.photo_at')->from('admin_users a')
			->join('admin_profiles p', 'p.admin_id = a.id', 'left')
			->where('a.id', (int) $id)->get()->row();
	}

	/** The photo as JPEG data, or NULL. */
	public function photo($id)
	{
		$row = $this->db->select('photo')->where('admin_id', (int) $id)->get('admin_profiles')->row();
		return $row ? $row->photo : NULL;
	}

	/** @param string|null $photo JPEG data, '' to remove the photo, or NULL to leave it */
	public function save_profile($id, $full_name, $photo)
	{
		$exists = $this->db->where('admin_id', (int) $id)->count_all_results('admin_profiles') > 0;

		$this->db->set('full_name', $full_name);
		if ($photo !== NULL)
		{
			$this->db->set('photo', $photo === '' ? 'NULL' : '0x'.bin2hex($photo), FALSE)
				->set('photo_at', $photo === '' ? NULL : date('Y-m-d H:i:s'));
		}

		return $exists
			? $this->db->where('admin_id', (int) $id)->update('admin_profiles')
			: $this->db->set('admin_id', (int) $id)->insert('admin_profiles');
	}

	public function find_by_username($username)
	{
		return $this->db->where('username', $username)->get('admin_users')->row();
	}

	/** Return the admin when the password is right, otherwise NULL. */
	public function authenticate($username, $password)
	{
		// The database reads "ádmin" as "admin", which would give every spelling
		// its own number of tries. Usernames only have these characters.
		$admin = preg_match('/^[a-z0-9._-]+$/iD', $username) ? $this->find_by_username($username) : NULL;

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

	/** Let the admin open nothing until they have chosen another password. */
	public function require_new_password($id)
	{
		$this->db->where('id', (int) $id)->update('admin_users', array('must_change_password' => 1));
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
