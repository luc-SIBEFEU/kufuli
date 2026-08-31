@php
    // Props attendues : $name (nom du champ), $value (contenu HTML initial), $label (optionnel)
    $editorId = 'editor-'.$name;
@endphp

<div class="mb-3">
    @if($label ?? null)
        <label class="form-label">{{ $label }}</label>
    @endif

    <div id="{{ $editorId }}" class="rich-text-editor"></div>
    <textarea name="{{ $name }}" id="{{ $editorId }}-input" style="display:none;">{{ $value }}</textarea>
</div>

@once
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <style>
        .rich-text-editor { background: #fff; border-radius: .375rem; }
        .rich-text-editor .ql-container { min-height: 160px; font-family: inherit; border-bottom-left-radius: .375rem; border-bottom-right-radius: .375rem; }
        .rich-text-editor .ql-toolbar { border-top-left-radius: .375rem; border-top-right-radius: .375rem; }
    </style>
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    @endpush
@endonce

@push('scripts')
<script>
(function () {
    var container = document.getElementById('{{ $editorId }}');
    var input = document.getElementById('{{ $editorId }}-input');
    if (!container || !input || container.dataset.quillReady) return;
    container.dataset.quillReady = '1';

    var quill = new Quill(container, {
        theme: 'snow',
        placeholder: 'Rédigez le contenu ici…',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'header': [2, 3, false] }],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                ['blockquote', 'link'],
                ['clean']
            ]
        }
    });

    if (input.value) {
        quill.clipboard.dangerouslyPasteHTML(input.value);
    }

    var form = container.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            input.value = quill.getSemanticHTML ? quill.getSemanticHTML() : container.querySelector('.ql-editor').innerHTML;
        });
    }
})();
</script>
@endpush
