@extends('layouts.app')


@section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection
@section('content')
    <div class="content">
        <table class="author-table">
            <tr class="author-table__row author-table__row--head">
                <th class="author-table__head">id</th>
                <th class="author-table__head">name</th>
                <th class="author-table__head">bio</th>
                <th class="author-table__head">age</th>
                <th class="author-table__head">is_active</th>
                <th class="author-table__head">btn</th>
            </tr>
            @foreach ($authors as $author)
                {{-- {{ \Illuminate\Support\Str::limit($author->bio, 50) }} --}}
                <tr class="author-table__row">
                    <td class="author-table__cell author-table__cell--id">{{ $author->id }}</td>
                    <td class="author-table__cell author-table__cell--name">{{ $author->name }}</td>

                    @if ($author->is_active == 1)
                        <td class="author-table__cell author-table__cell--bio">{{ Str::limit($author->bio, 50) }}</td>
                    @else
                        <td></td>
                    @endif

                    <td class="author-table__cell author-table__cell--age">{{ $author->age }}</td>
                    <td class="author-table__cell author-table__cell--status">
                        {{ $author->is_active ? 'public' : 'private' }}</td>
                    <td class="author-table__cell author-table__cell--actions">
                        <a href="{{ route('authors.show', ['id' => $author->id]) }}" class="btn btn--list">details</a>
                        <a href="{{ route('authors.edit', ['id' => $author->id]) }}" class="btn btn--edit">edit</a>
                        <a href="{{ route('authors.delete', ['id' => $author->id]) }}" class="btn btn--delete">delete</a>
                    </td>
                </tr>
            @endforeach

        </table>
        <div class="select-btn">
            <a href="{{ route('authors.create') }}" class="btn btn--add">add</a>
        </div>
    </div>
@endsection
