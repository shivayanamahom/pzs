<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&view=landings'); ?>" method="post" name="adminForm" id="adminForm">
    <table class="table itemList">
        <thead>
            <tr>
                <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                <th class="w-1 text-center"><?php echo Text::_('JSTATUS'); ?></th>
                <th><?php echo Text::_('JGLOBAL_TITLE'); ?></th>
                <th>ЧПУ (URL)</th>
                <th>Правила выборки</th>
                <th class="text-center">В каталоге</th>
                <th class="w-5">ID</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($this->items as $i => $item) :
                $rules = json_decode((string) ($item->filter_rules ?? '{}'), true) ?: [];
                ?>
                <tr>
                    <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                    <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'landings.', true); ?></td>
                    <td>
                        <a href="<?php echo Route::_('index.php?option=com_pzs&task=landing.edit&id=' . (int) $item->id); ?>">
                            <strong><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </a>
                    </td>
                    <td><code>/katalog/<?php echo htmlspecialchars((string) $item->alias, ENT_QUOTES, 'UTF-8'); ?></code></td>
                    <td class="small">
                        <?php
                        $parts = [];
                        foreach ($rules as $k => $v) {
                            $parts[] = htmlspecialchars($k . ': ' . (is_array($v) ? implode(',', $v) : (string) $v), ENT_QUOTES, 'UTF-8');
                        }
                        echo $parts ? implode(' &bull; ', $parts) : '<span class="text-muted">—</span>';
                        ?>
                    </td>
                    <td class="text-center"><?php echo (int) $item->show_in_catalog === 1 ? '✓' : '—'; ?></td>
                    <td><?php echo (int) $item->id; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
