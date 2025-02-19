
@include('panel.static.header')
@include('panel.static.main')
<center>
<br><br><br>
<h1>عرض  المحافظات 
    المهملة
</h1>
</center>


<div class=text-center>@if(session('success')) <h4>{{session('success')}}</h4>  @endif </div>

<div class=text-center>@if(session('failed')) <h4>{{session('failed')}}</h4>  @endif </div>


<div class=text-center>@if(session('error')) <h4>{{session('error')}}</h4> @endif </div>

<div class="row">
    <div class="col-md-15">
    
    @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <center>
        <div class="app-content content">
        <div class="content-overly" ></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
        
              
                <table class="table" border = "1" >
                    <thead>
                        <tr>
                        <th scope="col"><h5><b>الاسم <b></h5> </th>
                            <th scope="col"><h5>الايميل</h5></th>
                            <th scope="col"><h5>الجوال</h5></th>
                            <th scope="col"><h5>العنوان</h5></th>
                            <th scope="col"><h5> النوع </h5></th>
                            <th scope="col"><h5>هل هو فعال</h5></th>
                            <th scope="col"><h5>صورة</h5></th>
                            <th scope="col"><h5>المنطقة</h5></th>
                            <th scope="col"><h5>الباقة</h5></th>
                            <th scope="col"><h5>تاريخ الانتهاء</h5></th>
                            <th scope="col"></th>
                           
                         
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->mobile}}</td>
                        <td>{{$user->address}}</td>
                        
                            <td>{{$user->type}}</td>
                            <td>{{$user->active}}</td>
                            <td>{{$user->profile_image}}</td>
                            <td>{{$user->area->title}}</td>
                            <td>{{$user->package->title}}</td>
                            <td>{{$user->Expire}}</td>
                       <td>
                            &nbsp;  &nbsp; &nbsp;  <a href="{{ route('restore.customer',['uuid'=>$user->uuid]) }}" class="button">استرجاع </a> &nbsp;  &nbsp;  &nbsp; </td>
                            
                        </tr>
                      @endforeach
                    </tbody>
                </table>
</center>
            </div>
        </div>
    </div>
</div>


    </div>
</div>
<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this city ?');
    }
</script>

</html>
@include('panel.static.footer')