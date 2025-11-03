 <!-- Header Design -->
 <div class="header-sec">
     <div class="container-fluid">
         <div class="row">
             <div class="col-sm-2 bdr-bg">
                 <div class="logo">
                     <img src="{{ asset('backend/images/logo.png') }}" alt="">
                 </div>
             </div>
             <div class="col-sm-10 profile-sec">
                 
                 <div class="color-heading">Uleaf World</div>
                 <div class="user-icon">
                     <div class="icon">
                         <img src="{{ asset('backend/images/profile.png') }}" alt="">
                     </div>
                     <div class="user-text">{{ session('user')->name }}
                         <span>Online</span>
                     </div>

                 </div>
             </div>
         </div>
     </div>
 </div>