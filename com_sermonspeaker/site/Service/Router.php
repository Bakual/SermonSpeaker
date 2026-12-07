<?php
/**
 * @package     SermonSpeaker
 * @subpackage  Component.Site
 * @author      Thomas Hunziker <admin@sermonspeaker.net>
 * @copyright   © 2025 - Thomas Hunziker
 * @license     http://www.gnu.org/licenses/gpl.html
 **/

namespace Sermonspeaker\Component\Sermonspeaker\Site\Service;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Categories\CategoryFactoryInterface;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Component\Router\RouterView;
use Joomla\CMS\Component\Router\RouterViewConfiguration;
use Joomla\CMS\Component\Router\Rules\MenuRules;
use Joomla\CMS\Component\Router\Rules\NomenuRules;
use Joomla\CMS\Component\Router\Rules\StandardRules;
use Joomla\CMS\Menu\AbstractMenu;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

defined('_JEXEC') or die();

/**
 * Routing class from com_sermonspeaker (RouterView based)
 *
 * Views:
 *   sermons  -> sermon   (key id)
 *   series   -> serie    (key id)
 *   speakers -> speaker  (key id)
 *   + simple views without key (frontendupload, serieform, ...)
 *
 * Everything the standard rules cannot express (archive, year, month, speaker layout,
 * download tasks, legacy URLs) is handled in build()/parse() below.
 *
 * @since  6.0
 */
class Router extends RouterView
{
	/** Task segment => task */
	private const TASKS = [
		'serie_download'      => 'serie.download',
		'download'            => 'download',
		'frontendupload_edit' => 'frontendupload.edit',
		'frontendupload_add'  => 'frontendupload.add',
		'serieform_edit'      => 'serieform.edit',
		'serieform_add'       => 'serieform.add',
		'speakerform_edit'    => 'speakerform.edit',
		'speakerform_add'     => 'speakerform.add',
	];

	/** Tasks which stay in the query string */
	private const EXCLUDED_TASKS = [
		'frontendupload.add', 'frontendupload.edit',
		'serieform.add', 'serieform.edit',
		'speakerform.add', 'speakerform.edit',
	];

	/** Item view => table */
	private const ID_VIEWS = [
		'sermon'  => '#__sermon_sermons',
		'serie'   => '#__sermon_series',
		'speaker' => '#__sermon_speakers',
	];

	private const LIST_VIEWS = ['sermons', 'series', 'speakers'];

	/** Menu item view => name of the category menu parameter */
	private const CATID_PARAMS = [
		'sermons'  => 'sermons_catid',
		'feed'     => 'sermons_catid',
		'series'   => 'series_catid',
		'speakers' => 'speakers_catid',
	];

	private const SIMPLE_VIEWS = ['categories', 'frontendupload', 'serieform', 'speakerform', 'feed', 'sitemap', 'scripture', 'close'];

	/** View => [list view of the menu item, category table, category section] */
	private const CATEGORY_VIEWS = [
		'sermons'  => ['sermons', '#__sermon_sermons', 'sermons'],
		'sermon'   => ['sermons', '#__sermon_sermons', 'sermons'],
		'series'   => ['series', '#__sermon_series', 'series'],
		'serie'    => ['series', '#__sermon_series', 'series'],
		'speakers' => ['speakers', '#__sermon_speakers', 'speakers'],
		'speaker'  => ['speakers', '#__sermon_speakers', 'speakers'],
	];

	private DatabaseInterface $db;

	private SiteApplication $siteApp;

	private AbstractMenu $siteMenu;

	private array $aliasCache = [];

	private array $categoryMenuCache = [];

	private array $itemMenuCache = [];

	private array $seriesIdCache = [];

