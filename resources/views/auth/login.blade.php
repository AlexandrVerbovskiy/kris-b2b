@extends('auth.temp', [
    'title'=>'Sign in',
    'form_url'=>'login',
    'reverse_action'=>'<p class="text-sm font-light text-gray-500 dark:text-gray-400">Don\'t have an account? <a href="'.url("/registration").'" class="font-medium text-primary-600 hover:underline dark:text-primary-500">Register here</a></p>'
])

@section('inputs')
    @include("auth.input-temp", ["name"=>"email", "description"=>"Your email", "type"=>"email" ,"placeholder"=>"name@company.com"])
    @include("auth.input-temp", ["name"=>"password", "description"=>"Password", "type"=>"password" ,"placeholder"=>"Enter password"])

    <div class="flex items-start">
        <div class="flex items-center h-5">
            <input id="terms" name="remember" aria-describedby="terms" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-primary-600 dark:ring-offset-gray-800">
        </div>
        <div class="ml-3 text-sm">
            <label for="terms" class="font-light text-gray-500 dark:text-gray-300">Remember me</label>
        </div>
    </div>
@endsection
