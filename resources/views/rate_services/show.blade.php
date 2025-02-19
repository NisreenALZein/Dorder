@include('panel.static.header')
@include('panel.static.main')

<center>
<br><br><br>
<h1>عرض  تقييم الخدمات </h1>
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
    </style>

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
        &nbsp;  &nbsp;   &nbsp;  &nbsp; <a href="{{ route('trashed.rate_service')}}" class="del" >البيانات المهملة</a>

        <div class="content-overly" ></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
            <div class="card-body">
                <center>
                <table class="table" border = "1" width= 800>
                    <thead>
                        <tr>
                            <th scope="col"><h3>التقييم   </h3> </th>
                            <th scope="col"><h3> الزبون </h3></th>
                            <th scope="col"><h3> المراجعة </h3></th>
                            <th scope="col"><h3> رقم الخدمة </h3></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                         
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rates as $rate)
                        <tr>
                        <td>&nbsp;  &nbsp;{{$rate->rate}}</td>
                        <td>&nbsp; &nbsp; {{$rate->users->name}} </td>
                        <td>&nbsp;  &nbsp;{{$rate->review}}</td>
                        <td>&nbsp;  &nbsp;{{$rate->services_id}}</td>

                       <td>
                            &nbsp;  &nbsp; &nbsp;  <a href="{{ route('rate_service.edit',['uuid'=>$rate->uuid]) }}" class="button">تعديل </a> &nbsp;  &nbsp;  &nbsp; </td>
                            <td>
                               &nbsp;  &nbsp; <a href="{{ route('rate_service.delete',['uuid'=>$rate->uuid])}}" class="del" ><span>&times;</span></a></td>
                               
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
        return confirm('Are you sure you want to delete this city ?');
    }
</script>

</html>
@include('panel.static.footer')