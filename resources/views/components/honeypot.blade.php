@php
    // Генерируем случайное имя поля (опционально)
    $fieldName = 'website_url';
@endphp

<!-- Honeypot field - скрытое поле для ботов -->
<div style="position: absolute; left: -9999px; top: -9999px;" aria-hidden="true">
    <label for="{{ $fieldName }}">Website (не заполнять)</label>
    <input type="text" 
           name="{{ $fieldName }}" 
           id="{{ $fieldName }}"
           value=""
           tabindex="-1"
           autocomplete="off">
</div>

<!-- Скрытое поле с временем начала заполнения формы -->
<input type="hidden" 
       name="form_start_time" 
       value="{{ time() }}">