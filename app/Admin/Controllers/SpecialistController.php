<?php

namespace App\Admin\Controllers;

use App\Models\Booking\Service;
use App\Models\Booking\Specialist;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

class SpecialistController extends CatalogController
{
    protected const MODEL = Specialist::class;
    protected const RESOURCE = 'specialists';
    protected $title = 'Специалисты';

    protected function columns(Grid $grid): void
    {
        $grid->model()->with('services');
        $grid->column('name', 'Имя');
        $grid->column('business.name', 'Предприятие');
        $grid->column('position', 'Должность');
        $grid->column('services', 'Услуги')->display(fn ($rows) => e(collect($rows)->pluck('name')->join(', ')));
    }

    protected function detail($id): Show
    {
        $show = $this->catalogDetail($id);
        $show->field('business.name', 'Предприятие');
        $show->field('name', 'Имя');
        $show->field('position', 'Должность');
        $show->field('bio', 'О специалисте');
        $show->field('services', 'Услуги')->as(fn ($rows) => collect($rows)->pluck('name')->join(', '));

        return $show;
    }

    protected function form(): Form
    {
        $form = $this->catalogForm();
        $this->businessField($form);
        $form->text('name', 'Имя')->rules('required|string|max:150');
        $form->text('position', 'Должность')->rules('required|string|max:120');
        $form->textarea('bio', 'О специалисте')->rows(4)->rules('nullable|string|max:10000');

        $business = $form->isEditing()
            ? Specialist::findOrFail(request()->route('specialist'))->business_id
            : (int) old('business_id', request()->integer('business_id'));
        $options = Service::where('business_id', $business)->orderBy('name')->pluck('name', 'id');
        $form->multipleSelect('services', 'Услуги')->options($options)
            ->help('Выберите предприятие, затем одну или несколько услуг.')
            ->rules(['array', function ($attribute, $values, $fail) use ($options) {
                foreach ((array) $values as $value) {
                    if ($value !== null && $value !== '' && (!is_numeric($value) || !$options->has($value))) {
                        $fail('Выберите услуги указанного предприятия.');
                        return;
                    }
                }
            }]);
        $this->activity($form);

        return $form;
    }
}
