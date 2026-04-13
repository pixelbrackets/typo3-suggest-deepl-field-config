<?php

declare(strict_types=1);

namespace Pixelbrackets\SuggestDeeplFields\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Suggests TCA text fields that are likely candidates for DeepL translations
 * but currently not configured for it.
 * Run periodically after installing extensions or adding new content blocks
 * to catch any missing overrides.
 *
 * Usage:
 *   vendor/bin/typo3 deepl:suggestfieldconfig
 */
class SuggestDeeplFieldConfigCommand extends Command
{
    private const TEXT_FIELD_TYPES = ['input', 'text'];

    // eval values that indicate a non-translatable input field (numeric, date, link)
    private const NON_TRANSLATABLE_EVALS = ['int', 'double2', 'num', 'date', 'datetime', 'time', 'timesec'];

    // renderTypes that indicate a non-translatable input field
    private const NON_TRANSLATABLE_RENDER_TYPES = ['inputDateTime', 'inputLink'];

    // Tables that store user-generated content and should never be translated
    private const IGNORED_TABLES = [
        'tx_powermail_domain_model_answer',
    ];

    private const IGNORED_FIELDS = [
        'crdate', 'tstamp', 'cruser_id',
        'hidden', 'deleted', 'starttime', 'endtime',
        'l10n_diffsource', 'l10n_parent', 'l10n_state', 'sys_language_uid',
        't3ver_label',
        'sorting',
        'TSconfig',
        'latitude', 'longitude',
    ];

    protected function configure(): void
    {
        $this->setDescription('Suggest text fields likely missing from DeepL translation configuration');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $issues = $this->findFieldsToSuggest();

        if (empty($issues)) {
            $output->writeln('<info>No issues found. All text fields in translatable tables are DeepL-compatible.</info>');
            return Command::SUCCESS;
        }

        $output->writeln('<comment>Text fields likely missing from DeepL translation configuration:</comment>');
        $output->writeln('');

        foreach ($issues as $table => $fields) {
            $output->writeln('<info>' . $table . '</info>');
            foreach ($fields as $field) {
                $output->writeln('  - ' . $field);
            }
            $output->writeln('');
            $output->writeln('  Suggested TCA override (Configuration/TCA/Overrides/' . $table . '.php):');
            foreach ($fields as $field) {
                $output->writeln('  $GLOBALS[\'TCA\'][\'' . $table . '\'][\'columns\'][\'' . $field . '\'][\'l10n_mode\'] = \'prefixLangTitle\';');
            }
            $output->writeln('');
        }

        return Command::SUCCESS;
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function findFieldsToSuggest(): array
    {
        $issues = [];

        foreach ($GLOBALS['TCA'] as $table => $tableConfig) {
            if (!$this->isTranslatableTable($tableConfig) || in_array($table, self::IGNORED_TABLES, true)) {
                continue;
            }

            foreach ($tableConfig['columns'] ?? [] as $field => $fieldConfig) {
                if (in_array($field, self::IGNORED_FIELDS, true)) {
                    continue;
                }

                $type = $fieldConfig['config']['type'] ?? '';
                $l10nMode = $fieldConfig['l10n_mode'] ?? '';

                if (in_array($type, self::TEXT_FIELD_TYPES, true)
                    && $l10nMode !== 'prefixLangTitle'
                    && $this->isTranslatableField($fieldConfig['config'])
                ) {
                    $issues[$table][] = $field;
                }
            }
        }

        return $issues;
    }

    /**
     * @param array<string, mixed> $fieldConfig
     */
    private function isTranslatableField(array $fieldConfig): bool
    {
        $renderType = $fieldConfig['renderType'] ?? '';
        if (in_array($renderType, self::NON_TRANSLATABLE_RENDER_TYPES, true)) {
            return false;
        }

        $evals = array_map('trim', explode(',', $fieldConfig['eval'] ?? ''));
        return count(array_intersect($evals, self::NON_TRANSLATABLE_EVALS)) === 0;
    }

    /**
     * @param array<string, mixed> $tableConfig
     */
    private function isTranslatableTable(array $tableConfig): bool
    {
        return isset($tableConfig['ctrl']['languageField']);
    }
}
