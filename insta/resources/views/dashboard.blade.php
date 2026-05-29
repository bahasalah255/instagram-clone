<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <x-app-layout>
   

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-dark dark:text-dark">
                                        <a href="{{ route('visite') }}">Add Visite</a>
                  <table border="1">
                    <thead>
                        <th>Name</th>
                        <th>age</th>
                        <th>ville</th>
                        <th>adresse</th>
                    </thead>
                    <tbody>

                    </tbody>
                  </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

</body>
</html>