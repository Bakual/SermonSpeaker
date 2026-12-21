DROP TABLE IF EXISTS `#__sermon_speakers`;
DROP TABLE IF EXISTS `#__sermon_series`;
DROP TABLE IF EXISTS `#__sermon_sermons`;
DROP TABLE IF EXISTS `#__sermon_scriptures`;

CREATE TABLE `#__sermon_speakers`
(
    `id`               INT(10)          NOT NULL AUTO_INCREMENT,
    `title`            VARCHAR(255)     NOT NULL,
    `alias`            VARCHAR(255)     NOT NULL,
    `website`          TEXT,
    `intro`            MEDIUMTEXT,
    `bio`              MEDIUMTEXT,
    `pic`              TEXT,
    `state`            TINYINT(3)       NOT NULL DEFAULT '0',
    `publish_up`       datetime         NULL     DEFAULT NULL,
    `publish_down`     datetime         NULL     DEFAULT NULL,
    `home`             TINYINT(3)       NOT NULL DEFAULT '0',
    `ordering`         INT(11)          NOT NULL DEFAULT '0',
    `hits`             INT(10)          NOT NULL DEFAULT '0',
    `created`          DATETIME         NOT NULL,
    `created_by`       INT(10)          NOT NULL DEFAULT '0',
    `modified`         DATETIME         NOT NULL,
    `modified_by`      INT(10)          NOT NULL DEFAULT '0',
    `catid`            INT(10)          NOT NULL DEFAULT '0',
    `metakey`          TEXT             NULL,
    `metadesc`         TEXT             NULL,
    `metadata`         TEXT             NULL,
    `checked_out`      INT(11)          NOT NULL DEFAULT '0',
    `checked_out_time` DATETIME         NULL     DEFAULT NULL,
    `language`         CHAR(7)          NOT NULL DEFAULT '*',
    `version`          int(10) unsigned NOT NULL DEFAULT '1',
    PRIMARY KEY (`id`),
    KEY `idx_checkout` (`checked_out`),
    KEY `idx_state` (`state`),
    KEY `idx_catid` (`catid`),
    KEY `idx_createdby` (`created_by`),
    KEY `idx_language` (`language`),
    KEY `idx_alias` (`alias`(191))
) ENGINE = InnoDB
  AUTO_INCREMENT = 0
  DEFAULT CHARSET = utf8mb4
  DEFAULT COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `#__sermon_series`
(
    `id`                 INT(10)          NOT NULL AUTO_INCREMENT,
    `title`              VARCHAR(255)     NOT NULL,
    `alias`              VARCHAR(255)     NOT NULL,
    `series_description` MEDIUMTEXT       NULL,
    `state`              TINYINT(3)       NOT NULL DEFAULT '0',
    `publish_up`         datetime         NULL     DEFAULT NULL,
    `publish_down`       datetime         NULL     DEFAULT NULL,
    `home`               TINYINT(3)       NOT NULL DEFAULT '0',
    `ordering`           INT(11)          NOT NULL DEFAULT '0',
    `hits`               INT(10)          NOT NULL DEFAULT '0',
    `created`            DATETIME         NOT NULL,
    `created_by`         INT(10)          NOT NULL DEFAULT '0',
    `modified`           DATETIME         NOT NULL,
    `modified_by`        INT(10)          NOT NULL DEFAULT '0',
    `avatar`             TEXT,
    `catid`              INT(10)          NOT NULL DEFAULT '0',
    `metakey`            TEXT             NULL,
    `metadesc`           TEXT             NULL,
    `metadata`           TEXT             NULL,
    `checked_out`        INT(11)          NOT NULL DEFAULT '0',
    `checked_out_time`   DATETIME         NULL     DEFAULT NULL,
    `zip_created`        DATETIME         NULL     DEFAULT NULL,
    `zip_content`        TEXT             NULL,
    `zip_progress`       INT(11)          NOT NULL DEFAULT '0',
    `zip_state`          TINYINT(3)       NOT NULL DEFAULT '0',
    `zip_size`           BIGINT           NOT NULL DEFAULT '0',
    `zip_dl`             TINYINT(3)       NOT NULL DEFAULT '0',
    `language`           CHAR(7)          NOT NULL DEFAULT '*',
    `version`            int(10) unsigned NOT NULL DEFAULT '1',
    PRIMARY KEY (`id`),
    KEY `idx_checkout` (`checked_out`),
    KEY `idx_state` (`state`),
    KEY `idx_catid` (`catid`),
    KEY `idx_createdby` (`created_by`),
    KEY `idx_language` (`language`),
    KEY `idx_alias` (`alias`(191))
) ENGINE = InnoDB
  AUTO_INCREMENT = 0
  DEFAULT CHARSET = utf8mb4
  DEFAULT COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `#__sermon_sermons`
