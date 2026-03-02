@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/delete.css') }}">
@endsection
@section('content')
    <table>
        <tr>
            <th>name</th>
            <td><input type="text" name="name" value="{{ $author->name }}" readonly></td>
        </tr>
        <tr>
            <th>bio</th>
            <td>
                <textarea name="bio" readonly>{{ $author->bio }}</textarea>
            </td>
        </tr>
        <tr>
            <th>age</th>
            <td><input type="text" name="age" value="{{ $author->age }}" readonly></td>
        </tr>
        <tr>
            <th>is_active</th>
            <td>
                <input type="radio" readonly id="public" name="is_active" value=1
                    {{ $author->is_active ? 'checked' : '' }}>
                <label for="public">public</label>
                <input type="radio" readonly id="private" name="is_active" value=0
                    {{ !$author->is_active ? 'checked' : '' }}>
                <label for="private">private</label>
            </td>
        </tr>
    </table>
    <form action="{{ route('authors.remove', ['id' => $author->id]) }}" class="form" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $author->id }}">
        <div class="form__submit">
            <button class="form__submit-btn" type="submit">送信</button>
        </div>
    </form>
@endsection
