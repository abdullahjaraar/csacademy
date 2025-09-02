@if ($message = Session::get('Success'))
    <div class="alert alert-success alert-block p-2">
        <button class="close" type="button" data-dismiss="alert">X</button>
        <strong>{{$message}}</strong>
    </div>
@endif