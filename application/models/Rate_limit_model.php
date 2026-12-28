<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Counts hits per key. The window opens at the first hit, not on the clock:
 * otherwise tries made just before and after the turn would count apart.
 */
class Rate_limit_model extends CI_Model {

	/**
	 * Count one hit and return the total for the current window.
	 *
	 * Counting and reading happen in the database, so parallel requests cannot
	 * slip past the limit.
	 */
	public function hit($key, $window)
	{
		$bucket = $this->bucket($key, $window);
		$now    = time();

		// hits comes first: it has to see the old expires_at.
		$this->db->query(
			'INSERT INTO rate_limits (bucket, hits, expires_at) VALUES (?, 1, ?)
			 ON DUPLICATE KEY UPDATE hits = IF(expires_at <= ?, 1, hits + 1), expires_at = IF(expires_at <= ?, VALUES(expires_at), expires_at)',
			array($bucket, $now + $window, $now, $now)
		);

		if (random_int(1, 200) === 1) $this->clean_up();

		return (int) $this->db->select('hits')->where('bucket', $bucket)->get('rate_limits')->row()->hits;
	}

	/**
	 * The part of an IP address to count by. One IPv6 connection owns a whole
	 * /64 block of addresses, so counting each would let it start over at will.
	 */
	public function network($ip)
	{
		$ip = preg_replace('/^::ffff:(?=\d+\.)/i', '', $ip);
		return strpos($ip, ':') === FALSE ? $ip : bin2hex(substr(inet_pton($ip), 0, 8));
	}

	public function clear($key, $window)
	{
		$this->db->where('bucket', $this->bucket($key, $window))->delete('rate_limits');
	}

	private function bucket($key, $window)
	{
		return hash('sha256', $key.'|'.$window);
	}

	/** Drop finished windows and abandoned sessions. */
	private function clean_up()
	{
		$this->db->where('expires_at <', time())->delete('rate_limits');
		$this->db->where('timestamp <', time() - $this->config->item('sess_expiration'))->delete('ci_sessions');
	}
}
