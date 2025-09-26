<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ $form->name }}</h2>
    </x-slot>

    <style>
        #render-wrap { min-height: 420px; border: 1px solid #e2e8f0; border-radius: 5px; padding: 10px; background: #fff; }
    </style>

    <div class="p-6">
        <form method="POST">
            @csrf
            <div id="render-wrap" ></div> 
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Envoyer</button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://formbuilder.online/assets/js/form-render.min.js"></script>

    <script>
        const formData = {!! $form->template_json !!};
        $('#render-wrap').formRender({ formData });
    </script>
</x-app-layout>
