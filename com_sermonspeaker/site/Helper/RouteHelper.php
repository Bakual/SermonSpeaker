<?php
/**
 * @package     SermonSpeaker
 * @subpackage  Component.Site
 * @author      Thomas Hunziker <admin@sermonspeaker.net>
 * @copyright   © 2025 - Thomas Hunziker
 * @license     http://www.gnu.org/licenses/gpl.html
 **/

namespace Sermonspeaker\Component\Sermonspeaker\Site\Helper;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Multilanguage;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

defined('_JEXEC') or die();

/**
 * Sermonspeaker Component Route Helper
 *
 * Only builds the internal link. The Itemid is found by the Router (preprocess / MenuRules).
 *
 * @since  4.0
 */
abstract class RouteHelper
{
	/**
	 * Get Sermons Route
	 *
	 * @param   int         $catid     Category ID of the sermons
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getSermonsRoute($catid = 0, $language = 0)
	{
		return self::buildLink('sermons', 0, $catid, $language);
	}

	/**
	 * Get Sermon Route
	 *
	 * @param   int         $id        ID of the sermon
	 * @param   int         $catid     Category ID of the sermon
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getSermonRoute($id, $catid = 0, $language = 0)
	{
		return self::buildLink('sermon', $id, $catid, $language);
	}

	/**
	 * Get Series Route
	 *
	 * @param   int         $catid     Category ID of the series
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getSeriesRoute($catid = 0, $language = 0)
	{
		return self::buildLink('series', 0, $catid, $language);
	}

	/**
	 * Get Serie Route
	 *
	 * @param   int         $id        ID of the serie
	 * @param   int         $catid     Category ID of the serie
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getSerieRoute($id, $catid = 0, $language = 0)
	{
		return self::buildLink('serie', $id, $catid, $language);
	}

	/**
	 * Get Speakers Route
	 *
	 * @param   int         $catid     Category ID of the speakers
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getSpeakersRoute($catid = 0, $language = 0)
	{
		return self::buildLink('speakers', 0, $catid, $language);
	}

	/**
	 * Get Speaker Route
	 *
	 * @param   int         $id        ID of the speaker
	 * @param   int         $catid     Category ID of the speaker
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getSpeakerRoute($id, $catid = 0, $language = 0)
	{
		return self::buildLink('speaker', $id, $catid, $language);
	}

	/**
	 * Get Categories Route (overview of the sermon categories)
	 *
	 * @param   int|string  $language  Language tag
	 *
	 * @return string URL
	 */
	public static function getCategoriesRoute($language = 0)
	{
		return self::buildLink('categories', 0, 0, $language);
	}

	/**
	 * Get the category route. Proxy for category finder plugin
	 *
	 * @param   integer  $catid     The category ID.
	 * @param   integer  $language  The language code.
	 *
	 * @return  string  The route.
	 */
	public static function getCategoryRoute($catid, $language = 0)
	{
		$catid = (int) $catid;
		$db    = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->createQuery()
			->select($db->quoteName('extension'))
			->from($db->quoteName('#__categories'))
			->where($db->quoteName('id') . ' = :id')
			->bind(':id', $catid, ParameterType::INTEGER);

		$extension = (string) $db->setQuery($query)->loadResult();
		$parts     = explode('.', $extension);
		$method    = 'get' . ($parts[1] ?? 'sermons') . 'Route';

		return self::$method($catid, $language);
	}

	/**
	 * Build the plain link
	 *
	 * @param   string      $view      View
	 * @param   int         $id        Item ID (0 for list views)
	 * @param   int         $catid     Category ID
	 * @param   int|string  $language  Language code (e.g. de-DE)
	 *
	 * @return  string
	 */
	protected static function buildLink(string $view, $id, $catid, $language): string
	{
		$link = 'index.php?option=com_sermonspeaker&view=' . $view;

		if ((int) $id)
		{
			$link .= '&id=' . (int) $id;
		}

		if ((int) $catid > 1)
		{
			$link .= '&catid=' . (int) $catid;
		}

		if ($language && $language !== '*' && Multilanguage::isEnabled())
		{
			$link .= '&lang=' . $language;
		}

		return $link;
	}
}