	/**
	 * @param   SiteApplication               $app              Application
	 * @param   AbstractMenu                  $menu             Menu
	 * @param   CategoryFactoryInterface|null $categoryFactory  Not used, but passed by the RouterFactory
	 * @param   DatabaseInterface             $db               Database
	 */
	public function __construct(SiteApplication $app, AbstractMenu $menu, ?CategoryFactoryInterface $categoryFactory, DatabaseInterface $db)
	{
		$this->db       = $db;
		$this->siteApp  = $app;
		$this->siteMenu = $menu;

		foreach (array('sermons' => 'sermon', 'series' => 'serie', 'speakers' => 'speaker') as $list => $item)
		{
			$listView = new RouterViewConfiguration($list);
			$this->registerView($listView);

			$itemView = new RouterViewConfiguration($item);
			$itemView->setKey('id')->setParent($listView);
			$this->registerView($itemView);
		}

		foreach (self::SIMPLE_VIEWS as $name)
		{
			$this->registerView(new RouterViewConfiguration($name));
		}

		parent::__construct($app, $menu);

		$this->attachRule(new MenuRules($this));
		$this->attachRule(new StandardRules($this));
		$this->attachRule(new NomenuRules($this));
	}

	/**
	 * Segment/ID methods required by RouterView
	 */
	public function getSermonSegment($id, $query)
	{
		return $this->getAliasSegment(self::ID_VIEWS['sermon'], $id);
	}

	public function getSerieSegment($id, $query)
	{
		return $this->getAliasSegment(self::ID_VIEWS['serie'], $id);
	}

	public function getSpeakerSegment($id, $query)
	{
		return $this->getAliasSegment(self::ID_VIEWS['speaker'], $id);
	}

	public function getSermonId($segment, $query)
	{
		return $this->getIdFromSegment($segment);
	}

	public function getSerieId($segment, $query)
	{
		return $this->getIdFromSegment($segment);
	}

	public function getSpeakerId($segment, $query)
	{
		return $this->getIdFromSegment($segment);
	}

	/**
	 * Find a menu item by category (menu param "catid") before the MenuRules run.
	 *
	 * @param   array  $query  Query
	 *
	 * @return  array
	 */
	public function preprocess($query)
	{
		// Tasks never have a view
		if (isset($query['task']))
		{
			unset($query['view']);
		}

		// 1. menu item of exactly this sermon/serie/speaker, 2. menu item of its category
		$categoryItemId = empty($query['Itemid'])
			? ($this->findItemMenuItem($query) ?? $this->findCategoryMenuItem($query))
			: null;

		if ($categoryItemId)
		{
			$query['Itemid'] = $categoryItemId;
		}

		$query = parent::preprocess($query);

		// MenuRules only keeps a given Itemid if it differs from the active one. Its lookup has
		// a single entry per view (the category is a menu param, not part of the menu query),
		// so it could replace our category match. Our match wins.
		if ($categoryItemId)
		{
			$query['Itemid'] = $categoryItemId;
		}

		// MenuRules falls back to the home menu item if nothing fits. A URL below a menu item of
		// another component can never be routed back to us, so pick one of our own menu items.
		$item = empty($query['Itemid']) ? null : $this->siteMenu->getItem((int) $query['Itemid']);

		if (!$item || $item->component !== 'com_sermonspeaker')
		{
			if ($itemId = $this->findFallbackMenuItem($query))
			{
				$query['Itemid'] = $itemId;
			}
		}

		return $query;
	}

	/**
	 * Fallback: any menu item of this component, best match first:
	 * list menu of the same kind (without category filter first), then a sermons menu
	 * (without category filter first), then whatever exists.
	 *
	 * @param   array  $query  Query
	 *
	 * @return  integer|null
	 */
	private function findFallbackMenuItem(array $query): ?int
	{
		$view      = $query['view'] ?? '';
		$preferred = self::CATEGORY_VIEWS[$view][0] ?? 'sermons';
		$language  = $query['lang'] ?? '*';

		$attributes = array('component_id');
		$values     = array(ComponentHelper::getComponent('com_sermonspeaker')->id);

		if ($language !== '*')
		{
			$attributes[] = 'language';
			$values[]     = array($language, '*');
		}

		$best     = null;
		$bestRank = 99;

		foreach ($this->siteMenu->getItems($attributes, $values) as $item)
		{
			$itemView = $item->query['view'] ?? '';
			$filtered = $this->getMenuCatid($item) > 1;

			if ($itemView === $preferred)
			{
				$rank = $filtered ? 1 : 0;
			}
			elseif ($itemView === 'sermons')
			{
				$rank = $filtered ? 3 : 2;
			}
			else
			{
				$rank = 4;
			}

			if ($rank < $bestRank)
			{
				$best     = (int) $item->id;
				$bestRank = $rank;
			}
		}

		return $best;
	}

