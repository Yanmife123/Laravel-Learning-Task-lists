@extends("layouts.app")
<!-- // so the directory folder which is layout and the seperator is . and the name of the file is app -->


@section('title', $task->title)

@section('content')
<!-- <h1>{{$task->title}}</h1> -->

<p>{{$task->description}}</p>

@if($task->long_description)
<p>{{$task->long_description}}</p>
@endif


<!-- @isset($task->long_description)
<p>{{$task->long_description}}</p>
@endisset -->


<p>{{$task->created_at}}</p>
<p>{{$task->updated_at}}</p>




<p>{{$task->completed ? "Completed" : "Not completed"}}</p>


<div style="margin-bottom: 10px">
    <a href="{{route('Task.edit',['task'=> $task])}}">Edit</a>
</div>
<div style="margin-bottom: 10px">
   <form action="{{route('Task.toggle',['task'=>$task->id])}}" method="post">
    @csrf
    @method('PUT')
    <button type="submit">Mark as {{$task->completed ? "not completed" : "completed"}}</button>
   </form>
</div>
<div>
    <form action="{{route('Task.destroy', ["task"=>$task->id ])}}" method="post">
        @csrf
        @method('DELETE')
        <button>Delete</button>
    </form>

</div>
@endsection