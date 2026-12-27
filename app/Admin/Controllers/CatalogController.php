<?php

namespace App\Admin\Controllers;

use App\Models\Booking\Business;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use Illuminate\Http\RedirectResponse;

abstract class CatalogController extends AdminController
{
    protected const MODEL = '';
    protected const RESOURCE = '';

    abstract protected function columns(Grid $grid): void;

    protected function grid(): Grid
    {
        $model = static::MODEL;
        $grid = new Grid(new $model());
        $archived = request()->boolean('archived');
        $prefix = 'admin.'.static::RESOURCE;

        if ($archived) {
            $grid->model()->onlyTrashed();
            $grid->disableCreateButton();
        }
        $grid->model()->orderBy('id', 'desc');
        $grid->disableRowSelector();
        $grid->disableActions();
        $grid->disableExport();
        $grid->disableFilter();
        $grid->disableDefineEmptyPage();
        $grid->tools(function ($tools) use ($prefix, $archived) {
            $url = route($prefix.'.index', $archived ? [] : ['archived' => 1]);
            $label = $archived ? '← К списку' : 'Архив';
            $tools->append('<a href="'.e($url).'" class="btn btn-default btn-sm">'.$label.'</a>');
        });
        $grid->column('id', 'ID');
        $this->columns($grid);
        if ($archived) {
            $grid->column('deleted_at', 'В архиве с')->display(fn () => $this->deleted_at->format('d.m.Y H:i'));
        } else {
            $grid->column('is_active', 'Активность')->display(fn ($value) => $value ? 'Да' : 'Нет');
        }
        $grid->column('controls', 'Действия')->display(function () use ($prefix, $archived) {
            return view('admin.catalog.row', ['id' => $this->id, 'prefix' => $prefix, 'archived' => $archived])->render();
        });

        return $grid;
    }

    protected function catalogForm(): Form
    {
        $model = static::MODEL;
        $form = new Form(new $model());
        $form->tools(fn ($tools) => $tools->disableDelete());

        return $form;
    }

    protected function activity(Form $form): void
    {
        $form->radio('is_active', 'Активность')->options([1 => 'Да', 0 => 'Нет'])
            ->default(1)->rules('required|boolean');
    }

    protected function catalogDetail($id): Show
    {
        $model = static::MODEL;
        $show = new Show($model::findOrFail($id));
        $show->panel()->tools(fn ($tools) => $tools->disableDelete());
        $show->field('id', 'ID');
        $show->field('is_active', 'Активность')->as(fn ($value) => $value ? 'Да' : 'Нет');

        return $show;
    }

    protected function businessField(Form $form): void
    {
        $field = $form->select('business_id', 'Предприятие')
            ->options(Business::orderBy('name')->pluck('name', 'id'))
            ->rules('required|integer|exists:businesses,id,deleted_at,NULL');

        if ($form->isEditing()) {
            $model = static::MODEL;
            $parameter = request()->route()->parameterNames()[0];
            $owner = $model::findOrFail(request()->route($parameter))->business_id;
            $field->options(Business::whereKey($owner)->pluck('name', 'id'))
                ->rules('in:'.$owner)->help('После создания предприятие изменить нельзя.');
        } elseif (static::RESOURCE === 'specialists') {
            $field->load('services', route('admin.services.options'));
        }
    }

    public function destroy($id): RedirectResponse
    {
        $model = static::MODEL;
        $model::findOrFail($id)->delete();
        admin_success('Запись перенесена в архив');

        return redirect()->route('admin.'.static::RESOURCE.'.index');
    }

    public function restore($id): RedirectResponse
    {
        $model = static::MODEL;
        $record = $model::onlyTrashed()->findOrFail($id);
        if (!$record instanceof Business && $record->business->trashed()) {
            admin_error('Сначала восстановите предприятие');

            return back();
        }
        $record->restore();
        admin_success('Запись восстановлена');

        return redirect()->route('admin.'.static::RESOURCE.'.index');
    }
}
