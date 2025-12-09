@extends("layouts.app")

{{-- @section('styles')

<style>
    .error-message {
        color: red;
        font-weight: bold;
        font-size: 0, 8rem;
    }
</style>

@endsection --}}


{{-- @section("title", 'Edit Tasks') --}}

@section('content')
{{-- <!-- {{$errors}} -->
<form action="{{route('Task.update', ['task'=> $task->id ])}}" method="post">
    @csrf
   @method('PUT')
    <div>
        <label for="title">
            Title
        </label>
        <input type="text" name="title" id="title" value={{$task->title}}>
        @error('title')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div>
        <label for="description">Description</label>
        <textarea type="text" name="description" id="description" row="5" >{{$task->description}}</textarea>
        @error('description')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div>
        <label for="long_description">Long Description</label>
        <textarea type="text" name="long_description" id="long_description" row="10" >{{$task->long_description ?? ""}}</textarea>
        @error('long_description')
        <p class="error-message">{{$message}}</p>
        @enderror
    </div>
    <div><button type="Submit">Edit Task</button></div>
</form> --}}
@include('form', ['task' => $task]);
@endsection