<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Créer un formulaire</h2>
    </x-slot>

    {{-- CSS nécessaires --}}
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://formbuilder.online/assets/css/form-builder.min.css">

    <style>
        #fb-editor {
            min-height: 420px;
            border: 1px solid #e2e8f0;
            padding: 10px;
            background: #fff;
        }

        /* Permet de mettre deux champs sur une ligne */
        .inline-field {
            display: inline-block;
            width: 48%;
            margin-right: 2%;
            vertical-align: top;
        }

        .inline-field:last-child {
            margin-right: 0;
        }
    </style>

    <div class="p-6">
        <input type="text" id="form-name" placeholder="Nom du formulaire" class="border p-2 mb-4">
        <div id="fb-editor"></div>

        <div class="mt-4">
            <button id="save-form" class="bg-green-600 text-white px-4 py-2 rounded">Sauvegarder</button>
            <a href="{{ route('forms.index') }}" class="ml-2 text-gray-600">Retour</a>
        </div>
    </div>

    {{-- Scripts : ordre IMPORTANT --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://formbuilder.online/assets/js/form-builder.min.js"></script>
    <script src="https://formbuilder.online/assets/js/form-render.min.js"></script>

    <script>
    jQuery(function($) {
        const fbEditorEl = document.getElementById('fb-editor');

        const options = {
            typeUserAttrs: {
                text: {
                    class: {
                        label: 'Classes CSS',
                        value: 'form-control'
                    }
                },
                textarea: {
                    class: {
                        label: 'Classes CSS',
                        value: 'form-control'
                    }
                }
            }
        };

        const formBuilder = $(fbEditorEl).formBuilder(options);

        // Sauvegarde
        $('#save-form').on('click', function() {
            const templateJson = formBuilder.actions.getData('json');
            const name = $('#form-name').val().trim();

            if (!name) {
                alert('Donne un nom à ton formulaire.');
                return;
            }

            $.post("{{ route('forms.store') }}", {
                _token: "{{ csrf_token() }}",
                name: name,
                template: templateJson
            }, function(res) {
                if (res.success) {
                    alert('Formulaire sauvegardé (ID: ' + res.id + ')');
                    window.location.href = "{{ route('forms.index') }}";
                } else {
                    alert('Erreur lors de la sauvegarde');
                }
            }).fail(function(xhr){
                console.error(xhr.responseText);
                alert('Erreur serveur, regarde la console (F12).');
            });
        });
    });
    </script>
</x-app-layout>
