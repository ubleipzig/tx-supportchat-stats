<?php

if (!defined('TYPO3_MODE')) {
    die('Access denied.');
}

(function () {

    /* ===========================================================================
        Register BE-Modules
    =========================================================================== */

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerModule(
        'SupportchatStats',
        'system',
        'supportchatstats',
        'top',
        [
            Ubl\SupportchatStats\Controller\ChatsController::class => 'display',
            Ubl\SupportchatStats\Controller\StatsController::class => 'index'
        ],
        [
            'access' => 'user,group',
            'icon' => 'EXT:supportchat-stats/Resources/Public/Icons/module-supportchat-stats.svg',
            'labels' => 'LLL:EXT:supportchat-stats/Resources/Private/Language/locallang_mod.xlf',
        ]
    );


    /***************************************************************
     * TCA
     */

    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr(
        'tx_supportchatstats',
        'EXT:supportchat-stats/Resources/Private/Language/locallang.xlf'
    );

})();