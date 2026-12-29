<?php
/**
 * @package     SermonSpeaker
 * @subpackage  Component.Site
 * @author      Thomas Hunziker <admin@sermonspeaker.net>
 * @copyright   © 2025 - Thomas Hunziker
 * @license     http://www.gnu.org/licenses/gpl.html
 **/

namespace Sermonspeaker\Component\Sermonspeaker\Site\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\ParameterType;
use Sermonspeaker\Component\Sermonspeaker\Administrator\Helper\SermonspeakerHelper;

defined('_JEXEC') or die();

/**
 * Model class for the SermonSpeaker Component
 *
 * @since  3.4
 */
class FeedModel extends BaseDatabaseModel
{
	/**
	 * Method to get an list of object
	 *
	 * @return  mixed  array of objects
	 *
	 * @throws \DateInvalidTimeZoneException
	 * @throws \DateMalformedStringException
	 * @since ?
	 */
	function getData()
	{
		$app    = Factory::getApplication();
		$params = $app->getParams();
		$jinput = $app->input;
		$user   = $app->getIdentity();
		$groups = implode(',', $user->getAuthorisedViewLevels());

		$db = $this->getDatabase();

		// Create a new query object.
		$query = $db->createQuery();

		// Select required fields from the table.
		$query->select('sermons.sermon_date, sermons.title, sermons.audiofile, sermons.videofile, sermons.notes');
		$query->select('sermons.sermon_time, sermons.id, sermons.picture, sermons.sermon_number, sermons.series_id');
		$query->select('sermons.created, sermons.publish_up');
		$query->select('sermons.catid, sermons.language');
		$query->select('sermons.metadesc, sermons.metakey');
		$query->select('CASE WHEN CHAR_LENGTH(sermons.alias) THEN CONCAT_WS(\':\', sermons.id, sermons.alias) ELSE sermons.id END as slug');
		$query->from('`#__sermon_sermons` AS sermons');

		// Join over Speaker
		$query->select('speakers.title AS speaker_title, speakers.pic AS pic');
		$query->join('LEFT', '#__sermon_speakers AS speakers ON speakers.id = sermons.speaker_id');

		// Join over Series
		$query->select('series.title AS series_title, series.avatar');
		$query->join('LEFT', '#__sermon_series AS series ON series.id = sermons.series_id');

		// Join over Sermons Category.
		$query->join('LEFT', '#__categories AS c_sermons ON c_sermons.id = sermons.catid');
		$query->where('(sermons.catid = 0 OR (c_sermons.access IN (' . $groups . ') AND c_sermons.published = 1))');

		// Join over Speakers Category.
		$query->join('LEFT', '#__categories AS c_speaker ON c_speaker.id = speakers.catid');
		$query->where('(sermons.speaker_id = 0 OR speakers.catid = 0 OR (c_speaker.access IN (' . $groups . ') AND c_speaker.published = 1))');

		// Join over Series Category.
		$query->join('LEFT', '#__categories AS c_series ON c_series.id = series.catid');
		$query->where('(sermons.series_id = 0 OR series.catid = 0 OR (c_series.access IN (' . $groups . ') AND c_series.published = 1))');

		// Category filter
		if ($categoryId = $jinput->get('catid', $params->get('catid', 0), 'int'))
		{
			// Check if we have to include sermons from subcategories
			if ($levels = (int) $params->get('show_subcategory_content', 0))
			{
				// Create a subquery for the subcategory list
				$subQuery = $db->createQuery();
				$subQuery->select('sub.id');
				$subQuery->from('#__categories as sub');
				$subQuery->join('INNER', '#__categories as this ON sub.lft > this.lft AND sub.rgt < this.rgt');
				$subQuery->where('this.id = ' . (int) $categoryId);

				if ($levels > 0)
				{
					$subQuery->where('sub.level <= this.level + ' . $levels);
				}

				// Add the subquery to the main query
				$query->where('(sermons.catid = ' . (int) $categoryId
					. ' OR sermons.catid IN (' . $subQuery->__toString() . '))');
			}
			else
			{
				$query->where('sermons.catid = ' . (int) $categoryId);
			}
		}

		// Series filter
		if ($series = (int) $params->get('series_filter', 0))
		{
			$query->where($db->quoteName('sermons.series_id') . ' = :seriesId')
				->bind(':seriesId', $series, ParameterType::INTEGER);
		}

		// Speakers filter
		if ($speaker = (int) $params->get('speaker_filter', 0))
		{
			$query->where($db->quoteName('sermons.speaker_id') . ' = :speakerId')
				->bind(':speakerId', $speaker, ParameterType::INTEGER);
		}

		// Filter by start and end dates.
		$nowDate = Factory::getDate()->toSql();

		$query->where('(sermons.publish_up IS NULL OR sermons.publish_up <= :publishUp)');
		$query->where('(sermons.publish_down IS NULL OR sermons.publish_down >= :publishDown)');
		$query->bind(':publishUp', $nowDate);
		$query->bind(':publishDown', $nowDate);

		// Only sermons from current date
		if ($params->get('current_date', 0))
		{
			$tz  = new \DateTimeZone(Factory::getApplication()->get('offset', 'UTC'));
			$utc = new \DateTimeZone('UTC');

			$today    = new \DateTimeImmutable('today', $tz);
			$dayStart = $today->setTimezone($utc)->format($db->getDateFormat());
			$dayEnd   = $today->modify('+1 day')->setTimezone($utc)->format($db->getDateFormat());

			$query->where($db->quoteName('sermons.sermon_date') . ' >= :dayStart')
				->where($db->quoteName('sermons.sermon_date') . ' < :dayEnd')
				->bind(':dayStart', $dayStart)
				->bind(':dayEnd', $dayEnd);
		}

		// Filter by type
		$feedtype = $jinput->get('type', 'auto');

		if ($feedtype == 'video')
		{
			$query->where('sermons.videofile != ' . $db->quote(''));
		}
		elseif ($feedtype == 'audio')
		{
			$query->where('sermons.audiofile != ' . $db->quote(''));
		}

		// Filter by state
		$query->where('sermons.podcast = 1');
		$query->where('sermons.state = 1');

		// Ordering
		$orderCol = $params->get('feed_order', 'sermon_date');
		$orderDir = $params->get('feed_order_dir', 'DESC');
		$query->order('sermons.' . $orderCol . ' ' . $orderDir);

		$feed_limit = $params->get('feed_limit', $app->get('feed_limit'));
		$db->setQuery($query, '0', $feed_limit);

		$items = $db->loadObjectList();

		// Load scriptures in a second query to avoid an expensive GROUP BY
		if ($items)
		{
			SermonspeakerHelper::attachScriptures($items, $this->getDatabase());
		}

		return $items;
	}
}
