@extends('frontEnd.watchvideolayout.main')

@section('main-content')

   <section class="comments">

      <h1 class="heading">
         @if (session('lan') == 'پښتو')
            {{__('pashto.نظریات')}}
         @else  
            نظریات 
         @endif
      </h1>
      
      <form action="{{ route('update.comment', $comment->comment_id) }}" class="add-comment" method="POST">
         @csrf
         @method('PUT')
         <h3>
            @if (session('lan') == 'پښتو')
               {{__('pashto.نظر اضافه کنید')}}
            @else  
               نظر اضافه کنید 
            @endif
         </h3>
         <textarea name="comment" placeholder="نظر خود را باماشریک کنید" required maxlength="10000" cols="20" rows="10">
            {{ $comment->comment }}
         </textarea>
         <a href="{{ route('update.comment', $comment->comment_id) }}">
            @if (session('lan') == 'پښتو')
               <input type="submit" value="{{__('pashto.نظر را تغیر بدهید')}}" class="inline-option-btn" name="add_comment">
            @else     
               <input type="submit" value="نظر را تغیر بدهید" class="inline-option-btn" name="add_comment">
            @endif
         </a>
      </form>
      
   </section>
@endsection