{{--
    Isian form tambah/ubah. Dipakai halaman form biasa (admin.crud.form) dan pop-up
    (admin.crud.partials.modal-form, dimuat lewat fetch). Variabel: $cfg, $model, $options, $values.
--}}
@php
    $inputKelas ??= 'w-full bg-white border border-slate-200 focus:border-[#0066FF] rounded-2xl px-4 py-3.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition';
@endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6">
        @foreach ($cfg['fields'] as $name => $f)
            @php
                $type = $f['type'];
                $rules = is_array($f['rules'] ?? null) ? '' : ($f['rules'] ?? '');
                $required = str_contains($rules, 'required')
                    || (! empty($f['required_on_create']) && ! $model->exists);
                $value = old($name, $values[$name] ?? null);
            @endphp

            <div class="mb-5 {{ in_array($f['type'], ['textarea', 'checkboxes', 'checkbox', 'file']) ? 'sm:col-span-2' : '' }}">
                @if ($type !== 'checkbox')
                    <label for="{{ $name }}" class="block text-xs font-bold text-[#0F2A5C] mb-2.5">{{ $f['label'] }} @if ($required)<span class="text-red-500">*</span>@endif</label>
                @endif

                @switch($type)
                    @case('textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="4" class="{{ $inputKelas }}">{{ $value }}</textarea>
                        @break

                    @case('select')
                        <select id="{{ $name }}" name="{{ $name }}" class="{{ $inputKelas }}">
                            <option value="">— Pilih —</option>
                            @foreach ($options[$name] as $k => $label)
                                <option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('checkboxes')
                        <div class="flex flex-col gap-2.5">
                            @foreach ($options[$name] as $k => $label)
                                <label class="flex items-center gap-2.5 text-xs sm:text-[13px] font-medium text-slate-700 cursor-pointer">
                                    <input type="checkbox" class="w-4 h-4 accent-[#0066FF]" name="{{ $name }}[]" value="{{ $k }}"
                                        @checked(in_array((int) $k, array_map('intval', (array) $value), true))>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @break

                    @case('checkbox')
                        <label class="flex items-center gap-2.5 text-xs sm:text-[13px] font-medium text-slate-700 cursor-pointer">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" class="w-4 h-4 accent-[#0066FF]" name="{{ $name }}" value="1" @checked((bool) $value)>
                            {{ $f['label'] }}
                        </label>
                        @break

                    @case('file')
                        <input id="{{ $name }}" type="file" name="{{ $name }}" class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-[#EDF4FC] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-[#0066FF] hover:file:bg-blue-100/80">
                        @if ($model->exists && $model->{$name})
                            <div class="mt-1.5 text-[11px] text-slate-400">Berkas saat ini:
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($model->{$name}) }}" target="_blank" class="font-semibold text-[#0066FF] hover:underline">lihat</a>
                                (unggah berkas baru untuk menggantinya)
                            </div>
                        @endif
                        @break

                    @case('password')
                        <input id="{{ $name }}" type="password" name="{{ $name }}" autocomplete="new-password" class="{{ $inputKelas }}">
                        @break

                    @default
                        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" class="{{ $inputKelas }}">
                @endswitch

                @isset($f['hint']) <div class="mt-1.5 text-[11px] text-slate-400">{{ $f['hint'] }}</div> @endisset
                @error($name) <div class="mt-1.5 text-[11px] font-semibold text-red-600">{{ $message }}</div> @enderror
                <div data-galat="{{ $name }}" class="hidden mt-1.5 text-[11px] font-semibold text-red-600"></div>
                @error($name . '.*') <div class="mt-1.5 text-[11px] font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        @endforeach
        </div>
