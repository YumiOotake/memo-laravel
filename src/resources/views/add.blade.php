@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/add.css') }}">
@endsection
@section('content')
    <form action="/authors/create" class="form" method="post">
        @csrf
        <table>
            <tr>
                <th>name</th>
                <td><input type="text" name="name" value="{{ old('name')}}">
                <div class="from__error">
                    @error('name')
                    {{ $message }}
                    @enderror
                </div>
                </td>
            </tr>
            <tr>
                <th>bio</th>
                <td><textarea name="bio">{{ old('bio')}}</textarea>
                <div class="from__error">
                    @error('bio')
                    {{ $message }}
                    @enderror
                </div>
                </td>
            </tr>
            <tr>
                <th>age</th>
                <td><input type="text" name="age" value="{{ old('age')}}">
                <div class="from__error">
                    @error('age')
                    {{ $message }}
                    @enderror
                </div>
                </td>
            </tr>
            <tr>
                <th>is_active</th>
                <td>
                    <input type="radio" id="public" name="is_active" value="1" checked {{ old('is_active', $author->is_active ?? 1) == 1 ? 'checked' : '' }}>
                    <label for="public">public</label>
                    <input type="radio" id="private" name="is_active" value="0"{{ old('is_active', $author->is_active ?? 1) == 0 ? 'checked' : '' }}>
                    <label for="private">private</label>
                </td>
            </tr>
        </table>
        <div class="form__submit">
            <button class="form__submit-btn" type="submit">送信</button>
        </div>
    </form>
@endsection
