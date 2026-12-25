<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" name="adminForm" id="culture-form" class="form-validate">
    <?php echo HTMLHelper::_('uitab.startTabSet', 'pzsCultureTabs', ['active' => 'general', 'recall' => true]); ?>
    <?php echo HTMLHelper::_('uitab.addTab', 'pzsCultureTabs', 'general', Text::_('COM_PZS_TAB_GENERAL')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('title'); ?>
                <?php echo $this->form->renderField('alias'); ?>
                <?php echo $this->form->renderField('areal'); ?>
                <?php echo $this->form->renderField('summary'); ?>
                <?php echo $this->form->renderField('metalwork_traits'); ?>
                <?php echo $this->form->renderField('description'); ?>
                <?php echo $this->form->renderField('article_ids'); ?>
            </div>
            <div class="col-lg-4">
                <?php echo $this->form->renderField('image'); ?>
                <?php echo $this->form->renderField('dating_label'); ?>
                <?php echo $this->form->renderField('date_from'); ?>
                <?php echo $this->form->renderField('date_to'); ?>
                <?php echo $this->form->renderField('color_hex'); ?>
                <?php echo $this->form->renderField('ordering'); ?>
                <?php echo $this->form->renderField('state'); ?>
                <?php echo $this->form->renderField('language'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php echo HTMLHelper::_('uitab.addTab', 'pzsCultureTabs', 'seo', Text::_('COM_PZS_TAB_PUBLISHING')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('metatitle'); ?>
                <?php echo $this->form->renderField('metadesc'); ?>
                <?php echo $this->form->renderField('metakey'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php
    $tabSetName = 'pzsCultureTabs';
    $entityType = 'culture';
    $item       = $this->item;
    include dirname(__DIR__) . '/_translations.php';
    ?>
    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <?php echo $this->form->renderField('id'); ?>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
