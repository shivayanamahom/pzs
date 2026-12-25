<?php

\defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
?>
<form action="<?php echo Route::_('index.php?option=com_pzs&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" enctype="multipart/form-data" name="adminForm" id="publication-form" class="form-validate">
    <?php echo HTMLHelper::_('uitab.startTabSet', 'pzsPubTabs', ['active' => 'general', 'recall' => true]); ?>
    <?php echo HTMLHelper::_('uitab.addTab', 'pzsPubTabs', 'general', Text::_('COM_PZS_TAB_GENERAL')); ?>
        <div class="row">
            <div class="col-lg-8">
                <?php echo $this->form->renderField('title'); ?>
                <?php echo $this->form->renderField('alias'); ?>
                <?php echo $this->form->renderField('authors'); ?>
                <div class="row">
                    <div class="col-md-4"><?php echo $this->form->renderField('year'); ?></div>
                    <div class="col-md-4"><?php echo $this->form->renderField('pub_type'); ?></div>
                    <div class="col-md-4"><?php echo $this->form->renderField('isbn'); ?></div>
                </div>
                <?php echo $this->form->renderField('publisher'); ?>
                <?php echo $this->form->renderField('annotation'); ?>
                <?php echo $this->form->renderField('citation_gost'); ?>
            </div>
            <div class="col-lg-4">
                <?php echo $this->form->renderField('cover_image'); ?>
                <?php echo $this->form->renderField('pdf_file'); ?>
                <?php echo $this->form->renderField('doi_url'); ?>
                <?php echo $this->form->renderField('state'); ?>
            </div>
        </div>
    <?php echo HTMLHelper::_('uitab.endTab'); ?>

    <?php
    $tabSetName = 'pzsPubTabs';
    $entityType = 'publication';
    $item       = $this->item;
    include dirname(__DIR__) . '/_translations.php';
    ?>
    <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

    <?php echo $this->form->renderField('id'); ?>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
