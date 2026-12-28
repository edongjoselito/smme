<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * FAQ manager. Admin_Controller makes sure only a signed-in admin gets here.
 */
class Admin extends Admin_Controller {

	protected $overseer_methods = array('index', 'group', 'search');

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('text');
		$this->load->library('form_validation');
		$this->load->model('Faq_model');
	}

	/** Every group has its own page; this opens the first one. */
	public function index()
	{
		$groups = $this->Faq_model->groups();
		if ( ! $groups)
		{
			$this->render('no_groups', array('title' => 'FAQs'));
			return;
		}

		// Carry a waiting message over to the next page.
		$this->session->keep_flashdata('notice');
		$this->session->keep_flashdata('error');
		redirect($this->group_path($groups[0]->id));
	}

	public function group($id)
	{
		$group = $this->group_or_404($id);

		$this->render('group', array(
			'title'      => $group->name.' FAQs',
			'open_group' => $group->id,
			'query'      => '',
			'group'      => $group,
			'faqs'       => $this->Faq_model->questions($group->id, FALSE),
		));
	}

	/** Search the questions and answers of every group. */
	public function search()
	{
		$query = $this->input->get('q');
		$query = is_string($query) ? mb_substr(trim($query), 0, 100) : '';

		$this->render('search', array(
			'title'  => 'Search',
			'query'  => $query,
			'groups' => $query === '' ? array() : $this->Faq_model->search($query),
		));
	}

	/* -------------------------------- questions ------------------------------- */

	public function faq_form($id = NULL)
	{
		$faq = $id ? $this->faq_or_404($id) : (object) array(
			'id' => NULL, 'group_id' => (int) $this->input->get('group'), 'question' => '', 'answer' => '', 'is_published' => 1,
		);
		$groups = $this->Faq_model->groups();
		$back   = $faq->group_id ? $this->group_path($faq->group_id, $id) : 'admin';
		$place  = $this->chosen_place();

		if ($this->input->method() === 'post')
		{
			$this->form_validation
				->set_rules('group_id', 'group', array('required', array('known_group', function ($value) use ($groups) {
					return in_array((string) $value, array_column($groups, 'id'), TRUE);
				})), array('required' => 'Choose a group.', 'known_group' => 'Choose a group.'))
				->set_rules('question', 'question', 'trim|required|max_length[255]',
					array('required' => 'Write the question.', 'max_length' => 'Keep the question within 255 characters.'))
				->set_rules('answer', 'answer', 'trim|required|max_length[5000]',
					array('required' => 'Write the answer.', 'max_length' => 'Keep the answer within 5,000 characters.'));

			$valid = $this->form_validation->run();
			$faq->group_id     = (int) $this->input->post('group_id');
			$faq->question     = (string) $this->input->post('question');
			$faq->answer       = (string) $this->input->post('answer');
			$faq->is_published = $this->input->post('is_published') ? 1 : 0;

			if ($valid)
			{
				$saved = $this->Faq_model->save(array(
					'group_id'     => $faq->group_id,
					'question'     => $faq->question,
					'answer'       => $faq->answer,
					'is_published' => $faq->is_published,
				), $id);
				if ( ! $id && $place !== '') $this->Faq_model->move($this->Faq_model->find($saved), $place);
				$this->done($id ? 'Question saved.' : 'Question added.', $this->group_path($faq->group_id, $saved));
			}
		}

		$this->render('faq_form', array(
			'title'      => $id ? 'Edit question' : 'Add a question',
			'open_group' => $faq->group_id,
			'faq'        => $faq,
			'groups'     => $groups,
			'others'     => $id ? array() : array_column($this->Faq_model->questions($faq->group_id, FALSE), 'question'),
			'position'   => $place,
			'back'       => $back,
			'errors'     => $this->form_validation->error_array(),
		));
	}

	/** Move one step or to a number. The list's script calls this in the background. */
	public function faq_move($id)
	{
		$this->require_post();
		$faq = $this->faq_or_404($id);
		$this->Faq_model->move($faq, $this->move_target());

		if ($this->input->is_ajax_request())
		{
			$this->output->set_status_header(204);
			return;
		}
		redirect($this->group_path($faq->group_id, $faq->id));
	}

	public function faq_publish($id)
	{
		$this->require_post();
		$faq = $this->faq_or_404($id);
		$this->Faq_model->set_published($faq->id, ! $faq->is_published);
		$this->done($faq->is_published ? 'Question hidden from the site.' : 'Question is now on the site.', $this->group_path($faq->group_id, $faq->id));
	}

	public function faq_delete($id)
	{
		$this->require_post();
		$faq = $this->faq_or_404($id);
		$this->Faq_model->delete($faq->id);
		$this->done('Deleted “'.$faq->question.'”.', $this->group_path($faq->group_id));
	}

	/* --------------------------------- groups --------------------------------- */

	public function group_form($id = NULL)
	{
		$group = $id ? $this->group_or_404($id) : (object) array(
			'id' => NULL, 'name' => '', 'heading' => '', 'description' => '', 'page' => NULL,
		);
		$place = $this->chosen_place();

		if ($this->input->method() === 'post')
		{
			$this->form_validation
				->set_rules('name', 'name', 'trim|required|max_length[60]',
					array('required' => 'Give the group a short name.', 'max_length' => 'Keep the name within 60 characters.'))
				->set_rules('heading', 'heading', 'trim|required|max_length[160]',
					array('required' => 'Write the heading.', 'max_length' => 'Keep the heading within 160 characters.'))
				->set_rules('description', 'description', 'trim|max_length[400]',
					array('max_length' => 'Keep the description within 400 characters.'));

			$valid = $this->form_validation->run();
			foreach (array('name', 'heading', 'description') as $field)
			{
				$group->$field = (string) $this->input->post($field);
			}

			if ($valid)
			{
				$saved = $this->Faq_model->save_group(array(
					'name'        => $group->name,
					'heading'     => $group->heading,
					'description' => $group->description,
				), $id);
				if ( ! $id && $place !== '') $this->Faq_model->move_group($saved, $place);
				$this->done($id ? 'Group saved.' : 'Group added. It appears on the site once it has a visible question.', $this->group_path($saved));
			}
		}

		$this->render('group_form', array(
			'title'      => $id ? 'Edit group' : 'Add a group',
			'open_group' => $id,
			'group'      => $group,
			'questions'  => $id ? $this->Faq_model->count_in_group($id) : 0,
			'others'     => $id ? array() : array_column($this->Faq_model->groups(), 'name'),
			'position'   => $place,
			'back'       => $id ? $this->group_path($id) : 'admin',
			'errors'     => $this->form_validation->error_array(),
		));
	}

	public function group_move($id)
	{
		$this->require_post();
		$this->Faq_model->move_group($this->group_or_404($id)->id, $this->move_target());
		redirect($this->group_path($id));
	}

	public function group_delete($id)
	{
		$this->require_post();
		$group = $this->group_or_404($id);

		if ($group->page !== NULL OR $this->Faq_model->count_in_group($group->id) > 0)
		{
			$this->session->set_flashdata('error', 'Only an empty group that is not tied to a program page can be deleted.');
			redirect('admin/groups/'.$group->id.'/edit');
		}

		$this->Faq_model->delete_group($group->id);
		$this->done('Deleted the “'.$group->name.'” group.');
	}

	/* --------------------------------- helpers -------------------------------- */

	private function done($message, $path = 'admin')
	{
		$this->session->set_flashdata('notice', $message);
		redirect($path);
	}

	/** Address of a group's page, optionally opened at one of its questions. */
	private function group_path($id, $faq_id = NULL)
	{
		return 'admin/groups/'.(int) $id.($faq_id ? '#faq-'.(int) $faq_id : '');
	}

	/** The number chosen for something new, or '' to put it last. */
	private function chosen_place()
	{
		$place = $this->input->post('position');
		return is_string($place) && preg_match('/^[1-9]\d{0,5}$/D', $place) ? $place : '';
	}

	/** Where to move something: 'up', 'down' or a number counted from 1. */
	private function move_target()
	{
		$to = $this->input->post('to');
		if ( ! is_string($to) OR ! preg_match('/^(up|down|[1-9]\d{0,5})$/D', $to))
		{
			show_error('Enter a number that is in the list.', 400, 'Nothing was moved');
		}
		return $to;
	}

	private function faq_or_404($id)
	{
		$faq = $this->Faq_model->find($id);
		if ( ! $faq) show_404();
		return $faq;
	}

	private function group_or_404($id)
	{
		$group = $this->Faq_model->find_group($id);
		if ( ! $group) show_404();
		return $group;
	}
}
