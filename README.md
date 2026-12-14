[![Tests](https://github.com/compucorp/uk.co.compucorp.cti/actions/workflows/tests.yml/badge.svg)](https://github.com/compucorp/uk.co.compucorp.cti/actions/workflows/tests.yml)

# CiviCRM CTI Event Platform Integration.

## What is CiviCRM CTI Event Platform Integration ?
The CiviCRM CTI Event Platform Integration allows CiviCRM to sync participant record with CTI Platform when a Participant has been registered to the event.

The Extension support registration using CiviCRM Event Registration Page and Webform Registration.

## Requirements
* CiviCRM 5.0 or later, as declared in `info.xml`. The automated tests run on CiviCRM 6.4.1 with PHP 8.3.

### Installation
If this is the first time you use a CiviCRM extension, please see the [CiviCRM extensions documentation](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/) for full instructions on how to install and configure extensions.

You can get the latest release of CiviCRM CTI Event Platform Integration from the [Github repository release page](https://github.com/compucorp/uk.co.compucorp.cti/releases).

Contact info@compucorp.co.uk if you need any assistance with installation.

## Running the tests
The PHPUnit tests are headless tests. They run against an installed CiviCRM site with the extension enabled and `cv` on the `PATH`, and they need a separate, empty test database set in `civicrm.settings.php`:

```php
$GLOBALS['_CV']['TEST_DB_DSN'] = 'mysql://user:password@host:3306/civicrm_test?new_link=true';
```

Then, from the extension directory:

```bash
phpunit9
```

The GitHub Actions workflow in `.github/workflows/tests.yml` builds such a site (Drupal 7 with CiviCRM 6.4.1 on the `compucorp/php-fpm.civicrm:8.3` image, MySQL 8.0) and runs the suite with PHPUnit 9 on every pull request.

## Support
Please contact the following email if you have any question: <hello@compucorp.co.uk>

Paid support for this extension is available, please contact us either via Github or at <hello@compucorp.co.uk>
