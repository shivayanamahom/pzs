<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" name="adminForm" id="museum-form" class="form-validate">
    <?php echo HTMLHelper::_('uitab.startTabSet', 'pzsMuseumTabs', ['active' => 'general', 'recall' => true]); ?>
    <?php echo HTMLHelper::_('uitab.addTab', 'pzsMuseumTabs', 'general', Text::_('COM_PZS_TAB_GENERAL')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('title'); ?>
                <?php echo $this->form->renderField('alias'); ?>
                <?php echo $this->form->renderField('short_name'); ?>
                <?php echo $this->form->renderField('city'); ?>
                <?php echo $this->form->renderField('website'); ?>
            </div>
            <div class="col-lg-4">
                <?php echo $this->form->renderField('state'); ?>
                <?php echo $this->form->renderField('language'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>
    <?php
    $tabSetName = 'pzsMuseumTabs';
    $entityType = 'museum';
    $item       = $this->item;
    include dirname(__DIR__) . '/_translations.php';
    ?>
    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <?php echo $this->form->renderField('id'); ?>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
