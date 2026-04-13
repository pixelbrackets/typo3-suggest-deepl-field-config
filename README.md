# TYPO3 Suggest DeepL Field Config

[![Version](https://img.shields.io/packagist/v/pixelbrackets/typo3-suggest-deepl-field-config.svg?style=flat-square)](https://packagist.org/packages/pixelbrackets/typo3-suggest-deepl-field-config/)
[![Made With](https://img.shields.io/badge/made_with-php-blue?style=flat-square)](https://gitlab.com/pixelbrackets/typo3-suggest-deepl-field-config#requirements)
[![License](https://img.shields.io/badge/license-gpl--2.0--or--later-blue.svg?style=flat-square)](https://spdx.org/licenses/GPL-2.0-or-later.html)

TYPO3 command suggesting TCA text fields likely missing a DeepL translation configuration.

## Requirements

- PHP >= 8.1
- TYPO3 12.4, 13.4, or 14.0
- Configured DeepL extension [deepltranslate-core](https://packagist.org/packages/web-vision/deepltranslate-core)

## Installation

Packagist Entry https://packagist.org/packages/pixelbrackets/typo3-suggest-deepl-field-config/

```bash
composer require --dev pixelbrackets/typo3-suggest-deepl-field-config
```

## Usage

Run this command periodically after installing extensions or adding new content
blocks to catch any fields that are missing a DeepL `l10n_mode` override.

It prints a ready-to-use TCA override suggestion for each suitable field.

```bash
vendor/bin/typo3 deepl:suggestfieldconfig
```

## Source

https://gitlab.com/pixelbrackets/typo3-suggest-deepl-field-config/

Mirror https://github.com/pixelbrackets/typo3-suggest-deepl-field-config/

## License

GNU General Public License version 2 or later

The GNU General Public License can be found at http://www.gnu.org/copyleft/gpl.html.

## Author

Dan Kleine (<mail@pixelbrackets.de> / [@pixelbrackets](https://pixelbrackets.de))
for [XIMA](https://www.xima.de/)

## Contribution

This script is Open Source, so please use, share, patch, extend or fork it.

Contributions are welcome!