	/**
	 * Build the route
	 *
	 * @param   array  &$query  URL arguments
	 *
	 * @return  array
	 */
	public function build(&$query)
	{
		// Tasks: /download/mp3/12, /serie_download/3
		if (isset($query['task']))
		{
			unset($query['view']);

			if (!in_array($query['task'], self::EXCLUDED_TASKS, true))
			{
				$segments = array(str_replace('.', '_', $query['task']));

				if (isset($query['type']))
				{
					$segments[] = $query['type'];
				}

				if (isset($query['id']))
				{
					$segments[] = (int) $query['id'];
				}

				unset($query['task'], $query['type'], $query['id']);

				return array_map('strval', $segments);
			}

			return parent::build($query);
		}

		$view     = $query['view'] ?? '';
		$segments = null;

		// List view on a menu item of the same view: the menu's category filter decides
		if (isset(self::CATID_PARAMS[$view]) && !empty($query['Itemid']))
		{
			$menuItem = $this->siteMenu->getItem((int) $query['Itemid']);

			if ($menuItem && ($menuItem->query['view'] ?? '') === $view)
			{
				$menuCatid  = $this->getMenuCatid($menuItem);
				$queryCatid = (int) ($query['catid'] ?? 0);

				if ($menuCatid === $queryCatid || ($menuCatid < 2 && $queryCatid < 2))
				{
					// Menu item already shows exactly this list
					unset($query['catid']);
				}
				else
				{
					// Different category: keep the view segment (/menü/sermons?catid=3)
					$segments = array($view);
					unset($query['view']);
				}
			}
		}

		if ($segments === null)
		{
			$segments = parent::build($query);
		}

		// The rules did not consume the view (no matching menu item): fall back to /view[/id-alias]
		if (isset($query['view']))
		{
			$segments[] = $query['view'];
			unset($query['view']);

			if (isset(self::ID_VIEWS[$view]) && isset($query['id']))
			{
				$segments[] = str_replace(':', '-', (string) current($this->getAliasSegment(self::ID_VIEWS[$view], $query['id'])));
				unset($query['id']);
			}
		}

		// catid of item links is only used to find the menu item
		if (isset(self::ID_VIEWS[$view]))
		{
			unset($query['catid']);
		}

		// Archive / date segments
		if (isset($query['state']))
		{
			if ($query['state'] == 2)
			{
				$segments[] = 'archive';
			}

			unset($query['state']);
		}

		if (isset($query['year']))
		{
			$segments[] = $query['year'];
			unset($query['year']);
		}

		if (isset($query['month']))
		{
			$segments[] = $query['month'];
			unset($query['month']);
		}

		if ($view === 'speaker' && isset($query['layout']))
		{
			$segments[] = $query['layout'];
			unset($query['layout']);
		}

		if (($view === 'sitemap' || $view === 'feed') && !isset($query['format']) && $this->siteApp->get('sef_suffix'))
		{
			$query['format'] = 'raw';
		}

		return array_map(
			static fn ($segment) => str_replace(':', '-', (string) $segment),
			$segments
		);
	}

	/**
	 * Parse the route
	 *
	 * @param   array  &$segments  Segments
	 *
	 * @return  array
	 */
	public function parse(&$segments)
	{
		$segments = array_values($segments);
		$first    = $segments[0] ?? '';

		// Tasks
		if (isset(self::TASKS[$first]))
		{
			array_shift($segments);
			$vars = array('task' => self::TASKS[$first]);

			if ($first === 'download' && $segments)
			{
				$vars['type'] = array_shift($segments);
			}

			if (in_array($first, array('download', 'serie_download'), true) && $segments)
			{
				$vars['id'] = (int) array_shift($segments);
			}

			return $vars;
		}

		$vars = array();

		// Legacy URLs (/sermon/12-alias, /sermons/archive/2024, /scripture, ...)
		if (!$this->parseLegacy($segments, $vars))
		{
			$vars = parent::parse($segments);
		}

		$this->parseExtras($segments, $vars);

		return $vars;
	}

