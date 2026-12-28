<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Turn an FAQ answer into safe HTML.
 *
 * Answers are stored as plain text with light formatting:
 *   **bold**   *italic*   [text](https://link)   [text](https://link "tooltip")
 *   lines starting with "- " become a list; a blank line starts a paragraph.
 *
 * Everything is escaped first and only these marks are turned into tags, so
 * HTML or scripts typed into an answer show up as text and never run.
 */
function faq_answer_html($text)
{
	$text = trim(str_replace(array("\r\n", "\r", "\0"), array("\n", "\n", ''), (string) $text));
	$html = '';

	foreach (preg_split('/\n\s*\n/', $text, -1, PREG_SPLIT_NO_EMPTY) as $block)
	{
		$list = array();
		$para = array();
		foreach (explode("\n", trim($block)) as $line)
		{
			if (preg_match('/^\s*-\s+(.+)$/', $line, $m))
			{
				if ($para) { $html .= '<p>'.implode('<br>', $para).'</p>'; $para = array(); }
				$list[] = '<li>'.faq_inline_html($m[1]).'</li>';
				continue;
			}
			if ($list) { $html .= '<ul>'.implode('', $list).'</ul>'; $list = array(); }
			$para[] = faq_inline_html(trim($line));
		}
		if ($para) $html .= '<p>'.implode('<br>', $para).'</p>';
		if ($list) $html .= '<ul>'.implode('', $list).'</ul>';
	}

	return $html;
}

/** The answer as one line of plain text. Escape it before printing. */
function faq_answer_text($text, $limit)
{
	$plain = html_entity_decode(strip_tags(str_replace('<', ' <', faq_answer_html($text))), ENT_QUOTES, 'UTF-8');
	return mb_substr(trim(preg_replace('/\s+/u', ' ', $plain)), 0, $limit);
}

function faq_inline_html($text)
{
	// Links are lifted out first so the * in a URL is not read as formatting.
	// Only web, email and phone links are recognised; javascript: is not.
	$links = array();
	$text = preg_replace_callback(
		'~\[([^\[\]]+)\]\(((?:https?://|mailto:|tel:)[^\s()<>"]+)(?:\s+"([^"]*)")?\)~i',
		function ($m) use (&$links) {
			$links[] = '<a href="'.html_escape($m[2]).'"'
				.(stripos($m[2], 'http') === 0 ? ' target="_blank" rel="noopener noreferrer"' : '')
				.(isset($m[3]) && $m[3] !== '' ? ' title="'.html_escape($m[3]).'"' : '')
				.'>'.faq_emphasis_html(html_escape($m[1])).'</a>';
			return "\0".(count($links) - 1)."\0";
		},
		$text
	);

	$html = faq_emphasis_html(html_escape($text));

	return preg_replace_callback('/\0(\d+)\0/', function ($m) use ($links) {
		return $links[(int) $m[1]];
	}, $html);
}

/** @param string $escaped text that has already been through html_escape() */
function faq_emphasis_html($escaped)
{
	$escaped = preg_replace('/\*\*(?=\S)(.+?)(?<=\S)\*\*/', '<strong>$1</strong>', $escaped);
	return preg_replace('/\*(?=[^\s*])([^*]+?)(?<=\S)\*/', '<em>$1</em>', $escaped);
}
