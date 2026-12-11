<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div style="max-width:1170px;">
        <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" type="text/css" />
        @php
             $all_messages = App\Models\MessagingModule::where(['transcript_request_id'=>$getState()])->get(); 
        @endphp
        <div class="mesgs">
          <div class="msg_history" id="msg_history">

              @foreach($all_messages as $msg)

                @if(auth()->user()->role == App\Enums\RoleEnum::DevTeam->value || auth()->user()->role == App\Enums\RoleEnum::Admin->value || auth()->user()->role == App\Enums\RoleEnum::Dispatcher->value)

                   @if($msg->is_handler == true)
                    <div class="outgoing_msg" style="padding-bottom:20px;">
                        <div class="sent_msg">
                        <p>{!! $msg->message!!}</p>
                         <span class="time_date"> {{ $msg->sent_by }} | {{ date('h:i:s', strtotime($msg->created_at)) }} | {{ date('d-M-Y', strtotime($msg->created_at)) }}</span> 
                         @if($msg->read == true) <span style="color:#478915;"> seen &#10003; &#10003;</span> @endif
                        </div> 
                     </div>
                   @endif
                   @if($msg->is_handler == false)
                     <div class="incoming_msg" style="padding-bottom:20px;">
                        <div class="received_msg">
                        <div class="received_withd_msg">
                            <p>{!!$msg->message!!}</p>
                            <span class="time_date"> {{ $msg->sent_by }} | {{ date('h:i:s', strtotime($msg->created_at)) }} | {{ date('d-M-Y', strtotime($msg->created_at)) }}</span></div>
                        </div>
                      </div>
                    @endif

                @endif

                @if(auth()->user()->role == App\Enums\RoleEnum::Handler->value || !empty(auth()->user()->matric_number))

                    @if($msg->sender == auth()->user()->id)
                    <div class="outgoing_msg" style="padding-bottom:20px;">
                        <div class="sent_msg">
                        <p>{!! $msg->message!!}</p>
                        <span class="time_date"> {{ $msg->sent_by }} | {{ date('h:i:s', strtotime($msg->created_at)) }} | {{ date('d-M-Y', strtotime($msg->created_at)) }}</span> 
                        </div> 
                    </div>
                  @endif
                  @if($msg->receiver == auth()->user()->id)
                    <div class="incoming_msg" style="padding-bottom:20px;">
                        <div class="received_msg">
                        <div class="received_withd_msg">
                            <p>{!!$msg->message!!}</p>
                            <span class="time_date"> {{ $msg->sent_by }} | {{ date('h:i:s', strtotime($msg->created_at)) }} | {{ date('d-M-Y', strtotime($msg->created_at)) }}</span></div>
                        </div>
                    </div>
                    @endif

                @endif

              @endforeach

          {{-- <div class="outgoing_msg">
                <div class="sent_msg">
                  <p>Apollo University, Delhi, India Test</p>
                  <span class="time_date"> 11:01 AM    |    Today</span> </div>
              </div> --}}

            {{-- <div class="incoming_msg">
                <div class="incoming_msg_img"> <img src="https://ptetutorials.com/images/user-profile.png" alt="sunil"> </div>
                <div class="received_msg">
                  <div class="received_withd_msg">
                    <p>We work directly with our designers and suppliers,
                      and sell direct to you, which means quality, exclusive
                      products, at a price anyone can afford.</p>
                    <span class="time_date"> 11:01 AM    |    Today</span></div>
                </div>
              </div> --}}

            </div>
         </div>
    </div>
    <script>
        var elem = document.getElementById('msg_history');
                      elem.scrollTop = elem.scrollHeight;
                      elem.scrollTo(0,elem.scrollHeight);
    </script>
</x-dynamic-component>
