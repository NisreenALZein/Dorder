@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ADD WorkTime</title>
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
    <br><br><br><br>
  
   <div class="form-container">
        <h1>اضافة  طلبات</h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif
      <form action="{{ route('order.store') }}" method="POST" enctype= "multipart/form-data">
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

                     <div class="form-group">
                     <label for="title"><h3> الطلب</h3></label>
                    <input type="text" id="title" name="order"   value="{{ old('order') }}" required>
                 </div>

                 <div class="form-group">
                     <label for="city"> <h3> المراسل</h3></label>
                     <select name="delivery" class="form-control">
                                @foreach($deliveries as $delivery)
                                    <option value="{{$delivery->name}}">{{$delivery->name}} ,{{$delivery->area->title}}</option>
                                @endforeach
                            </select>                 
                        </div>

                            <div class="form-group">
                     <label for="title"><h3> تاريخ التسليم </h3></label>
                    <input type="date" id="title" name="scheduledTime"   value="{{ old('scheduledTime') }}" >
                 </div>

                 <div class="form-group">
                     <label for="title"><h3>  المدة </h3></label>
                    <input type="time" id="title" name="estimatedTime"   value="{{ old('estimatedTime') }}" >
                 </div>

                 <div class="form-group">
                     <label for="city"> <h3> العنوان</h3></label>
                     <select name="address" class="form-control">
                                @foreach($addresses as $address)
                                    <option value="{{$address->address}}">{{$address->address}}</option>
                                @endforeach
                            </select>                 
                        </div>

                        
                 <div class="form-group">
                     <label for="title"><h3>  بدء تنفيذ الطلب  </h3></label>
                    <input type="time" id="title" name="startDeliveryTime"   value="{{ old('startDeliveryTime') }}" >
                 </div>

                 <div class="form-group">
                     <label for="title"><h3>  وقت التسليم </h3></label>
                    <input type="time" id="title" name="receivedTime"   value="{{ old('receivedTime') }}" >
                 </div>

                 <div class="form-group">
                     <label for="title"><h3>  الغاء  </h3></label>
                    <input type="text" id="title" name="Canceled"   value="{{ old('Canceled') }}" >
                 </div>

                 <div class="form-group">
                     <label for="title"><h3> تسجيل صوت   </h3></label>
                    <input type="text" id="title" name="IsVoice"   value="{{ old('IsVoice') }}" >
                 </div>

                 
                 <div class="form-group">
                     <label for="title"><h3>  مسار التسجيل  </h3></label>
                    <input type="text" id="title" name="VoiceUrl"   value="{{ old('VoiceUrl') }}" >
                 </div>

                 <div class="form-group">
                     <label for="title"><h3>   صور   </h3></label>
                    <input type="file" id="title" name="file"   value="{{ old('images') }}" >
                 </div>

                 
                 <div class="form-group">
                     <label for="title"><h3>   سبب الالغاء   </h3></label>
                    <input type="text" id="title" name="CancelNote"   value="{{ old('CancelNotes') }}" >
                 </div>

                 <div class="form-group">
                     <label for="customer"> <h3> الزبون</h3></label>
                     <select name="customer" class="form-control">
                                @foreach($users as $user)
                                    <option value="{{$user->name}}">{{$user->name}}</option>
                                @endforeach
                            </select>                 
                        </div>
                

                 <div class="form-group">
              <button type="submit">اضافة</button>
                  </div>
              </form>
         </div>

</body>
</html>
<br><br><br<br><br><br><br><br><br><br><br><br>
@include('panel.static.footer')
