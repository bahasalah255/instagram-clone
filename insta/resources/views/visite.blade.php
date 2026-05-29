<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{  route('visite.store')  }}" method="post">
        <label for="">nom</label>
            <input type="text" name="nom" >
            <label for="">age</label>
            <input type="text" name="age" >
             <label for="">ville</label>
            <input type="text" name="ville" >
             <label for="">adresse</label>
            <input type="text" name="adresse" >
            <button type="submit" >add</button>
        
    </form>
</body>
</html>