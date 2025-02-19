<html>
<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto"><a class="navbar-brand" href="#">
                    <div class="brand-logo"><img class="logo" src="{{ asset('app-assets/images/logo/logo.png') }}" /></div>
                    <h2 class="brand-text mb-0">{{ config('app.name') }}</h2>
                </a></li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="bx bx-x d-block d-xl-none font-medium-4 primary"></i><i class="toggle-icon bx bx-disc font-medium-4 d-none d-xl-block primary" data-ticon="bx-disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
<center>
<b><h1>Create Address_Books</h1></b>
</center>
    
<center>

<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card card-primary">

            <form method="POST" action="{{ route('address.store')}}">
                                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <div class="mb-3" >
                         <b>  <label class="form-label">Address : </label></b>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}" >
                        </div>
                    </div>
                  <br>
                <div class="form-group">
                        <div class="mb-3">
                        <b>    <label class="form-label">Area : </label></b>
                                <select name="area" class="form-control">
                                    @foreach($areas as $area)
                                        <option value="{{$area->id}}">{{$area->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <br>
                        <div class="form-group">
                        <div class="mb-3">
                          <b>  <b><label class="form-label">User : </label></b></b>
                                <select name="specialization" class="form-control">
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}">{{$user->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <br>
                    </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
</center>

</html>