<?php

namespace Pzs\Component\Pzs\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class ExhibitTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__pzs_exhibits', 'id', $db);
        $this->setColumnAlias('published', 'state');
    }

    public function bind($array, $ignore = ''): bool
    {
        foreach (['motifs', 'casting_features', 'extra_traits', 'gallery', 'params'] as $jsonField) {
            if (isset($array[$jsonField]) && \is_array($array[$jsonField])) {
                $array[$jsonField] = json_encode(
                    \in_array($jsonField, ['motifs', 'casting_features'], true) ? array_values($array[$jsonField]) : $array[$jsonField],
                    JSON_UNESCAPED_UNICODE
                );
            }
        }

        return parent::bind($array, $ignore);
    }

    public function check(): bool
    {
        parent::check();

        if (trim((string) $this->title) === '') {
            throw new \UnexpectedValueException(Text::_('COM_PZS_ERROR_TITLE_REQUIRED'));
        }

        if (trim((string) $this->alias) === '') {
            $this->alias = $this->title;
        }

        $this->alias = ApplicationHelper::stringURLSafe((string) $this->alias, (string) $this->language);
        if ($this->alias === '') {
            $this->alias = Factory::getDate()->format('Y-m-d-H-i-s');
        }

        foreach (['date_from', 'date_to', 'find_year'] as $intNull) {
            $this->$intNull = ($this->$intNull === '' || $this->$intNull === null) ? null : (int) $this->$intNull;
        }

        foreach (['lat', 'lng', 'dim_h_mm', 'dim_w_mm', 'dim_d_mm', 'weight_g'] as $decNull) {
            $this->$decNull = ($this->$decNull === '' || $this->$decNull === null) ? null : (float) str_replace(',', '.', (string) $this->$decNull);
        }

        foreach (['gallery', 'motifs', 'casting_features', 'extra_traits'] as $jsonCol) {
            if ($this->$jsonCol === '' || $this->$jsonCol === null) {
                $this->$jsonCol = '[]';
            }
        }
        if ($this->params === '' || $this->params === null) {
            $this->params = '{}';
        }

        $now = Factory::getDate()->toSql();
        if (empty($this->created)) {
            $this->created = $now;
        }
        $this->modified = $now;

        return true;
    }
}
