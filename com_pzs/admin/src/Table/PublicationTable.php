<?php

namespace Pzs\Component\Pzs\Administrator\Table;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\ApplicationHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

class PublicationTable extends Table
{
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct('#__pzs_publications', 'id', $db);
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

        $this->alias = ApplicationHelper::stringURLSafe((string) $this->alias);
        if ($this->alias === '') {
            $this->alias = Factory::getDate()->format('Y-m-d-H-i-s');
        }

        $this->year = ($this->year === '' || $this->year === null) ? null : (int) $this->year;

        if (empty($this->created)) {
            $this->created = Factory::getDate()->toSql();
        }
        $this->modified = Factory::getDate()->toSql();

        return true;
    }
}
