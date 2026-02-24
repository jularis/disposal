<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classement des enchérisseurs par article - Top 3</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }
        h1 {
            font-size: 18px;
            margin: 0 0 6px;
        }
        .meta {
            margin-bottom: 14px;
            color: #4b5563;
            font-size: 11px;
        }
        .article-block {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }
        .article-title {
            font-weight: bold;
            margin: 0 0 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px;
            text-align: left;
        }
        th {
            background: #f3f4f6;
        }
    </style>
</head>
<body>
    <h1>Classement des enchérisseurs par article (Top 3)</h1>
    <div class="meta">Généré le {{ optional($generatedAt)->format('d/m/Y H:i') }}</div>

    @foreach ($classements as $item)
        @php
            $article = $item['article'];
            $top = $item['top_encherisseurs'];
        @endphp

        <div class="article-block">
            <p class="article-title">
                {{ $article->nom }}
                @if ($article->lot)
                    - Lot: {{ $article->lot->name }}
                @endif
            </p>
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">Rang</th>
                        <th>Enchérisseur</th>
                        <th style="width: 130px;">Téléphone</th>
                        <th style="width: 140px;">Offre (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($top as $index => $enchere)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ trim($enchere->encherisseur_nom . ' ' . $enchere->encherisseur_prenom) }}</td>
                            <td>{{ $enchere->encherisseur_contact ?: '-' }}</td>
                            <td>{{ number_format((float) $enchere->encherisseur_offre, 0, ',', ' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</body>
</html>
