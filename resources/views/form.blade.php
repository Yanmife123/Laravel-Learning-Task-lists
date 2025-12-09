@extends("layouts.app")

@section('styles')

<style>
    .error-message {
        color: red;
        font-weight: bold;
        font-size: 0, 8rem;
    }
</style>

@endsection


@section("title", isset($task) ? "Edit Task" : "Add Task")

@section('content')
<!-- {{$errors}} -->
<form action="{{isset($task) ? route('Task.update', ['task'=> $task->id]):route('Task.store')}}" method="post">
    @csrf
    @isset($task)
    @method('PUT')
    @endisset
    <div>
        <label for="title">
            Title
        </label>
        <input type="text" name="title" id="title" value="{{ $task->title ?? old('title')}}">
        @error('title')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div>
        <label for="description">Description</label>
        <textarea type="text" name="description" id="description" row="5">{{$task->description ?? old('description')}}</textarea>
        @error('description')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div>
        <label for="long_description">Long Description</label>
        <textarea type="text" name="long_description" id="long_description" row="10">{{ $task->long_description ?? old('long_description')}}</textarea>
        @error('long_description')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div><button type="Submit">{{isset($task) ? "Update Task" : 
    "Add Task"}}</button></div>
</form>

@endsection