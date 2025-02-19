
@include('panel.static.header')
@include('panel.static.main')
<center>
<br><br><br>
<h1>  المشرفين 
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
                <form method="POST" action="{{route('monitor.sear')}}" >
                    @csrf
                    <input type="text" name="area"  placeholder="search by area" >
                    <button type="submit" >search </button>
</form>
@if(isset($results))
<h1>result of search </h1>
<ul>
@forelse($results as $area)
<li> {{ $area->name }}</li>
@empty
<li> no results </li>
@endforelse
</ul>
@endif
</body>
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