@include('panel.static.header')
@include('panel.static.main')

<center>
<br><br><br>
<h1>عرض  المستخدمين </h1>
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
    .table {
       width : 10,
       
    }
    </style>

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
        <div class="app-content content">
        &nbsp;  &nbsp; &nbsp;  &nbsp; <a href="{{ route('trashed.customer')}}" class="del" ><b>البيانات المهملة</b></a>
        <div class="content-overly" ></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
            <div class="card-body">
                <center>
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
                            &nbsp;  &nbsp; &nbsp;  <a href="{{ route('customer.edit',['uuid'=>$user->uuid]) }}" class="button">تعديل </a> &nbsp;  &nbsp;  &nbsp; </td>
                            <td>
                             <a href="{{ route('customer.delete',['uuid'=>$user->uuid])}}" class="del" ><span>&times;</span></a></td>
                              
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

</html>
@include('panel.static.footer')