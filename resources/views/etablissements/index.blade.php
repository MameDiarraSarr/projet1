<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La liste des établissements</title>
</head>
<body>
    <h3>La liste des établissements</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($etablissements as $etab)

                <tr>
                    <td>{{ $etab->nom }}</td>
                    <td>
                        <button>Modifier</button>
                        <button>Supprimer</button>
                    </td>
                </tr>
            @endforeach
        

           
        </tbody>

    </table>
</body>
</html>