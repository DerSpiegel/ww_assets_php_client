# A PHP client for WoodWing Assets 6

[WoodWing Assets](https://www.woodwing.com/en/products/woodwing-assets) is a DAM (Digital Asset Management) system.
This PHP client library uses its [REST API](https://helpcenter.woodwing.com/hc/en-us/sections/360008455892-APIs-REST).

This is not an official library supplied by the WoodWing vendor. 
It has been developed during the WoodWing Assets implementation at the German [SPIEGEL Gruppe](https://www.spiegelgruppe.de), 2019-2020.

## Functionality

* [API login](https://helpcenter.woodwing.com/hc/en-us/articles/360041851192-Assets-Server-REST-API-API-login)
* [Search](https://helpcenter.woodwing.com/hc/en-us/articles/360041851432-Assets-Server-REST-API-search): `SearchRequest`
* [Browse](https://helpcenter.woodwing.com/hc/en-us/articles/360042268711-Assets-Server-REST-API-browse): `BrowseRequest`
* [Create](https://helpcenter.woodwing.com/hc/en-us/articles/360042268771-Assets-Server-REST-API-create): `CreateRequest`
* [Update](https://helpcenter.woodwing.com/hc/en-us/articles/360042268971-Assets-Server-REST-API-update-check-in): `UpdateRequest`
* [Update bulk](https://helpcenter.woodwing.com/hc/en-us/articles/360042268991-Assets-Server-REST-API-updatebulk): `UpdateBulkRequest`
* [Copy asset](https://helpcenter.woodwing.com/hc/en-us/articles/360042268731-Assets-Server-REST-API-copy): `CopyAssetRequest`
* [Move / rename](https://helpcenter.woodwing.com/hc/en-us/articles/360042268891-Assets-Server-REST-API-move-rename): `MoveRequest`
* [Remove](https://helpcenter.woodwing.com/hc/en-us/articles/360041851352-Assets-Server-REST-API-remove): `RemoveRequest`
* [Create relation](https://helpcenter.woodwing.com/hc/en-us/articles/360042268751-Assets-Server-REST-API-create-relation): `CreateRelationRequest`  
* Create folder: `CreateFolderRequest`
* Get folder metadata: `GetFolderRequest`
* Update folder metadata: `UpdateFolderRequest`

## Installation

Use [Composer](https://getcomposer.org/) to add this library your project’s composer.json file:

```
$ composer require der-spiegel/ww-assets-client
```

## Quick test 

Here’s how to do a quick test, starting from scratch with a new project (Docker required):

### Install dependencies using Composer

```
$ mkdir MyExample && cd MyExample
$ docker run --rm --interactive --tty \
  --volume $PWD:/app \
  --volume ${COMPOSER_HOME:-$HOME/.composer}:/tmp \
  composer/composer require der-spiegel/ww-assets-client monolog/monolog
```

### Copy and edit the example script

`$ cp vendor/der-spiegel/ww-assets-client/UsageExample.php MyExample.php`

Edit your copy, setting the correct Assets URL, username (API user preferred) and password in this section:

```php
$assetsConfig = AssetsConfig::create(
    'https://assets.example.com/', // Assets URL (without app/ or services/ postfix)
    'username',                    // Assets user name (API user preferred)
    'password'                     // That user's password
);
```

The example script performs a simple search across all assets (visible for that user)
and returns the first 50 asset IDs – you can leave it as is for a first test:

```php
$assetsClient = new AssetsClient($assetsConfig, $logger); // Create client

$request = new SearchRequest($assetsClient,               // Create search request
        q: '',                                            // Assets query
        metadataToReturn: ['']                            // Metadata fields to return
);

$response = $request();                                   // Perform search

foreach ($response->hits as $assetResponse) {             // Loop through results
    echo $assetResponse->id . "\n";                       // Access asset metadata
}
```

### Then run your copy

```
$ docker run -it --rm --name assets-client-example \
  --volume "$PWD":/usr/src/myapp --workdir /usr/src/myapp \
  php:cli php MyExample.php
```

## Development

### Building the Docker image

To run the tests, first you need to build the Docker image:

```
$ docker build -t ww-assets-client-php .
```

### Running static code analysis

After building the Docker image, run PHPStan like this:

```
$ docker run -it --rm \
  --volume "$PWD":/usr/src/myapp --workdir /usr/src/myapp \
  ww-assets-client-php php ./vendor/bin/phpstan analyse
```

### Running unit tests

Unit tests do not interact with an Assets server. You can always run them safely.

After building the Docker image, run the unit tests like this:

```
$ docker run -it --rm \
  --volume "$PWD":/usr/src/myapp --workdir /usr/src/myapp \
  ww-assets-client-php ./vendor/bin/phpunit tests/Unit
```

### Configuration for integration tests

Integration tests need an Assets server to perform real REST API requests against.
To run them, you need to configure the Assets server first.

WARNING:
The Assets Client’s unit tests will create, modify and delete data on the Assets server you specify in your configuration!
DO NOT configure a production system here – make sure to use a test/development server for testing!

First, create a copy of the example configuration file `phpunit.xml.dist`, name it `phpunit.xml` and open it in your editor:

```
$ cp phpunit.xml.dist phpunit.xml
$ vi phpunit.xml
```

In `phpunit.xml`, enter your Assets development server’s URL, username and password inside the `value` attributes in these lines:

```
<const name="ASSETS_URL" value="https://assets-test.example.com"/>
<const name="ASSETS_USERNAME" value="username"/>
<const name="ASSETS_PASSWORD" value="password"/>
```

And specify an Assets folder that the Assets Client integration tests can use for creating, modifying and deleting test data:

```
<const name="ASSETS_TESTS_FOLDER" value="/Danger Zone"/>
```

### Running integration tests

Once the configuration is finished, you run the integration tests like this:

```
$ docker run -it --rm \
  --volume "$PWD":/usr/src/myapp --workdir /usr/src/myapp \
  ww-assets-client-php ./vendor/bin/phpunit tests/Integration
```

## Authors

* [Tim Strehle](https://github.com/tistre) - https://www.strehle.de/tim/
* [Luís Ferreira](https://github.com/lcpaf)

## License

This library is licensed under the MIT License - see the `LICENSE` file for details.
