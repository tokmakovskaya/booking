<?php

namespace App\Admin\Controllers;

use App\Models\Booking\Service;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends CatalogController
{
    protected const MODEL = Service::class;
    protected const RESOURCE = 'services';
    protected $title = 'Услуги';

    public function options(Request $request): JsonResponse
    {
        $request->validate(['q' => 'nullable|integer']);

        return response()->json(Service::where('business_id', $request->integer('q'))
            ->orderBy('name')->get(['id', 'name as text']));
    }

    protected function columns(Grid $grid): void
    {
        $grid->column('name', 'Услуга');
        $grid->column('business.name', 'Предприятие');
        $grid->column('duration_minutes', 'Минуты');
        $grid->column('price', 'Цена, ₽');
    }

    protected function detail($id): Show
    {
        $show = $this->catalogDetail($id);
        $show->field('business.name', 'Предприятие');
        $show->field('name', 'Название');
        $show->field('duration_minutes', 'Длительность, мин');
        $show->field('price', 'Цена, ₽');
        $show->field('description', 'Описание');
        $show->field('specialists', 'Специалисты')->as(fn ($rows) => collect($rows)->pluck('name')->join(', '));

        return $show;
    }

    protected function form(): Form
    {
        $form = $this->catalogForm();
        $this->businessField($form);
        $form->text('name', 'Название')->rules('required|string|max:150', ['required' => 'Введите название услуги.']);
        $form->number('duration_minutes', 'Длительность, мин')->min(1)->max(65535)
            ->rules('required|integer|between:1,65535');
        $form->text('price', 'Цена, ₽')->rules('required|numeric|decimal:0,2|between:0,99999999.99')
            ->help('Например, 1500 или 1500.50');
        $form->textarea('description', 'Описание')->rows(4)->rules('nullable|string|max:10000');
        $this->activity($form);

        return $form;
    }
}
