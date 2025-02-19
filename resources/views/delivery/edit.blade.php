@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit monitor</title>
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
<br><br><br>
   <div class="form-container">
        <h1>تعديل  المراسلين</h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif
    
         <form method="POST" action="{{ route('delivery.update',['uuid'=>$del->uuid])}}" >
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
                     <label for="delivery"> <h3> المراسل</h3></label>
                     <select name="delivery" class="form-control" >
                                @foreach($deliveries as $delivery)
                                    <option value="{{$delivery->name}}">الاسم  {{$delivery->name}} , الايميل {{$delivery->email}}  </option>
                                @endforeach
                            </select>              
                           </div>
                           <br>
                           <div class="form-group">
                     <label for="area"> <h3> المنطقة</h3></label>
                     <select name="area" class="form-control">
                                @foreach($areas as $area)
                                    <option value="{{$area->title}}"> {{$area->title}} </option>
                                @endforeach
                            </select>              
                           </div>
                           <br>

                           <div class="form-group">
                     <label for="monitor"> <h3> المشرف</h3></label>
                     <select name="monitor" class="form-control">
                                @foreach($monitors as $monitor)
                                    <option value="{{$monitor->name}}">الاسم  {{$monitor->name}} , الايميل {{$monitor->email}}  </option>
                                @endforeach
                            </select>              
                           </div>
                           <br>

                 <div class="form-group">
              <button type="submit">تعديل</button>
                  </div>
              </form>
         </div>

</body>
</html>
<br><br><br><br><br><br><br>
@include('panel.static.footer')