	/**
	 * @param   array  &$segments  Segments
	 * @param   array  &$vars      Variables
	 *
	 * @return  boolean  True if the segments started with a view name
	 */
	private function parseLegacy(array &$segments, array &$vars): bool
	{
		$first = $segments[0] ?? '';

		if (in_array($first, self::LIST_VIEWS, true) || in_array($first, self::SIMPLE_VIEWS, true))
		{
			$vars['view'] = array_shift($segments);

			if ($vars['view'] === 'feed' || $vars['view'] === 'sitemap')
			{
				$vars['format'] = 'raw';
			}

			return true;
		}

		if (isset(self::ID_VIEWS[$first]) && isset($segments[1]) && preg_match('/^(\d+)(-|$)/', $segments[1], $m))
		{
			$vars['view'] = $first;
			$vars['id']   = (int) $m[1];
			array_splice($segments, 0, 2);

			return true;
		}

		return false;
	}

	/**
	 * Handles [archive/][year/[month/]][layout]
	 *
	 * @param   array  &$segments  Remaining segments
	 * @param   array  &$vars      Variables
	 *
	 * @return  void
	 */
	private function parseExtras(array &$segments, array &$vars): void
	{
		$view = $vars['view'] ?? '';

		if (($segments[0] ?? '') === 'archive')
		{
			$vars['state'] = 2;
			array_shift($segments);
		}

		if (isset($segments[0]) && is_numeric($segments[0]))
		{
			if ((int) $segments[0])
			{
				$vars['year'] = (int) $segments[0];
			}

			array_shift($segments);

			if (isset($segments[0]) && is_numeric($segments[0]))
			{
				if ((int) $segments[0])
				{
					$vars['month'] = (int) $segments[0];
				}

				array_shift($segments);
			}
		}

		if (($view === 'speaker' || $view === 'sermon') && isset($segments[0]) && !is_numeric($segments[0]))
		{
			$vars['layout'] = array_shift($segments);
		}
	}

	/**
	 * @param   string  $table  Table name
	 * @param   mixed   $id     ID (may contain ":alias")
	 *
	 * @return  array  [id => "id:alias"]
	 */
	private function getAliasSegment(string $table, $id): array
	{
		$id  = (int) $id;
		$key = $table . '.' . $id;

		if (!isset($this->aliasCache[$key]))
		{
			$query = $this->db->createQuery()
				->select($this->db->quoteName('alias'))
				->from($this->db->quoteName($table))
				->where($this->db->quoteName('id') . ' = :id')
				->bind(':id', $id, ParameterType::INTEGER);

			$this->aliasCache[$key] = (string) $this->db->setQuery($query)->loadResult();
		}

		return array($id => $id . ':' . $this->aliasCache[$key]);
	}

	/**
	 * Category of a menu item. The parameter name depends on the view of the menu item.
	 *
	 * @param   object  $item  Menu item
	 *
	 * @return  integer  0 if the menu item has no category filter
	 */
	private function getMenuCatid($item): int
	{
		$param = self::CATID_PARAMS[$item->query['view'] ?? ''] ?? null;

		return $param ? (int) $item->getParams()->get($param, 0) : 0;
	}

	/**
	 * Segments must look like "12-alias". Pure numbers are years/months and not IDs.
	 *
	 * @param   string  $segment  Segment
	 *
	 * @return  integer|false
	 */
	private function getIdFromSegment($segment)
	{
		return preg_match('/^(\d+)-/', (string) $segment, $m) ? (int) $m[1] : false;
	}

	/**
	 * Menu items showing exactly one sermon/serie/speaker (menu query: view + id).
	 *
	 * @param   string  $language  Language code or '*'
	 *
	 * @return  array  [view][id] => list of menu item IDs
	 */
	private function getItemMenuMap(string $language): array
	{
		if (!isset($this->itemMenuCache[$language]))
		{
			$attributes = array('component_id');
			$values     = array(ComponentHelper::getComponent('com_sermonspeaker')->id);

			if ($language !== '*')
			{
				$attributes[] = 'language';
				$values[]     = array($language, '*');
			}

			$map = array();

			foreach ($this->siteMenu->getItems($attributes, $values) as $item)
			{
				$itemView = $item->query['view'] ?? '';

				if (isset(self::ID_VIEWS[$itemView]) && !empty($item->query['id']))
				{
					$map[$itemView][(int) $item->query['id']][] = (int) $item->id;
				}
			}

			$this->itemMenuCache[$language] = $map;
		}

		return $this->itemMenuCache[$language];
	}

