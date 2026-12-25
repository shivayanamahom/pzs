<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&view=sites'); ?>" method="post" name="adminForm" id="adminForm">
    <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>

    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info"><?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?></div>
    <?php else : ?>
        <table class="table itemList">
            <thead>
                <tr>
                    <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                    <th class="w-1 text-center"><?php echo Text::_('JSTATUS'); ?></th>
                    <th><?php echo Text::_('JGLOBAL_TITLE'); ?></th>
                    <th><?php echo Text::_('COM_PZS_FIELD_SITE_TYPE'); ?></th>
                    <th><?php echo Text::_('COM_PZS_FIELD_RIVER_BASIN'); ?></th>
                    <th>Координаты</th>
                    <th>Экспонатов</th>
                    <th class="w-5">ID</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) : ?>
                    <tr>
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                        <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'sites.', true); ?></td>
                        <td>
                            <a href="<?php echo Route::_('index.php?option=com_pzs&task=site.edit&id=' . (int) $item->id); ?>">
                                <strong><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </a>
                            <div class="small text-muted"><?php echo htmlspecialchars(trim($item->region . ($item->district ? ', ' . $item->district : '')), ENT_QUOTES, 'UTF-8'); ?></div>
                        </td>
                        <td><?php echo Text::_('COM_PZS_SITE_' . strtoupper((string) $item->site_type)); ?></td>
                        <td><?php echo htmlspecialchars((string) $item->river_basin, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><code><?php echo ($item->lat !== null && $item->lng !== null) ? $item->lat . ', ' . $item->lng : '—'; ?></code></td>
                        <td><span class="badge bg-secondary"><?php echo (int) $item->exhibits_count; ?></span></td>
                        <td><?php echo (int) $item->id; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php echo $this->pagination->getListFooter(); ?>
    <?php endif; ?>

    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
