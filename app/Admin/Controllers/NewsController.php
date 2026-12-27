<?php

namespace App\Admin\Controllers;

use App\Models\Booking\Business;
use App\Models\News;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Illuminate\Support\Carbon;

class NewsController extends AdminController
{
    protected $title = 'Новости';

    protected function grid(): Grid
    {
        $grid = new Grid(new News);
        $grid->model()->with('business')->orderBy('id', 'desc');
        $grid->column('id', 'ID')->sortable();
        $grid->column('business_id', 'Источник')->display(function () {
            return e($this->business?->name ?? 'Платформа Booking');
        });
        $grid->column('title', 'Заголовок');
        $grid->column('is_active', 'Активна')->display(fn ($value) => $value ? 'Да' : 'Нет');
        $formatDate = fn ($date) => $date ? Carbon::parse($date)->format('d.m.Y H:i') : '—';
        $grid->column('created_at', 'Создана')->display($formatDate);
        $grid->column('updated_at', 'Изменена')->display($formatDate);
        $grid->column('deleted_at', 'Удалена')->display($formatDate);

        return $grid;
    }

    protected function detail($id): Show
    {
        $show = new Show(News::findOrFail($id));
        $show->field('id', 'ID');
        $show->field('business_id', 'Источник')->as(function () {
            return $this->business?->name ?? 'Платформа Booking';
        });
        $show->field('title', 'Заголовок');
        $show->field('preview', 'Анонс');
        $show->field('content', 'Текст новости');
        $show->field('is_active', 'Активна')->as(fn ($value) => $value ? 'Да' : 'Нет');
        $show->field('published_at', 'Дата публикации');
        $show->field('created_at', 'Создана');
        $show->field('updated_at', 'Изменена');
        $show->field('deleted_at', 'Удалена');

        return $show;
    }

    protected function form(): Form
    {
        $form = new Form(new News);
        $form->select('business_id', 'Предприятие')
            ->options(Business::withTrashed()->orderBy('name')->get()->mapWithKeys(fn ($business) => [
                $business->id => $business->name.' · '.$business->address.($business->trashed() ? ' (архив)' : ''),
            ]))
            ->placeholder('Платформа Booking')
            ->rules('nullable|integer|exists:businesses,id')
            ->help('Оставьте поле пустым для общей новости. Новости скрытых и архивных предприятий не публикуются.');
        $form->text('title', 'Заголовок')->rules('required|string|max:255');
        $form->textarea('preview', 'Анонс')->rows(3)->rules('required|string|max:10000');
        $form->textarea('content', 'Текст новости')->rows(9)->rules('required|string');
        $form->radio('is_active', 'Активна')->options([1 => 'Да', 0 => 'Нет'])
            ->default(0)->rules('required|boolean');
        $form->datetime('published_at', 'Дата публикации')
            ->rules('required_if:is_active,1|nullable|date')
            ->help('Время UTC. Активная новость появится на сайте с указанной даты.');

        return $form;
    }
}
