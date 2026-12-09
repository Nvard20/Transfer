{{-- Three inputs: {prefix}_hy, {prefix}_en, {prefix}_ru. Needs $values (array) and $prefix --}}
@php($prefix = $prefix ?? 'name')
@php($labels = $labels ?? ['nameHy', 'nameEn', 'nameRu'])
@php($required = $required ?? true)
<div class="field span-2">
    <label for="{{ $prefix }}_hy" data-i18n="{{ $labels[0] }}"></label>
    <input type="text" id="{{ $prefix }}_hy" name="{{ $prefix }}_hy" value="{{ old($prefix.'_hy', $values['hy'] ?? '') }}" maxlength="255" @required($required)>
</div>
<div class="field">
    <label for="{{ $prefix }}_en" data-i18n="{{ $labels[1] }}"></label>
    <input type="text" id="{{ $prefix }}_en" name="{{ $prefix }}_en" value="{{ old($prefix.'_en', $values['en'] ?? '') }}" maxlength="255" @required($required)>
</div>
<div class="field">
    <label for="{{ $prefix }}_ru" data-i18n="{{ $labels[2] }}"></label>
    <input type="text" id="{{ $prefix }}_ru" name="{{ $prefix }}_ru" value="{{ old($prefix.'_ru', $values['ru'] ?? '') }}" maxlength="255" @required($required)>
</div>
