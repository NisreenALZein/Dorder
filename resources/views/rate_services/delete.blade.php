@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit rate</title>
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
    .res{
      color: green;
        text-align: center

    }
    .del{
      width: 100%;
          padding: 10px;
          background-color: #28a745;
          border: none;
          border-radius: 4px;
         cursor: pointer;
          color: red;
        text-align: center

    }
    </style>
</head>
          
                    
<br><br>
<body>
<br><br><br><br>
   <div class="form-container">
        <h1>  التقييم  </h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif
      <form action="{{ route('restore.rate_service',['uuid'=>$rates->uuid]) }}" method="get">
           @csrf
        

           <div class="form-group">
                     <label for="rate"><h3> التقييم</h3></label>
                    <input type="text" id="rate" name="rate"   value="{{ $rates->rate }}" required>
                 </div>

                 <div class="form-group">
                     <label for="customer"> <h3> الزبون</h3></label>
                     <select name="customer" class="form-control">
                                @foreach($customers as $customer)
                                    <option value="{{$customer->name}}"> {{$customer->name}}  </option>
                                @endforeach
                            </select>             
                            </div>

                            <div class="form-group">
                     <label for="review"><h3> المراجعة</h3></label>
                    <input type="text" id="review" name="review"   value="{{$rates->review }}" required>
                 </div>

                 <div class="form-group">
                     <label for="services_id"><h3> رقم الخدمة</h3></label>
                    <input type="text" id="services_id" name="services_id"   value="{{ $rates->services_id }}" required>
                 </div>


                

                 <div class="form-group">
              <button type="submit" class= "del" >استرجاع</button><br><br>
         
                  </div>
              </form>
         </div>

</body>
</html>
<br><br><br><br><br><br><br><br>
@include('panel.static.footer')
