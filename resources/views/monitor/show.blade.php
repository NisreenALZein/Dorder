@include('panel.static.header')
@include('panel.static.main')

<center>
<br><br><br>
<h1>عرض  المشرفين </h1>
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
        <form method="POST" action="{{ route('monitor.sear') }}" >
           @csrf
      <b>  &nbsp;  &nbsp;   حسب المنطقة: </b><input type ="text" name="area" >
       </form> 

        <div class="content-overly" ></div>
<br>     &nbsp;  &nbsp;     &nbsp;  &nbsp; <a href="{{ route('trashed.monitor')}}" class="del" >البيانات المهملة</a>

        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
            <div class="card-body">
                <center>
                  
                <table class="table" border = "1" width= 800>
                    <thead>
                        <tr>
                            <th scope="col"><h3>المشرف    </h3> </th>
                            <th scope="col"><h3> المنطقة </h3></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                         
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monitors as $monitor)
                        @foreach($areas as $area)
                        @if($monitor->area_id == $area->id)
                        @foreach($cities as $city)
                       @if($area->city_id == $city->id)
                        <tr>
                        <td>&nbsp;  &nbsp;{{$monitor->user->name}}</td>
                 
                        <td>&nbsp; &nbsp; المنطقة {{ $area->title }}  , المحافظة  {{ $city->title }}  </td>
                          
                       <td>
                            &nbsp;  &nbsp; &nbsp;  <a href="{{ route('monitor.edit',['uuid'=>$monitor->uuid]) }}" class="button">تعديل </a> &nbsp;  &nbsp;  &nbsp; </td>
                            <td>
                               &nbsp;  &nbsp; <a href="{{ route('monitor.delete',['uuid'=>$monitor->uuid])}}" class="del" ><span>&times;</span></a></td>
                               
                        </tr>
                        @endif
                        @endforeach
                        @endif
                        @endforeach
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