<?php

declare(strict_types=1);

defined('TYPO3') or die();

$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['page_info_tabs']['labels'] = array_replace(
    [
        'view_tracker' => 'LLL:EXT:page_info_tabs/Resources/Private/Language/locallang.xlf:tab.view_tracker',
        'ai_bot_tracker' => 'LLL:EXT:page_info_tabs/Resources/Private/Language/locallang.xlf:tab.ai_bot_tracker',
        'blog' => 'LLL:EXT:page_info_tabs/Resources/Private/Language/locallang.xlf:tab.blog',
    ],
    (array)($GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['page_info_tabs']['labels'] ?? []),
);

$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['page_info_tabs']['priorities'] = array_replace(
    [
        'view_tracker' => 10,
        'ai_bot_tracker' => 20,
    ],
    (array)($GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['page_info_tabs']['priorities'] ?? []),
);
