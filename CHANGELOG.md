# Change Log

## [v1.1.0](https://github.com/ubleipzig/tx-supportchat-stats/tree/1.1.0)

[Full Changelog](https://github.com/ubleipzig/tx-supportchat-stats/compare/1.0.0...1.1.0)

* adjusts compatibility up to typo3 v11, remove support of v9
* removes deprecated global variable TYPO3_MODE [92947](https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/11.0/Deprecation-92947-DeprecateTYPO3_MODEAndTYPO3_REQUESTTYPEConstants.html)
* replacing ViewInterface [95222](https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/11.5/Deprecation-95222-ExtbaseViewInterface.html)
* introducing of concept of [Backend Template View](https://docs.typo3.org/m/typo3/reference-coreapi/11.5/en-us/ExtensionArchitecture/HowTo/BackendModule/BackendModulesWithExtbase/BackendTemplateViewWithExtbase.html#backend-template-view-extbase)
* adjusts method of class PageRenderer to Typo3 v11 and marked it as deprecated
* bugfixes possible negative array keys at _Classes\Controller\ChatsController_

## [v1.0.0](https://github.com/ubleipzig/tx-supportchat-stats/tree/1.0.0)

[Full Changelog](https://github.com/ubleipzig/tx-supportchat-stats/compare/0.1.2...1.0.0)

* publish first major release Changes to _stable_ version
* adjusts compatibility up to typo3 v10 
* replaced deprecated global variable TYPO3_version by alternative method at _Controller\StatsController_ due to [90007](https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/10.3/Deprecation-90007-GlobalConstantsTYPO3_versionAndTYPO3_branch.html#deprecation-90007-global-constants-typo3-version-and-typo3-branch)

## [v0.1.2](https://github.com/ubleipzig/tx-supportchat-stats/tree/0.1.2)

[Full Changelog](https://github.com/ubleipzig/tx-supportchat-stats/compare/0.1.1...0.1.2)

* **Fixes:** 
  * fixes deprecated @inject annotation cmp. [82869](https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/9.0/Feature-82869-ReplaceInjectWithTYPO3CMSExtbaseAnnotationInject.html)
  * fixes getting module name due to empty GET parameter 'M'
    * add new static method _getModuleName_ at _Classes/Controller/StatsController.php_

## [v0.1.1](https://github.com/ubleipzig/tx-supportchat-stats/tree/0.1.1)

[Full Changelog](https://github.com/ubleipzig/tx-supportchat-stats/compare/0.1.0...0.1.0)

* **Improvement:** Display notice if no data available for chat history

## [v0.1.0](https://github.com/ubleipzig/tx-supportchat-stats/tree/0.1.0)

* **Add:** Chat history
    * Displays chat protocols
    * Linking via paging and table of chats sorted by day and attendees
* **Add:** Chats statistic
    * View for chats per year, month, weekday and hour
    * Period selecting for view of chat per month, weekday and hour
