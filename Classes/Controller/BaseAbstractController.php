<?php
declare(strict_types=1);

/**
 * Class BaseAdministrationController
 *
 * Copyright (C) Leipzig University Library 2022 <info@ub.uni-leipzig.de>
 *
 * @author  Frank Morgner <morgnerf@ub.uni-leipzig.de>
 * @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License version 2,
 * as published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
 */
namespace Ubl\SupportchatStats\Controller;

use TYPO3\CMS\Backend\Template\ModuleTemplate;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Mvc\Web\Routing\UriBuilder as MvcUriBuilder;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3Fluid\Fluid\View\ViewInterface;

/**
 * Class BaseAbstractController
 *
 * Provides commandline interface to cleanup past bookings
 *
 * @package Ubl\SupportchatStats\Controller
 */
abstract class BaseAbstractController extends ActionController
{
    /**
     * Extension namespace
     *
     * @var string $extensionNamespace
     * @access protected
     */
    protected $extensionNamespace = "tx_supportchatstats";

    /**
     * Pageinfo to check access
     *
     * @var mixed
     * @access private
     */
    private $pageInformation;

    /**
     * Page id
     *
     * @var mixed
     * @access private
     */
    private $pageUid;

    /**
     * ModuleTemplate
     *
     * @var ModuleTemplate
     * @access protected
     */
    protected ModuleTemplate $moduleTemplate;

    /**
     * ModulTemplateFactory
     *
     * @var ModuleTemplateFactory
     * @access private
     */
    private ModuleTemplateFactory $moduleTemplateFactory;

    /**
     * Constructor for dependency injection
     *
     */
    public function __construct(
        ModuleTemplateFactory $moduleTemplateFactory
    ){
        $this->moduleTemplateFactory = $moduleTemplateFactory;
    }

    /**
     * Initializes the module
     *
     * @return void
     * @access public
     * @throws \Exception    If no chat pid given.
     */
    public function initializeAction()
    {
        $this->pageUid = (int)GeneralUtility::_GET('id');
        $this->pageInformation = BackendUtility::readPageAccess($this->pageUid, '');
        parent::initializeAction();
    }

    /**
     * Initialize template view - basic method of backend module
     *
     * @param ViewInterface $view
     */
    protected function initializeView($view)
    {
        $this->moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        self::getPageRenderer()->loadRequireJsModule('TYPO3/CMS/Backend/Modal');
        self::getPageRenderer()->loadRequireJsModule('TYPO3/CMS/Backend/DateTimePicker');
        $this->addHeaderMenu($this->request);
    }

    /**
     * Create menu
     *
     * @param Request $request
     *
     * @return void
     * @access protected
     */
    public function addHeaderMenu(Request $request)
    {
        $uriBuilder = GeneralUtility::makeInstance(MvcUriBuilder::class);
        $uriBuilder->setRequest($request);

        $menu = $this->moduleTemplate->getDocHeaderComponent()->getMenuRegistry()->makeMenu();
        $menu->setIdentifier('supportchatstats');

        $actions = [
            ['controller' => 'Chats', 'action' => 'display', 'label' => 'module.nav.chats'],
            ['controller' => 'Stats', 'action' => 'index', 'label' => 'module.nav.stats']
        ];

        foreach ($actions as $action) {

            $item = $menu->makeMenuItem()
                ->setTitle(
                // TODO: make this more flexible and changeable by TypoScript or an alternative language file
                    $this->translate($action['label'])
                )
                ->setHref((string) $this->uriBuilder->reset()->uriFor($action['action'], [], $action['controller']))
                ->setActive(
                    $this->request->getControllerName() === $action['controller'] &&
                    $this->request->getControllerActionName() === $action['action']
                );
            $menu->addMenuItem($item);
        }
        $this->moduleTemplate->getDocHeaderComponent()->getMenuRegistry()->addMenu($menu);
    }

    /**
     * Helper function to render localized flashmessages
     *
     * @param string  $keyFragment
     * @param integer $severity [optional] Severity code. One of the t3lib_FlashMessage constants
     *
     * @return void
     * @access public
     */
    public function addFlashMessageHelper($keyFragment, $severity = \TYPO3\CMS\Core\Messaging\FlashMessage::OK)
    {
        $messageLocaleKey = sprintf(
            'flashmessage.%s.%s',
            strtolower($this->request->getControllerName()),
            $keyFragment
        );
        $localizedMessage = $this->translate($messageLocaleKey);
        $titleLocaleKey = sprintf('%s.title', $messageLocaleKey);
        $localizedTitle = $this->translate($titleLocaleKey);
        $this->addFlashMessage($localizedMessage, $localizedTitle, $severity);
    }

    /**
     * Translate label
     *
     * @param string $key
     * @param array|null $arguments
     *
     * @return string
     * @access protected
     */
    protected function translate(string $key, array $arguments = null): string
    {
        return LocalizationUtility::translate($key, 'supportchat-stats', $arguments) ?? '';
    }

    /**
     * Returns PageRenderer class
     *
     * @return \TYPO3\CMS\Core\Page\PageRenderer
     */
    protected static function getPageRenderer(): PageRenderer
    {
        return GeneralUtility::makeInstance(PageRenderer::class);
    }
}