(
    `id`               INT(10)          NOT NULL AUTO_INCREMENT,
    `speaker_id`       INT(10)          NOT NULL DEFAULT '0',
    `series_id`        INT(10)          NOT NULL DEFAULT '0',
    `audiofile`        TEXT             NULL,
    `videofile`        TEXT             NULL,
    `audiofilesize`    INT              NOT NULL DEFAULT '0',
    `videofilesize`    INT              NOT NULL DEFAULT '0',
    `picture`          TEXT             NULL,
    `title`            VARCHAR(255)     NOT NULL,
    `alias`            VARCHAR(255)     NOT NULL,
    `sermon_number`    INT(10)          NOT NULL DEFAULT '0',
    `sermon_date`      DATETIME         NULL     DEFAULT NULL,
    `sermon_time`      TIME             NOT NULL DEFAULT '00:00:00',
    `notes`            MEDIUMTEXT       NULL,
    `maintext`         MEDIUMTEXT       NULL,
    `state`            TINYINT(3)       NOT NULL DEFAULT '0',
    `publish_up`       datetime         NULL     DEFAULT NULL,
    `publish_down`     datetime         NULL     DEFAULT NULL,
    `ordering`         INT(11)          NOT NULL DEFAULT '0',
    `hits`             INT(10)          NOT NULL DEFAULT '0',
    `created`          DATETIME         NOT NULL,
    `created_by`       INT(10)          NOT NULL DEFAULT '0',
    `modified`         DATETIME         NOT NULL,
    `modified_by`      INT(10)          NOT NULL DEFAULT '0',
    `podcast`          TINYINT(1)       NOT NULL DEFAULT '0',
    `addfile`          TEXT             NULL,
    `addfileDesc`      VARCHAR(255)     NULL,
    `catid`            INT(10)          NOT NULL DEFAULT '0',
    `metakey`          TEXT             NULL,
    `metadesc`         TEXT             NULL,
    `metadata`         TEXT             NULL,
    `checked_out`      INT(11)          NOT NULL DEFAULT '0',
    `checked_out_time` DATETIME         NULL     DEFAULT NULL,
    `language`         CHAR(7)          NOT NULL DEFAULT '*',
    `version`          int(10) unsigned NOT NULL DEFAULT '1',
    PRIMARY KEY (`id`),
    KEY `idx_checkout` (`checked_out`),
    KEY `idx_state` (`state`),
    KEY `idx_catid` (`catid`),
    KEY `idx_createdby` (`created_by`),
    KEY `idx_language` (`language`),
    KEY `idx_alias` (`alias`(191)),
    KEY `idx_speaker_id` (`speaker_id`),
    KEY `idx_series_id` (`series_id`),
    KEY `idx_sermon_date` (`sermon_date`)
) ENGINE = InnoDB
  AUTO_INCREMENT = 0
  DEFAULT CHARSET = utf8mb4
  DEFAULT COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `#__sermon_scriptures`
