<x-layouts.admin title="Form options">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-white">Form options</h1>
        <p class="mt-1 text-sm text-slate-400">The checkboxes shown in the "Company service application" and "Research collaboration" forms. Add, rename, reorder or hide options; changes show on the site at once. Visitors' answers are saved with the lead.</p>
    </div>
    @if(session('status'))<div class="mb-4 rounded-lg bg-green-900/40 border border-green-700 px-4 py-3 text-sm text-green-300">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="mb-4 rounded-lg bg-red-900/40 border border-red-700 px-4 py-3 text-sm text-red-300">{{ $errors->first() }}</div>@endif

    @foreach($groups as $key => $group)
    <div class="card-panel mb-8 p-4 overflow-x-auto">
        <h2 class="mb-1 text-base font-semibold text-white">{{ $group['title'] }}</h2>
        @if($key === 'collaboration')
        <p class="mb-4 text-xs text-slate-500">The "Lab programmes of interest" checkboxes of this form come from Admin → Programs: every published program appears there automatically.</p>
        @else
        <div class="mb-4"></div>
        @endif

        <table class="min-w-full text-sm text-slate-300">
            <thead class="text-left text-xs uppercase text-slate-400"><tr>
                <th class="px-2 py-2">English *</th><th class="px-2 py-2">Deutsch</th><th class="px-2 py-2">العربية</th><th class="px-2 py-2">Order</th><th class="px-2 py-2">Shown</th><th class="px-2 py-2"></th>
            </tr></thead>
            <tbody>
            @foreach($group['items'] as $option)
                <tr class="border-t border-slate-800">
                    <form id="opt-{{ $option->id }}" method="POST" action="{{ route('admin.form-options.update', $option) }}">@csrf @method('PUT')</form>
                    <td class="px-2 py-2"><input form="opt-{{ $option->id }}" type="text" name="label_en" value="{{ $option->label_en }}" required class="w-full min-w-[150px] rounded border-slate-700 bg-slate-900 px-2 py-1 text-sm text-white"></td>
                    <td class="px-2 py-2"><input form="opt-{{ $option->id }}" type="text" name="label_de" value="{{ $option->label_de }}" class="w-full min-w-[150px] rounded border-slate-700 bg-slate-900 px-2 py-1 text-sm text-white"></td>
                    <td class="px-2 py-2"><input form="opt-{{ $option->id }}" type="text" name="label_ar" value="{{ $option->label_ar }}" dir="rtl" class="w-full min-w-[150px] rounded border-slate-700 bg-slate-900 px-2 py-1 text-sm text-white"></td>
                    <td class="px-2 py-2"><input form="opt-{{ $option->id }}" type="number" name="sort_order" value="{{ $option->sort_order }}" min="0" class="w-20 rounded border-slate-700 bg-slate-900 px-2 py-1 text-sm text-white"></td>
                    <td class="px-2 py-2"><input form="opt-{{ $option->id }}" type="checkbox" name="is_active" value="1" @checked($option->is_active)></td>
                    <td class="px-2 py-2 whitespace-nowrap">
                        <button form="opt-{{ $option->id }}" type="submit" class="btn-primary text-xs">Save</button>
                        <button form="del-{{ $option->id }}" type="submit" class="ml-2 text-xs text-red-400 hover:text-red-300" onclick="return confirm('Delete this option?')">Delete</button>
                        <form id="del-{{ $option->id }}" method="POST" action="{{ route('admin.form-options.destroy', $option) }}">@csrf @method('DELETE')</form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <form method="POST" action="{{ route('admin.form-options.store') }}" class="mt-5 grid gap-3 border-t border-slate-800 pt-4 md:grid-cols-5">
            @csrf
            <input type="hidden" name="group" value="{{ $key }}">
            <input type="text" name="label_en" placeholder="New option (English) *" required class="rounded border-slate-700 bg-slate-900 px-2 py-2 text-sm text-white">
            <input type="text" name="label_de" placeholder="Deutsch" class="rounded border-slate-700 bg-slate-900 px-2 py-2 text-sm text-white">
            <input type="text" name="label_ar" placeholder="العربية" dir="rtl" class="rounded border-slate-700 bg-slate-900 px-2 py-2 text-sm text-white">
            <input type="number" name="sort_order" placeholder="Order (optional)" min="0" class="rounded border-slate-700 bg-slate-900 px-2 py-2 text-sm text-white">
            <button type="submit" class="btn-primary text-sm">+ Add option</button>
        </form>
    </div>
    @endforeach
</x-layouts.admin>
