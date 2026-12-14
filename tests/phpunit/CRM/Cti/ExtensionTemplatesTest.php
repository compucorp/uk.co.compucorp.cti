<?php

require_once __DIR__ . '/../../BaseHeadlessTest.php';

/**
 * Runs tests on the registration of the extension's templates folder.
 *
 * @group headless
 */
class CRM_Cti_ExtensionTemplatesTest extends BaseHeadlessTest {

  /**
   * Tests that Smarty can find the settings form template.
   */
  public function testSettingsFormTemplateIsFound() {
    $smarty = CRM_Core_Smarty::singleton();

    $this->assertTrue($smarty->template_exists('CRM/Cti/Form/Settings.tpl'));
  }

}
