<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormOption;
use Illuminate\Http\Request;

class FormOptionController extends Controller
{
    public function index()
    {
        $groups = [];
        foreach (FormOption::GROUPS as $key => $title) {
            $groups[$key] = [
                'title' => $title,
                'items' => FormOption::group($key)->orderBy('sort_order')->orderBy('id')->get(),
            ];
        }
        return view('admin.form-options.index', compact('groups'));
    }

    protected function rules(): array
    {
        return [
            'group'      => ['required', 'in:' . implode(',', array_keys(FormOption::GROUPS))],
            'label_en'   => ['required', 'string', 'max:190'],
            'label_de'   => ['nullable', 'string', 'max:190'],
            'label_ar'   => ['nullable', 'string', 'max:190'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['sort_order'] = (int) ($data['sort_order'] ?? (FormOption::group($data['group'])->max('sort_order') + 10));
        $data['is_active']  = true;
        FormOption::create($data);

        return redirect()->route('admin.form-options.index')->with('status', 'Option added.');
    }

    public function update(Request $request, FormOption $form_option)
    {
        $rules = $this->rules();
        unset($rules['group']);
        $data = $request->validate($rules);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active']  = $request->boolean('is_active');
        $form_option->update($data);

        return redirect()->route('admin.form-options.index')->with('status', 'Option saved.');
    }

    public function destroy(FormOption $form_option)
    {
        $form_option->delete();

        return redirect()->route('admin.form-options.index')->with('status', 'Option deleted.');
    }
}
