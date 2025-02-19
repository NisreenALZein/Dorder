@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                <form method="POST" action="{{ route('register.store')}}">
                        @csrf
                        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                               
                                    
                              
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                               
                                    
                             
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                
                                    
                                
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="mobile" class="col-md-4 col-form-label text-md-right">{{ __('Mobile ') }}</label>

                            <div class="col-md-6">
                                <input id="mobile" type="text" class="form-control" name="mobile" required autocomplete="new-mobile">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="type" class="col-md-4 col-form-label text-md-right">{{ __('Type ') }}</label>

                            <div class="col-md-6">
                                <input id="type" type="text" class="form-control" name="type" required autocomplete="new-type">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="active" class="col-md-4 col-form-label text-md-right">{{ __('Active ') }}</label>

                            <div class="col-md-6">
                                <input id="active" type="text" class="form-control" name="active" required autocomplete="new-active">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="address" class="col-md-4 col-form-label text-md-right">{{ __('Address ') }}</label>

                            <div class="col-md-6">
                                <input id="address" type="text" class="form-control" name="address" required autocomplete="new-address">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="profile_image" class="col-md-4 col-form-label text-md-right">{{ __('Profile_image ') }}</label>

                            <div class="col-md-6">
                                <input id="profile_image" type="text" class="form-control" name="profile_image" required autocomplete="new-profile_image">
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="subscription_fees" class="col-md-4 col-form-label text-md-right">{{ __('Subscription_fees ') }}</label>

                            <div class="col-md-6">
                                <input id="subscription_fees" type="text" class="form-control" name="subscription_fees" required autocomplete="new-profile_image">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="notes" class="col-md-4 col-form-label text-md-right">{{ __('Notes ') }}</label>

                            <div class="col-md-6">
                                <input id="notes" type="text" class="form-control" name="notes" required autocomplete="new-profile_image">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Expire" class="col-md-4 col-form-label text-md-right">{{ __('Expire ') }}</label>

                            <div class="col-md-6">
                                <input id="Expire" type="date" class="form-control" name="Expire" required autocomplete="new-profile_image">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Area" class="col-md-4 col-form-label text-md-right">{{ __('Area ') }}</label>
                           
                            <div class="col-md-6">
                            <select name="area" class="form-control">
                                @foreach($area as $ar)
                                    <option> {{$ar->title}} </option>
                                @endforeach
                            </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Package" class="col-md-4 col-form-label text-md-right">{{ __('Package ') }}</label>
                           
                            <div class="col-md-6">
                            <select name="package" class="form-control">
                                @foreach($package as $p)
                                    <option >{{$p->title}}  </option>
                                @endforeach
                            </select>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
