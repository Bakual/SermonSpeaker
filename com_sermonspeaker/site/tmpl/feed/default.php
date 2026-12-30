<?php
/**
 * @package     SermonSpeaker
 * @subpackage  Component.Site
 * @author      Thomas Hunziker <admin@sermonspeaker.net>
 * @copyright   © 2025 - Thomas Hunziker
 * @license     http://www.gnu.org/licenses/gpl.html
 **/

defined('_JEXEC') or die();

use Joomla\CMS\Helper\MediaHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Sermonspeaker\Component\Sermonspeaker\Site\Helper\RouteHelper;
use Sermonspeaker\Component\Sermonspeaker\Site\Helper\SermonspeakerHelper;

/* @var  Joomla\Registry\Registry $params Component Parameters */
$params = $this->params;

// Required channel elements
echo '<?xml version="1.0" encoding="utf-8" ?>'; ?>
<rss version="2.0"
	 xmlns:dc="http://purl.org/dc/elements/1.1/"
	 xmlns:itunes="http://www.itunes.com/dtds/podcast-1.0.dtd"
	 xmlns:atom="http://www.w3.org/2005/Atom"
	 xmlns:podcast="https://podcastindex.org/namespace/1.0">
	<channel>
		<title><?php echo $this->make_xml_safe($params->get('sc_title')); ?></title>
		<link><?php echo Uri::root(); ?></link>
		<atom:link href="<?php echo $this->make_xml_safe(Uri::getInstance()->toString()); ?>" rel="self" type="application/rss+xml"/>
		<description><?php echo $this->make_xml_safe($params->get('description')); ?></description>
<?php // Optional channel elements ?>
		<generator>SermonSpeaker <?php echo $this->version; ?></generator>
		<lastBuildDate><?php echo gmdate("r"); ?></lastBuildDate>
<?php if ($params->get('itLanguage')) : ?>
		<language><?php echo $this->make_xml_safe($params->get('itLanguage')); ?></language>
<?php endif; ?>
<?php if ($params->get('editor')) :
		if ($params->get('editorEmail')) : ?>
		<managingEditor><?php echo $this->make_xml_safe($params->get('editorEmail')); ?> (<?php echo $this->make_xml_safe($params->get('editor')); ?>)</managingEditor>
<?php 	else : ?>
		<dc:creator><?php echo $this->make_xml_safe($params->get('editor')); ?></dc:creator>
<?php 	endif;
endif; ?>
<?php if ($params->get('copyright')) : ?>
		<copyright><?php echo $this->make_xml_safe($params->get('copyright')); ?></copyright>
<?php endif; ?>
<?php // Custom Code
		echo $params->get('sc_custom'); ?>
<?php // Tags for iTunes ?>
		<itunes:type><?php echo $params->get('itType','episodic'); ?></itunes:type>
		<itunes:summary><?php echo $this->make_xml_safe($params->get('description')); ?></itunes:summary>
<?php if ($params->get('editor')) : ?>
		<itunes:author><?php echo $this->make_xml_safe($params->get('editor')); ?></itunes:author>
<?php endif; ?>
<?php if ($params->get('itCategory1')) : ?>
		<?php echo $this->make_itCat($params->get('itCategory1')); ?>
<?php endif; ?>
<?php if ($params->get('itCategory2')) : ?>
		<?php echo $this->make_itCat($params->get('itCategory2')); ?>
<?php endif; ?>
<?php if ($params->get('itCategory3')) : ?>
		<?php echo $this->make_itCat($params->get('itCategory3')); ?>
<?php endif; ?>
<?php if ($params->get('itSubtitle')) : ?>
		<itunes:subtitle><?php echo $this->make_xml_safe($params->get('itSubtitle')); ?></itunes:subtitle>
<?php endif; ?>
<?php if ($params->get('itOwnerName') or $params->get('itOwnerEmail')) : ?>
		<itunes:owner>
<?php if ($params->get('itOwnerName')) : ?>
			<itunes:name><?php echo $params->get('itOwnerName'); ?></itunes:name>
<?php endif; ?>
<?php if ($params->get('itOwnerEmail')) : ?>
			<itunes:email><?php echo $params->get('itOwnerEmail'); ?></itunes:email>
<?php endif; ?>
		</itunes:owner>
<?php endif; ?>
<?php if ($params->get('itImage')) : ?>
<?php $value = MediaHelper::getCleanMediaFieldValue($params->get('itImage')); ?>
		<itunes:image href="<?php echo SermonspeakerHelper::makeLink($value, true); ?>" />
