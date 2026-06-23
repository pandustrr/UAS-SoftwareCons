<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UAS Microservices - E-Commerce</title>
  @include('partials.styles')
</head>
<body>

  @include('partials.header')

  <main class="max-w-[1000px] mx-auto my-5 px-4">
    <div id="alert-box"></div>

    @include('partials.catalog')
    @include('partials.order')
    @include('partials.auth')
  </main>

  @include('partials.logic')
  @include('partials.footer')

</body>
</html>
