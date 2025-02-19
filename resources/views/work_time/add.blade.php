@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ADD Work_time</title>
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
        <h1>اضافة  اوقات العمل</h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif
      <form action="{{ route('work_time.store') }}" method="POST" >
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
                     <label for="dateName"><h5> التاريخ</h5></label>
                    <input type="text" id="dateName" name="dateName"   value="{{ old('dateName') }}" required>
                 </div>

                 <div class="form-group">
                     <label for="FromTime"><h5>من الوقت </h5></label>
                    <input type="time" id="FromTime" name="FromTime" value="{{ old('FromTime') }}"   required>
                 </div>

                 <div class="form-group">
                 <label for="ToTime"><h5>الى الوقت </h5></label>
                    <input type="time" id="ToTime" name="ToTime"  value="{{ old('ToTime') }}"  required>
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
