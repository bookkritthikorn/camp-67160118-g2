<!DOCTYPE html>
<html>
     <head>
        <title>Workshop HTML</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <meta charset="UFT-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

<style>
  h1{
    display: inline-block;
    font-size: xx-large;
    background-color: #F7E6F2FF;
    box-sizing: content-box;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    padding: 20px;
    border-radius: 20px;
    margin: auto;
  }
  body {
    font-family: Arial, sans-serif;
    background-color: #C9C4C8FF;
    margin: 20px;
    
  }
  form{
    background-color: #C5B8C5FF;
    box-sizing: content-box;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    padding: 20px;
    border-radius: 20px;
    margin-right: 75%;
    
  }
  button{
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  input{
    border-style: round;
    border-radius: 3px;
    border-width: 1px;
    display: inline-block;
    margin-top: 4px;
  }
  label{
    font-size: large;
  } 


</style>
    <body>
        <h1>template/default.blade.php</h1>
        @yield('content')
      @stack('scripts')
</body>

</html>