<?php endif; ?>
<?php if ($params->get('rssImage')) : ?>
		<image>
			<?php $value = MediaHelper::getCleanMediaFieldValue($params->get('rssImage')); ?>
			<url><?php echo SermonspeakerHelper::makeLink($value, true); ?></url>
			<title><?php echo $this->make_xml_safe($params->get('sc_title')); ?></title>
			<link><?php echo Uri::root(); ?></link>
			<description><?php echo $this->make_xml_safe($params->get('description')); ?></description>
		</image>
<?php endif; ?>
		<itunes:explicit>no</itunes:explicit>
<?php if ($params->get('itKeywords')) : ?>
		<itunes:keywords><?php echo $this->make_xml_safe($params->get('itKeywords')); ?></itunes:keywords>
<?php endif; ?>
<?php if ($params->get('itRedirect')) : ?>
		<itunes:new-feed-url><?php echo $this->make_xml_safe($params->get('itRedirect')); ?></itunes:new-feed-url>
<?php endif; ?>

<?php // Starting with items ?>
<?php foreach ($this->items as $item) : ?>
<?php	$notes = $this->getNotes($item); ?>
<?php	$title = $params->get('feed_enhance_title',0) ? Text::sprintf('COM_SERMONSPEAKER_FEED_ENHANCE_TITLE_STRING', $item->title, $item->speaker_title) : $item->title; ?>
		<item>
			<title><?php echo $this->make_xml_safe($title); ?></title>
			<podcast:season name="<?php echo $this->make_xml_safe($item->series_title); ?>"><?php echo $item->series_id; ?></podcast:season>
<?php if ($this->params->get('use_sef', 1)) :
	$uri = Uri::getInstance(Uri::root());
	$link = $uri->toString(array('scheme', 'host', 'port')) . Route::_(RouteHelper::getSermonRoute($item->slug, $item->catid, $item->language));
else :
	$link = Uri::root() . RouteHelper::getSermonRoute($item->id, $item->catid, $item->language);
endif; ?>
			<link><?php echo $this->make_xml_safe($link); ?></link>
			<guid><?php echo Uri::root() . 'index.php?option=com_sermonspeaker&amp;view=sermon&amp;id=' . $item->id; ?></guid>
			<dc:creator><?php echo $this->make_xml_safe($item->speaker_title); ?></dc:creator>
			<podcast:person><?php echo $this->make_xml_safe($item->speaker_title); ?></podcast:person>
			<description><?php echo $notes; ?></description>
<?php $date = $item->sermon_date ?: $item->publish_up ?: $item->created; ?>
			<pubDate><?php echo HTMLHelper::date($date, 'r'); ?></pubDate>
<?php if ($enclosure = $this->getEnclosure($item)) : ?>
			<enclosure url="<?php echo $enclosure['url']; ?>" length="<?php echo $enclosure['length']; ?>" type="<?php echo $enclosure['type']; ?>"></enclosure>
<?php endif; ?>

<?php $pic = SermonspeakerHelper::insertPicture($item, true, true);
if (!$pic and $params->get('itImage')) :
	$value = MediaHelper::getCleanMediaFieldValue($params->get('itImage'));
	$pic   = SermonspeakerHelper::makeLink($value, true);
endif;
if ($pic) : ?>
			<itunes:image href="<?php echo $pic; ?>"/>
<?php endif; ?>
			<itunes:author><?php echo $this->make_xml_safe($item->speaker_title); ?></itunes:author>
			<itunes:season><?php echo $item->series_id; ?></itunes:season>
			<itunes:episode><?php echo $item->sermon_number; ?></itunes:episode>
			<itunes:duration><?php echo SermonspeakerHelper::insertTime($item->sermon_time); ?></itunes:duration>
			<itunes:explicit>no</itunes:explicit>
			<itunes:keywords><?php echo $this->getKeywords($item); ?></itunes:keywords>
			<itunes:subtitle><?php echo (strlen($notes) > 255) ? mb_substr($notes, 0, 252, 'UTF-8') . '...' : $notes; ?></itunes:subtitle>
			<itunes:summary><?php echo (strlen($notes) > 4000) ? mb_substr($notes, 0, 3997, 'UTF-8') . '...' : $notes; ?></itunes:summary>
		</item>
<?php endforeach; ?>
	</channel>
</rss>
