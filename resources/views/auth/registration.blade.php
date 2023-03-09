@extends('auth.temp', [
    'title'=>'Sign up',
    'form_url'=>'registration',
    'reverse_action'=>'<p class="text-sm font-light text-gray-500 dark:text-gray-400">Already have an account? <a href="'.url("/login").'" class="font-medium text-primary-600 hover:underline dark:text-primary-500">Login here</a></p>'
])

@section('inputs')
    @include("auth.input-temp", ["name"=>"email", "description"=>"Your email", "type"=>"email" ,"placeholder"=>"name@company.com"])
    @include("auth.input-temp", ["name"=>"password", "description"=>"Password", "type"=>"password" ,"placeholder"=>"Enter password"])
    @include("auth.input-temp", ["name"=>"password_confirmation", "description"=>"Confirm password", "type"=>"password" ,"placeholder"=>"Repeat your password"])
@endsection


