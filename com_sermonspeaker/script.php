<?php
/**
 * Scriptfile for the SermonSpeaker installation
 *
 * @package     SermonSpeaker
 * @subpackage  Component.Administrator
 * @author      Thomas Hunziker <admin@sermonspeaker.net>
 * @copyright   © 2025 - Thomas Hunziker
 * @license     http://www.gnu.org/licenses/gpl.html
 **/

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Installer\InstallerScriptTrait;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Asset;
use Joomla\CMS\Table\Table;
use Joomla\Database\ParameterType;

return new class () implements InstallerScriptInterface {
	use InstallerScriptTrait;

	public function __construct()
	{
		// Minimum PHP version required to install the extension
		$this->minimumPhp = '8.3.0';

		// Minimum Joomla! version required to install the extension
		$this->minimumJoomla = '6.0.0';
	}

	/**
	 * @var  string  During an update, it will be populated with the old release version
	 *
	 * @since ?
	 */
	private $oldRelease;

	/**
	 * Function called before extension installation/update/removal procedure commences.
	 *
	 * @param string           $type    The type of change (install or discover_install, update, uninstall)
	 * @param InstallerAdapter $adapter The adapter calling this method
	 *
	 * @return  boolean  True on success
	 *
	 * @since 4.0.0
	 */
	public function preflight(string $type, InstallerAdapter $adapter): bool
	{
		$this->extension = $adapter->getName();

		if (!$this->checkCompatibility($type, $adapter)) {
			return false;
		}

		if (!$this->checkDowngrade($type, $adapter)) {
			return false;
		}

		// Storing old release number for process in postflight
		if (strtolower($type) == 'update')
		{
			// Get the DB and query objects
			$db = Factory::getDbo();

			$paramType = is_numeric($this->extension) ? ParameterType::INTEGER : ParameterType::STRING;

			// Build the query
			$query = $db->createQuery()
				->select($db->quoteName('manifest_cache'))
				->from($db->quoteName('#__extensions'))
				->where($db->quoteName('element') . ' = :id')
				->bind(':id', $this->extension, $paramType);
			$db->setQuery($query);

			// Load the single cell and json_decode data
			$result = $db->loadResult();

			$manifest         = ($result === null) ? [] : json_decode($result, true);
			$this->oldRelease = $manifest['version'];

			// Check if update is allowed (only update from 5.6.0 and higher)
			if (version_compare($this->oldRelease, '5.6.0', '<'))
			{
				Factory::getApplication()->enqueueMessage(Text::sprintf('COM_SERMONSPEAKER_UPDATE_UNSUPPORTED', $this->oldRelease, '5.6.0'), 'error');

				return false;
			}
		}

		return true;
	}

	/**
	 * Function called after the extension is installed.
	 *
	 * @param InstallerAdapter $adapter The adapter calling this method
	 *
	 * @return  boolean  True on success
	 *
	 * @since   4.0.0
	 */
	public function install(InstallerAdapter $adapter): bool
	{
		// Add Dashboard menu on install
		$this->addDashboardMenuModule('sermonspeaker', 'sermonspeaker');

		return true;
	}

	/**
	 * Function called after the extension is updated.
	 *
	 * @param InstallerAdapter $adapter The adapter calling this method
	 *
	 * @return  boolean  True on success
	 *
	 * @since   6.0.0
	 */
	public function update(InstallerAdapter $adapter): bool
	{
		if (version_compare($this->oldRelease, '6.0.0', '<'))
		{
			// Remove integrated player classes
			$this->deleteFiles[]   = '/administrator/components/com_sermonspeaker/models/fields/player.php';
			$this->deleteFolders[] = '/components/com_sermonspeaker/helpers/player';
			$this->deleteFolders[] = '/administrator/components/com_sermonspeaker/vendor/tpyo';

			// Remove old SQL files
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.0.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.1.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.2.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.3.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.2.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.3.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.4.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.5.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.6.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.7.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.8.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.9.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.10.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.4.11.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.5.0.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.5.1.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.5.2.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.5.3.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/4.5.4.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.0.0.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.0.1.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.0.2.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.0.3.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.0.4.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.4.0.sql';
			$this->deleteFiles[] = '/administrator/components/com_sermonspeaker/sql/updates/mysql/5.5.0.sql';

			// Migrate categories to new section based ones
			$this->moveCategories();

			// Add Dashboard menu on update
			$this->addDashboardMenuModule('sermonspeaker', 'sermonspeaker');
		}

		// Remove "custom1" and "custom2" if present.
		if (version_compare($this->oldRelease, '6.0.4', '<'))
		{
			$db = Factory::getDbo();
			$db->setQuery('SHOW COLUMNS FROM ' . $db->quoteName('#__sermon_sermons') . ' LIKE ' . $db->quote('custom1'));
			$result = $db->loadResult();

			if ($result)
			{
				$db->setQuery('ALTER TABLE ' . $db->quoteName('#__sermon_sermons') . ' DROP COLUMN ' . $db->quoteName('custom1'));
				$db->execute();

				$db->setQuery('ALTER TABLE ' . $db->quoteName('#__sermon_sermons') . ' DROP COLUMN ' . $db->quoteName('custom2'));
				$db->execute();
			}
		}

		// Adding Dummy Assets for categories.
		if (version_compare($this->oldRelease, '6.0.6', '<'))
		{
			$db    = Factory::getDbo();
			$query = $db->createQuery();
			$query->select($db->quoteName('id'))
				->from($db->quoteName('#__assets'))
				->where($db->quoteName('name') . ' = ' . $db->quote('com_sermonspeaker.sermons'));
			$db->setQuery($query);
			$result = $db->loadResult();

			if (!$result)
			{
				$this->addAsset();
			}
		}

		return true;
	}

	/**
	 * Method to move the categories to new section based ones.
	 *
	 * @return void
	 *
	 * @since 6.0.0
	 */
	public function moveCategories()
	{
		$db         = Factory::getDbo();
		$catFactory = new Joomla\CMS\Mvc\Factory\MvcFactory('Joomla\Component\Categories');
		$sections   = array('sermons', 'series', 'speakers');

		$query = $db->createQuery();
		$query->select('*')
			->from('#__categories')
			->where($db->quoteName('extension') . ' = ' . $db->quote('com_sermonspeaker'))
			->order($db->quoteName('lft') . ' ASC');
		$db->setQuery($query);
		$categories = $db->loadAssocList();

		$parentIds = array('sermons' => [], 'series' => [], 'speakers' => []);

		foreach ($categories as $category)
		{
			$catModel  = new Joomla\Component\Categories\Administrator\Model\CategoryModel(array(), $catFactory);
			$oldId     = $category['id'];
			$oldParent = $category['parent_id'];

			foreach ($sections as $section)
			{
				if (isset($parentIds[$section][$oldParent]))
				{
					$category['parent_id'] = $parentIds[$section][$oldParent];
				}

				$category['id']        = 0;
				$category['extension'] = 'com_sermonspeaker.' . $section;

				try
				{
					$catModel->save($category);

					$newId = $catModel->getState('category.id');

					$parentIds[$section][$oldId] = $newId;

					$query = $db->createQuery();
					$query->update($db->quoteName('#__sermon_' . $section));
					$query->set($db->quoteName('catid') . ' = ' . (int) $newId);
					$query->where($db->quoteName('catid') . ' = ' . $oldId);
					$db->setQuery($query);
					$db->execute();
				}
				catch (Exception $e)
				{
					Factory::getApplication()->enqueueMessage($e->getMessage(), 'ERROR');

					return;
				}
			}
		}

		// Delete old categories
		$query = $db->createQuery();
		$query->delete($db->quoteName('#__categories'));
		$query->where($db->quoteName('extension') . ' = ' . $db->quote('com_sermonspeaker'));
		$db->setQuery($query);

		try
		{
			$db->execute();
		}
		catch (Exception $e)
		{
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'ERROR');
		}

		// Delete old categories
		$query = $db->createQuery();
		$query->delete($db->quoteName('#__assets'));
		$query->where($db->quoteName('name') . ' LIKE ' . $db->quote('com_sermonspeaker.category.%'));
		$db->setQuery($query);

		try
		{
			$db->execute();
		}
		catch (Exception $e)
		{
			Factory::getApplication()->enqueueMessage($e->getMessage(), 'ERROR');
		}
	}

	/**
	 * Function called after extension installation/update/removal procedure commences.
	 *
	 * @param string           $type    The type of change (install or discover_install, update, uninstall)
	 * @param InstallerAdapter $adapter The adapter calling this method
	 *
	 * @return  boolean  True on success
	 *
	 * @since   4.0.0
	 */
	public function postflight(string $type, InstallerAdapter $adapter): bool
	{
		$type = strtolower($type);

		if ($type == 'install' || $type == 'discover_install')
		{
			// Adding Dummy Assets for categories.
			$this->addAsset();

			// Adding Category "Uncategorised" if installing or discovering.
			$this->addCategory();

			// Setting some default values for columns on install
			$params                = array();
			$params['col']         = '"col":['
				. '"sermons:scripture","sermons:speaker","sermons:date","sermons:series","sermons:player"'
				. ',"sermon:scripture","sermon:speaker","sermon:date","sermon:series","sermon:player","sermon:notes","sermon:addfile"'
				. ',"serie:scripture","serie:speaker","serie:date","serie:player"'
				. ',"speaker:scripture","speaker:date","speaker:series","speaker:player"'
				. ']';
			$params['col_serie']   = '"col_serie":['
				. '"series:speaker"'
				. ',"serie:description","serie:speaker"'
				. ',"speaker:description"'
				. ']';
			$params['col_speaker'] = '"col_speaker":["speakers:bio","speaker:bio","speaker:intro"]';

			$db    = Factory::getDbo();
			$query = $db->createQuery();
			$query->update($db->quoteName('#__extensions'));
			$query->set($db->quoteName('params') . ' = ' . $db->quote('{' . implode(',', $params) . '}'));
			$query->where($db->quoteName('name') . ' = ' . $db->quote('com_sermonspeaker'));
			$db->setQuery($query);
			$db->execute();
		}

		$this->removeFiles();

		return true;
	}

	/**
	 * Method to add a default category "Uncategorised"
	 *
	 * @return void
	 *
	 * @since ?
	 */
	private function addCategory()
	{
		$db         = Factory::getDbo();
		$catFactory = new Joomla\CMS\Mvc\Factory\MvcFactory('Joomla\Component\Categories');
		$catModel   = new Joomla\Component\Categories\Administrator\Model\CategoryModel(array(), $catFactory);
		$sections   = array('sermons', 'series', 'speakers');

		foreach ($sections as $section)
		{
			$catData = array(
				'id'          => 0,
				'parent_id'   => 0,
				'level'       => 1,
				'path'        => 'uncategorised',
				'extension'   => 'com_sermonspeaker.' . $section,
				'title'       => 'Uncategorised',
				'alias'       => 'uncategorised',
				'description' => '',
				'published'   => 1,
				'language'    => '*',
				'params'      => '',
			);
			$catModel->save($catData);
			$id = $catModel->getItem()->id;

			$query = $db->createQuery();
			$query->update($db->quoteName('#__sermon_' . $section));
			$query->set($db->quoteName('catid') . ' = ' . (int) $id);
			$query->where($db->quoteName('catid') . ' = 0');
			$db->setQuery($query);
			$db->execute();
		}
	}

	/**
	 * Method to add an parent asset entry for the categories so inheritance works.
	 *
	 * @return void
	 *
	 * @since ?
	 */
	private function addAsset()
	{
		$db = Factory::getDbo();

		// Get the Asset ID from SermonSpeaker component to use as parent
		$query = $db->createQuery()
			->select($db->quoteName('id'))
			->from($db->quoteName('#__assets'))
			->where($db->quoteName('name') . ' = ' . $db->quote('com_sermonspeaker'));

		// Get the asset id from the database.
		$db->setQuery($query);

		$assetId = 0;

		if ($result = $db->loadResult())
		{
			$assetId = (int) $result;
		}

		$sections = array('sermons', 'series', 'speakers');

		foreach ($sections as $section)
		{
			$assetTable = new Asset($db);

			$assetTable->setLocation($assetId, 'first-child');
			$assetTable->name  = 'com_sermonspeaker.' . $section;
			$assetTable->title = 'Dummy Asset';
			$assetTable->level = 2;
			$assetTable->rules = '{}';

			$assetTable->store();
		}
	}
};