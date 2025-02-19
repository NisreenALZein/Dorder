
@include('panel.static.header')
@include('panel.static.main')
<center>
<br><br><br>
<h1>عرض  الاشتراكات 
    المهملة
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
        <center>
        <div class="app-content content">
        <div class="content-overly" ></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
        
              
                <table class="table" border = "1" >
                    <thead>
                        <tr>
                        <th scope="col"><h3>الاشتراك   </h3> </th>
                            <th scope="col"><h3> الصورة </h3></th>
                            <th scope="col"><h3> عدد الطلبات </h3></th>
                            <th scope="col"><h3> سعر الاشتراك </h3></th>
                            <th scope="col"><h3> سعر الطلب </h3></th>
                            <th scope="col">  </th>
                          
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($packages as $package)
                        <tr>
                        <td>&nbsp;  &nbsp;{{$package->title}}</td>
                        <td>&nbsp; &nbsp; {{$package->image}} </td>
                        <td>&nbsp;  &nbsp;{{$package->count_of_order}}</td>
                        <td>&nbsp;  &nbsp;{{$package->package_price}}</td>
                        <td>&nbsp;  &nbsp;{{$package->order_price}}</td>
                       <td>
                            &nbsp;  &nbsp; &nbsp;  <a href="{{ route('restore.package',['uuid'=>$package->uuid]) }}" class="button">استرجاع </a> &nbsp;  &nbsp;  &nbsp; </td>
                            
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
        return confirm('Are you sure you want to delete this package ?');
    }
</script>

</html>
@include('panel.static.footer')