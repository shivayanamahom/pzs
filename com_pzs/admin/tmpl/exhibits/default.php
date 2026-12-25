<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Pzs\Component\Pzs\Administrator\Helper\CompletenessHelper;

$root = rtrim(Uri::root(), '/') . '/';
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&view=exhibits'); ?>" method="post" name="adminForm" id="adminForm">
    <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>

    <?php if (empty($this->items)) : ?>
        <div class="alert alert-info">
            <span class="icon-info-circle" aria-hidden="true"></span>
            <?php echo Text::_('JGLOBAL_NO_MATCHING_RESULTS'); ?>
        </div>
    <?php else : ?>
        <table class="table itemList">
            <thead>
                <tr>
                    <td class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></td>
                    <th class="w-1 text-center"><?php echo Text::_('JSTATUS'); ?></th>
                    <th class="w-5"><?php echo Text::_('COM_PZS_FIELD_MAIN_IMAGE'); ?></th>
                    <th><?php echo Text::_('JGLOBAL_TITLE'); ?></th>
                    <th class="w-10 d-none d-md-table-cell"><?php echo Text::_('COM_PZS_FIELD_CATALOG_CODE'); ?></th>
                    <th class="w-15 d-none d-lg-table-cell"><?php echo Text::_('COM_PZS_FIELD_CULTURE'); ?></th>
                    <th class="w-15 d-none d-lg-table-cell"><?php echo Text::_('COM_PZS_FIELD_SITE'); ?></th>
                    <th class="w-10 d-none d-xl-table-cell"><?php echo Text::_('COM_PZS_FIELD_DATING_LABEL'); ?></th>
                    <th class="w-15 d-none d-md-table-cell"><?php echo Text::_('COM_PZS_COL_COMPLETENESS'); ?></th>
                    <th class="w-5 d-none d-md-table-cell">ID</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) :
                    $comp = CompletenessHelper::evaluate($item);
                    ?>
                    <tr>
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, $item->id); ?></td>
                        <td class="text-center">
                            <?php echo HTMLHelper::_('jgrid.published', $item->state, $i, 'exhibits.', true); ?>
                        </td>
                        <td>
                            <?php if (!empty($item->main_image)) :
                                $img = ltrim((string) strtok((string) $item->main_image, '#'), '/');
                                ?>
                                <img src="<?php echo htmlspecialchars($root . $img, ENT_QUOTES, 'UTF-8'); ?>" alt="" style="width: 44px; height: 44px; object-fit: contain; background: #0d1719; border-radius: 4px;">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo Route::_('index.php?option=com_pzs&task=exhibit.edit&id=' . (int) $item->id); ?>">
                                <strong><?php echo htmlspecialchars((string) $item->title, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </a>
                            <?php if (!empty($item->category_title)) : ?>
                                <div class="small text-muted"><?php echo htmlspecialchars((string) $item->category_title, ENT_QUOTES, 'UTF-8'); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="d-none d-md-table-cell"><code><?php echo htmlspecialchars((string) $item->catalog_code, ENT_QUOTES, 'UTF-8'); ?></code></td>
                        <td class="d-none d-lg-table-cell">
                            <?php if (!empty($item->culture_title)) : ?>
                                <span class="badge" style="background: <?php echo htmlspecialchars((string) ($item->culture_color ?: '#6c757d'), ENT_QUOTES, 'UTF-8'); ?>; color: #070d0e;">
                                    <?php echo htmlspecialchars((string) $item->culture_title, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="d-none d-lg-table-cell"><?php echo htmlspecialchars((string) ($item->site_title ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="d-none d-xl-table-cell"><?php echo htmlspecialchars((string) $item->dating_label, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="d-none d-md-table-cell">
                            <span class="badge <?php echo htmlspecialchars($comp['badge_class'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($comp['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            <?php if (!empty($comp['missing_labels'])) : ?>
                                <div class="small text-muted mt-1">
                                    <?php echo htmlspecialchars(Text::sprintf('COM_PZS_COMPLETENESS_MISSING_LIST', implode(', ', $comp['missing_labels'])), ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($comp['note'] !== '') : ?>
                                <div class="small text-info mt-1">
                                    <span class="icon-comment" aria-hidden="true"></span>
                                    <?php echo htmlspecialchars($comp['note'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($comp['source_url'] !== '') : ?>
                                <div class="small mt-1">
                                    <a href="<?php echo htmlspecialchars($comp['source_url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php echo Text::_('COM_PZS_COMPLETENESS_SOURCE_LINK'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="d-none d-md-table-cell"><?php echo (int) $item->id; ?></td>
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