(
    `id`        INT(10)    NOT NULL AUTO_INCREMENT,
    `book`      INT(3)     NOT NULL DEFAULT '0',
    `cap1`      INT(3)     NOT NULL DEFAULT '0',
    `vers1`     INT(4)     NOT NULL DEFAULT '0',
    `cap2`      INT(3)     NOT NULL DEFAULT '0',
    `vers2`     INT(4)     NOT NULL DEFAULT '0',
    `text`      MEDIUMTEXT NULL,
    `ordering`  INT(11)    NOT NULL DEFAULT '0',
    `sermon_id` INT(10)    NOT NULL DEFAULT '0',
    PRIMARY KEY (`id`),
    KEY `idx_sermon_id` (`sermon_id`)
) ENGINE = InnoDB
  AUTO_INCREMENT = 0
  DEFAULT CHARSET = utf8mb4
  DEFAULT COLLATE = utf8mb4_unicode_ci;

INSERT INTO `#__sermon_speakers`
(`id`, `title`, `alias`, `website`, `intro`, `bio`, `pic`, `state`, `ordering`, `created_by`, `created`, `modified`,
 `home`)
VALUES (1, 'Billy Sunday', 'billy-sunday', 'http://www.sermonspeaker.net',
        'Billy Sunday died in Chicago, November 6, 1935; services were held in the Moody Memorial Church with 4,400 present. Take 15 minutes each day to listen to God talking to you; take 15 minutes each day to talk to God; take 15 minutes each day to talk to others about God.',
        "This young convert was deeply impressed and determined to make these the rules of his life. From that day onward throughout his life he made it a rule to spend the first moments of his day alone with God and God's Word. Before he read a letter, looked at a paper or even read a telegram, he went first to the Bible, that the first impression of the day might be what he got directly from God.",
        'components/com_sermonspeaker/media/default_speaker.jpg', 1, 1, 0, '2006-03-28', '2006-03-28', '1');

INSERT INTO `#__sermon_series`
(`id`, `title`, `alias`, `series_description`, `state`, `ordering`, `created_by`, `created`, `modified`, `home`)
VALUES (1, 'General Topics', 'general-topics', 'Topics of general interest.', 1, 1, 0, '2006-03-28', '2006-03-28', '1');

INSERT INTO `#__sermon_sermons`
(`id`, `speaker_id`, `series_id`, `audiofile`, `title`, `alias`, `sermon_number`, `sermon_date`, `sermon_time`, `notes`,
 `ordering`, `created_by`, `created`, `modified`, `state`)
VALUES (1, 1, 1, '/components/com_sermonspeaker/media/default_sermon.mp3', 'The Sin of Booze', 'the-sin-of-booze', '1',
        '2006-03-28', '00:00:05', 'Borrowed from sermonaudio.com', 1, 0, '2006-03-28', '2006-03-28', 1);

