@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit package</title>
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
        <h1>حذف  الاشتراك بشكل فعلي</h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif
      <form action="{{ route('destroy.package',['uuid'=>$packages->uuid]) }}" method="POST">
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
                     <label for="title">الاشتراك </label>
                    <input type="text" id="title" name="title"  value="{{ $packages->title }}"  >
                 </div>
                 <br>

                 <div class="form-group">
                     <label for="image">الصورة </label>
                    <input type="text" id="image" name="image"  value="{{ $packages->image }}"  >
                 </div><br>

                 <div class="form-group">
                     <label for="count_of_order">عدد الطلبات  </label>
                    <input type="text" id="count_of_order" name="count_of_order"  value="{{ $packages->count_of_order }}"  >
                 </div><br>

                 <div class="form-group">
                     <label for="package_price">سعر الاشتراك </label>
                    <input type="text" id="package_price" name="package_price"  value="{{ $packages->package_price }}"  >
                 </div><br>

                 <div class="form-group">
                     <label for="order_price">سعر الطلب </label>
                    <input type="text" id="order_price" name="order_price"  value="{{ $packages->order_price }}"  >
                 </div><br>

                

                 <div class="form-group">
              <button type="submit" class= "del" ><i class="fas fa-times"></i>   حذف</button><br><br>
             <a href="{{ route('restore.package',['uuid'=>$packages->uuid]) }}" >استرجاع</a>
                  </div>
              </form>
         </div>

</body>
</html>
<br><br><br><br><br><br><br><br>
@include('panel.static.footer')
