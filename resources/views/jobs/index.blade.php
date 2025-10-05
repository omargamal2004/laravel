<div>
   <h1>laravel 12</h1>
   <h2>my job is {{ $job }}</h2>
   @foreach ($jobs as $job)

  <div>{{ $job['name'] }}: {{ $job['id'] }} :{{ $job['job'] }} </div>
   
   @endforeach
</div>
