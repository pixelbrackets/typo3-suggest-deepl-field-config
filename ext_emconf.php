<?php

/** @var string $_EXTKEY */
$EM_CONF[$_EXTKEY] = [
    'title' => 'Suggest DeepL Fields',
    'description' => 'Suggests TYPO3 TCA text fields likely missing from DeepL translation configuration',
    'version' => '1.0.0',
    'state' => 'experimental',
    'constraints' => ['depends' => ['typo3' => '12.4.0-14.99.99']],
];
