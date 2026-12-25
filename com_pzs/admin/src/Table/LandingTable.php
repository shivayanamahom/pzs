<?php

namespace Pzs\Component\Pzs\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class LandingTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__pzs_landings', 'id', $db);
        $this->setColumnAlias('published', 'state');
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

        if (\is_array($this->filter_rules)) {
            $this->filter_rules = json_encode($this->filter_rules, JSON_UNESCAPED_UNICODE);
        } elseif ($this->filter_rules === '' || $this->filter_rules === null) {
            $this->filter_rules = '{}';
        }

        if (empty($this->created)) {
            $this->created = Factory::getDate()->toSql();
        }
        $this->modified = Factory::getDate()->toSql();

        return true;
    }
}
