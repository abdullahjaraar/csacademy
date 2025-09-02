@extends('frontEnd.watchvideolayout.main')

@section('main-content')
   <section class="watch-video">
      <div class="video-container">

         <div class="video">
            <video src="{{ $video->url }}" controls poster="{{ $video->poster }}" id="video"></video>
         </div>
         <h3 class="title">{{ $video->title}} </h3>
         {{-- <h3 class="title">کورس مکمل HTML  بخش اول</h3> --}}
         @foreach ($courses as $course)
            <div class="info">
               <p class="date"><i class="fas fa-calendar"></i><span>{{ $course->created_at->format('d-m-y') }}</span></p>
            </div>
            <div class="tutor">
               <img src="{{ $course->user->user_image }}" alt="">
               <div>
                  {{-- <h3>فیض الله همدرد</h3> --}}
                  <h3>{{ $course->user->name }}</h3>
                  <span>{{  $course->user->occupation }}</span>
               </div>
            </div>
            <form action="" method="post" class="flex">
               <a href="{{ route('playlist', $video->course_id ) }}" class="inline-btn">
                  @if (session('lan') == 'پښتو')
                     {{__('pashto.لست را ببنید')}}
                  @else  
                     لست را ببنید
                  @endif
               </a>
            </form>
            <p class="description">
               {{ $course->long_description }}
            </p>       
         @endforeach
      </div>

   </section>

   <section class="comments">

      <h1 class="heading">
         @if (session('lan') == 'پښتو')
            {{__('pashto.نظریات')}}
         @else  
            نظریات 
         @endif
      </h1>
      <form action="{{ route('comment', $video->id) }}" class="add-comment" method="POST">
         @csrf
         <h3>
            @if (session('lan') == 'پښتو')
               {{__('pashto.نظر اضافه کنید')}}
            @else  
               نظر اضافه کنید 
            @endif
         </h3>
         <textarea name="comment" placeholder="نظر خود را باماشریک کنید" required maxlength="10000" cols="20" rows="10"></textarea>
         @if (session('lan') == 'پښتو')
            <input type="submit" value="{{__('pashto.اضافه کنید')}}" class="inline-btn" name="add_comment">
         @else  
           <input type="submit" value="اضافه کنید" class="inline-btn" name="add_comment">
         @endif
      </form>

      <h1 class="heading">
         @if (session('lan') == 'پښتو')
            {{__('pashto.نظریات استفاده کننده ګان')}}
         @else  
           نظریات استفاده کننده گان 
         @endif
      </h1>

      <div class="box-container">

         @foreach ($comments as $comment)
            <div class="box">
               <div class="user">
                  <img src="{{ $comment->user->user_image }}" alt="">
                  <div>
                     <h3> {{ $comment->user->name }} </h3>
                     <span>{{ $comment->created_at->format('d-m-y') }}</span>
                  </div>
               </div>
               <div class="comment-box">{{ $comment->comment }}</div>
               @if ($comment->user->id == Auth::id())
                  <a href="{{ route('edit.comment', $comment->comment_id ) }}">
                     @if (session('lan') == 'پښتو')
                        <input type="submit" value="{{__('pashto.نظر را تغیر بدهید')}}" class="inline-option-btn">
                     @else     
                        <input type="submit" value="نظر را تغیر بدهید" class="inline-option-btn">
                     @endif
                  </a>
                  <form action="{{ route('delete.comment', $comment->comment_id) }}" class="flex-btn" method="Post" style="display: inline">
                     @csrf
                     @method('DELETE')
                     <a href="{{ route('delete.comment', $comment->comment_id) }}">
                        @if (session('lan') == 'پښتو')
                           <input type="submit" value="{{__('pashto.نظر را حذف کنید')}}"  class="inline-delete-btn">
                        @else  
                          <input type="submit" value="نظر راحذف کنید"  class="inline-delete-btn">
                        @endif
                     </a>
                  </form>
               @endif
            </div>           
         @endforeach
      </div>
   </section>
@endsection