<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&view=museums'); ?>" method="post" name="adminForm" id="adminForm">
    <table class="table itemList">
        <thead>
            <tr>
                <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                <th class="w-1 text-center"><?php echo Text::_('JSTATUS'); ?></th>
                <th><?php echo Text::_('JGLOBAL_TITLE'); ?></th>
                <th><?php echo Text::_('COM_PZS_FIELD_SHORT_NAME'); ?></th>
                <th><?php echo Text::_('COM_PZS_FIELD_CITY'); ?></th>
                <th class="w-5">ID</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($this->items as $i => $item) : ?>
                <tr>
                    <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                    <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'museums.', true); ?></td>
                    <td>
                        <a href="<?php echo Route::_('index.php?option=com_pzs&task=museum.edit&id=' . (int) $item->id); ?>">
                            <strong><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </a>
                    </td>
                    <td><code><?php echo htmlspecialchars((string) $item->short_name, ENT_QUOTES, 'UTF-8'); ?></code></td>
                    <td><?php echo htmlspecialchars((string) $item->city, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo (int) $item->id; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
