<?php

namespace App\Http\Controllers;

use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormTemplateController extends Controller
{
    public function index()
    {
        $forms = FormTemplate::where('user_id', Auth::id())->get();
        return view('forms.index', compact('forms'));
    }

    public function builder()
    {
        return view('forms.builder');
    }

    public function store(Request $request)
    {
        $form = FormTemplate::create([
            'user_id' => Auth::id(),
            'name' => $request->input('name', 'Formulaire sans titre'),
            'template_json' => $request->input('template'),
        ]);

        return response()->json(['success' => true, 'id' => $form->id]);
    }

    public function render($id)
    {
        $form = FormTemplate::findOrFail($id);
        return view('forms.render', compact('form'));
    }
}

