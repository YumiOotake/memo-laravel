<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return view('index', compact('authors'));
    }

    public function add()
    {
        return view('add');
    }
    public function create(ContactRequest $request)
    {
        $form = $request->all();
        Author::create($form);
        return redirect('/');
    }

    public function show(Request $request)
    {
        $author = Author::findOrFail($request->id);
        return view('list', compact('author'));
    }

    public function edit(Request $request)
    {
        $author = Author::findOrFail($request->id);
        return view('edit', compact('author'));
    }
    public function update(ContactRequest $request, $id)
    {
        // $form = $request->all();
        // unset($form['_token']);
        Author::find($id)->update($request->only(['name', 'bio', 'age', 'is_active']));
        return redirect('/');
    }

    public function delete(Request $request)
    {
        $author = Author::findOrFail($request->id);
        return view('delete', compact('author'));
    }
    public function remove($id)
    {

        Author::find($id)->delete();
        return redirect('/');
    }
}


