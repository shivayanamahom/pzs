<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;

$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn  = $this->escape($this->state->get('list.direction'));
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&view=publications'); ?>" method="post" name="adminForm" id="adminForm">
    <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>

    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info"><?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?></div>
    <?php else : ?>
        <table class="table itemList">
            <thead>
                <tr>
                    <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                    <th class="w-1 text-center"><?php echo HTMLHelper::_('searchtools.sort', 'JSTATUS', 'a.state', $listDirn, $listOrder); ?></th>
                    <th><?php echo HTMLHelper::_('searchtools.sort', 'COM_PZS_FIELD_AUTHORS', 'a.authors', $listDirn, $listOrder); ?></th>
                    <th class="w-10"><?php echo HTMLHelper::_('searchtools.sort', 'COM_PZS_FIELD_YEAR', 'a.year', $listDirn, $listOrder); ?></th>
                    <th><?php echo HTMLHelper::_('searchtools.sort', 'JGLOBAL_TITLE', 'a.title', $listDirn, $listOrder); ?></th>
                    <th class="w-10">PDF</th>
                    <th class="w-5"><?php echo HTMLHelper::_('searchtools.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) : ?>
                    <tr>
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                        <td class="text-center"><?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'publications.', true); ?></td>
                        <td><?php echo htmlspecialchars((string) $item->authors, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo $item->year ? (int) $item->year : '—'; ?></td>
                        <td>
                            <a href="<?php echo Route::_('index.php?option=com_pzs&task=publication.edit&id=' . (int) $item->id); ?>">
                                <strong><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </a>
                            <?php if (!empty($item->journal)) : ?>
                                <div class="small text-muted"><?php echo htmlspecialchars((string) $item->journal, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo !empty($item->pdf_file) ? '<span class="badge bg-success">PDF</span>' : (!empty($item->doi_url) ? '<span class="badge bg-secondary">URL</span>' : '—'); ?></td>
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
