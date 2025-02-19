
@include('panel.static.header')
@include('panel.static.main')
<center>
<br><br><br>
<h1>اللوحة الرئيسية
</h1>
</center>


<div class=text-center>@if(session('success')) <h4>{{session('success')}}</h4>  @endif </div>

<div class=text-center>@if(session('failed')) <h4>{{session('failed')}}</h4>  @endif </div>


<div class=text-center>@if(session('error')) <h4>{{session('error')}}</h4> @endif </div>

<div class="row">
    <div class="col-md-12">
    
    @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="app-content content">
        <div class="content-overly" ></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
        
      <form action="{{ route('customer.search') }}" method="POST" >
           @csrf

        <div class="form-group">
                     <label for="Name"><h5>    الاسم  : </h5></label>
                    <input type="text" id="name" name="name"   value="{{ old('name') }}" >
                 </div>

                 <div class="form-group">
                     <label for="mobile"><h5>  الهاتف :</h5></label>
                    <input type="text" id="mobile" name="mobile"   value="{{ old('mobile') }}" >
                 </div>

                 <div class="form-group">
                     <label for="address"><h5> العنوان : </h5></label>
                    <input type="text" id="address" name="address"   value="{{ old('address') }}" >
                 </div>

                

                 <div class="form-group">
              <button type="submit">بحث </button>
                  </div>
              </form>
         

            </div>
        </div>
    </div>
</div>


    </div>
</div>


</html>
@include('panel.static.footer')