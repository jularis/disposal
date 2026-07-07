<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2933;
            font-size: 10px;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 18px;
        }

        .meta {
            margin-bottom: 14px;
            color: #5f6f7f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cfd8e3;
            padding: 5px;
            vertical-align: top;
        }

        th {
            background: #18324a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
        }

        tr:nth-child(even) td {
            background: #f6f8fb;
        }
    </style>
</head>
<body>
    <h1>Liste du tirage au sort Disposal</h1>
    <div class="meta">Genere le {{ $generatedAt->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">N</th>
                <th style="width: 18%;">Lot</th>
                <th style="width: 24%;">Article</th>
                <th style="width: 11%;">No actif</th>
                <th style="width: 11%;">No serie</th>
                <th style="width: 10%;">Matricule</th>
                <th style="width: 14%;">Nom</th>
                <th style="width: 14%;">Prenoms</th>
                <th style="width: 10%;">Date tirage</th>
            </tr>
        </thead>
        <tbody>
            @forelse($results as $result)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ optional(optional($result->article)->lot)->name }}</td>
                    <td>{{ optional($result->article)->nom }}</td>
                    <td>{{ optional($result->article)->numero_actif }}</td>
                    <td>{{ optional($result->article)->numero_serie }}</td>
                    <td>{{ optional($result->staff)->matricule }}</td>
                    <td>{{ optional($result->staff)->nom }}</td>
                    <td>{{ optional($result->staff)->prenom }}</td>
                    <td>{{ optional($result->drawn_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Aucun tirage disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
