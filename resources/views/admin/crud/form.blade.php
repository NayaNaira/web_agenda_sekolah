@extends('layouts.app')
@section('title', ($model->exists ? 'Ubah ' : 'Tambah ') . $cfg['title'])
@section('content')
    <h1>{{ $model->exists ? 'Ubah' : 'Tambah' }} {{ $cfg['title'] }}</h1>

    @if ($errors->any())
        <div class="alert error">Periksa kembali isian yang ditandai.</div>
    @endif

    <form method="POST" class="card form"
          action="{{ $model->exists
              ? route('admin.crud.update', [$resource, $model->getKey()])
              : route('admin.crud.store', $resource) }}"
          @if ($hasFile) enctype="multipart/form-data" @endif>
        @csrf
        @if ($model->exists) @method('PUT') @endif

        @foreach ($cfg['fields'] as $name => $f)
            @php
                $type = $f['type'];
                $rules = is_array($f['rules'] ?? null) ? '' : ($f['rules'] ?? '');
                $required = str_contains($rules, 'required')
                    || (! empty($f['required_on_create']) && ! $model->exists);
                $value = old($name, $values[$name] ?? null);
            @endphp

            <div class="field">
                @if ($type !== 'checkbox')
                    <label for="{{ $name }}">{{ $f['label'] }} @if ($required)<span class="req">*</span>@endif</label>
                @endif

                @switch($type)
                    @case('textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="4">{{ $value }}</textarea>
                        @break

                    @case('select')
                        <select id="{{ $name }}" name="{{ $name }}">
                            <option value="">— Pilih —</option>
                            @foreach ($options[$name] as $k => $label)
                                <option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('checkboxes')
                        <div class="checks">
                            @foreach ($options[$name] as $k => $label)
                                <label class="check">
                                    <input type="checkbox" name="{{ $name }}[]" value="{{ $k }}"
                                        @checked(in_array((int) $k, array_map('intval', (array) $value), true))>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @break

                    @case('checkbox')
                        <label class="check">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1" @checked((bool) $value)>
                            {{ $f['label'] }}
                        </label>
                        @break

                    @case('file')
                        <input id="{{ $name }}" type="file" name="{{ $name }}">
                        @if ($model->exists && $model->{$name})
                            <div class="hint">Berkas saat ini:
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($model->{$name}) }}" target="_blank">lihat</a>
                                (unggah berkas baru untuk menggantinya)
                            </div>
                        @endif
                        @break

                    @case('password')
                        <input id="{{ $name }}" type="password" name="{{ $name }}" autocomplete="new-password">
                        @break

                    @default
                        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}">
                @endswitch

                @isset($f['hint']) <div class="hint">{{ $f['hint'] }}</div> @endisset
                @error($name) <div class="err">{{ $message }}</div> @enderror
                @error($name . '.*') <div class="err">{{ $message }}</div> @enderror
            </div>
        @endforeach

        <div class="buttons">
            <button class="btn primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('admin.crud.index', $resource) }}">Batal</a>
        </div>
    </form>
@endsection