	/**
	 * @param   int[]  $matches  Menu item IDs
	 *
	 * @return  integer|null  The active one if it is part of the matches, else the first
	 */
	private function pickMenuItem(array $matches): ?int
	{
		if (!$matches)
		{
			return null;
		}

		$active = $this->siteMenu->getActive();

		return ($active && in_array((int) $active->id, $matches, true)) ? (int) $active->id : $matches[0];
	}

	/**
	 * Find a menu item that shows exactly this sermon/serie/speaker.
	 * For a sermon without its own menu item: the menu item of its serie.
	 *
	 * @param   array  $query  Query
	 *
	 * @return  integer|null
	 */
	private function findItemMenuItem(array $query): ?int
	{
		$view = $query['view'] ?? '';

		if (!isset(self::ID_VIEWS[$view]) || empty($query['id']))
		{
			return null;
		}

		$id  = (int) $query['id'];
		$map = $this->getItemMenuMap($query['lang'] ?? '*');

		if ($match = $this->pickMenuItem($map[$view][$id] ?? array()))
		{
			return $match;
		}

		if ($view === 'sermon' && !empty($map['serie']) && ($seriesId = $this->getSermonSeriesId($id)))
		{
			return $this->pickMenuItem($map['serie'][$seriesId] ?? array());
		}

		return null;
	}

	/**
	 * @param   int  $id  Sermon ID
	 *
	 * @return  integer  Series ID, 0 if none
	 */
	private function getSermonSeriesId(int $id): int
	{
		if (!isset($this->seriesIdCache[$id]))
		{
			$query = $this->db->createQuery()
				->select($this->db->quoteName('series_id'))
				->from($this->db->quoteName(self::ID_VIEWS['sermon']))
				->where($this->db->quoteName('id') . ' = :id')
				->bind(':id', $id, ParameterType::INTEGER);

			$this->seriesIdCache[$id] = (int) $this->db->setQuery($query)->loadResult();
		}

		return $this->seriesIdCache[$id];
	}

	/**
	 * Find the menu item of a category (or its closest parent category).
	 *
	 * @param   array  $query  Query
	 *
	 * @return  integer|null
	 */
	private function findCategoryMenuItem(array $query): ?int
	{
		$view = $query['view'] ?? '';

		if (!isset(self::CATEGORY_VIEWS[$view]) || (int) ($query['catid'] ?? 0) < 2)
		{
			return null;
		}

		[$listView, $table, $section] = self::CATEGORY_VIEWS[$view];

		$catid    = (int) $query['catid'];
		$language = $query['lang'] ?? '*';
		$cacheKey = $language . '.' . $listView;

		if (!isset($this->categoryMenuCache[$cacheKey]))
		{
			$attributes = array('component_id');
			$values     = array(ComponentHelper::getComponent('com_sermonspeaker')->id);

			if ($language !== '*')
			{
				$attributes[] = 'language';
				$values[]     = array($language, '*');
			}

			$byCat = array();

			foreach ($this->siteMenu->getItems($attributes, $values) as $item)
			{
				if (($item->query['view'] ?? '') === $listView)
				{
					$byCat[$this->getMenuCatid($item)][] = $item->id;
				}
			}

			$this->categoryMenuCache[$cacheKey] = $byCat;
		}

		$byCat = $this->categoryMenuCache[$cacheKey];

		// Category itself first, then its parents
		$ids      = array($catid);
		$category = $this->siteApp->bootComponent('sermonspeaker')
			->getCategory(array('table' => $table), $section)
			->get($catid);

		if ($category)
		{
			$ids = array_map('intval', array_reverse($category->getPath()));
		}

		$active = $this->siteMenu->getActive();

		foreach ($ids as $id)
		{
			if ($id > 1 && isset($byCat[$id]))
			{
				return ($active && in_array($active->id, $byCat[$id])) ? (int) $active->id : (int) $byCat[$id][0];
			}
		}

		return null;
	}
}
