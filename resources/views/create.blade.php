@extends("layouts.app")

{{-- @section('styles') --}}

{{-- <style>
    .error-message {
        color: red;
        font-weight: bold;
        font-size: 0, 8rem;
    }
</style>

@endsection --}}


{{-- @section("title", 'Add Tasks') --}}

@section('content')
{{-- <!-- {{$errors}} --> --}}
{{-- <form action="{{route('Task.store')}}" method="post">
    @csrf
    <div>
        <label for="title">
            Title
        </label>
        <input type="text" name="title" id="title" value="{{old('title')}}">
        @error('title')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div>
        <label for="description">Description</label>
        <textarea type="text" name="description" id="description" row="5">{{old('description')}}</textarea>
        @error('description')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div>
        <label for="long_description">Long Description</label>
        <textarea type="text" name="long_description" id="long_description" row="10">{{old('long_description')}}</textarea>
        @error('long_description')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div><button type="Submit">Add Task</button></div>
</form> --}}


@include('form')

@endsection