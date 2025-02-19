@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit City </title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
 <style>
         body {
         font-family: Arial, sans-serif;
         margin: 20px;
              }
              .form-container {
                max-width: 400px;
                margin: auto; 
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 5px;
                box-shadow: 2px 2px 12px rgba(0,0,0,0.1);
            }
            .form-container h1 {
                text-align: center;
            }
            .form-group {
            margin-bottom: 15px;
 }
        .form-group label {
          display: block;
          margin-bottom: 5px;
   }
         .form-group input {
           width: 100%;
           padding: 8px;
           border: 1px solid #ccc;
           border-radius: 4px;
         }
         .form-group button {
          width: 100%;
          padding: 10px;
          background-color: #28a745;
          color: white;
          border: none;
          border-radius: 4px;
         cursor: pointer;
         }
          .form-group button:hover {
        background-color: #218838;
     }
        .success-message {
        color: green;
        text-align: center
    }
    </style>
</head>
          
                    
<br><br>
<body>
<br>
   <div class="form-container">
        <h1>تعديل  المستخدم</h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif
    
         <form method="POST" action="{{ route('customer.update',['uuid'=>$user->uuid])}}" enctype= "multipart/form-data">
           @csrf
           @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif  

        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name ') }}</label>

                            <div class="col-md-6">
                                <input id="Expire" type="text" class="form-control" name="name" required autocomplete="new-profile_image"  value="{{$user->name}}">
                            </div>
                        </div>

                 <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('Email ') }}</label>

                            <div class="col-md-6">
                                <input id="Expire" type="text" class="form-control" name="email" required autocomplete="new-profile_image"  value="{{$user->email}}">
                            </div>
                        </div>

              

                        <div class="form-group row">
                            <label for="mobile" class="col-md-4 col-form-label text-md-right">{{ __('Mobile ') }}</label>

                            <div class="col-md-6">
                                <input id="mobile" type="text" class="form-control" name="mobile"   value="{{$user->mobile}}" required autocomplete="new-mobile">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="type" class="col-md-4 col-form-label text-md-right">{{ __('Type ') }}</label>

                            <div class="col-md-6">
                                <input id="type" type="text" class="form-control" name="type"  value="{{$user->type}}"  required autocomplete="new-type">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="active" class="col-md-4 col-form-label text-md-right">{{ __('Active ') }}</label>

                            <div class="col-md-6">
                                <input id="active" type="text" class="form-control" name="active"   value="{{$user->active}}" required autocomplete="new-active">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="address" class="col-md-4 col-form-label text-md-right">{{ __('Address ') }}</label>
                            <div class="col-md-6">
                                <input id="address" type="text" class="form-control" name="address"   value="{{$user->address}}" required autocomplete="new-address">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="profile_image" class="col-md-4 col-form-label text-md-right">{{ __('Profile_image ') }}</label>

                            <div class="col-md-6">
                                <input id="profile_image" type="file" class="form-control"  value="{{$user->profile_image}}" name="file" required autocomplete="new-profile_image">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="subscription_fees" class="col-md-4 col-form-label text-md-right">{{ __('Subscription_fees ') }}</label>

                            <div class="col-md-6">
                                <input id="subscription_fees" type="text" class="form-control" name="subscription_fees"   value="{{$user->subscription_fees}}" required autocomplete="new-profile_image">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="notes" class="col-md-4 col-form-label text-md-right">{{ __('Notes ') }}</label>

                            <div class="col-md-6">
                                <input id="notes" type="text" class="form-control" name="notes"   value="{{$user->notes}}" required autocomplete="new-profile_image">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="Area" class="col-md-4 col-form-label text-md-right">{{ __('Area ') }}</label>
                           
                            <div class="col-md-6">
                            <select name="area" class="form-control"  value="{{$user->area}}">
                                @foreach($areas as $ar)
                                    <option> {{$ar->title}} </option>
                                @endforeach
                            </select>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="Package" class="col-md-4 col-form-label text-md-right">{{ __('Package ') }}</label>
                           
                            <div class="col-md-6">
                            <select name="package" class="form-control"  value="{{$user->package}}">
                                @foreach($packages as $p)
                                    <option >{{$p->title}}  </option>
                                @endforeach
                            </select>
                            </div>
                        </div>

                 <div class="form-group">
              <button type="submit">تعديل</button>
                  </div>
              </form>
         </div>

</body>
</html>
<br><br><br><br><br><br><br>
@include('panel.static.footer')
