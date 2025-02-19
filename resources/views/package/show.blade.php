@include('panel.static.header')
@include('panel.static.main')

<center>
<br><br><br>
<h1>عرض  الاشتراكات </h1>
</center>

<style>
      .button {
        color: green;
        text-align: center

    }
    .del {
        color: red;
        text-align: center
    }
    .table{
        width:10,
    }
    </style>

<div class=text-center>@if(session('success')) <h4>{{session('success')}}</h4>  @endif </div>

<div class=text-center>@if(session('failed')) <h4>{{session('failed')}}</h4>  @endif </div>


<div class=text-center>@if(session('error')) <h4>{{session('error')}}</h4> @endif </div>

<div class="row">
    <div class="col-md-20">
    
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

      &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; <a href="{{ route('trashed.package')}}" class="del" ><b>البيانات المهملة</b></a>

        <div class="content-overly" ></div>
        

            <div class="content-header row"></div>
            <div class="content-body">
            <div class="card-body">               

    
                <center>
                <table class="table" border = "1"  style="Width: 20px;">
                    <thead>
                        <tr>
                      
                            <th scope="col" ><h3>الاشتراك   </h3> </th>
                            <th scope="col" ><h3> الصورة </h3></th>
                            <th scope="col" ><h3> عدد الطلبات </h3></th>
                            <th scope="col" ><h3> سعر الاشتراك </h3></th>
                            <th scope="col" ><h3> سعر الطلب </h3></th>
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
                            &nbsp;  &nbsp; &nbsp;  <a href="{{ route('package.edit',['uuid'=>$package->uuid]) }}" class="button">تعديل </a> &nbsp;  &nbsp;  &nbsp; </td>
                            <td>
                               &nbsp;  &nbsp; <a href="{{ route('package.delete',['uuid'=>$package->uuid])}}" class="del" ><span>&times;</span></a></td>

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
</div>
</div>
<script>
    function confirmDelete() {
        return confirm('Are you sure you want to delete this monitor ?');
    }
</script>

</html>
@include('panel.static.footer')