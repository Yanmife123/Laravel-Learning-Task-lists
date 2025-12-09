@extends("layouts.app")


@section('content')
{{-- <div>Hello I'm a blade template!</div> --}}
<div style="margin-bottom: 10px">
    <a href="{{route('Task.create')}}">Add new task</a>
</div>

<!-- @isset($name) // uaw isset to check if the veriable is et 
<div>The name is: {{$name}}</div>
@endisset -->


<div>
    @if(count($tasks))
    <!-- <div> There are tasks</div> -->
    @foreach($tasks as $task)
    <div>
        <a href="{{route('Tasks.show', ['task'=> $task->id])}}">{{$task->title}}</a>
    </div>
    @endforeach
    @else
    <div>There are no tasks</div>
    @endif


    @if($task->count())
    <div style="margin-top: 30px">
        {{$tasks->links()}}
    </div>
    @endif
</div>

@endsection