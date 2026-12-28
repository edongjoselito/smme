<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * FAQ groups and their questions.
 *
 * A group whose `page` is set (smea, sbm, siif, sgc) also feeds the FAQ
 * section on that program page. for_page() and menu() return nothing when the
 * database is down, so the public pages still load.
 */
class Faq_model extends CI_Model {

	/* ------------------------------- public site ------------------------------ */

	/** Published questions of the group shown on a program page. */
	public function for_page($page)
	{
		if ( ! $this->db->conn_id) return array();

		return $this->db->select('f.*')->from('faqs f')
			->join('faq_groups g', 'g.id = f.group_id')
			->where('g.page', $page)->where('f.is_published', 1)
			->order_by('f.sort_order, f.id')->get()->result();
	}

	/**
	 * Groups in display order, each with its number of `questions`.
	 *
	 * With $published_only, hidden questions do not count and a group without
	 * a visible question is left out.
	 */
	public function menu($published_only)
	{
		if ( ! $this->db->conn_id) return array();

		return $this->db->select('g.*, COUNT(f.id) AS questions')->from('faq_groups g')
			->join('faqs f', 'f.group_id = g.id'.($published_only ? ' AND f.is_published = 1' : ''), $published_only ? 'inner' : 'left')
			->group_by('g.id')->order_by('g.sort_order, g.id')->get()->result();
	}

	/** One group's questions, in display order. */
	public function questions($group_id, $published_only)
	{
		if ($published_only) $this->db->where('is_published', 1);
		return $this->db->where('group_id', (int) $group_id)->order_by('sort_order, id')->get('faqs')->result();
	}

	/* -------------------------------- questions ------------------------------- */

	/** Groups that have a question or answer containing $text, with those `faqs`. */
	public function search($text)
	{
		$found = array();
		$faqs  = $this->db->like('question', $text)->or_like('answer', $text)->order_by('sort_order, id')->get('faqs')->result();
		foreach ($faqs as $faq) $found[$faq->group_id][] = $faq;

		$groups = array();
		foreach ($this->groups() as $group)
		{
			if ( ! isset($found[$group->id])) continue;
			$group->faqs = $found[$group->id];
			$groups[] = $group;
		}
		return $groups;
	}

	public function find($id)
	{
		return $this->db->where('id', (int) $id)->get('faqs')->row();
	}

	/** Create (no $id) or update a question. Returns its ID. */
	public function save(array $data, $id = NULL)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');
		$current = $id ? $this->find($id) : NULL;

		// New questions, and questions moved to another group, go last.
		if ( ! $current OR (int) $current->group_id !== (int) $data['group_id'])
		{
			$data['sort_order'] = $this->next_position('faqs', array('group_id' => $data['group_id']));
		}

		if ($current)
		{
			$this->db->where('id', (int) $id)->update('faqs', $data);
			return (int) $id;
		}

		$data['created_at'] = $data['updated_at'];
		$this->db->insert('faqs', $data);
		return (int) $this->db->insert_id();
	}

	public function set_published($id, $published)
	{
		$this->db->where('id', (int) $id)->update('faqs', array(
			'is_published' => $published ? 1 : 0,
			'updated_at'   => date('Y-m-d H:i:s'),
		));
	}

	public function delete($id)
	{
		$this->db->where('id', (int) $id)->delete('faqs');
	}

	/** @param string $to 'up', 'down', or the question's new number in its group */
	public function move($faq, $to)
	{
		$this->reorder('faqs', array('group_id' => $faq->group_id), $faq->id, $to);
	}

	/* --------------------------------- groups --------------------------------- */

	public function groups()
	{
		return $this->db->order_by('sort_order, id')->get('faq_groups')->result();
	}

	public function find_group($id)
	{
		return $this->db->where('id', (int) $id)->get('faq_groups')->row();
	}

	public function save_group(array $data, $id = NULL)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');

		if ($id)
		{
			$this->db->where('id', (int) $id)->update('faq_groups', $data);
			return (int) $id;
		}

		$data['slug']       = $this->unique_slug($data['name']);
		$data['sort_order'] = $this->next_position('faq_groups', array());
		$data['created_at'] = $data['updated_at'];
		$this->db->insert('faq_groups', $data);
		return (int) $this->db->insert_id();
	}

	public function count_in_group($id)
	{
		return $this->db->where('group_id', (int) $id)->count_all_results('faqs');
	}

	public function delete_group($id)
	{
		$this->db->where('id', (int) $id)->delete('faq_groups');
	}

	/** @param string $to 'up', 'down', or the group's new number */
	public function move_group($id, $to)
	{
		$this->reorder('faq_groups', array(), $id, $to);
	}

	/* --------------------------------- helpers -------------------------------- */

	private function next_position($table, array $where)
	{
		return (int) $this->db->select_max('sort_order')->where($where)->get($table)->row()->sort_order + 1;
	}

	/** Move a row to another place in its list and renumber the list from 1. */
	private function reorder($table, array $where, $id, $to)
	{
		$this->db->trans_start();

		$places = array_column(
			$this->db->select('id, sort_order')->where($where)->order_by('sort_order, id')->get($table)->result_array(), 'sort_order', 'id'
		);
		$ids  = array_keys($places);
		$from = array_search((int) $id, $ids, TRUE);

		if ($from !== FALSE)
		{
			$index = $to === 'up' ? $from - 1 : ($to === 'down' ? $from + 1 : (int) $to - 1);
			array_splice($ids, $from, 1);
			array_splice($ids, max(0, min($index, count($ids))), 0, array((int) $id));

			foreach ($ids as $i => $row_id)
			{
				if ((int) $places[$row_id] === $i + 1) continue;
				$this->db->where('id', $row_id)->update($table, array('sort_order' => $i + 1));
			}
		}

		$this->db->trans_complete();
	}

	private function unique_slug($name)
	{
		$base = trim(substr(url_title(convert_accented_characters($name), '-', TRUE), 0, 50), '-');
		if ($base === '') $base = 'group';

		$slug = $base;
		for ($n = 2; $this->db->where('slug', $slug)->count_all_results('faq_groups') > 0; $n++)
		{
			$slug = $base.'-'.$n;
		}
		return $slug;
	}
}