INSERT INTO `#__content_types`
(`type_title`, `type_alias`, `table`, `rules`, `field_mappings`, `router`, `content_history_options`)
VALUES ('Sermon', 'com_sermonspeaker.sermon',
        '{"special":{"dbtable":"#__sermon_sermons","key":"id","type":"SermonTable","prefix":"Sermonspeaker\\\\Component\\\\Sermonspeaker\\\\Administrator\\\\Table\\\\","config":"array()"}}',
        '',
        '{"common":{"core_content_item_id":"id","core_title":"title","core_state":"state","core_alias":"alias","core_created_time":"created","core_modified_time":"modified","core_body":"notes","core_hits":"hits","core_publish_up":"publish_up","core_publish_down":"publish_down","core_access":null,"core_params":null,"core_featured":null,"core_metadata":null,"core_language":"language","core_images":"picture","core_urls":null,"core_version":"version","core_ordering":"ordering","core_metakey":"metakey","core_metadesc":"metadesc","core_catid":"catid","core_xreference":null,"asset_id":null},"special":{}}',
        'Sermonspeaker\\Component\\Sermonspeaker\\Site\\Helper\\RouteHelper::getSermonRoute',
        '{"formFile":"administrator/components/com_sermonspeaker/forms/sermon.xml","hideFields":["checked_out","checked_out_time","version"],"displayLookup":[{"sourceColumn":"created_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"catid","targetTable":"#__categories","targetColumn":"id","displayColumn":"title"},{"sourceColumn":"speaker_id","targetTable":"#__sermon_speakers","targetColumn":"id","displayColumn":"title"},{"sourceColumn":"series_id","targetTable":"#__sermon_series","targetColumn":"id","displayColumn":"title"}]}'),
       ('Speaker', 'com_sermonspeaker.speaker',
        '{"special":{"dbtable":"#__sermon_speakers","key":"id","type":"SpeakerTable","prefix":"Sermonspeaker\\\\Component\\\\Sermonspeaker\\\\Administrator\\\\Table\\\\","config":"array()"}}',
        '',
        '{"common":{"core_content_item_id":"id","core_title":"title","core_state":"state","core_alias":"alias","core_created_time":"created","core_modified_time":"modified","core_body":"bio","core_hits":"hits","core_publish_up":"publish_up","core_publish_down":"publish_down","core_access":null,"core_params":null,"core_featured":null,"core_metadata":null,"core_language":"language","core_images":"pic","core_urls":null,"core_version":"version","core_ordering":"ordering","core_metakey":"metakey","core_metadesc":"metadesc","core_catid":"catid","core_xreference":null,"asset_id":null},"special":{}}',
        'Sermonspeaker\\Component\\Sermonspeaker\\Site\\Helper\\RouteHelper::getSpeakerRoute',
        '{"formFile":"administrator/components/com_sermonspeaker/forms/speaker.xml","hideFields":["checked_out","checked_out_time","version"],"displayLookup":[{"sourceColumn":"created_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"catid","targetTable":"#__categories","targetColumn":"id","displayColumn":"title"}]}'),
       ('Serie', 'com_sermonspeaker.serie',
        '{"special":{"dbtable":"#__sermon_series","key":"id","type":"SerieTable","prefix":"Sermonspeaker\\\\Component\\\\Sermonspeaker\\\\Administrator\\\\Table\\\\","config":"array()"}}',
        '',
        '{"common":{"core_content_item_id":"id","core_title":"title","core_state":"state","core_alias":"alias","core_created_time":"created","core_modified_time":"modified","core_body":"series_description","core_hits":"hits","core_publish_up":"publish_up","core_publish_down":"publish_down","core_access":null,"core_params":null,"core_featured":null,"core_metadata":null,"core_language":"language","core_images":"avatar","core_urls":null,"core_version":"version","core_ordering":"ordering","core_metakey":"metakey","core_metadesc":"metadesc","core_catid":"catid","core_xreference":null,"asset_id":null},"special":{}}',
        'Sermonspeaker\\Component\\Sermonspeaker\\Site\\Helper\\RouteHelper::getSerieRoute',
        '{"formFile":"administrator/components/com_sermonspeaker/forms/serie.xml","hideFields":["checked_out","checked_out_time","version"],"displayLookup":[{"sourceColumn":"created_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"catid","targetTable":"#__categories","targetColumn":"id","displayColumn":"title"}]}'),
       ('SermonSpeaker Sermons Category', 'com_sermonspeaker.sermons.category',
        '{"special":{"dbtable":"#__categories","key":"id","type":"Category","prefix":"JTable","config":"array()"}}', '',
        '{"common":{"core_content_item_id":"id","core_title":"title","core_state":"published","core_alias":"alias","core_created_time":"created_time","core_modified_time":"modified_time","core_body":"description","core_hits":"hits","core_publish_up":"publish_up","core_publish_down":"publish_down","core_access":"access","core_params":"params","core_featured":null,"core_metadata":"metadata","core_language":"language","core_images":null,"core_urls":null,"core_version":"version","core_ordering":null,"core_metakey":"metakey","core_metadesc":"metadesc","core_catid":"parent_id","core_xreference":null,"asset_id":"asset_id"},"special":{"parent_id":"parent_id","lft":"lft","rgt":"rgt","level":"level","path":"path","extension":"extension","note":"note"}}',
        'Sermonspeaker\\Component\\Sermonspeaker\\Site\\Helper\\RouteHelper::getSermonsRoute',
        '{"formFile":"administrator/components/com_categories/forms/category.xml","hideFields":["asset_id","checked_out","checked_out_time","version","lft","rgt","level","path","extension"],"ignoreChanges":["modified_user_id","modified_time","checked_out","checked_out_time","version","hits","path"],"convertToInt":["publish_up","publish_down"],"displayLookup":[{"sourceColumn":"created_user_id","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_user_id","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"access","targetTable":"#__viewlevels","targetColumn":"id","displayColumn":"title"},{"sourceColumn":"parent_id","targetTable":"#__categories","targetColumn":"id","displayColumn":"title"}]}'),
       ('SermonSpeaker Series Category', 'com_sermonspeaker.series.category',
        '{"special":{"dbtable":"#__categories","key":"id","type":"Category","prefix":"JTable","config":"array()"}}', '',
        '{"common":{"core_content_item_id":"id","core_title":"title","core_state":"published","core_alias":"alias","core_created_time":"created_time","core_modified_time":"modified_time","core_body":"description","core_hits":"hits","core_publish_up":"publish_up","core_publish_down":"publish_down","core_access":"access","core_params":"params","core_featured":null,"core_metadata":"metadata","core_language":"language","core_images":null,"core_urls":null,"core_version":"version","core_ordering":null,"core_metakey":"metakey","core_metadesc":"metadesc","core_catid":"parent_id","core_xreference":null,"asset_id":"asset_id"},"special":{"parent_id":"parent_id","lft":"lft","rgt":"rgt","level":"level","path":"path","extension":"extension","note":"note"}}',
        'Sermonspeaker\\Component\\Sermonspeaker\\Site\\Helper\\RouteHelper::getSeriesRoute',
        '{"formFile":"administrator/components/com_categories/forms/category.xml","hideFields":["asset_id","checked_out","checked_out_time","version","lft","rgt","level","path","extension"],"ignoreChanges":["modified_user_id","modified_time","checked_out","checked_out_time","version","hits","path"],"convertToInt":["publish_up","publish_down"],"displayLookup":[{"sourceColumn":"created_user_id","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_user_id","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"access","targetTable":"#__viewlevels","targetColumn":"id","displayColumn":"title"},{"sourceColumn":"parent_id","targetTable":"#__categories","targetColumn":"id","displayColumn":"title"}]}'),
       ('SermonSpeaker Speakers Category', 'com_sermonspeaker.speakers.category',
        '{"special":{"dbtable":"#__categories","key":"id","type":"Category","prefix":"JTable","config":"array()"}}', '',
        '{"common":{"core_content_item_id":"id","core_title":"title","core_state":"published","core_alias":"alias","core_created_time":"created_time","core_modified_time":"modified_time","core_body":"description","core_hits":"hits","core_publish_up":"publish_up","core_publish_down":"publish_down","core_access":"access","core_params":"params","core_featured":null,"core_metadata":"metadata","core_language":"language","core_images":null,"core_urls":null,"core_version":"version","core_ordering":null,"core_metakey":"metakey","core_metadesc":"metadesc","core_catid":"parent_id","core_xreference":null,"asset_id":"asset_id"},"special":{"parent_id":"parent_id","lft":"lft","rgt":"rgt","level":"level","path":"path","extension":"extension","note":"note"}}',
        'Sermonspeaker\\Component\\Sermonspeaker\\Site\\Helper\\RouteHelper::getSpeakersRoute',
        '{"formFile":"administrator/components/com_categories/forms/category.xml","hideFields":["asset_id","checked_out","checked_out_time","version","lft","rgt","level","path","extension"],"ignoreChanges":["modified_user_id","modified_time","checked_out","checked_out_time","version","hits","path"],"convertToInt":["publish_up","publish_down"],"displayLookup":[{"sourceColumn":"created_user_id","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_user_id","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"access","targetTable":"#__viewlevels","targetColumn":"id","displayColumn":"title"},{"sourceColumn":"parent_id","targetTable":"#__categories","targetColumn":"id","displayColumn":"title"}]}');
