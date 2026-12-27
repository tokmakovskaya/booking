<?php

namespace App\Admin\Controllers;

use App\Models\Booking\Business;
use DateTimeZone;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class BusinessController extends CatalogController
{
    protected const MODEL = Business::class;
    protected const RESOURCE = 'businesses';
    protected $title = 'Предприятия';

    protected function columns(Grid $grid): void
    {
        $grid->column('name', 'Предприятие');
        $grid->column('address', 'Адрес');
        $grid->column('phone', 'Телефон');
        $grid->column('timezone', 'Часовой пояс');
    }

    protected function detail($id): Show
    {
        $show = $this->catalogDetail($id);
        $show->field('name', 'Название');
        $show->field('address', 'Адрес');
        $show->field('phone', 'Телефон');
        $show->field('timezone', 'Часовой пояс');
        $show->field('description', 'Описание');

        return $show;
    }

    protected function form(): Form
    {
        $form = $this->catalogForm();
        $form->text('name', 'Название')->rules('required|string|max:150', ['required' => 'Введите название предприятия.']);
        $form->text('address', 'Адрес')->rules('required|string|max:255');
        $form->text('phone', 'Телефон')->rules('required|string|max:32|regex:/^\+?(?:[ ()-]*[0-9]){7,15}[ ()-]*$/');
        $zones = DateTimeZone::listIdentifiers();
        $form->select('timezone', 'Часовой пояс')->options(array_combine($zones, $zones))
            ->default('Europe/Moscow')->rules('required|timezone');
        $form->textarea('description', 'Описание')->rows(4)->rules('nullable|string|max:10000');
        $this->activity($form);

        return $form;
    }
}
