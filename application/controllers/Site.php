<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Public pages of the SMME portal.
 *
 * One method per page. The markup lives in views/pages/, the shared
 * header, navigation and footer in views/templates/. FAQ content comes from
 * the database and is edited in /admin.
 */
class Site extends MY_Controller {

	const SITE_NAME = 'SDO Davao Oriental SMME Portal';

	/** FAQ groups with visible questions, for the FAQ menu and pages. */
	private $topics;

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('faq');
		$this->load->model('Faq_model');
		$this->topics = $this->Faq_model->menu(TRUE);
	}

	/**
	 * Wrap a page view in the shared header and footer.
	 *
	 * $data keys: title, description, and optionally active (nav item to
	 * highlight, defaults to the view name) and footer_refs ([url, label] list).
	 */
	protected function render($view, $data)
	{
		$data['title'] = isset($data['title']) ? $data['title'].' — '.self::SITE_NAME : self::SITE_NAME;

		$data += array(
			'active'      => $view,
			'topics'      => $this->topics,
			'topic'       => NULL,
			'footer_refs' => array(
				array('https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf', 'Basic Education M&E Framework'),
				array('https://www.deped.gov.ph/wp-content/uploads/2015/09/DO_s2015_44_0.pdf', 'SIP and School Report Card'),
			),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('pages/'.$view, $data);
		$this->load->view('templates/footer', $data);
	}

	public function index()
	{
		$this->render('home', array(
			'description' => 'School Management Monitoring and Evaluation portal concept for the Schools Division of Davao Oriental—school performance monitoring, SMEA, quality assurance, technical assistance, and evidence-based improvement.',
		));
	}

	public function about()
	{
		$this->render('about', array(
			'title'       => 'About SMME',
			'description' => 'What the School Management Monitoring and Evaluation (SMME) function of the Schools Division of Davao Oriental does—accountability, quality assurance, and school performance monitoring.',
		));
	}

	public function functions()
	{
		$this->render('functions', array(
			'title'       => 'SMME Functions',
			'description' => 'The three core functions of SDO Davao Oriental SMME—performance monitoring, evaluation and quality assurance, and feedback and technical assistance.',
		));
	}

	public function smea()
	{
		$this->render('smea', array(
			'title'       => 'SMEA',
			'description' => 'School Monitoring, Evaluation and Adjustment (SMEA) page of the SDO Davao Oriental SMME portal—what SMEA is, how it is conducted, and the legal bases and DepEd issuances behind it.',
			'faqs'        => $this->Faq_model->for_page('smea'),
		));
	}

	public function sbm()
	{
		$this->render('sbm', array(
			'title'       => 'SBM',
			'description' => 'School-Based Management (SBM) page of the SDO Davao Oriental SMME portal—what SBM is, the revised SBM system under DepEd Order No. 007, s. 2024, its six dimensions, self-assessment cycle, and legal bases.',
			'faqs'        => $this->Faq_model->for_page('sbm'),
			'footer_refs' => array(
				array('https://www.deped.gov.ph/wp-content/uploads/DO_s2024_007.pdf', 'Revised SBM System'),
				array('https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf', 'Basic Education M&E Framework'),
			),
		));
	}

	public function siif()
	{
		$this->render('siif', array(
			'title'       => 'SIIF',
			'description' => 'School Innovation and Improvement Fund (SIIF) page of the SDO Davao Oriental SMME portal—what SIIF is, how schools plan and report it, and the DepEd issuances that govern it.',
			'faqs'        => $this->Faq_model->for_page('siif'),
			'footer_refs' => array(
				array('https://www.deped.gov.ph/wp-content/uploads/DM_s2026_048r.pdf', 'SIIF FY 2026 Guidelines'),
				array('https://stride.deped.gov.ph/insighted-deped-mgmnt/', 'InsightED Platform'),
			),
		));
	}

	public function sgc()
	{
		$this->render('sgc', array(
			'title'       => 'SGC',
			'description' => 'School Governance Council (SGC) page of the SDO Davao Oriental SMME portal—what the SGC is, its composition and functions under DepEd Order No. 026, s. 2022, and its legal bases.',
			'faqs'        => $this->Faq_model->for_page('sgc'),
			'footer_refs' => array(
				array('https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_026.pdf', 'SGC Guidelines'),
				array('https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf', 'Basic Education M&E Framework'),
			),
		));
	}

	public function resources()
	{
		$this->render('resources', array(
			'title'       => 'Tools & Resources',
			'description' => 'SMME tools and resources for SDO Davao Oriental—SMEA templates, M&E plan matrices, School Report Card resources, technical-assistance plans, and official DepEd issuances.',
		));
	}

	/** The list of FAQ topics, or one topic's own page. */
	public function faq($slug = NULL)
	{
		if ($slug === NULL)
		{
			$this->render('faq', array(
				'title'       => 'FAQ & Inquiries',
				'description' => 'All frequently asked questions for SDO Davao Oriental SMME programs—general SMME inquiries plus SMEA, SBM, SIIF, and SGC.',
			));
			return;
		}

		// Without the database there is no telling which topics exist.
		if ( ! $this->db->conn_id) redirect('faq');

		$found = array_search($slug, array_column($this->topics, 'slug'), TRUE);
		if ($found === FALSE) show_404();
		$topic = $this->topics[$found];

		$this->render('faq_topic', array(
			'title'       => $topic->name.' FAQ',
			'description' => $topic->description !== '' ? $topic->description : 'Frequently asked questions: '.$topic->heading,
			'active'      => 'faq',
			'topic'       => $topic,
			'faqs'        => $this->Faq_model->questions($topic->id, TRUE),
		));
	}

	public function updates()
	{
		$this->render('updates', array(
			'title'       => 'Programs & Updates',
			'description' => 'SMME programs and updates for SDO Davao Oriental—SMEA schedules, School Report Card presentations, technical-assistance visits, and accomplishment reporting.',
		));
	}
}
