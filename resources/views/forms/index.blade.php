<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Mes formulaires</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('forms.builder') }}" class="bg-blue-500 text-white px-4 py-2 rounded">➕ Créer un formulaire</a>

        <ul class="mt-4">
            @foreach($forms as $form)
                <li class="border-b py-2 text-gray-800 dark:text-gray-200">
                    {{ $form->name }}
                    <a href="{{ route('forms.render', $form->id) }}" class="text-blue-600 ml-2">Voir</a>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
