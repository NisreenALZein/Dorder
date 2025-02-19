@include('panel.static.header')
@include('panel.static.main')
<!DOCTYPE html>
<html lang="ar">
<head> 
    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ADD Delivery</title>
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
        <h1>اضافة  المراسلين</h1>

      @if(session('success'))
      <div class="success-message">{{ session('success') }}</div>
         @endif

<form action ="{{route('store.select')}}" method="POST" >
    @csrf 
    <label for="monitor" >Monitor : </label>
    <select id="monitor" name="monitor">
        <option value= "monitor1" >Monitor 1 </option>
        <option value ="monitor2"> Monitor 2</option>
</select>

<label for ="area" >Area :</label>
<select id="area" name="area">
        <option value= "" > Homs </option>
        <option value =""> london</option>
</select>
<button type="submit" >send </button>

</form>
<script>
                               document.getElementById('monitor').addEventListener('change',function(){
                                var monitorvalue = this.value ;
                                var areaSelect = document.getElementById('area') ;
                                areaSelect.innerHTML = '<option value ="" >homs </option>' ;

                              
                                    if(monitorvalue === 'monitor1' ){
                                        areaSelect.innerHTML += '<option value="area1">Area 1 </option>';
                                        areaSelect.innerHTML += '<option value="area2">Area 2 </option>';

                                    }elseif(monitorvalue === 'monitor2'){
                                        areaSelect.innerHTML += '<option value="area3">Area 3 </option>';
                                        areaSelect.innerHTML += '<option value="area4">Area 4 </option>';
                                    }
                                 
                               
                               }) ;
                                </script>

</div>
                           <br>

                

                 <div class="form-group">
              <button type="submit">اضافة</button>
                  </div>
              </form>
         </div>

</body>
</html>
<br><br><br<br><br><br><br><br><br><br><br><br>
@include('panel.static.footer')